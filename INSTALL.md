# دليل التشغيل الكامل من الصفر - AgencyFlow AI

## المتطلبات الأساسية

| الأداة | الإصدار |
|--------|---------|
| PHP | 8.2 أو أحدث (مُختبر على 8.5) |
| Composer | 2.x |
| Node.js | 18.x أو أحدث |
| npm | 9.x أو أحدث |
| MySQL | 8.0 أو MariaDB 10.6+ (يجب أن يكون مُشغَّلاً قبل البدء) |

---

## الخطوات بالترتيب

### 1) فك الضغط والدخول للمجلد

```bash
cd agencyflow-fixed
```

### 2) نسخ ملف الإعدادات

```bash
cp .env.example .env
```

### 3) تثبيت حزم PHP

```bash
composer install
```

### 4) تثبيت حزم Node.js

```bash
npm install
```

### 5) تشغيل خادم MySQL

تأكد أن MySQL يعمل فعلياً (من XAMPP / Laragon / WAMP) قبل المتابعة.

### 6) إنشاء قاعدة البيانات

```sql
CREATE DATABASE agencyflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 7) تعديل ملف .env

```env
DB_DATABASE=agencyflow
DB_USERNAME=root
DB_PASSWORD=
```

### 7.1) تفعيل مساعد الذكاء الاصطناعي (Google Gemini - مجاني)

المنصة تستخدم **Google Gemini فقط** كمزود ذكاء اصطناعي، وله باقة مجانية حقيقية
(بدون بطاقة ائتمان). لتفعيله:

```env
GEMINI_API_KEY=AIza-ضع-مفتاحك-هنا
GEMINI_MODEL=gemini-2.5-flash
```

احصل على المفتاح مجاناً من: https://aistudio.google.com/app/apikey
(سجّل دخول بحساب جوجل ثم اضغط Create API Key — المفتاح يبدأ دائماً بـ `AIza`)

> بعد وضع المفتاح، شغّل `php artisan config:clear` ثم تحقق من عمله عبر:
> `php artisan ai:diagnose`

### 8) توليد مفتاح التطبيق

```bash
php artisan key:generate
```

### 9) إنشاء الجداول

```bash
php artisan migrate:fresh
```

### 10) تعبئة البيانات الأساسية

```bash
php artisan db:seed
```

### 11) (اختياري) بيانات تجريبية

```bash
php artisan db:seed --class=DemoAgencySeeder
```

### 12) ربط مجلد التخزين

```bash
php artisan storage:link
```

### 13) بناء الواجهة الأمامية

```bash
npm run build
```

### 14) تشغيل الخادم

```bash
php artisan serve
```

افتح: http://127.0.0.1:8000

---

## بيانات الدخول الافتراضية

| الدور | البريد | كلمة المرور |
|-------|--------|-------------|
| Super Admin | admin@agencyflow.ai | Admin@123456 |
| Agency Owner | owner@demo.com | Demo@123456 |
| موظف | sara@demo.com | Demo@123456 |

---

## أوامر سريعة كاملة

```bash
cd agencyflow-fixed
cp .env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate:fresh
php artisan db:seed
php artisan db:seed --class=DemoAgencySeeder
php artisan storage:link
npm run build
php artisan serve
```

مهم: شغّل migrate:fresh ثم db:seed كأمرين منفصلين بهذا الترتيب.

---

## مشاكل شائعة

| الخطأ | السبب | الحل |
|-------|-------|------|
| Connection refused 3306 | MySQL غير مُشغَّل | شغّل MySQL أولاً |
| Base table not found | db:seed قبل migrate | شغّل migrate:fresh ثم db:seed |
| Class Controller not found | نسخة قديمة | استخدم آخر zip |
| صفحة بيضاء بعد build | لم تُشغّل composer install | composer install قبل npm run build |
| كاش قديم | إعدادات مخبأة | php artisan optimize:clear |
| الذكاء الاصطناعي لا يعمل / "حدث خطأ غير متوقع" | GEMINI_API_KEY غير موجود أو خاطئ، أو لا يوجد اتصال إنترنت بالسيرفر | تأكد من وجود GEMINI_API_KEY صحيح في .env (راجع الخطوة 7.1)، ثم php artisan config:clear، وشغّل php artisan ai:diagnose للتشخيص، وتأكد أن السيرفر يستطيع الوصول لـ generativelanguage.googleapis.com |
| تغييرات .env لا تظهر | تم تشغيل config:cache قبل ضبط المفاتيح | شغّل php artisan config:clear بعد أي تعديل على .env أثناء التطوير المحلي |
| cURL error 60 / SSL certificate: unable to get local issuer certificate | ويندوز (خصوصاً XAMPP) غالباً ما يفتقد ملف شهادات SSL لـ PHP | 1) حمّل https://curl.se/ca/cacert.pem وحطه بجانب php.ini (مثلاً C:\xampp\php\cacert.pem)  2) بملف php.ini أضف `curl.cainfo = "C:\xampp\php\cacert.pem"` و `openssl.cafile = "C:\xampp\php\cacert.pem"` (المسار يجب أن يشاور على ملف cacert.pem نفسه وليس على php.ini)  3) أعد تشغيل الترمينال بالكامل ثم php artisan config:clear |

---

## أوامر صيانة

```bash
php artisan optimize:clear
php artisan migrate:fresh --seed
php artisan route:list
php artisan about
```

## فحص إعداد الذكاء الاصطناعي

أضفنا أمراً مخصصاً يفحص المفاتيح ويرسل رسالة اختبار حقيقية ويطبع لك بالضبط أين المشكلة:

```bash
php artisan ai:diagnose
```

شغّله بعد أي تعديل على مفاتيح AI في .env (ولا تنس php artisan config:clear قبله إذا كنت قد شغّلت config:cache سابقاً).
