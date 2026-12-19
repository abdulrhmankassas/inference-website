<?php
// ملف: scripts/setup_admin.php — ينشئ حساب المدير. يعمل من سطر الأوامر فقط.
// الاستعمال:  php scripts/setup_admin.php اسم_المستخدم كلمة_المرور

if (php_sapi_name() !== 'cli') { // إذا فُتح من المتصفح نرفض
    http_response_code(403);
    exit('ممنوع.');
}

require_once __DIR__ . '/../includes/functions.php';

$username = $argv[1] ?? ''; // $argv: وسائط سطر الأوامر
$password = $argv[2] ?? '';

if ($username === '' || strlen($username) > 50 || strlen($password) < 8) {
    exit("الاستعمال: php scripts/setup_admin.php اسم_المستخدم كلمة_المرور\nكلمة المرور 8 أحرف على الأقل.\n");
}

$hash = password_hash($password, PASSWORD_DEFAULT); // تشفير باتجاه واحد، لا يمكن عكسه

try {
    $stmt = db()->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
    $stmt->execute([$username, $hash]);
    echo "تم إنشاء حساب المدير.\n";
} catch (PDOException $e) {
    echo "تعذر الإنشاء: الاسم مستخدم مسبقاً.\n"; // قيد UNIQUE في الجدول
}
