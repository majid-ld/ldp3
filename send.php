<?php
// 1. إعداد هيدرز الأمان وحماية الهجمات عبر الموقع
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// 2. إعداد جلسة آمنة (Secure Session)
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
session_start();

// 3. التحقق من طريقة الطلب (POST Only)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Méthode non autorisée."]);
    exit;
}

// 4. حماية من معدل الطلبات المفرط (Anti-Spam Rate Limit)
if (isset($_SESSION['last_submit_time']) && (time() - $_SESSION['last_submit_time'] < 10)) {
    http_response_code(429);
    echo json_encode([
        "status" => "error", 
        "message" => "Veuillez patienter quelques secondes avant de soumettre à nouveau."
    ]);
    exit;
}

// 5. قراءة وتحليل بيانات JSON
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Données invalides."]);
    exit;
}

// 6. التحقق من CSRF Token (سيتم تمريره من الـ JS)
if (empty($data['csrf_token']) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $data['csrf_token'])) {
    http_response_code(403);
    echo json_encode(["status" => "error", "message" => "Session expirée ou requête non autorisée."]);
    exit;
}

// 7. تنظيف وتطهير المدخلات (Sanitization)
$name          = filter_var(trim($data['name'] ?? ''), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$phone         = preg_replace('/[^0-9]/', '', $data['phone'] ?? ''); // الاحتفاظ بالأرقام فقط
$wilaya        = filter_var(trim($data['wilaya'] ?? ''), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$delivery_type = filter_var(trim($data['delivery_type'] ?? ''), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$address       = filter_var(trim($data['address'] ?? ''), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$color         = filter_var(trim($data['color'] ?? ''), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$size          = filter_var(trim($data['size'] ?? ''), FILTER_SANITIZE_FULL_SPECIAL_CHARS);

// تحويل الأعداد والتأكد من أنها قيم صحيحة
$quantity      = filter_var($data['quantity'] ?? 1, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 10]]);
if ($quantity === false) { $quantity = 1; }

// 8. التحقق الصارم من صحة المدخلات (Validation)
if (empty($name) || mb_strlen($name, 'UTF-8') < 3 || mb_strlen($name, 'UTF-8') > 50) {
    echo json_encode(["status" => "error", "message" => "Veuillez entrer un nom valide (entre 3 et 50 caractères)."]);
    exit;
}

// التحقق من رقم الهاتف الجزائري (05/06/07/02) وتكون من 10 أرقام
if (!preg_match('/^(05|06|07|02)[0-9]{8}$/', $phone)) {
    echo json_encode(["status" => "error", "message" => "Veuillez entrer un numéro de téléphone algérien valide."]);
    exit;
}

if (empty($wilaya)) {
    echo json_encode(["status" => "error", "message" => "Veuillez sélectionner votre Wilaya."]);
    exit;
}

// 9. الأمان المالي (Financial Security): حساب السعر في الـ Server وليس استقباله من الـ JS
// لمنع العميل من تغيير سعر المنتج أو الشحن عبر DevTools
$product_unit_price = 3500; // قم بتحديد سعر المنتج الحقيقي هنا بالدينار

// جدول أسعار الشحن حسب الولاية (مثال)
$shipping_rates = [
    "Alger" => 400,
    "Oran" => 600,
    "Constantine" => 600,
    // اضف باقي الولايات هنا...
];

$shipping_price = $shipping_rates[$wilaya] ?? 800; // سعر افتراضي إذا لم توجد الولاية
$total_price = ($product_unit_price * $quantity) + $shipping_price;

// 10. إعداد البيانات وترحيلها لـ Webhook
$clean_data = [
    'date'          => date('Y-m-d H:i:s'),
    'name'          => $name,
    'phone'         => $phone,
    'wilaya'        => $wilaya,
    'delivery_type' => $delivery_type,
    'address'       => $address,
    'color'         => $color,
    'size'          => $size,
    'quantity'      => $quantity,
    'shipping_price'=> $shipping_price,
    'total_price'   => $total_price
];

$google_script_url = "https://script.google.com/macros/s/AKfycbzvVwtwHJE31RqcuGptl5C3BOPxFtRRnDhFjC5anVO-ta4eatKM6z0ImwAWSRdmgCviLA/exec";

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL            => $google_script_url,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode($clean_data),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    CURLOPT_SSL_VERIFYPEER => true, // تفعيل التحقق الأمن الشهادة لمنع Man-In-The-Middle
    CURLOPT_TIMEOUT        => 10    // المهلة الزمنية للاتصال
]);

$response = curl_exec($ch);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Erreur de connexion avec le serveur."]);
} else {
    $_SESSION['last_submit_time'] = time();
    echo json_encode(["status" => "success"]);
}