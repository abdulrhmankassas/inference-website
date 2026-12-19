<?php
// ملف: includes/header.php — الجزء العلوي المشترك بين كل الصفحات (العامة والإدارية)

require_once __DIR__ . '/functions.php'; // الإعدادات الأمنية والدوال لكل الصفحات (مرة واحدة فقط)

$base = $base ?? '';              // بادئة المسار: '' للصفحات العامة، و '../' لصفحات مجلد admin
$adminPage = $adminPage ?? false; // هل هذه صفحة إدارية؟ (تضعها الصفحة قبل تضمين الملف)

if ($adminPage && is_logged_in()) {
    // روابط المدير بعد تسجيل الدخول
    $links = [
        'dashboard.php' => 'لوحة التحكم',
        'articles.php'  => 'المقالات',
        'messages.php'  => 'الرسائل',
        '../index.php'  => 'عرض الموقع',
    ];
} elseif ($adminPage) {
    $links = ['../index.php' => 'عرض الموقع']; // صفحة الدخول: رابط واحد فقط
} else {
    // روابط الزائر: المفتاح اسم الملف، والقيمة النص الظاهر
    $links = [
        'index.php'        => 'الرئيسية',
        'about.php'        => 'ما هو Inference',
        'how.php'          => 'كيف يعمل',
        'compare.php'      => 'التدريب والاستدلال',
        'examples.php'     => 'أمثلة',
        'applications.php' => 'التطبيقات',
        'articles.php'     => 'المقالات',
        'quiz.php'         => 'اختبر نفسك',
        'contact.php'      => 'تواصل معنا',
    ];
}

// الصفحة المميزة في القائمة: اسم الملف الحالي، أو القيمة $activePage إن وضعتها الصفحة
$currentPage = $activePage ?? basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl"> <!-- اللغة العربية واتجاه من اليمين إلى اليسار -->
<head>
    <meta charset="UTF-8"> <!-- ترميز يدعم الحروف العربية -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- ملاءمة شاشة الهاتف -->
    <?php if ($adminPage): ?>
        <meta name="robots" content="noindex"> <!-- نطلب من محركات البحث ألا تفهرس صفحات الإدارة -->
    <?php endif; ?>
    <!-- htmlspecialchars تمنع تنفيذ أي كود داخل العنوان (حماية من XSS) -->
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | Inference</title>
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css"> <!-- ملف التنسيق -->
</head>
<body>

<header>
    <a class="logo" href="<?= $base ?>index.php">Inference</a> <!-- اسم الموقع -->
    <!-- زر القائمة: يظهر في الهاتف فقط. type="button" حتى لا يرسل أي نموذج -->
    <button type="button" id="menuButton">&#9776; القائمة</button>
    <!-- زر تبديل المظهر (فاتح/داكن): يعمل بـ assets/js/script.js -->
    <button type="button" id="themeButton" title="تبديل المظهر">&#9680; المظهر</button>
    <nav id="menu">
        <?php foreach ($links as $file => $text): // نكرر لكل رابط في المصفوفة ?>
            <!-- الصفحة الحالية تأخذ الصنف active لتمييزها -->
            <a href="<?= $file ?>" class="<?= $file === $currentPage ? 'active' : '' ?>"><?= $text ?></a>
        <?php endforeach; // نهاية التكرار ?>

        <?php if ($adminPage && is_logged_in()): ?>
            <!-- الخروج بطلب POST مع توكن CSRF، حتى لا يستطيع موقع آخر إخراجك برابط -->
            <form method="post" action="logout.php">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <button type="submit" class="link-button">تسجيل الخروج</button>
            </form>
        <?php endif; ?>
    </nav>
</header>

<main> <!-- بداية محتوى الصفحة، يُغلق في footer.php -->
