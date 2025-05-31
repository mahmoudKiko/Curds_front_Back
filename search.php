<?php
require 'index.php';

/* header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type"); */


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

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


require 'index.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        "status" => "error",
        "message" => "غير مصرح، الرجاء تسجيل الدخول أولاً."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$results = [];

if (isset($_GET['q']) && !empty($_GET['q'])) {
    $search = '%' . $_GET['q'] . '%';

    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ?");
    $stmt->execute([$search, $search]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // إضافة روابط الملفات إن وُجدت
    $baseUrl = "http://192.168.2.56/delemar"; // عدله حسب بيئتك
    foreach ($results as &$product) {
        $product['image_url'] = !empty($product['image_filename']) 
            ? "$baseUrl/uploads/" . $product['image_filename'] 
            : null;

        $product['pdf_url'] = !empty($product['pdf_filename']) 
            ? "$baseUrl/uploads/" . $product['pdf_filename'] 
            : null;

        $product['excel_url'] = !empty($product['excel_filename']) 
            ? "$baseUrl/uploads/" . $product['excel_filename'] 
            : null;
    }

    echo json_encode([
        "status" => "success",
        "results" => $results
    ], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "يرجى إرسال كلمة البحث عبر ?q= في الرابط"
    ], JSON_UNESCAPED_UNICODE);
}
