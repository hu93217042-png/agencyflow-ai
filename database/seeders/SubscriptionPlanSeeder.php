<?php
namespace Database\Seeders;
use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;
class SubscriptionPlanSeeder extends Seeder {
    public function run(): void {
        $plans = [
            ['name'=>'Basic','slug'=>'basic','description'=>'مثالي للفرق الصغيرة','price_monthly'=>29,'price_yearly'=>290,'max_users'=>5,'max_projects'=>20,'max_clients'=>50,'storage_limit_gb'=>5,'ai_level'=>'limited','ai_monthly_credits'=>100,'priority_support'=>false,'sort_order'=>1,'features'=>['CRM أساسي','إدارة المشاريع','إدارة المهام','الفواتير','بوابة العملاء']],
            ['name'=>'Professional','slug'=>'professional','description'=>'للوكالات المتنامية','price_monthly'=>79,'price_yearly'=>790,'max_users'=>50,'max_projects'=>null,'max_clients'=>null,'storage_limit_gb'=>50,'ai_level'=>'limited','ai_monthly_credits'=>500,'priority_support'=>false,'sort_order'=>2,'features'=>['كل مميزات Basic','مشاريع غير محدودة','تتبع الوقت','تقارير متقدمة','API كامل','AI محدود']],
            ['name'=>'Enterprise','slug'=>'enterprise','description'=>'للمؤسسات الكبيرة','price_monthly'=>199,'price_yearly'=>1990,'max_users'=>null,'max_projects'=>null,'max_clients'=>null,'storage_limit_gb'=>500,'ai_level'=>'full','ai_monthly_credits'=>9999,'priority_support'=>true,'sort_order'=>3,'features'=>['كل مميزات Professional','مستخدمون غير محدودون','AI كامل','دعم مخصص','تكامل متقدم','تقارير مخصصة']],
        ];
        foreach ($plans as $plan) {
            SubscriptionPlan::updateOrCreate(['slug'=>$plan['slug']],$plan);
        }
    }
}
