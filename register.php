<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
function respond(int $status, array $data): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(405, ['ok' => false, 'message' => 'طريقة الطلب غير مسموحة.']);

// Honeypot field: real visitors should leave it empty.
if (!empty($_POST['website'])) respond(200, ['ok' => true, 'message' => 'تم استلام طلبك بنجاح.']);

$first = trim((string)($_POST['firstName'] ?? ''));
$last = trim((string)($_POST['lastName'] ?? ''));
$email = strtolower(trim((string)($_POST['email'] ?? '')));
$phone = trim((string)($_POST['phone'] ?? ''));
$faculty = trim((string)($_POST['faculty'] ?? ''));
$year = trim((string)($_POST['academicYear'] ?? ''));

if ($first === '' || mb_strlen($first) > 80 || $last === '' || mb_strlen($last) > 80) {
    respond(422, ['ok' => false, 'message' => 'يرجى إدخال الاسم واللقب بشكل صحيح.']);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
    respond(422, ['ok' => false, 'message' => 'البريد الإلكتروني غير صحيح.']);
}
if (!preg_match('/^[0-9+\s-]{8,20}$/', $phone)) {
    respond(422, ['ok' => false, 'message' => 'رقم الهاتف غير صحيح.']);
}
$allowedFaculties = ['التسويق الرقمي','صناعة المحتوى','ريادة الأعمال والمؤسسات الناشئة','التجارة الإلكترونية','البحث العلمي وتحليل البيانات','المهارات الناعمة'];
$allowedYears = ['السنة الأولى','السنة الثانية','السنة الثالثة','السنة الرابعة','السنة الخامسة','ماستر 1','ماستر 2','دكتوراه'];
if (!in_array($faculty, $allowedFaculties, true) || !in_array($year, $allowedYears, true)) {
    respond(422, ['ok' => false, 'message' => 'يرجى اختيار مجال الاهتمام والسنة الدراسية من القائمة.']);
}

$photoPath = null;
if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['photo'];
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) {
        respond(422, ['ok' => false, 'message' => 'تعذر رفع الصورة أو أن حجمها يتجاوز 5 ميغابايت.']);
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($extensions[$mime]) || @getimagesize($file['tmp_name']) === false) {
        respond(422, ['ok' => false, 'message' => 'صيغة الصورة غير مدعومة. استخدم JPG أو PNG أو WEBP.']);
    }
    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        respond(500, ['ok' => false, 'message' => 'تعذر تجهيز مجلد رفع الصور.']);
    }
    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    if (!move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $filename)) {
        respond(500, ['ok' => false, 'message' => 'فشل حفظ الصورة.']);
    }
    $photoPath = 'uploads/' . $filename;
}

try {
    $stmt = db()->prepare('INSERT INTO registrations (first_name,last_name,email,phone,faculty,academic_year,photo_path) VALUES (?,?,?,?,?,?,?)');
    $stmt->execute([$first, $last, $email, $phone, $faculty, $year, $photoPath]);
    respond(201, ['ok' => true, 'message' => 'تم إرسال طلبك بنجاح! سيقوم فريق النادي بمراجعته.']);
} catch (PDOException $ex) {
    if ($photoPath && is_file(__DIR__ . '/' . $photoPath)) @unlink(__DIR__ . '/' . $photoPath);
    if ($ex->getCode() === '23000') respond(409, ['ok' => false, 'message' => 'هذا البريد الإلكتروني مسجل من قبل.']);
    error_log((string)$ex);
    respond(500, ['ok' => false, 'message' => 'حدث خطأ أثناء حفظ الطلب. حاول لاحقاً.']);
}
