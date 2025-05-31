<?php
require 'index.php';
require 'ip.php';
    header("Access-Control-Allow-Methods: POST, OPTIONS");

header('Content-Type: application/json');
/* 
// السماح بـ CORS فقط من النطاقات المصرح بها
$allowed_origins = [
    "http://localhost:3000",
    "http://192.168.2.150:3000"
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

// السماح بالوصول إذا كان الأصل مصرحًا به
if (in_array($origin, $allowed_origins)) {
    header("Access-Control-Allow-Origin: $origin");
    header("Access-Control-Allow-Credentials: true");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
    header("Content-Type: application/json");
} */

// التعامل مع طلب preflight (OPTIONS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// السماح فقط بالطلبات POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "الطريقة غير مدعومة"]);
    exit();
}

// استقبال البيانات بصيغة JSON
$data = json_decode(file_get_contents("php://input"), true);

$token = $data['token'] ?? null;
$password = $data['password'] ?? null;

// التحقق من توفر البيانات
if (!$token || !$password) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "بيانات ناقصة"]);
    exit();
}

// التحقق من صلاحية الرمز
$stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token = ? AND reset_token_expire > NOW()");
$stmt->execute([$token]);
$user = $stmt->fetch();

if ($user) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_token_expire = NULL WHERE id = ?");
    $stmt->execute([$hashedPassword, $user['id']]);

    echo json_encode(["status" => "success", "message" => "تم تغيير كلمة المرور بنجاح"]);
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "رمز غير صالح أو منتهي"]);
}
