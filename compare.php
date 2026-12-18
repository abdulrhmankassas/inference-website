<?php
// ملف: compare.php — مقارنة بين Training و Inference
$pageTitle = 'التدريب والاستدلال';                      // عنوان الصفحة، يستعمله الملف header.php
require __DIR__ . '/includes/header.php';    // تضمين رأس الصفحة وقائمة التنقل
?>

<h1>Training مقابل Inference</h1>

<!-- جدول المقارنة -->
<table>
    <thead> <!-- رأس الجدول -->
        <tr><th>وجه المقارنة</th><th>Training</th><th>Inference</th></tr>
    </thead>
    <tbody> <!-- صفوف الجدول: كل tr صف وكل td خانة -->
        <tr><td>الهدف</td><td>تعلّم الأوزان</td><td>استخدام الأوزان</td></tr>
        <tr><td>البيانات</td><td>مجموعة كبيرة للتعلم</td><td>مدخل جديد</td></tr>
        <tr><td>الأوزان</td><td>تتعدل</td><td>ثابتة</td></tr>
        <tr><td>التكرار</td><td>على فترات</td><td>مع كل طلب</td></tr>
        <tr><td>ما يهم</td><td>الدقة</td><td>الدقة والسرعة والتكلفة</td></tr>
    </tbody>
</table>

<?php
require __DIR__ . '/includes/footer.php';    // تضمين تذييل الصفحة وإغلاق وسوم HTML
