<?php
// ملف: how.php — خطوات عملية الاستدلال
$pageTitle = 'كيف يعمل';                      // عنوان الصفحة، يستعمله الملف header.php
require __DIR__ . '/includes/header.php';    // تضمين رأس الصفحة وقائمة التنقل
?>

<h1>كيف تتم عملية Inference؟</h1>

<!-- قائمة مرقمة لأن الخطوات لها ترتيب -->
<ol class="card">
    <li><strong>المدخل:</strong> صورة أو صوت أو نص يرسله المستخدم.</li>
    <li><strong>التجهيز (Preprocessing):</strong> تحويل المدخل إلى أرقام.</li>
    <li><strong>الحساب (Forward Pass):</strong> تمر الأرقام عبر النموذج، وأوزانه لا تتغير.</li>
    <li><strong>النتيجة (Postprocessing):</strong> تحويل أرقام الناتج إلى جواب مفهوم.</li>
</ol>

<!-- توضيح خاص بالنماذج اللغوية -->
<div class="card">
    <h2>في النماذج اللغوية</h2>
    <p>يولّد النموذج وحدة نصية (Token) واحدة، ثم التي بعدها، حتى يكتمل الجواب.</p>
</div>

<?php
require __DIR__ . '/includes/footer.php';    // تضمين تذييل الصفحة وإغلاق وسوم HTML
