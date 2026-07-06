<?php
namespace App\Http\Controllers\Agency;
use App\Http\Controllers\Controller;
use App\Models\{Project,Client,Task};
use App\Services\AiService;
use Illuminate\Http\Request;
use Inertia\Inertia;
class AiController extends Controller {
    public function __construct(private AiService $ai) {}
    public function index() {
        return Inertia::render('Agency/AI/Index');
    }
    public function chat(Request $request) {
        $request->validate(['message'=>'required|string|max:2000']);
        $agency=auth()->user()->agency;
        if (!$this->ai->hasQuotaAvailable($agency)) return response()->json(['error'=>'تم استنفاد حصة الذكاء الاصطناعي لهذا الشهر'],429);
        try {
            $result=$this->ai->chat($agency,'أنت مساعد ذكاء اصطناعي احترافي لإدارة الأعمال والوكالات. أجب باللغة العربية بشكل واضح ومفيد.',$request->message,['feature'=>'chat']);
            return response()->json(['response'=>$result['content'],'tokens'=>$result['tokens']]);
        } catch (\Throwable $e) {
            return response()->json(['error'=>$this->friendlyError($e)],500);
        }
    }
    public function summarizeProject(Request $request,Project $project) {
        abort_unless($project->agency_id===auth()->user()->agency_id,403);
        $project->load(['tasks','members','milestones','client']);
        $data=['name'=>$project->name,'status'=>$project->status,'progress'=>$project->progress,'tasks_count'=>$project->tasks->count(),'done_tasks'=>$project->tasks->where('status','done')->count(),'budget'=>$project->budget,'spent'=>$project->spent,'end_date'=>$project->end_date,'client'=>$project->client?->company_name];
        try {
            $summary=$this->ai->summarizeProject(auth()->user()->agency,$data);
            return response()->json(['summary'=>$summary]);
        } catch (\Throwable $e) {
            return response()->json(['error'=>$this->friendlyError($e)],500);
        }
    }
    public function generateTasks(Request $request) {
        $request->validate(['description'=>'required|string|min:20|max:1000','project_id'=>'nullable|exists:projects,id']);
        if ($request->project_id) {
            $project=Project::find($request->project_id);
            if ($project) abort_unless($project->agency_id===auth()->user()->agency_id,403);
        }
        try {
            $tasks=$this->ai->generateTasks(auth()->user()->agency,$request->description);
            return response()->json(['tasks'=>$tasks]);
        } catch (\Throwable $e) {
            return response()->json(['error'=>$this->friendlyError($e)],500);
        }
    }
    public function writeQuote(Request $request) {
        $request->validate(['client_id'=>'nullable|exists:clients,id','service_description'=>'required|string|min:20','budget'=>'nullable|numeric']);
        $client=$request->client_id ? Client::find($request->client_id) : null;
        if ($client) abort_unless($client->agency_id===auth()->user()->agency_id,403);
        try {
            $content=$this->ai->writeQuote(auth()->user()->agency,['client'=>$client?->company_name??'العميل','service'=>$request->service_description,'budget'=>$request->budget,'agency'=>auth()->user()->agency->name]);
            return response()->json(['content'=>$content]);
        } catch (\Throwable $e) {
            return response()->json(['error'=>$this->friendlyError($e)],500);
        }
    }
    public function writeEmail(Request $request) {
        $request->validate(['purpose'=>'required|string','context'=>'nullable|string']);
        try {
            $content=$this->ai->writeEmail(auth()->user()->agency,$request->purpose,['context'=>$request->context,'agency'=>auth()->user()->agency->name,'sender'=>auth()->user()->name]);
            return response()->json(['content'=>$content]);
        } catch (\Throwable $e) {
            return response()->json(['error'=>$this->friendlyError($e)],500);
        }
    }
    public function writeContract(Request $request) {
        $request->validate(['client_id'=>'nullable|exists:clients,id','service_description'=>'required|string|min:20','value'=>'nullable|numeric','duration'=>'nullable|string']);
        $client=$request->client_id ? Client::find($request->client_id) : null;
        if ($client) abort_unless($client->agency_id===auth()->user()->agency_id,403);
        try {
            $content=$this->ai->writeContract(auth()->user()->agency,['agency'=>auth()->user()->agency->name,'client'=>$client?->company_name??'العميل','service'=>$request->service_description,'value'=>$request->value,'duration'=>$request->duration]);
            return response()->json(['content'=>$content]);
        } catch (\Throwable $e) {
            return response()->json(['error'=>$this->friendlyError($e)],500);
        }
    }
    public function generateContent(Request $request) {
        $request->validate(['type'=>'required|string','description'=>'required|string|min:10']);
        try {
            $content=$this->ai->generateContent(auth()->user()->agency,$request->type,$request->description);
            return response()->json(['content'=>$content]);
        } catch (\Throwable $e) {
            return response()->json(['error'=>$this->friendlyError($e)],500);
        }
    }

