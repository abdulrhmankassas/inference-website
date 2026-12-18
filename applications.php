<?php
// ملف: applications.php — تطبيقات الاستدلال
$pageTitle = 'التطبيقات';                      // عنوان الصفحة، يستعمله الملف header.php
require __DIR__ . '/includes/header.php';    // تضمين رأس الصفحة وقائمة التنقل
?>

<h1>تطبيقات Inference</h1>

<!-- كل بطاقة تطبيق واقعي -->
<div class="cards">
    <div class="card"><h2>الترجمة</h2><p>Google Translate يستطيع الترجمة على الهاتف دون إنترنت.</p></div>
    <div class="card"><h2>التوصيات</h2><p>Netflix يرتب العناوين المعروضة لكل مشترك.</p></div>
    <div class="card"><h2>فتح الهاتف</h2><p>Face ID يتعرف على وجه صاحب الجهاز.</p></div>
    <div class="card"><h2>المحادثة</h2><p>ChatGPT و Gemini يولدان الردود على رسائلك.</p></div>
</div>

<?php
require __DIR__ . '/includes/footer.php';    // تضمين تذييل الصفحة وإغلاق وسوم HTML
