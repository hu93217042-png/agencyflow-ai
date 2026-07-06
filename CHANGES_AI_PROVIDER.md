# سجل التعديلات - النسخة النهائية (Google Gemini)

## القرار النهائي: Google Gemini

جُرّب DeepSeek أولاً، لكن تبيّن أن حسابه يحتاج شحن رصيد حتى لو بسيط (لا توجد باقة
مجانية دائمة). بما أن المطلوب حل **مجاني بالكامل**، تم التحويل النهائي إلى
**Google Gemini**، الذي يملك باقة مجانية حقيقية بدون بطاقة ائتمان (نموذج
`gemini-2.5-flash`).

الكود مبني بحيث تبديل المزود مستقبلاً (لو رغبت) بسيط جداً — كل منطق الاتصال
معزول بالكامل داخل `app/Services/AiService.php` في دالتين فقط.

### الملفات المرتبطة بالذكاء الاصطناعي:

- `app/Services/AiService.php` — يتصل حصرياً بـ Gemini عبر
  `generativelanguage.googleapis.com`.
- `config/services.php` — يحتوي فقط على مفتاح `gemini`.
- `app/Http/Controllers/Agency/AiController.php` — رسائل الأخطاء (`friendlyError`)
  مخصصة لأخطاء Gemini الشائعة (مفتاح مكشوف، تجاوز الحصة المجانية، صلاحيات).
- `app/Console/Commands/DiagnoseAi.php` — `php artisan ai:diagnose` يفحص مفتاح
  Gemini ويرسل رسالة اختبار فعلية.
- `.env.example`, `INSTALL.md`, `README.md` — كلها محدّثة لتوثيق Gemini فقط.
- الواجهة (`Welcome.vue`, `AI/Index.vue`) تعرض "Google Gemini" بدل أي مزود آخر.

### كيفية التفعيل:

```env
GEMINI_API_KEY=AIza-ضع-مفتاحك-هنا
GEMINI_MODEL=gemini-2.5-flash
```

المفتاح مجاني بالكامل من: https://aistudio.google.com/app/apikey
(سجّل دخول بحساب جوجل → Create API Key — بدون بطاقة ائتمان)

ثم:
```bash
php artisan config:clear
php artisan ai:diagnose
```

---

## مشكلة SSL التي واجهناها أثناء الاختبار (ويندوز / XAMPP)

أثناء التشخيص الفعلي على جهاز ويندوز، ظهر الخطأ التالي:
```
cURL error 60: SSL certificate ... unable to get local issuer certificate
```

هذا خطأ بيئي شائع جداً على ويندوز (خصوصاً مع XAMPP)، وليس خطأ في الكود — يعني
أن PHP لا يملك ملف شهادات SSL جذرية (root CA) ليتحقق منه عند الاتصال بأي خدمة
HTTPS خارجية. تم توثيق الحل بالتفصيل داخل `INSTALL.md` (جدول "مشاكل شائعة")،
وملخصه:

1. تحميل `https://curl.se/ca/cacert.pem`
2. وضعه بجانب `php.ini`
3. إضافة `curl.cainfo` و `openssl.cafile` بملف `php.ini` مع الإشارة **لملف
   cacert.pem نفسه** (وليس لملف php.ini بالخطأ — هذا خطأ شائع جداً عند أول
   محاولة).
4. إعادة تشغيل الترمينال بالكامل بعد التعديل.

هذا الحل **بيئي عام** وينطبق على أي اتصال HTTPS خارجي من PHP على هذا الجهاز
(ليس خاصاً بـ Gemini تحديداً)، لذا من المفيد معرفته لأي مكتبة أو API خارجي آخر
تستخدمه المنصة مستقبلاً (Stripe، Zoom، إلخ).
