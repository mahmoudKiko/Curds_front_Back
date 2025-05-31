<?php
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

$baseUrl = "http://192.168.2.56/delemar";

try {
    $stmt = $pdo->query("SELECT * FROM products");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($products as &$product) {
        $product['image_url'] = !empty($product['image_filename']) 
            ? $baseUrl . "/uploads/" . rawurlencode($product['image_filename']) 
            : null;

        $product['pdf_url'] = !empty($product['pdf_filename']) 
            ? $baseUrl . "/uploads/" . rawurlencode($product['pdf_filename']) 
            : null;

        $product['excel_url'] = !empty($product['excel_filename']) 
            ? $baseUrl . "/uploads/" . rawurlencode($product['excel_filename']) 
            : null;
    }

    echo json_encode([
        "status" => "success",
        "baseUrl" => $baseUrl,
        "uploads_folder_exists" => is_dir(__DIR__ . "/uploads") ? "yes" : "no",
        "products" => $products
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "فشل في جلب البيانات.",
        "error" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
