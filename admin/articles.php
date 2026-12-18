<?php
// ملف: admin/articles.php — قائمة المقالات وحذفها
require_once __DIR__ . '/../includes/functions.php';
require_login();

$error = '';

// الحذف: بطلب POST فقط (لا حذف بطلب GET) مع توكن CSRF
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        $error = 'انتهت صلاحية الصفحة، أعد المحاولة.';
    } else {
        $id = filter_var(post_text('id'), FILTER_VALIDATE_INT); // رقم صحيح أو false
        if ($id) {
            db()->prepare('DELETE FROM articles WHERE id = ?')->execute([$id]);
        }
        header('Location: articles.php?deleted=1');
        exit;
    }
}

$articles = db()->query('SELECT id, title, created_at FROM articles ORDER BY created_at DESC, id DESC')->fetchAll();

$pageTitle = 'إدارة المقالات';
$adminPage = true;
$base = '../';
require __DIR__ . '/../includes/header.php';
?>

<h1>إدارة المقالات</h1>

<p><a class="button" href="article_form.php">+ إضافة مقال</a></p>

<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<?php if (isset($_GET['saved'])): ?><p class="success">تم حفظ المقال.</p><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><p class="success">تم الحذف.</p><?php endif; ?>

<table>
    <thead>
        <tr><th>العنوان</th><th>التاريخ</th><th>إجراءات</th></tr>
    </thead>
    <tbody>
        <?php foreach ($articles as $article): ?>
            <tr>
                <td><?= e($article['title']) ?></td>
                <td><?= e(substr($article['created_at'], 0, 10)) ?></td>
                <td>
                    <!-- التعديل: رابط يحمل رقم المقال -->
                    <a href="article_form.php?id=<?= (int) $article['id'] ?>">تعديل</a>

                    <!-- الحذف: نموذج POST، والصنف confirm-delete يفعّل نافذة التأكيد في script.js -->
                    <form method="post" action="articles.php" class="confirm-delete">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="id" value="<?= (int) $article['id'] ?>">
                        <button type="submit" class="link-button">حذف</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (count($articles) === 0): ?>
            <tr><td colspan="3">لا توجد مقالات.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../includes/footer.php'; ?>
