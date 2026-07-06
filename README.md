# AgencyFlow AI - منصة إدارة الوكالات بالذكاء الاصطناعي

## نظرة عامة
AgencyFlow AI هي منصة SaaS متكاملة تمكّن وكالات التسويق والتصميم والبرمجة من إدارة أعمالها بكفاءة عالية، مدعومة بالذكاء الاصطناعي عبر Google Gemini.

## المميزات الرئيسية

### 🏢 إدارة العملاء (CRM)
- إدارة مراحل المبيعات (Pipeline)
- سجل نشاطات العميل
- بوابة عملاء مستقلة
- إدارة جهات الاتصال المتعددة

### 📋 إدارة المشاريع
- لوحة Kanban متقدمة
- تتبع التقدم والمراحل
- إدارة المعالم (Milestones)
- تعاون الفريق

### ✅ إدارة المهام
- أولويات متعددة المستويات
- قوائم المراجعة (Checklists)
- تعليقات ومرفقات
- تتبع الوقت لكل مهمة

### 💰 الفواتير والمدفوعات
- فواتير PDF احترافية
- تتبع الدفعات
- تقارير إيرادات شهرية
- تنبيهات الاستحقاق

### 🤖 ذكاء اصطناعي Google Gemini
- توليد مهام تلقائياً
- كتابة عروض الأسعار
- تلخيص الاجتماعات
- كتابة العقود والبريد
- محادثة ذكية

### ⏱ تتبع الوقت
- مؤقت مدمج
- إدخال يدوي
- تقارير مفصلة

### 📊 التقارير والإحصائيات
- رسوم بيانية للإيرادات
- أداء الفريق
- أفضل العملاء
- مؤشرات الأداء الرئيسية

### 💬 المحادثات الداخلية
- محادثة فردية وجماعية
- إرسال ملفات
- تحديثات فورية

### 🎫 الدعم الفني
- نظام تذاكر متكامل
- تتبع حالة التذاكر
- ردود ومتابعة

### 🔍 سجل العمليات
- تتبع كل العمليات
- من أنشأ وعدل وحذف
- تصدير السجلات

## التقنيات المستخدمة
- **Backend**: Laravel 11, PHP 8.2
- **Frontend**: Vue.js 3, Inertia.js, Tailwind CSS
- **قاعدة البيانات**: MySQL 8
- **AI**: Google Gemini (gemini-2.5-flash)
- **المصادقة**: Spatie Laravel Permission
- **الملفات**: Laravel Media Library

## هيكل المجلدات
```
agencyflow/
├── app/
│   ├── Http/Controllers/    # Controllers
│   ├── Models/              # Eloquent Models
│   ├── Services/            # Business Logic
│   └── Notifications/       # Notifications
├── database/
│   ├── migrations/          # Database Migrations
│   └── seeders/             # Demo Data
├── resources/
│   ├── js/
│   │   ├── Pages/           # Vue Pages
│   │   ├── Layouts/         # Layouts
│   │   └── Components/      # Shared Components
│   └── css/                 # Styles
└── routes/
    ├── web.php              # Web Routes
    └── api.php              # API Routes
```

## للدعم والمساعدة
- 📧 support@agencyflow.ai
- 📖 راجع ملف INSTALL.md للتثبيت
