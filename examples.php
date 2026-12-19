<?php
// ملف: examples.php — أمثلة توضيحية
$pageTitle = 'أمثلة';                        // عنوان الصفحة، يستعمله الملف header.php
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
    <div class="card"> <!-- مثال صوت -->
        <h2>تحويل الكلام إلى نص</h2>
        <p><strong>المدخل:</strong> تسجيل صوتي.</p>
        <p><strong>النتيجة:</strong> النص المنطوق.</p>
    </div>
    <div class="card"> <!-- مثال ترجمة -->
        <h2>الترجمة</h2>
        <p><strong>المدخل:</strong> جملة بالعربية.</p>
        <p><strong>النتيجة:</strong> ترجمتها بلغة أخرى.</p>
    </div>
    <div class="card"> <!-- مثال لغوي -->
        <h2>تلخيص نص</h2>
        <p><strong>المدخل:</strong> مقال طويل.</p>
        <p><strong>النتيجة:</strong> ملخص من بضعة أسطر.</p>
    </div>
</div>

<!-- تجربة عملية -->
<h2 class="section-title">تجربة عملية بلغة Python</h2>
<div class="card">
    <p>جرّبنا مكتبة <span dir="ltr">scikit-learn</span> على مجموعة صور الأرقام المكتوبة بخط اليد (<span dir="ltr">load_digits</span>) بشبكة عصبية صغيرة. الفرق بين المرحلتين في سطرين فقط:</p>
    <!-- pre يحافظ على مسافات الكود وأسطره، و dir="ltr" لأن الكود يُكتب من اليسار -->
<pre dir="ltr">model.fit(X_train, y_train)            # Training: تُضبط الأوزان
predictions = model.predict(X_test)    # Inference: الأوزان ثابتة</pre>
    <table>
        <thead><tr><th>المرحلة</th><th>ما قسناه</th></tr></thead>
        <tbody>
            <tr><td>التدريب</td><td>أقل من ثانية (نحو 0.7 ثانية)</td></tr>
            <tr><td>Inference لصورة واحدة</td><td>نحو 0.1 ملّي ثانية</td></tr>
            <tr><td>Inference لدفعة من 450 صورة</td><td>نحو 0.26 ملّي ثانية</td></tr>
            <tr><td>الدقة على بيانات لم يرها النموذج</td><td>98.2% (8 أخطاء من 450)</td></tr>
        </tbody>
    </table>
    <p><small>القياسات من تجربتنا على جهاز واحد، وقد تختلف على جهازك. لاحظ أن الاستدلال أسرع بكثير من التدريب، وأن دفعة كاملة كلّفت زمناً قريباً من زمن صورة واحدة تقريباً (فائدة التجميع).</small></p>
</div>

<?php
require __DIR__ . '/includes/footer.php';    // تضمين تذييل الصفحة وإغلاق وسوم HTML
