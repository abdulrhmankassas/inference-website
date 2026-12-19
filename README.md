بسم الله الرحمن الرحيم
# موقع تعليمي عن مصطلح Inference (الاستدلال في الذكاء الاصطناعي)
ملاحظة هامة : تم التطوير بالاستعانة بالذكاء الاصطناعي

مشروع جامعي: موقع تعريفي بتسع صفحات (منها اختبار تفاعلي) ولوحة تحكم للمدير.
التقنيات: HTML + CSS + JavaScript بسيط + PHP إجرائي (بدون كلاسات أو مكتبات) + MySQL.

## بنية المشروع
```
inference-website/
├── index.php  about.php  how.php  compare.php     الصفحات العامة
│   examples.php  applications.php  articles.php
│   quiz.php  contact.php
├── admin/                  لوحة التحكم (كلها محمية بتسجيل الدخول عدا login.php)
│   ├── login.php  logout.php  dashboard.php
│   └── articles.php  article_form.php  messages.php
├── includes/               ملفات PHP المشتركة (تُضمَّن ولا تُفتح مباشرة)
│   ├── functions.php       الاتصال بالقاعدة + الحماية + الجلسات
│   ├── header.php  footer.php
│   └── config.example.php  نموذج الإعدادات (انسخه باسم config.php)
├── assets/
│   ├── css/style.css       التنسيق
│   └── js/script.js        التفاعلات البسيطة
├── database/database.sql   إنشاء القاعدة والجداول
├── scripts/setup_admin.php إنشاء حساب المدير (من سطر الأوامر فقط)
├── docs/security.md        شرح الثغرات والحمايات للمناقشة
├── .htaccess               حماية الملفات الحساسة (Apache)
├── .gitignore
└── README.md
```

## طريقة التشغيل على XAMPP
1. ضع مجلد المشروع داخل `C:\xampp\htdocs\` ليصبح `C:\xampp\htdocs\inference-website`.
2. شغّل **Apache** و**MySQL** من لوحة XAMPP.
3. افتح `http://localhost/phpmyadmin` ثم **Import** واختر `database/database.sql` ونفّذ.
4. انسخ `includes/config.example.php` باسم `includes/config.php`، وعدّل البيانات إن لزم
   (الافتراضي في XAMPP: المستخدم `root` وبلا كلمة مرور).
5. أنشئ حساب المدير من CMD (سطراً سطراً):
   ```
   cd C:\xampp\htdocs\inference-website
   C:\xampp\php\php.exe scripts\setup_admin.php admin كلمة_مرور_8_أحرف_أو_أكثر
   ```
6. افتح `http://localhost/inference-website/` للموقع، و`http://localhost/inference-website/admin/login.php` للوحة التحكم.

## الحماية المطبقة
الشرح الكامل لكل ثغرة وأين حماها الكود في [`docs/security.md`](docs/security.md). الملخص:

| الحماية | الثغرة التي تمنعها | أين |
|---|---|---|
| Prepared Statements (PDO) | SQL Injection | كل استعلام فيه مدخلات |
| `htmlspecialchars` عبر الدالة `e()` | XSS | كل عرض لنص من المستخدم |
| توكن CSRF + `hash_equals` | CSRF | كل نموذج POST |
| الحذف وتسجيل الخروج بـ POST فقط | تنفيذ عمليات بمجرد زيارة رابط | `admin/` |
| `require_login()` | دخول لوحة التحكم بلا حساب | كل صفحات `admin/` |
| `password_hash` / `password_verify` | كشف كلمات المرور | `scripts/setup_admin.php`، `admin/login.php` |
| رسالة دخول موحدة + قفل بعد 5 محاولات | تخمين كلمات المرور | `admin/login.php` |
| `session_regenerate_id` + `use_strict_mode` | Session Fixation | `admin/login.php`، `includes/functions.php` |
| كوكي HttpOnly + SameSite، ومهلة خمول 30 دقيقة | سرقة الجلسة / CSRF | `includes/functions.php` |
| التحقق من المدخلات (فراغ، طول، بريد، رقم) | بيانات خاطئة أو ضخمة | `contact.php`، `admin/` |
| `display_errors=0` ورسالة عامة عند فشل القاعدة | كشف معلومات داخلية | `includes/functions.php` |
| رؤوس أمان (CSP, X-Frame-Options, nosniff...) | Clickjacking وحقن السكربتات | `includes/functions.php` |
| `.htaccess` | تحميل ملفات حساسة وعرض المجلدات | جذر المشروع |

لا يوجد رفع ملفات في المشروع، فلا مخاطر رفع ملفات خبيثة.

## ملاحظات أمنية
- لا ترفع `includes/config.php` إلى GitHub (مستثنى في `.gitignore`).
- لا توجد كلمات مرور في الشيفرة؛ حساب المدير يُنشأ محلياً عند كل تثبيت.
- عند نشر الموقع فعلياً: استعمل HTTPS، وأنشئ مستخدم MySQL بصلاحيات محدودة على قاعدة `inference_db` بدل `root`.
