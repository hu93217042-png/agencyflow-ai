<?php
namespace App\Services;

use App\Models\Agency;
use App\Models\AiLog;
use App\Models\AiUsageQuota;
use Illuminate\Support\Facades\Http;

class AiService
{
    // Google Gemini — المزود الوحيد المستخدم في المنصة (له باقة مجانية حقيقية)
    private string $apiKey;
    private string $model;
    private string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta';

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY', config('services.gemini.api_key', ''));
        $this->model  = env('GEMINI_MODEL', config('services.gemini.model', 'gemini-2.5-flash'));
    }

    public function chat(Agency $agency, string $systemPrompt, string $userMessage, array $options = []): array
    {
        $maxTokens   = $options['max_tokens']   ?? 2048;
        $temperature = $options['temperature']  ?? 0.7;
        $schema      = $options['response_schema'] ?? null;

        [$content, $pt, $ct, $tt, $ok, $err] = $this->callGemini($systemPrompt, $userMessage, $maxTokens, $temperature, $schema);

        // Gemini مجاني على الطبقة (tier) المستخدمة هنا، لذلك التكلفة صفر دائماً.
        $cost = 0.0;

        try {
            AiLog::create([
                'agency_id'         => $agency->id,
                'user_id'           => auth()->id(),
                'feature'           => $options['feature']      ?? 'chat',
                'model'             => $this->model,
                'prompt'            => substr($userMessage, 0, 1000),
                'response'          => substr($content, 0, 2000),
                'prompt_tokens'     => $pt,
                'completion_tokens' => $ct,
                'total_tokens'      => $tt,
                'cost'              => $cost,
                'status'            => $ok ? 'success' : 'failed',
                'error'             => $ok ? null : $err,
                'subject_type'      => $options['subject_type'] ?? null,
                'subject_id'        => $options['subject_id']   ?? null,
            ]);
        } catch (\Throwable $e) {
            // لا نسمح لفشل تسجيل السجل بإيقاف رد الذكاء الاصطناعي
        }

        $this->incrementQuota($agency, $tt);

        if (!$ok) {
            throw new \RuntimeException('AI provider error: ' . $err);
        }

        return ['content' => $content, 'tokens' => $tt, 'cost' => $cost];
    }

    // ─── Gemini ──────────────────────────────────────────────────────────────

    private function callGemini(string $system, string $user, int $maxTokens, float $temp, ?array $schema = null): array
    {
        if (empty($this->apiKey)) {
            return ['', 0, 0, 0, false, json_encode(['error' => 'GEMINI_API_KEY is not set in .env'])];
        }

        $url = "{$this->baseUrl}/models/{$this->model}:generateContent";

        $generationConfig = ['maxOutputTokens' => $maxTokens, 'temperature' => $temp];
        if ($schema) {
            // يجبر Gemini على إرجاع JSON صالح فعلياً حسب الهيكل المطلوب، بدل
            // الاعتماد على أن النموذج "يلتزم" بتعليمة نصية داخل الـ prompt.
            $generationConfig['responseMimeType'] = 'application/json';
            $generationConfig['responseSchema']   = $schema;
        }

        try {
            $res = Http::withHeaders(['x-goog-api-key' => $this->apiKey])
                ->timeout(60)
                ->post($url, [
                    'contents'          => [['role' => 'user', 'parts' => [['text' => $user]]]],
                    'systemInstruction' => ['parts' => [['text' => $system]]],
                    'generationConfig'  => $generationConfig,
                ]);
        } catch (\Throwable $e) {
            return ['', 0, 0, 0, false, json_encode(['error' => ['message' => 'connection_failed: ' . $e->getMessage()]])];
        }

        $data = $res->json();
        if (!$res->ok()) {
            return ['', 0, 0, 0, false, json_encode($data)];
        }

        $content = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
        $finishReason = $data['candidates'][0]['finishReason'] ?? null;

        if ($content === '') {
            // لا يوجد نص بالرد رغم أن الطلب نجح — غالباً بسبب فلتر أمان أو انقطاع الرد
            $reason = match ($finishReason) {
                'SAFETY'          => 'blocked_by_safety_filter: تم رفض الطلب من فلاتر الأمان في Gemini. جرّب صياغة مختلفة للنص.',
                'MAX_TOKENS'      => 'response_truncated: انقطع رد الذكاء الاصطناعي قبل اكتماله. جرّب وصفاً أقصر.',
                default           => 'empty_response: لم يرجع الذكاء الاصطناعي أي محتوى. حاول مجدداً.',
            };
            return ['', 0, 0, 0, false, json_encode(['error' => ['message' => $reason]])];
        }

        $usage   = $data['usageMetadata'] ?? [];
        $pt = $usage['promptTokenCount']     ?? 0;
        $ct = $usage['candidatesTokenCount'] ?? 0;
        $tt = $usage['totalTokenCount']      ?? ($pt + $ct);

        return [$content, $pt, $ct, $tt, true, null];
    }

    // ─── Public helper methods ────────────────────────────────────────────────

    public function summarizeProject(Agency $agency, array $data): string
    {
        $r = $this->chat($agency,
            'أنت مساعد احترافي لإدارة المشاريع. قدم ملخصات واضحة ومختصرة باللغة العربية.',
            'لخص هذا المشروع: ' . json_encode($data, JSON_UNESCAPED_UNICODE),
            ['feature' => 'project_summary', 'max_tokens' => 512]
        );
        return $r['content'];
    }

    public function generateTasks(Agency $agency, string $desc): array
    {
        $schema = [
            'type'  => 'ARRAY',
            'items' => [
                'type'       => 'OBJECT',
                'properties' => [
                    'title'           => ['type' => 'STRING'],
                    'description'     => ['type' => 'STRING'],
                    'priority'        => ['type' => 'STRING', 'enum' => ['low', 'medium', 'high']],
                    'estimated_hours' => ['type' => 'NUMBER'],
                ],
                'required' => ['title', 'description', 'priority', 'estimated_hours'],
            ],
        ];

        $r = $this->chat($agency,
            'أنت خبير إدارة مشاريع. أنشئ قائمة مهام عملية ومفصلة ومرتبة منطقياً لتنفيذ المشروع الموصوف، باللغة العربية.',
            "أنشئ قائمة مهام مفصلة للمشروع التالي: {$desc}",
            ['feature' => 'task_generation', 'max_tokens' => 2048, 'temperature' => 0.4, 'response_schema' => $schema]
        );

        // Gemini يضمن عادة إرجاع JSON صالح فعلياً بفضل response_schema، لكن نحتاط
        // لأي مسافات/أحرف زائدة حول النص، ونحاول استخراج أول مصفوفة [...] كخط دفاع ثانٍ.
        $raw = trim($r['content']);
        $tasks = json_decode($raw, true);

        if (!is_array($tasks) && preg_match('/\[.*\]/s', $raw, $m)) {
            $tasks = json_decode($m[0], true);
        }

        if (!is_array($tasks) || empty($tasks)) {
            // نُظهر مقتطفاً فعلياً مما أرجعه Gemini بدل رسالة عامة غامضة،
            // حتى يكون واضحاً بالضبط أين تكمن المشكلة.
            $snippet = mb_substr($raw, 0, 300);
            $snippet = $snippet === '' ? '(رد فارغ تماماً)' : $snippet;
            throw new \RuntimeException(
                'AI provider error: ' . json_encode([
                    'error' => ['message' => "invalid_json_response: تعذّر تحويل رد الذكاء الاصطناعي إلى قائمة مهام صالحة. نص الرد الفعلي كان: {$snippet}"],
                ], JSON_UNESCAPED_UNICODE)
            );
        }

        return $tasks;
    }

    public function writeQuote(Agency $agency, array $data): string
    {
        $r = $this->chat($agency,
            'أنت خبير في كتابة عروض الأسعار الاحترافية باللغة العربية.',
            'اكتب عرض سعر احترافي بناءً على: ' . json_encode($data, JSON_UNESCAPED_UNICODE),
            ['feature' => 'quote_writer', 'max_tokens' => 1500]
        );
        return $r['content'];
    }

    public function writeEmail(Agency $agency, string $purpose, array $context): string
    {
        $r = $this->chat($agency,
            'أنت خبير في كتابة رسائل البريد الإلكتروني الاحترافية باللغة العربية.',
            "اكتب رسالة بريد إلكتروني لـ: {$purpose}. السياق: " . json_encode($context, JSON_UNESCAPED_UNICODE),
            ['feature' => 'email_writer', 'max_tokens' => 800]
        );
        return $r['content'];
    }

    public function writeContract(Agency $agency, array $data): string
    {
        $r = $this->chat($agency,
            'أنت محامي متخصص في عقود الأعمال الرقمية. اكتب عقوداً قانونية واضحة باللغة العربية.',
            'اكتب عقد عمل احترافي بناءً على: ' . json_encode($data, JSON_UNESCAPED_UNICODE),
            ['feature' => 'contract_writer', 'max_tokens' => 2000]
        );
        return $r['content'];
    }

    public function summarizeMeeting(Agency $agency, string $notes, string $title): string
    {
        $r = $this->chat($agency,
            'أنت مساعد احترافي. لخص محاضر الاجتماعات واستخرج النقاط الرئيسية.',
            "لخص اجتماع '{$title}' بناءً على: {$notes}",
            ['feature' => 'meeting_summary', 'max_tokens' => 800]
        );
        return $r['content'];
    }

    public function generateContent(Agency $agency, string $type, string $description): string
    {
        $r = $this->chat($agency,
            'أنت خبير في إنشاء المحتوى التسويقي والمهني باللغة العربية.',
            "أنشئ {$type} احترافي: {$description}",
            ['feature' => 'content_generator', 'max_tokens' => 1200]
        );
        return $r['content'];
    }

    // ─── Private helpers ──────────────────────────────────────────────────────

    private function incrementQuota(Agency $agency, int $tokens): void
    {
        try {
            $period = now()->format('Y-m');
            AiUsageQuota::firstOrCreate(
                ['agency_id' => $agency->id, 'period' => $period],
                ['credits_used' => 0, 'credits_limit' => $agency->subscription?->plan?->ai_monthly_credits ?? 100]
            )->increment('credits_used', max(1, intdiv($tokens, 100)));
        } catch (\Throwable $e) {}
    }

    public function hasQuotaAvailable(Agency $agency): bool
    {
        $plan = $agency->subscription?->plan;
        if (!$plan || $plan->ai_level === 'full') return true;
        if ($plan->ai_level === 'none') return false;
        $quota = AiUsageQuota::where('agency_id', $agency->id)->where('period', now()->format('Y-m'))->first();
        return !$quota || ($quota->credits_used < ($quota->credits_limit ?: 100));
    }
}
