<?php
// ملف: articles.php — عرض المقالات المخزنة في قاعدة البيانات
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'المقالات';

// لا توجد قيم من المستخدم في هذا الاستعلام، فيكفي query. الأحدث أولاً
$articles = db()->query('SELECT title, content, created_at FROM articles ORDER BY created_at DESC, id DESC')->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<h1>المقالات</h1>

<?php if (count($articles) === 0): // لا توجد مقالات ?>
    <div class="card"><p>لا توجد مقالات منشورة بعد.</p></div>
<?php endif; ?>

<?php foreach ($articles as $article): // بطاقة لكل مقال ?>
    <div class="card">
        <h2><?= e($article['title']) ?></h2>
        <small><?= e(substr($article['created_at'], 0, 10)) ?></small> <!-- التاريخ دون الساعة -->
        <!-- e تمنع XSS، ثم nl2br تحول الأسطر الجديدة إلى <br> (الترتيب مهم) -->
        <p><?= nl2br(e($article['content'])) ?></p>
    </div>
<?php endforeach; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
