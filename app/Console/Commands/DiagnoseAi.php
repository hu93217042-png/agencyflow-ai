<?php
namespace App\Console\Commands;

use App\Models\Agency;
use App\Services\AiService;
use Illuminate\Console\Command;

class DiagnoseAi extends Command
{
    protected $signature = 'ai:diagnose';
    protected $description = 'Check Gemini AI configuration and send a real test message to confirm it works';

    public function handle(AiService $ai): int
    {
        $this->info('فحص إعدادات مساعد الذكاء الاصطناعي (Gemini)...');
        $this->newLine();

        $key = env('GEMINI_API_KEY', config('services.gemini.api_key', ''));
        $model = env('GEMINI_MODEL', config('services.gemini.model', 'gemini-2.5-flash'));

        $this->line('الموديل المستخدم: <comment>' . $model . '</comment>');

        if (empty($key)) {
            $this->error('لا يوجد مفتاح GEMINI_API_KEY في ملف .env.');
            $this->line('أضف السطر التالي في .env ثم شغّل php artisan config:clear:');
            $this->line('GEMINI_API_KEY=AIza-ضع-مفتاحك-هنا');
            $this->line('يمكنك الحصول على مفتاح مجاني من: https://aistudio.google.com/app/apikey');
            return self::FAILURE;
        }

        $this->info('✅ تم العثور على مفتاح Gemini (' . strlen($key) . ' حرف).');

        $agency = Agency::first();
        if (!$agency) {
            $this->error('لا توجد أي وكالة (agency) في قاعدة البيانات بعد. شغّل php artisan db:seed أولاً.');
            return self::FAILURE;
        }

        $this->newLine();
        $this->info('إرسال رسالة اختبار فعلية إلى Gemini...');

        try {
            $result = $ai->chat($agency, 'أنت مساعد اختبار.', 'رد فقط بكلمة: تم', ['feature' => 'diagnose']);
            $this->info('✅ نجح الاتصال بمساعد الذكاء الاصطناعي!');
            $this->line('الرد: ' . trim($result['content']));
            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('❌ فشل الاتصال: ' . $e->getMessage());
            $this->line('راجع جدول "مشاكل شائعة" في INSTALL.md لمعرفة الحل المناسب.');
            return self::FAILURE;
        }
    }
}
