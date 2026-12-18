<?php
// ملف: includes/functions.php — الاتصال بقاعدة البيانات والدوال المشتركة والإعدادات الأمنية

// ===== إخفاء أخطاء PHP عن الزوار =====
ini_set('display_errors', '0'); // لا تُعرض الأخطاء في الصفحة (قد تكشف مسارات الملفات أو بيانات القاعدة)
ini_set('log_errors', '1');     // تُسجَّل في سجل الخادم ليراها المطوّر فقط
error_reporting(E_ALL);         // نلتقط كل الأخطاء لتسجيلها

// ===== رؤوس أمان يرسلها الخادم للمتصفح =====
header('X-Content-Type-Options: nosniff');   // المتصفح لا يخمّن نوع الملف، فلا يُنفَّذ ملف على أنه سكربت
header('X-Frame-Options: DENY');             // لا يسمح بعرض موقعنا داخل إطار في موقع آخر (Clickjacking)
header('Referrer-Policy: same-origin');      // لا نكشف روابط صفحاتنا للمواقع الأخرى
// السياسة: لا يُحمَّل شيء إلا من موقعنا نفسه، فيتعطل أي سكربت يحقنه مهاجم من مصدر آخر أو داخل الصفحة
header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'; form-action 'self'");

// ===== الجلسة =====
session_set_cookie_params([
    'lifetime' => 0,                       // تنتهي بإغلاق المتصفح
    'path'     => '/',
    'httponly' => true,                    // لا تستطيع JavaScript قراءة الكوكي (يصعّب سرقته بـ XSS)
    'samesite' => 'Lax',                   // لا يُرسل الكوكي مع طلبات POST القادمة من مواقع أخرى (يدعم حماية CSRF)
    'secure'   => !empty($_SERVER['HTTPS']), // عند استعمال HTTPS يُرسل الكوكي عبره فقط
]);
ini_set('session.use_strict_mode', '1');   // يرفض معرّف جلسة لم ينشئه الخادم (يمنع Session Fixation)
session_start(); // تشغيل الجلسة: نحتاجها لحفظ توكن CSRF ولتسجيل دخول المدير

// ===== الاتصال بقاعدة البيانات (PDO) =====
function db()
{
    static $pdo = null; // static: يبقى الاتصال محفوظاً، فلا نفتح اتصالاً جديداً في كل استدعاء

    if ($pdo === null) {
        $config = require __DIR__ . '/config.php'; // قراءة الإعدادات (المصفوفة التي يعيدها الملف)

        try {
            $pdo = new PDO(
                'mysql:host=' . $config['host'] . ';dbname=' . $config['name'] . ';charset=utf8mb4',
                $config['user'],
                $config['pass'],
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // الأخطاء تظهر كاستثناءات
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // النتائج مصفوفات بأسماء الأعمدة
                    PDO::ATTR_EMULATE_PREPARES   => false,                  // تهيئة حقيقية في MySQL (أمان أكثر)
                ]
            );
        } catch (PDOException $e) {
            error_log($e->getMessage());               // التفاصيل تُسجَّل في سجل الخادم فقط
            http_response_code(500);
            exit('تعذر الاتصال بقاعدة البيانات.');      // الزائر يرى رسالة عامة دون أي تفاصيل
        }
    }

    return $pdo;
}

// ===== حماية XSS: تحويل الرموز الخاصة إلى نص عادي عند العرض =====
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// ===== قراءة حقل نصي من نموذج POST بأمان =====
function post_text($key)
{
    // إذا لم يوجد الحقل، أو أُرسل كمصفوفة (حقل[]=)، نعيد نصاً فارغاً
    if (!isset($_POST[$key]) || !is_string($_POST[$key])) {
        return '';
    }
    return trim($_POST[$key]); // trim تحذف الفراغات من الطرفين
}

// ===== حماية CSRF: توكن عشوائي يُحفظ في الجلسة ويوضع في كل نموذج =====
function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32)); // 64 حرفاً عشوائياً يصعب تخمينها
    }
    return $_SESSION['csrf'];
}

// يتحقق أن التوكن المرسل في النموذج يطابق توكن الجلسة
function csrf_check()
{
    $saved = $_SESSION['csrf'] ?? ''; // التوكن المحفوظ في الجلسة (فارغ إن لم تكن للزائر جلسة)
    if ($saved === '') {
        return false; // بلا توكن محفوظ نرفض دائماً (وإلا يتساوى نصان فارغان فيمرّ الطلب المزوّر!)
    }
    // hash_equals مقارنة آمنة لا تكشف الفرق بين النصين من زمن التنفيذ
    return hash_equals($saved, post_text('csrf'));
}

// ===== دوال المدير =====

// هل سجّل المدير دخوله؟ (login.php يحفظ رقمه في الجلسة)
function is_logged_in()
{
    return !empty($_SESSION['admin_id']);
}

// ينهي الجلسة نهائياً (يُستعمل عند الخروج وعند انتهاء مدة الخمول)
function end_session()
{
    $_SESSION = [];                                      // مسح بيانات الجلسة
    setcookie(session_name(), '', time() - 3600, '/');   // حذف كوكي الجلسة من المتصفح
    session_destroy();                                   // إنهاء الجلسة في الخادم
}

// تُستدعى في أول كل صفحة إدارية: الزائر غير المسجّل يُعاد إلى صفحة الدخول
function require_login()
{
    header('Cache-Control: no-store'); // المتصفح لا يحتفظ بنسخة من الصفحة، فلا تظهر بزر «رجوع» بعد الخروج

    // خمول أكثر من 30 دقيقة (1800 ثانية): ننهي الجلسة
    if (is_logged_in() && time() - ($_SESSION['last_active'] ?? 0) > 1800) {
        end_session();
        header('Location: login.php?timeout=1');
        exit;
    }

    if (!is_logged_in()) {
        header('Location: login.php');
        exit; // مهم: يوقف تنفيذ الصفحة فلا يظهر أي محتوى
    }

    $_SESSION['last_active'] = time(); // كل نشاط يجدّد مهلة الخمول
}
