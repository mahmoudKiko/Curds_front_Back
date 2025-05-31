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



if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require 'index.php'; // تأكد أن $pdo معرف هنا

if (!is_dir('uploads')) {
    mkdir('uploads', 0777, true);
}

function uploadFile($fieldName, $allowedTypes, $maxSizeMB = 5)
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== 0) return null;

    $fileName = $_FILES[$fieldName]['name'];
    $fileSize = $_FILES[$fieldName]['size'];
    $tmpName  = $_FILES[$fieldName]['tmp_name'];
    $fileType = mime_content_type($tmpName);
    $ext      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!isset($allowedTypes[$ext]) || !in_array($fileType, $allowedTypes[$ext])) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "نوع الملف غير مسموح به ($fieldName)"]);
        exit;
    }

    if ($fileSize > $maxSizeMB * 1024 * 1024) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "الملف كبير جدًا ($fieldName)"]);
        exit;
    }

    $newFileName = time() . '_' . uniqid() . '.' . $ext;
    $destination = 'uploads/' . $newFileName;

    if (!move_uploaded_file($tmpName, $destination)) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "فشل رفع الملف ($fieldName)"]);
        exit;
    }

    return $newFileName;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "الطريقة غير مدعومة"]);
    exit;
}

if (empty($_POST['name']) || empty($_POST['price'])) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "يرجى إدخال الاسم والسعر"]);
    exit;
}

$name        = $_POST['name'];
$description = $_POST['description'] ?? '';
$price       = $_POST['price'];

$pdfTypes = ['pdf' => ['application/pdf']];
$imageTypes = ['jpg' => ['image/jpeg'], 'jpeg' => ['image/jpeg'], 'png' => ['image/png']];
$excelTypes = [
    'xls'  => ['application/vnd.ms-excel', 'application/octet-stream'],
    'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
    'csv'  => ['text/csv', 'application/csv', 'text/plain']
];

$pdfFile   = uploadFile('pdf', $pdfTypes);
$imageFile = uploadFile('image', $imageTypes);
$excelFile = uploadFile('excel', $excelTypes);

$stmt = $pdo->prepare("INSERT INTO products (name, description, price, pdf_filename, image_filename, excel_filename) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->execute([$name, $description, $price, $pdfFile, $imageFile, $excelFile]);

echo json_encode([
    "status" => "success",
    "message" => "✅ تم إضافة المنتج بنجاح",
    "data" => [
        "name" => $name,
        "description" => $description,
        "price" => $price,
        "pdf" => $pdfFile,
        "image" => $imageFile,
        "excel" => $excelFile
    ]
]);
