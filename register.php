<?php
require_once __DIR__.'/config.php';
function back(string $msg,bool $ok=false): never {
 $_SESSION['form_message']=['text'=>$msg,'ok'=>$ok]; header('Location: index.php#register'); exit;
}
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location:index.php#register');exit;}
if(!empty($_POST['website'])) back('تعذّر إرسال الطلب.');
csrf_check();
$f=trim((string)($_POST['firstName']??'')); $l=trim((string)($_POST['lastName']??''));
$email=strtolower(trim((string)($_POST['email']??''))); $phone=trim((string)($_POST['phone']??''));
$faculty=trim((string)($_POST['faculty']??'')); $year=trim((string)($_POST['academicYear']??''));
if($f===''||$l===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||!preg_match('/^[0-9+\s-]{8,20}$/',$phone)||$faculty===''||$year==='') back('يرجى التحقق من جميع الحقول المطلوبة.');
$photo=null;
if(isset($_FILES['photo'])&&$_FILES['photo']['error']!==UPLOAD_ERR_NO_FILE){
 $u=$_FILES['photo']; if($u['error']!==UPLOAD_ERR_OK||$u['size']>5*1024*1024) back('الصورة غير صالحة أو يتجاوز حجمها 5 ميغابايت.');
 $mime=(new finfo(FILEINFO_MIME_TYPE))->file($u['tmp_name']); $types=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
 if(!isset($types[$mime])) back('استخدم صورة JPG أو PNG أو WEBP.');
 if(!is_dir(__DIR__.'/uploads')) mkdir(__DIR__.'/uploads',0750,true);
 $name=bin2hex(random_bytes(16)).'.'.$types[$mime];
 if(!move_uploaded_file($u['tmp_name'],__DIR__.'/uploads/'.$name)) back('تعذّر حفظ الصورة.');
 $photo='uploads/'.$name;
}
try{
 $q=db()->prepare('INSERT INTO registrations(first_name,last_name,email,phone,faculty,academic_year,photo_path) VALUES(?,?,?,?,?,?,?)');
 $q->execute([$f,$l,$email,$phone,$faculty,$year,$photo]); back('تم استلام طلبك بنجاح. شكراً لاهتمامك بنادي آفاق!',true);
}catch(PDOException $x){
 if($photo&&is_file(__DIR__.'/'.$photo)) unlink(__DIR__.'/'.$photo);
 if($x->getCode()==='23000') back('هذا البريد الإلكتروني مسجّل من قبل.');
 error_log($x->getMessage()); back('حدث خطأ أثناء حفظ الطلب. حاول لاحقاً.');
}
