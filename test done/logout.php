<?php
header("Access-Control-Allow-Origin: http://192.168.2.56:3000"); // نفس IP الخاص بـ Nuxt
header("Access-Control-Allow-Credentials: true");
 /*
 require 'ip.php';

 $allowed_origins = [
    "http://localhost:3000",
    "http://192.168.2.56:3000"
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, $allowed_origins)) {
    header("Access-Control-Allow-Origin: $origin");
}

header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Headers: Content-Type"); */
header('Content-Type: application/json');

header("Access-Control-Allow-Methods: POST, OPTIONS");

// ✅ هذا السطر مهم لمعالجة طلبات preflight من نوع OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200); // هذا يجعل المتصفح يكمل الطلب
    exit();
}

// تابع تنفيذ الطلب الفعلي (POST)
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        "status" => "error",
        "message" => "الطريقة غير مدعومة، الرجاء استخدام POST"
    ]);
    exit();
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        "status" => "error",
        "message" => "غير مصرح، يرجى تسجيل الدخول أولاً"
    ]);
    exit();
}

session_unset();
session_destroy();

echo json_encode([
    "status" => "success",
    "message" => "تم تسجيل الخروج بنجاح"
]);
exit();
