<?php
// ملف: how.php — خطوات عملية Inference
$pageTitle = 'كيف يعمل';                     // عنوان الصفحة، يستعمله الملف header.php
require __DIR__ . '/includes/header.php';    // تضمين رأس الصفحة وقائمة التنقل
?>

<h1>كيف تتم عملية Inference؟</h1>

<p>اضغط على أي خطوة لتلوينها أثناء قراءتها.</p>

<!-- قائمة مرقمة لأن الخطوات لها ترتيب -->
<ol class="card">
    <li><strong>المدخل:</strong> صورة أو صوت أو نص يرسله المستخدم.</li>
    <li><strong>التجهيز (Preprocessing):</strong> تحويل المدخل إلى أرقام.</li>
    <li><strong>الحساب (Forward Pass):</strong> تمر الأرقام عبر النموذج، وأوزانه لا تتغير.</li>
    <li><strong>النتيجة (Postprocessing):</strong> تحويل أرقام الناتج إلى جواب مفهوم.</li>
</ol>

<!-- مثال رقمي مبسط -->
<h2 class="section-title">مثال رقمي: تصنيف صورة</h2>
<div class="card">
    <p>نرسل صورة إلى نموذج يصنّف الحيوانات، فيعطي لكل صنف <strong>درجة خام</strong>. ثم تحوّلها دالة <span dir="ltr">Softmax</span> إلى احتمالات مجموعها 100%:</p>
    <table>
        <thead><tr><th>الصنف</th><th>الدرجة الخام</th><th>الاحتمال بعد Softmax</th></tr></thead>
        <tbody>
            <tr><td>قطة</td><td>4.1</td><td>83.8%</td></tr>
            <tr><td>كلب</td><td>2.3</td><td>13.9%</td></tr>
            <tr><td>طائر</td><td>0.5</td><td>2.3%</td></tr>
        </tbody>
    </table>
    <p>النتيجة النهائية: «قطة» لأنها الأعلى احتمالاً. الأرقام هنا للتوضيح فقط.</p>
</div>

<!-- توضيح خاص بالنماذج اللغوية -->
<h2 class="section-title">في النماذج اللغوية</h2>
<div class="cards">
    <div class="card">
        <h2>مرحلتان</h2>
        <p><strong>قراءة السؤال (Prefill):</strong> يعالج النموذج كل رموز السؤال معاً.<br>
           <strong>التوليد (Decode):</strong> يولّد وحدة نصية (Token) واحدة، ثم التي بعدها، حتى يكتمل الجواب.</p>
    </div>
    <div class="card">
        <h2>ذاكرة KV Cache</h2>
        <p>يحفظ النموذج نتائج حسابات الرموز السابقة، فلا يعيد حسابها عند توليد كل رمز جديد، وهذا يوفر وقتاً كبيراً.</p>
    </div>
    <div class="card">
        <h2>العشوائية (Temperature)</h2>
        <p>تتحكم في اختيار الرمز التالي: قيمة منخفضة تعطي أجوبة أكثر ثباتاً، وقيمة مرتفعة تعطي تنوعاً أكبر.</p>
    </div>
</div>

<!-- تقنيات التحسين -->
<h2 class="section-title">كيف نجعل Inference أسرع وأرخص؟</h2>
<div class="cards">
    <div class="card"><h2>التكميم (Quantization)</h2><p>تقليل دقة أرقام النموذج، مثلاً من 32 بت إلى 8 بت، فيصغر حجمه ويسرع.</p></div>
    <div class="card"><h2>التجميع (Batching)</h2><p>معالجة عدة طلبات معاً، فيُستغل العتاد بكفاءة أكبر.</p></div>
    <div class="card"><h2>التخزين المؤقت (Caching)</h2><p>حفظ نتائج تتكرر حتى لا تُحسب من جديد.</p></div>
    <div class="card"><h2>التقطير (Distillation)</h2><p>تدريب نموذج صغير ليقلّد نموذجاً كبيراً، فيعطي نتائج قريبة بتكلفة أقل.</p></div>
    <div class="card"><h2>التقليم (Pruning)</h2><p>حذف الأوزان قليلة الأهمية لتقليل الحسابات.</p></div>
    <div class="card"><h2>عتاد متخصص</h2><p>استعمال GPU أو TPU أو شرائح NPU المصممة لهذه الحسابات.</p></div>
</div>

<?php
require __DIR__ . '/includes/footer.php';    // تضمين تذييل الصفحة وإغلاق وسوم HTML
