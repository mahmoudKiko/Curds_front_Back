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
/* header("Access-Control-Allow-Origin: http://192.168.2.56:3000"); // اسم النطاق الصحيح لـ Nuxt
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Headers: Origin, Content-Type, Accept");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

// في حال طلب preflight (OPTIONS) من المتصفح
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
} */
$id = $_GET['id'] ?? null;

if (!$id) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "معرّف المنتج (id) مطلوب"
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// تأكد من وجود مجلد uploads
if (!is_dir('uploads')) {
    mkdir('uploads', 0777, true);
}

// دالة رفع الملفات
function uploadFile($fieldName, $allowedTypes, $maxSizeMB = 5) {
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== 0) {
        return null;
    }

    $fileName = $_FILES[$fieldName]['name'];
    $fileSize = $_FILES[$fieldName]['size'];
    $tmpName  = $_FILES[$fieldName]['tmp_name'];
    $fileType = mime_content_type($tmpName);
    $ext      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!isset($allowedTypes[$ext]) || !in_array($fileType, $allowedTypes[$ext])) {
        http_response_code(400);
        echo json_encode([
            "status" => "error",
            "message" => "نوع الملف المرفوع في ($fieldName) غير مسموح به. ($fileType)"
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($fileSize > $maxSizeMB * 1024 * 1024) {
        http_response_code(400);
        echo json_encode([
            "status" => "error",
            "message" => "حجم الملف في ($fieldName) يتجاوز {$maxSizeMB}MB."
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $newFileName = time() . '_' . uniqid() . '_' . basename($fileName);
    $destination = 'uploads/' . $newFileName;
    move_uploaded_file($tmpName, $destination);

    return $newFileName;
}

// عند تعديل المنتج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name        = $_POST['name'] ?? null;
    $description = $_POST['description'] ?? null;
    $price       = $_POST['price'] ?? null;

    if (!$name || !$price) {
        http_response_code(400);
        echo json_encode([
            "status" => "error",
            "message" => "الاسم والسعر مطلوبان."
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // جلب أسماء الملفات الحالية
    $stmt = $pdo->prepare("SELECT pdf_filename, image_filename, excel_filename FROM products WHERE id=?");
    $stmt->execute([$id]);
    $current = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$current) {
        http_response_code(404);
        echo json_encode([
            "status" => "error",
            "message" => "المنتج غير موجود."
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // أنواع الملفات المسموحة
    $pdfTypes = ['pdf' => ['application/pdf']];
    $imageTypes = [
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png' => ['image/png']
    ];
    $excelTypes = [
        'xls' => ['application/vnd.ms-excel', 'application/octet-stream'],
        'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        'csv' => ['text/csv', 'application/csv', 'application/vnd.ms-excel', 'text/plain']
    ];

    // رفع الملفات
    $pdfFile = uploadFile('pdf', $pdfTypes);
    $imageFile = uploadFile('image', $imageTypes);
    $excelFile = uploadFile('excel', $excelTypes);

    // حذف الملفات القديمة في حال تم رفع جديدة
    if ($pdfFile && $current['pdf_filename'] && file_exists('uploads/' . $current['pdf_filename'])) {
        unlink('uploads/' . $current['pdf_filename']);
    } else {
        $pdfFile = $current['pdf_filename'];
    }

    if ($imageFile && $current['image_filename'] && file_exists('uploads/' . $current['image_filename'])) {
        unlink('uploads/' . $current['image_filename']);
    } else {
        $imageFile = $current['image_filename'];
    }

    if ($excelFile && $current['excel_filename'] && file_exists('uploads/' . $current['excel_filename'])) {
        unlink('uploads/' . $current['excel_filename']);
    } else {
        $excelFile = $current['excel_filename'];
    }

    // تحديث قاعدة البيانات
    $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, pdf_filename=?, image_filename=?, excel_filename=? WHERE id=?");
    $stmt->execute([$name, $description, $price, $pdfFile, $imageFile, $excelFile, $id]);

    echo json_encode([
        "status" => "success",
        "message" => "تم تحديث المنتج بنجاح."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// عند طلب GET، جلب بيانات المنتج مع روابط كاملة
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        http_response_code(404);
        echo json_encode([
            "status" => "error",
            "message" => "المنتج غير موجود."
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $baseUrl = "http://192.168.2.56/delemar/uploads/";
    $product['pdf_url']   = $product['pdf_filename'] ? $baseUrl . $product['pdf_filename'] : null;
    $product['image_url'] = $product['image_filename'] ? $baseUrl . $product['image_filename'] : null;
    $product['excel_url'] = $product['excel_filename'] ? $baseUrl . $product['excel_filename'] : null;

    echo json_encode([
        "status" => "success",
        "product" => $product
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
