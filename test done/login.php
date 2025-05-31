<?php
session_start();

header("Access-Control-Allow-Origin: http://192.168.2.56:3000"); // نفس IP الخاص بـ Nuxt
header("Access-Control-Allow-Credentials: true");
/* // قبل session_start()
$allowed_origins = [
    "http://localhost:3000",
    "http://192.168.2.56:3000"
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, $allowed_origins)) {
    header("Access-Control-Allow-Origin: $origin");
} */
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");


// معالجة طلب preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// بدء الجلسة
/* session_start();
 */

//session_start();


//$_SESSION['user_id'] = $user_id_from_database;
// الاتصال بقاعدة البيانات
require 'index.php'; // تأكد أن هذا الملف يحتوي على الاتصال بـ $pdo

// معالجة طلب POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // استقبال بيانات JSON
    $input = json_decode(file_get_contents("php://input"), true);

    $email = trim($input["email"] ?? '');
    $password = trim($input["password"] ?? '');

    // تحقق من صحة البيانات
    if (empty($email) || empty($password)) {
        http_response_code(400);
        echo json_encode([
            "status" => "error",
            "message" => "البريد الإلكتروني وكلمة المرور مطلوبان"
        ]);
        exit;
    }

    // جلب المستخدم من قاعدة البيانات
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // تحقق من كلمة المرور
    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"]; // تخزين المعرف في الجلسة

        http_response_code(200);
        echo json_encode([
            "status" => "success",
            "message" => "تم تسجيل الدخول بنجاح",
            "user_id" => $user["id"]
        ]);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "status" => "error",
            "message" => "بيانات الدخول غير صحيحة"
        ]);
    }
} else {
    http_response_code(405); // Method Not Allowed
    echo json_encode([
        "status" => "error",
        "message" => "الطريقة غير مدعومة"
    ]);
}
?>
