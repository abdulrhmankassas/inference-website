<?php
// ملف: contact.php — صفحة التواصل: عرض النموذج واستقبال الرسالة وحفظها في قاعدة البيانات
require_once __DIR__ . '/includes/functions.php'; // الاتصال والدوال المشتركة (قبل أي إخراج HTML)

$name = $email = $message = $error = ''; // قيم النموذج ورسالة الخطأ، فارغة في البداية

// هل وصل الطلب بطريقة POST؟ أي أن المستخدم ضغط زر «إرسال»
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = post_text('name');
    $email   = post_text('email');
    $message = post_text('message');

    if (!csrf_check()) {
        $error = 'انتهت صلاحية الصفحة، أعد المحاولة.';                       // CSRF: توكن غير صحيح
    } elseif ($name === '' || $email === '' || $message === '') {
        $error = 'الرجاء تعبئة جميع الحقول.';
    } elseif (mb_strlen($name) > 100 || mb_strlen($email) > 150 || mb_strlen($message) > 2000) {
        $error = 'أحد الحقول أطول من المسموح.';                              // mb_strlen تعد الحروف العربية صحيحاً
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'البريد الإلكتروني غير صحيح.';
    } else {
        // الحفظ: علامات ? مكان للقيم، تُرسل منفصلة عن الاستعلام (حماية SQL Injection)
        $stmt = db()->prepare('INSERT INTO messages (name, email, message) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $message]);

        header('Location: contact.php?sent=1'); // إعادة توجيه: تمنع تكرار الإرسال عند تحديث الصفحة
        exit;
    }
}

$pageTitle = 'تواصل معنا';
require __DIR__ . '/includes/header.php';
?>

<h1>تواصل معنا</h1>

<?php if (isset($_GET['sent'])): // ظهرت بعد الحفظ الناجح ?>
    <p class="success">تم إرسال رسالتك، شكراً لك.</p>
<?php endif; ?>

<!-- method="post": البيانات تُرسل داخل الطلب ولا تظهر في الرابط -->
<form class="card" id="contactForm" method="post" action="contact.php">
    <!-- التوكن مخفي في النموذج، ويُقارن بتوكن الجلسة عند الإرسال -->
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

    <label for="name">الاسم</label> <!-- for تربط العنوان بالحقل ذي id نفسه -->
    <!-- نعيد عرض القيمة المكتوبة عند الخطأ، ونمرّرها عبر e() لمنع XSS -->
    <input type="text" id="name" name="name" maxlength="100" required value="<?= e($name) ?>">

    <label for="email">البريد الإلكتروني</label>
    <input type="email" id="email" name="email" maxlength="150" required value="<?= e($email) ?>">

    <label for="message">الرسالة</label>
    <textarea id="message" name="message" rows="5" maxlength="2000" required><?= e($message) ?></textarea>

    <!-- رسالة الخطأ: من PHP أو من JavaScript -->
    <p id="formError" class="error"><?= e($error) ?></p>

    <button type="submit" class="button">إرسال</button>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