    /**
     * Convert a raw exception (often containing a JSON-encoded API error
     * from Gemini) into a short, readable Arabic message instead of
     * leaking a stack trace or raw provider JSON to the user.
     */
    private function friendlyError(\Throwable $e): string
    {
        $msg = $e->getMessage();

        // Try to decode embedded provider JSON error for a clearer reason
        if (preg_match('/AI provider error: (.+)$/s', $msg, $m)) {
            if (str_contains($m[1], 'GEMINI_API_KEY is not set')) {
                return 'لم يتم ضبط مفتاح Gemini API. أضف GEMINI_API_KEY في ملف .env ثم شغّل php artisan config:clear.';
            }

            $decoded = json_decode($m[1], true);
            $reason = $decoded['error']['message'] ?? $decoded['error']['status'] ?? null;
            $reasonLower = strtolower((string) $reason);

            if ($reason) {
                if (str_contains($reasonLower, 'leaked')) {
                    return 'تم حظر هذا المفتاح من جوجل لأنه ظهر مكشوفاً علناً. أنشئ مفتاحاً جديداً تماماً من aistudio.google.com/app/apikey';
                }
                if (str_contains($reasonLower, 'api key not valid') || str_contains($reasonLower, 'api_key_invalid')) {
                    return 'مفتاح الذكاء الاصطناعي (API Key) غير صحيح. تحقق من GEMINI_API_KEY في ملف .env';
                }
                if (str_contains($reasonLower, 'resource_exhausted') || str_contains($reasonLower, 'quota') || str_contains($reasonLower, 'rate limit')) {
                    return 'تم تجاوز الحد المجاني المسموح من الطلبات (يحدث أحياناً حتى مع مفتاح جديد). انتظر دقيقة وحاول مجدداً.';
                }
                if (str_contains($reasonLower, 'permission_denied')) {
                    return 'هذا المفتاح لا يملك صلاحية الوصول لـ Gemini API. تأكد أنه مفتاح Gemini وليس مفتاح خدمة جوجل أخرى.';
                }
                if (str_contains($reasonLower, 'invalid_json_response')) {
                    return $reason ? str_replace('invalid_json_response: ', '', $reason) : 'تعذّر تحويل رد الذكاء الاصطناعي إلى قائمة مهام صالحة. جرّب صياغة وصف المشروع بشكل أوضح، ثم أعد المحاولة.';
                }
                if (str_contains($reasonLower, 'blocked_by_safety_filter')) {
                    return str_replace('blocked_by_safety_filter: ', '', $reason);
                }
                if (str_contains($reasonLower, 'response_truncated')) {
                    return str_replace('response_truncated: ', '', $reason);
                }
                if (str_contains($reasonLower, 'empty_response')) {
                    return str_replace('empty_response: ', '', $reason);
                }
                if (str_contains($reasonLower, 'access_token_type_unsupported') || str_contains($reasonLower, 'unauthenticated') || str_contains($reasonLower, 'invalid authentication')) {
                    return 'مفتاح Gemini غير مقبول بهذا الشكل. أنشئ مفتاحاً جديداً من aistudio.google.com/app/apikey وتأكد من نسخه كاملاً بدون مسافات، ثم أعد المحاولة.';
                }
                if (str_contains($reasonLower, 'connection_failed')) {
                    return 'تعذّر الاتصال بخادم Gemini. تحقق من اتصال الإنترنت على السيرفر، أو أن جدار الحماية لا يحجب الاتصالات الخارجية (HTTPS) إلى generativelanguage.googleapis.com.';
                }
                return 'خطأ من Gemini: ' . $reason;
            }
        }

        return 'حدث خطأ غير متوقع أثناء الاتصال بمساعد الذكاء الاصطناعي. حاول مجدداً.';
    }
}
