<?php
// ملف: admin/login.php — تسجيل دخول المدير
require_once __DIR__ . '/../includes/functions.php';

if (is_logged_in()) { // المدير داخل أصلاً: نرسله إلى اللوحة
    header('Location: dashboard.php');
    exit;
}

$error = '';
if (isset($_GET['timeout'])) {
    $error = 'انتهت الجلسة بسبب الخمول، سجّل الدخول من جديد.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = post_text('username');
    // كلمة المرور لا نطبق عليها trim، لأن الفراغ قد يكون جزءاً منها
    $password = (isset($_POST['password']) && is_string($_POST['password'])) ? $_POST['password'] : '';

    // رسالة واحدة لكل أنواع الفشل، حتى لا يعرف المهاجم هل الاسم موجود (منع تخمين أسماء المستخدمين)
    $failMessage = 'بيانات الدخول غير صحيحة، أو الحساب مقفل مؤقتاً.';

    if (!csrf_check()) {
        $error = 'انتهت صلاحية الصفحة، أعد المحاولة.';
    } elseif ($username === '' || $password === '') {
        $error = $failMessage;
    } else {
        // is_locked = 1 إذا كان وقت القفل لم ينتهِ بعد (المقارنة تتم داخل MySQL بساعته نفسها)
        $stmt = db()->prepare(
            'SELECT id, password_hash, failed_attempts, (locked_until IS NOT NULL AND locked_until > NOW()) AS is_locked
             FROM admins WHERE username = ?'
        );
        $stmt->execute([$username]);
        $admin = $stmt->fetch(); // false إذا لم يوجد الاسم

        if ($admin && !$admin['is_locked'] && password_verify($password, $admin['password_hash'])) {
            // نجاح: نصفّر العداد
            db()->prepare('UPDATE admins SET failed_attempts = 0, locked_until = NULL WHERE id = ?')
                ->execute([$admin['id']]);

            session_regenerate_id(true);          // معرّف جلسة جديد بعد الدخول (يمنع Session Fixation)
            $_SESSION['admin_id'] = $admin['id']; // هذا ما يجعل is_logged_in() صحيحة
            $_SESSION['last_active'] = time();    // بداية مهلة الخمول (30 دقيقة)

            header('Location: dashboard.php');
            exit;
        }

        // فشل: إذا كان الاسم موجوداً وغير مقفل نزيد العداد
        if ($admin && !$admin['is_locked']) {
            $attempts = $admin['failed_attempts'] + 1;
            if ($attempts >= 5) {
                // 5 محاولات خاطئة: قفل 15 دقيقة ونصفّر العداد
                db()->prepare('UPDATE admins SET failed_attempts = 0, locked_until = DATE_ADD(NOW(), INTERVAL 15 MINUTE) WHERE id = ?')
                    ->execute([$admin['id']]);
            } else {
                db()->prepare('UPDATE admins SET failed_attempts = ? WHERE id = ?')
                    ->execute([$attempts, $admin['id']]);
            }
        }
        $error = $failMessage;
    }
}

$pageTitle = 'تسجيل الدخول';
$adminPage = true; // صفحة إدارية: المسارات تبدأ بـ ../
$base = '../';
require __DIR__ . '/../includes/header.php';
?>

<h1>تسجيل دخول المدير</h1>

<form class="card narrow" method="post" action="login.php">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

    <label for="username">اسم المستخدم</label>
    <input type="text" id="username" name="username" maxlength="50" required>

    <label for="password">كلمة المرور</label>
    <input type="password" id="password" name="password" required> <!-- نوع password يخفي الحروف -->

    <p class="error"><?= e($error) ?></p>
    <button type="submit" class="button">دخول</button>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>
