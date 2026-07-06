<?php
namespace Database\Seeders;

use App\Models\{Agency,Client,ClientCategory,Invoice,InvoiceItem,Meeting,MeetingAttendee,Payment,Project,ProjectMilestone,Subscription,SubscriptionPlan,Task,TaskBoard,TaskColumn,TimeEntry,User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoAgencySeeder extends Seeder
{
    public function run(): void
    {
        // Owner
        $owner = User::updateOrCreate(['email'=>'owner@demo.com'],[
            'name'=>'أحمد الرشيدي','email'=>'owner@demo.com',
            'password'=>Hash::make('Demo@123456'),'status'=>'active',
            'email_verified_at'=>now(),'job_title'=>'مدير الوكالة','hourly_rate'=>100,
        ]);

        $agency = Agency::firstOrCreate(['slug'=>'demo-agency'],[
            'name'=>'وكالة إبداع للتسويق الرقمي','slug'=>'demo-agency',
            'email'=>'info@ibda3.com','phone'=>'+966501234567',
            'status'=>'active','owner_id'=>$owner->id,'currency'=>'SAR','timezone'=>'Asia/Riyadh',
        ]);
        if (!$owner->agency_id) $owner->update(['agency_id'=>$agency->id]);

        if (!$owner->hasRole('agency-owner')) $owner->assignRole('agency-owner');

        // Subscription
        $plan = SubscriptionPlan::where('slug','professional')->orWhere('slug','pro')->first()
            ?? SubscriptionPlan::first();
        if ($plan) {
            Subscription::firstOrCreate(['agency_id'=>$agency->id],[
                'subscription_plan_id'=>$plan->id,'billing_cycle'=>'monthly','status'=>'active',
                'amount'=>$plan->price_monthly,'starts_at'=>now(),'ends_at'=>now()->addMonths(3),
            ]);
        }

        // Team members
        $employees = [];
        $employeeData = [
            ['name'=>'سارة الزهراني','email'=>'sara@demo.com','job_title'=>'مديرة المشاريع','hourly_rate'=>75],
            ['name'=>'محمد التميمي','email'=>'mohamed@demo.com','job_title'=>'مطور واجهة أمامية','hourly_rate'=>80],
            ['name'=>'نورة العتيبي','email'=>'noura@demo.com','job_title'=>'مصممة جرافيك','hourly_rate'=>65],
        ];
        foreach ($employeeData as $ed) {
            $emp = User::updateOrCreate(['email'=>$ed['email']],array_merge($ed,[
                'password'=>Hash::make('Demo@123456'),'agency_id'=>$agency->id,
                'status'=>'active','email_verified_at'=>now(),
            ]));
            try { if (!$emp->hasRole('employee')) $emp->assignRole('employee'); } catch(\Exception $e) {}
            $employees[] = $emp;
        }

        // Client Categories
        $cats = [];
        foreach ([
            ['شركات تقنية','#6366f1'],['تجارة إلكترونية','#22c55e'],
            ['مطاعم وضيافة','#f59e0b'],['عقارات','#3b82f6'],
        ] as $c) {
            $cats[] = ClientCategory::firstOrCreate(['agency_id'=>$agency->id,'name'=>$c[0]],['color'=>$c[1]]);
        }

        // Clients
        $clientsData = [
            ['TechVision Arabia','tech@techvision.sa','+966551111111','active',$cats[0]->id,35000],
            ['مول الرياض الإلكتروني','info@riyadhmall.com','+966552222222','active',$cats[1]->id,22000],
            ['مطاعم الدوار','contact@aldawar.com','+966553333333','prospect',$cats[2]->id,8000],
            ['شركة البيان العقارية','sales@albayan.sa','+966554444444','active',$cats[3]->id,45000],
            ['متجر المستقبل','hello@future.store','+966555555555','prospect',$cats[1]->id,0],
        ];
        $clients = [];
        foreach ($clientsData as $i => $cd) {
            $clients[] = Client::firstOrCreate(['agency_id'=>$agency->id,'email'=>$cd[1]],[
                'company_name'=>$cd[0],'phone'=>$cd[2],'stage'=>$cd[3],
                'agency_id'=>$agency->id,'client_category_id'=>$cd[4],
                'assigned_to'=>$owner->id,'country'=>'السعودية','city'=>'الرياض',
                'website'=>'https://example'.$i.'.com',
            ]);
        }

        // Projects
        $projectsData = [
            ['إعادة تصميم الموقع الرسمي',$clients[0],'active','high',35000,65,now()->subDays(45),now()->addDays(45)],
            ['متجر إلكتروني متكامل',$clients[1],'active','critical',22000,40,now()->subDays(20),now()->addDays(70)],
            ['هوية بصرية جديدة',$clients[2],'review','medium',8000,90,now()->subDays(60),now()->addDays(5)],
            ['منصة إدارة عقارات',$clients[3],'active','high',45000,25,now()->subDays(10),now()->addDays(80)],
            ['تطبيق جوال',$clients[3],'planning','medium',18000,5,now()->addDays(5),now()->addMonths(4)],
            ['حملة تسويقية شاملة',$clients[1],'completed','low',12000,100,now()->subDays(90),now()->subDays(10)],
        ];

        $projects = [];
        foreach ($projectsData as $i => $pd) {
            $proj = Project::firstOrCreate(['agency_id'=>$agency->id,'name'=>$pd[0]],[
                'slug'=>Str::slug($pd[0].'-'.$i),'agency_id'=>$agency->id,
                'client_id'=>$pd[1]->id,'status'=>$pd[2],'priority'=>$pd[3],
                'budget'=>$pd[4],'currency'=>'SAR','progress'=>$pd[5],
                'start_date'=>$pd[6],'end_date'=>$pd[7],'created_by'=>$owner->id,
                'description'=>'مشروع احترافي لتطوير أعمال العميل وتعزيز حضوره الرقمي',
            ]);
            $proj->members()->syncWithoutDetaching([$owner->id=>['role'=>'manager']]);
            foreach ($employees as $emp) {
                $proj->members()->syncWithoutDetaching([$emp->id=>['role'=>'member']]);
            }

            // Board & Columns
            $board = TaskBoard::firstOrCreate(['project_id'=>$proj->id],['name'=>'لوحة العمل الرئيسية']);
            $colDefs = [['للتنفيذ','#94a3b8',1,false],['قيد العمل','#3b82f6',2,false],['مراجعة','#f59e0b',3,false],['مكتمل','#22c55e',4,true]];
            $cols = [];
            foreach ($colDefs as $c) {
                $cols[$c[0]] = TaskColumn::firstOrCreate(['task_board_id'=>$board->id,'name'=>$c[0]],['color'=>$c[1],'sort_order'=>$c[2],'is_done_column'=>$c[3]]);
            }

            // Tasks per project
            $taskSets = [
                [['تحليل المتطلبات','critical','done','مكتمل'],['تصميم الواجهات','high','done','مكتمل'],['برمجة الصفحة الرئيسية','high','in_progress','قيد العمل'],['اختبار الأداء','medium','todo','للتنفيذ'],['رفع على السيرفر','medium','todo','للتنفيذ']],
                [['تصميم قاعدة البيانات','critical','in_progress','قيد العمل'],['واجهة التسوق','high','in_progress','قيد العمل'],['بوابة الدفع','critical','todo','للتنفيذ'],['نظام المخزون','high','todo','للتنفيذ'],['اختبار الدفع','medium','todo','للتنفيذ']],
                [['تصميم الشعار','high','done','مكتمل'],['دليل الهوية البصرية','medium','done','مكتمل'],['مراجعة التصميم','medium','review','مراجعة']],
                [['تحليل السوق العقاري','high','done','مكتمل'],['تصميم لوحة التحكم','high','in_progress','قيد العمل'],['نظام البحث والفلترة','medium','todo','للتنفيذ']],
                [['كتابة مستند المتطلبات','medium','todo','للتنفيذ'],['تصميم UI التطبيق','high','todo','للتنفيذ']],
                [['إعداد الحملة','medium','done','مكتمل'],['نشر المحتوى','medium','done','مكتمل'],['تقرير النتائج','low','done','مكتمل']],
            ];

            if (isset($taskSets[$i])) {
                foreach ($taskSets[$i] as $j => $t) {
                    $col = $cols[$t[3]] ?? $cols['للتنفيذ'];
                    Task::firstOrCreate(['project_id'=>$proj->id,'title'=>$t[0]],[
                        'agency_id'=>$agency->id,'project_id'=>$proj->id,'task_column_id'=>$col->id,
                        'priority'=>$t[1],'status'=>$t[2],'assigned_to'=>$employees[$j % count($employees)]->id,
                        'created_by'=>$owner->id,'due_date'=>now()->addDays(rand(3,30)),
                        'sort_order'=>$j+1,'estimated_hours'=>rand(4,20),
                        'description'=>'مهمة مهمة ضمن المشروع تستلزم تنفيذاً دقيقاً وفق المعايير المحددة',
                    ]);
                }
            }

            // Milestones
            $milestones = [
                ['اكتمال التصميم', now()->addDays(20)],
                ['نهاية التطوير', now()->addDays(50)],
                ['الإطلاق الرسمي', now()->addDays(70)],
            ];
            foreach ($milestones as $m) {
                ProjectMilestone::firstOrCreate(['project_id'=>$proj->id,'title'=>$m[0]],[
                    'title'=>$m[0],'due_date'=>$m[1],'completed_at'=>$proj->progress>=100?now():null,
                ]);
            }

            $projects[] = $proj;
        }

        // Invoices
        $invoicesData = [
            [$clients[0],$projects[0],'paid',35000,now()->subDays(30)],
            [$clients[1],$projects[1],'paid',11000,now()->subDays(20)],
            [$clients[1],$projects[1],'sent',11000,now()->subDays(5)],
            [$clients[3],$projects[3],'paid',22500,now()->subDays(10)],
            [$clients[2],$projects[2],'overdue',8000,now()->subDays(40)],
            [$clients[3],$projects[3],'sent',22500,now()],
        ];

        foreach ($invoicesData as $i => $id) {
            $num = 'INV-' . date('Y') . '-' . str_pad($i+1, 4, '0', STR_PAD_LEFT);
            $inv = Invoice::firstOrCreate(['agency_id'=>$agency->id,'invoice_number'=>$num],[
                'agency_id'=>$agency->id,'client_id'=>$id[0]->id,'project_id'=>$id[1]->id,
                'invoice_number'=>$num,'issue_date'=>$id[4]->toDateString(),
                'due_date'=>(clone $id[4])->addDays(30)->toDateString(),
                'status'=>$id[2],'currency'=>'SAR','subtotal'=>$id[3],
                'tax_percent'=>15,'tax_amount'=>$id[3]*0.15,'total'=>$id[3]*1.15,
                'amount_paid'=>in_array($id[2],['paid'])?$id[3]*1.15:0,
                'amount_due'=>in_array($id[2],['paid'])?0:$id[3]*1.15,
                'paid_at'=>$id[2]==='paid'?(clone $id[4])->addDays(25):null,
                'notes'=>'شكراً لتعاملكم معنا',
            ]);
            InvoiceItem::firstOrCreate(['invoice_id'=>$inv->id,'title'=>'خدمات تصميم وتطوير'],[
                'invoice_id'=>$inv->id,'title'=>'خدمات تصميم وتطوير','quantity'=>1,
                'unit_price'=>$id[3],'total'=>$id[3],
            ]);
        }

        // Meetings
        $meetingsData = [
            ['اجتماع كيك أوف - TechVision',$clients[0],$projects[0],'completed',now()->subDays(44)],
            ['مراجعة تصاميم متجر الرياض',$clients[1],$projects[1],'completed',now()->subDays(15)],
            ['متابعة مشروع الهوية البصرية',$clients[2],$projects[2],'completed',now()->subDays(7)],
            ['اجتماع أسبوعي للفريق',null,null,'scheduled',now()->addDays(2)],
            ['عرض نتائج المشروع - البيان',$clients[3],$projects[3],'scheduled',now()->addDays(7)],
        ];

        foreach ($meetingsData as $md) {
            $meeting = Meeting::firstOrCreate(['agency_id'=>$agency->id,'title'=>$md[0]],[
                'agency_id'=>$agency->id,'title'=>$md[0],
                'client_id'=>$md[1]?->id,'project_id'=>$md[2]?->id,
                'status'=>$md[3],'provider'=>'google_meet',
                'meeting_url'=>'https://meet.google.com/demo-'.Str::random(6),
                'starts_at'=>$md[4],'ends_at'=>(clone $md[4])->addHour(),
                'notes'=>$md[3]==='completed'?'تم مناقشة جميع النقاط وتحديد الخطوات القادمة':null,
            ]);
            MeetingAttendee::firstOrCreate(['meeting_id'=>$meeting->id,'user_id'=>$owner->id],['response_status'=>'accepted']);
            if (!empty($employees)) {
                MeetingAttendee::firstOrCreate(['meeting_id'=>$meeting->id,'user_id'=>$employees[0]->id],['response_status'=>'accepted']);
            }
        }

        // Time Entries
        foreach ($employees as $emp) {
            for ($d = 0; $d < 20; $d++) {
                $mins = rand(90, 480);
                TimeEntry::firstOrCreate(['user_id'=>$emp->id,'started_at'=>now()->subDays($d)->setHour(9)],[
                    'agency_id'=>$agency->id,'user_id'=>$emp->id,
                    'project_id'=>$projects[array_rand($projects)]->id,
                    'started_at'=>now()->subDays($d)->setHour(9),
                    'ended_at'=>now()->subDays($d)->setHour(9)->addMinutes($mins),
                    'duration_seconds'=>$mins*60,'hourly_rate'=>$emp->hourly_rate??50,
                    'cost'=>($mins/60)*($emp->hourly_rate??50),
                    'description'=>'عمل على تطوير المشروع',
                ]);
            }
        }

        $this->command->info('✅ Demo seeded successfully!');
        $this->command->info('   Owner: owner@demo.com / Demo@123456');
        $this->command->info('   Employee: sara@demo.com / Demo@123456');
        $this->command->info('   Employee: mohamed@demo.com / Demo@123456');
    }
}
