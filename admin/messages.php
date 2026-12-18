<?php
// ملف: admin/messages.php — عرض الرسائل الواردة من صفحة التواصل
require_once __DIR__ . '/../includes/functions.php';
require_login();

$messages = db()->query('SELECT name, email, message, created_at FROM messages ORDER BY created_at DESC, id DESC')->fetchAll();

$pageTitle = 'الرسائل';
$adminPage = true;
$base = '../';
require __DIR__ . '/../includes/header.php';
?>

<h1>الرسائل الواردة</h1>

<?php if (count($messages) === 0): ?>
    <div class="card"><p>لا توجد رسائل.</p></div>
<?php endif; ?>

<?php foreach ($messages as $m): ?>
    <div class="card">
        <!-- كل ما كتبه الزائر يمر عبر e() لأنه غير موثوق (حماية XSS: هنا يقرأه المدير) -->
        <h2><?= e($m['name']) ?></h2>
        <small><?= e($m['email']) ?> — <?= e($m['created_at']) ?></small>
        <p><?= nl2br(e($m['message'])) ?></p>
    </div>
<?php endforeach; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
