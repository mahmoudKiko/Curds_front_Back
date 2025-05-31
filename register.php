<?php


require 'ip.php';
    header("Access-Control-Allow-Methods: POST, OPTIONS");

header('Content-Type: application/json');


// إعداد ترويسات CORS
/* header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS"); */

// دعم طلب preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200); // يجب أن يرجع OK
    exit;
}
require 'ip.php';
require 'index.php'; // أبقه بعد ترويسات CORS



if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // جلب البيانات من JSON Body
    $input = json_decode(file_get_contents("php://input"), true);

    $name = trim($input["name"] ?? '');
    $email = trim($input["email"] ?? '');
    $password_raw = $input["password"] ?? '';

    // التحقق من أن كل الحقول موجودة
    if (empty($name) || empty($email) || empty($password_raw)) {
        http_response_code(400);
        echo json_encode([
            "status" => "error",
            "message" => "جميع الحقول مطلوبة: الاسم، الإيميل، كلمة المرور"
        ]);
        exit;
    }

    // تحقق من تكرار البريد
    $checkStmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $checkStmt->execute([$email]);

    if ($checkStmt->rowCount() > 0) {
        http_response_code(409); // Conflict
        echo json_encode([
            "status" => "error",
            "message" => "البريد الإلكتروني مسجل بالفعل"
        ]);
        exit;
    }

    // تشفير كلمة المرور وإدخال المستخدم
    $password = password_hash($password_raw, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $password]);

    http_response_code(201); // Created
    echo json_encode([
        "status" => "success",
        "message" => "تم التسجيل بنجاح"
    ]);
} else {
    http_response_code(405); // Method Not Allowed
    echo json_encode([
        "status" => "error",
        "message" => "الطريقة غير مدعومة"
    ]);
}
?>
