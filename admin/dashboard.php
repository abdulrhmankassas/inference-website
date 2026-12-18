<?php
// ملف: admin/dashboard.php — الصفحة الرئيسية للوحة التحكم: إحصائيات بسيطة
require_once __DIR__ . '/../includes/functions.php';
require_login(); // لا يدخل إلا المدير

// استعلامات بلا مدخلات من المستخدم، فيكفي query
$articlesCount = db()->query('SELECT COUNT(*) FROM articles')->fetchColumn();
$messagesCount = db()->query('SELECT COUNT(*) FROM messages')->fetchColumn();
$lastMessage   = db()->query('SELECT MAX(created_at) FROM messages')->fetchColumn(); // NULL إن لم توجد رسائل

$pageTitle = 'لوحة التحكم';
$adminPage = true;
$base = '../';
require __DIR__ . '/../includes/header.php';
?>

<h1>لوحة التحكم</h1>

<div class="cards">
    <div class="card">
        <h2>المقالات</h2>
        <p class="stat"><?= (int) $articlesCount ?></p>
        <a href="articles.php">إدارة المقالات</a>
    </div>
    <div class="card">
        <h2>الرسائل</h2>
        <p class="stat"><?= (int) $messagesCount ?></p>
        <a href="messages.php">عرض الرسائل</a>
    </div>
    <div class="card">
        <h2>آخر رسالة</h2>
        <p><?= $lastMessage ? e($lastMessage) : 'لا توجد رسائل بعد' ?></p>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
