<?php
// ملف: admin/article_form.php — إضافة مقال جديد أو تعديل مقال موجود (نفس النموذج)
require_once __DIR__ . '/../includes/functions.php';
require_login();

// إذا جاء رقم في الرابط (?id=3) فهذا تعديل، وإلا فهذه إضافة
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT); // رقم صحيح، أو false إن لم يوجد أو لم يكن رقماً
$title = $content = $error = '';

if ($id) {
    $stmt = db()->prepare('SELECT title, content FROM articles WHERE id = ?');
    $stmt->execute([$id]);
    $article = $stmt->fetch();

    if (!$article) { // رقم غير موجود في القاعدة
        header('Location: articles.php');
        exit;
    }
    $title   = $article['title'];   // نملأ النموذج ببيانات المقال الحالية
    $content = $article['content'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = post_text('title');
    $content = post_text('content');

    if (!csrf_check()) {
        $error = 'انتهت صلاحية الصفحة، أعد المحاولة.';
    } elseif ($title === '' || $content === '') {
        $error = 'العنوان والمحتوى مطلوبان.';
    } elseif (mb_strlen($title) > 200 || mb_strlen($content) > 10000) {
        $error = 'العنوان حتى 200 حرف، والمحتوى حتى 10000 حرف.';
    } else {
        if ($id) {
            db()->prepare('UPDATE articles SET title = ?, content = ? WHERE id = ?')
                ->execute([$title, $content, $id]);  // تعديل
        } else {
            db()->prepare('INSERT INTO articles (title, content) VALUES (?, ?)')
                ->execute([$title, $content]);       // إضافة
        }
        header('Location: articles.php?saved=1');
        exit;
    }
}

$pageTitle = $id ? 'تعديل مقال' : 'إضافة مقال';
$adminPage = true;
$activePage = 'articles.php'; // نميّز «المقالات» في القائمة
$base = '../';
require __DIR__ . '/../includes/header.php';
?>

<h1><?= e($pageTitle) ?></h1>

<!-- action يحمل ?id=... عند التعديل ليعرف الملف أي مقال يعدّل -->
<form class="card" method="post" action="article_form.php<?= $id ? '?id=' . (int) $id : '' ?>">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

    <label for="title">العنوان</label>
    <input type="text" id="title" name="title" maxlength="200" required value="<?= e($title) ?>">

    <label for="content">المحتوى</label>
    <textarea id="content" name="content" rows="10" maxlength="10000" required><?= e($content) ?></textarea>

    <p class="error"><?= e($error) ?></p>
    <button type="submit" class="button">حفظ</button>
    <a href="articles.php">إلغاء</a>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>
