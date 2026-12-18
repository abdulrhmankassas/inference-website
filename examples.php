<?php
// ملف: examples.php — أمثلة توضيحية
$pageTitle = 'أمثلة';                      // عنوان الصفحة، يستعمله الملف header.php
require __DIR__ . '/includes/header.php';    // تضمين رأس الصفحة وقائمة التنقل
?>

<h1>أمثلة توضيحية</h1>

<!-- كل بطاقة تعرض مدخلاً والنتيجة التي يستنتجها النموذج -->
<div class="cards">
    <div class="card"> <!-- مثال تصنيف نص -->
        <h2>البريد المزعج</h2>
        <p><strong>المدخل:</strong> رسالة بريد.</p>
        <p><strong>النتيجة:</strong> مزعجة أو عادية.</p>
    </div>
    <div class="card"> <!-- مثال تصنيف صورة -->
        <h2>التعرف على الصور</h2>
        <p><strong>المدخل:</strong> صورة حيوان.</p>
        <p><strong>النتيجة:</strong> «قطة».</p>
    </div>
    <div class="card"> <!-- مثال توقع رقم -->
        <h2>توقع السعر</h2>
        <p><strong>المدخل:</strong> مساحة البيت وموقعه.</p>
        <p><strong>النتيجة:</strong> سعر تقديري.</p>
    </div>
</div>

<?php
require __DIR__ . '/includes/footer.php';    // تضمين تذييل الصفحة وإغلاق وسوم HTML
