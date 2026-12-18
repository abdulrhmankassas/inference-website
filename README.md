# موقع تعليمي عن مصطلح Inference (الاستدلال في الذكاء الاصطناعي)

مشروع جامعي بسيط: موقع تعريفي بسبع صفحات مع قسم مقالات ولوحة تحكم للمدير.
التقنيات: HTML + CSS + JavaScript بسيط + PHP إجرائي (بدون كلاسات أو مكتبات) + MySQL.

## المحتويات
- الصفحات العامة: الرئيسية، ما هو Inference، كيف يعمل، التدريب مقابل الاستدلال، أمثلة، تطبيقات، المقالات، اتصل بنا.
- لوحة التحكم (`/admin`): تسجيل الدخول، إحصائيات، إضافة/تعديل/حذف المقالات، عرض رسائل الزوار، تسجيل الخروج.

## بنية المشروع
```
index.php about.php how.php compare.php examples.php
applications.php articles.php contact.php   الصفحات العامة
style.css  script.js                        التنسيق والجافاسكربت
database.sql                                إنشاء قاعدة البيانات والجداول
setup_admin.php                             إنشاء حساب المدير (من سطر الأوامر فقط)
.htaccess                                   حماية الملفات الحساسة (Apache)
includes/   header.php footer.php functions.php config.example.php
admin/      login.php logout.php dashboard.php articles.php article_form.php messages.php
```

## طريقة التشغيل على XAMPP
1. ضع مجلد المشروع داخل `C:\xampp\htdocs\` ليصبح `C:\xampp\htdocs\inference-website`.
2. شغّل **Apache** و**MySQL** من لوحة XAMPP.
3. افتح `http://localhost/phpmyadmin` ثم تبويب **استيراد (Import)** واختر الملف `database.sql` ونفّذ.
4. انسخ `includes/config.example.php` باسم `includes/config.php`، وعدّل البيانات إن لزم
   (الافتراضي في XAMPP: المستخدم `root` وبلا كلمة مرور).
5. أنشئ حساب المدير من سطر الأوامر (من داخل مجلد المشروع):
   ```
   C:\xampp\php\php.exe setup_admin.php admin كلمة_مرور_قوية_8_أحرف_أو_أكثر
   ```
6. افتح `http://localhost/inference-website/` للموقع، و`http://localhost/inference-website/admin/login.php` للوحة التحكم.

## الحماية المطبقة
| الحماية | الثغرة التي تمنعها | أين |
|---|---|---|
| Prepared Statements (PDO) | SQL Injection | كل استعلام فيه مدخلات |
| `htmlspecialchars` عبر الدالة `e()` | XSS | كل عرض لنص من المستخدم |
| توكن CSRF + `hash_equals` | CSRF | كل نموذج POST |
| الحذف وتسجيل الخروج بـ POST فقط | تنفيذ عمليات بمجرد زيارة رابط | `admin/` |
| `require_login()` | دخول لوحة التحكم بلا حساب | كل صفحات `admin/` |
| `password_hash` / `password_verify` | كشف كلمات المرور | `setup_admin.php`، `login.php` |
| رسالة دخول موحدة + قفل بعد 5 محاولات | تخمين كلمات المرور | `login.php` |
| `session_regenerate_id` + `use_strict_mode` | Session Fixation | `login.php`، `functions.php` |
| كوكي HttpOnly + SameSite، ومهلة خمول 30 دقيقة | سرقة الجلسة / CSRF | `functions.php` |
| التحقق من المدخلات (فراغ، طول، بريد، رقم) | بيانات خاطئة أو ضخمة | `contact.php`، `admin/` |
| `display_errors=0` ورسالة عامة عند فشل القاعدة | كشف معلومات داخلية | `functions.php` |
| رؤوس أمان (CSP, X-Frame-Options, nosniff...) | Clickjacking وحقن السكربتات | `functions.php` |
| `.htaccess` | تحميل ملفات حساسة وعرض المجلدات | جذر المشروع |

لا يوجد رفع ملفات في المشروع، فلا مخاطر رفع ملفات خبيثة.

## ملاحظات أمنية
- لا ترفع `includes/config.php` إلى GitHub (مستثنى في `.gitignore`).
- لا توجد كلمات مرور في الشيفرة؛ حساب المدير يُنشأ محلياً عند كل تثبيت.
- عند نشر الموقع فعلياً: استعمل HTTPS، وأنشئ مستخدم MySQL بصلاحيات محدودة على قاعدة `inference_db` بدل `root`.
