<?php
require 'index.php';
session_start();
require 'ip.php';

header('Content-Type: application/json');
header("Access-Control-Allow-Methods: POST, OPTIONS");


// التعامل مع طلبات OPTIONS الخاصة بـ CORS
if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit();
}

// فقط POST مسموح
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "status" => "error",
        "message" => "الطريقة غير مدعومة، استخدم POST"
    ]);
    exit();
}

// استقبال البيانات
$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'] ?? null;

if (!$email) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "يرجى إدخال البريد الإلكتروني"
    ]);
    exit();
}

// تحقق من وجود المستخدم
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user) {
    $token = bin2hex(random_bytes(16));

    // تخزين التوكن في قاعدة البيانات مع انتهاء صلاحية بعد 1 ساعة
    $stmt = $pdo->prepare("UPDATE users SET reset_token = ?, reset_token_expire = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE email = ?");
    $stmt->execute([$token, $email]);

    $resetLink = "http://192.168.2.56:3000/auth/reset-password?token=$token";

    echo json_encode([
        "status" => "success",
        "message" => "تم إرسال رابط إعادة التعيين (تجريبي)",
        "reset_link" => $resetLink,
        "token" => $token
    ]);
} else {
    http_response_code(404);
    echo json_encode([
        "status" => "error",
        "message" => "هذا البريد غير مسجل لدينا"
    ]);
}
