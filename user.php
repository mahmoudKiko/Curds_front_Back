<?php
require 'ip.php';

header("Access-Control-Allow-Methods: POST, OPTIONS");
 header("Content-Type: application/json");

require 'index.php';
session_start();


if (!isset($_SESSION["user_id"])) {
    http_response_code(response_code: 401); // Unauthorized
    echo json_encode([
        "status" => "error",
        "message" => "غير مصرح. الرجاء تسجيل الدخول أولاً."
    ]);
    exit();
}

$user_id = $_SESSION["user_id"];

$stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo json_encode([
        "status" => "success",
        "user" => $user
    ]);
} else {
    http_response_code(404);
    echo json_encode([
        "status" => "error",
        "message" => "المستخدم غير موجود"
    ]);
}
?>
