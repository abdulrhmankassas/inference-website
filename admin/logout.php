<?php
// ملف: admin/logout.php — تسجيل الخروج (بطلب POST فقط)
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
    end_session(); // الدالة في functions.php
    header('Location: login.php');
} else {
    header('Location: dashboard.php'); // أي طلب آخر (مثل فتح الرابط مباشرة) لا يسجّل الخروج
}
exit;
