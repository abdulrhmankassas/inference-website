<?php
// ملف: includes/config.example.php — نموذج لإعدادات الاتصال بقاعدة البيانات
// الاستعمال: انسخ هذا الملف باسم config.php ثم ضع بياناتك فيه.
// ملف config.php لا يُرفع إلى GitHub (مذكور في .gitignore).
return [
    'host' => 'localhost',
    'name' => 'inference_db',
    'user' => 'root',
    'pass' => '',          // في XAMPP الافتراضي: root بلا كلمة مرور
];
