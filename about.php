<?php
// ملف: about.php — تعريف المفهوم
$pageTitle = 'ما هو Inference';                      // عنوان الصفحة، يستعمله الملف header.php
require __DIR__ . '/includes/header.php';    // تضمين رأس الصفحة وقائمة التنقل
?>

<h1>ما هو Inference؟</h1>

<!-- صندوق التعريف -->
<div class="card">
    <h2>التعريف</h2>
    <p><strong>Inference</strong> (الاستدلال) هو المرحلة التي يُستخدم فيها نموذج مدرَّب ليعطي نتيجة على بيانات لم يرها من قبل.</p>
</div>

<!-- صندوق أصل الكلمة -->
<div class="card">
    <h2>أصل المصطلح</h2>
    <p>من الفعل الإنجليزي <span dir="ltr">infer</span> أي «يستنتج»، وأصله اللاتيني <span dir="ltr">inferre</span> أي «يحمل إلى الداخل».</p>
</div>

<!-- صندوق مثال للتقريب -->
<div class="card">
    <h2>مثال للتقريب</h2>
    <p>الطالب يدرس طوال الفصل (التدريب)، ثم يجيب في الامتحان عن سؤال جديد (الاستدلال).</p>
</div>

<?php
require __DIR__ . '/includes/footer.php';    // تضمين تذييل الصفحة وإغلاق وسوم HTML
