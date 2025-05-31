<?php
/* require 'auth.php';
 */require 'index.php';
/* 
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");


header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
 */

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header("Access-Control-Allow-Origin: http://192.168.2.56:3000");
    header("Access-Control-Allow-Credentials: true");
    header("Access-Control-Allow-Headers: Content-Type");
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
    http_response_code(200);
    exit();
}

header("Access-Control-Allow-Origin: http://192.168.2.56:3000");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json"); 


if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "يجب تحديد معرف المنتج (id) للحذف."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$id = $_GET['id'];

// تحقق من وجود المنتج قبل الحذف
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo json_encode([
        "status" => "error",
        "message" => "المنتج غير موجود."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// حذف الملفات المرتبطة إن وُجدت
$files = ['pdf_filename', 'image_filename', 'excel_filename'];
foreach ($files as $fileField) {
    if (!empty($product[$fileField])) {
        $filePath = 'uploads/' . $product[$fileField];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }
}

// حذف المنتج من قاعدة البيانات
$stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
$stmt->execute([$id]);

echo json_encode([
    "status" => "success",
    "message" => "✅ تم حذف المنتج بنجاح."
], JSON_UNESCAPED_UNICODE);
