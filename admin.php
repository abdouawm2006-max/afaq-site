<?php
require_once __DIR__.'/config.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $action=$_POST['action']??'';
 if($action==='login'){
  csrf_check();$u=trim((string)($_POST['username']??''));$p=(string)($_POST['password']??'');
  $q=db()->prepare('SELECT * FROM admin_users WHERE username=?');$q->execute([$u]);$a=$q->fetch();
  if($a&&password_verify($p,$a['password_hash'])){session_regenerate_id(true);$_SESSION['admin_id']=$a['id'];$_SESSION['admin_username']=$a['username'];$_SESSION['csrf_token']=bin2hex(random_bytes(32));header('Location:admin.php');exit;}
  $error='اسم المستخدم أو كلمة المرور غير صحيحة.';
 }else{
  require_admin();csrf_check();
  if($action==='logout'){$_SESSION=[];session_destroy();header('Location:admin.php');exit;}
  if($action==='status'){
   $id=(int)($_POST['id']??0);$s=$_POST['status']??'';
   if($id&&in_array($s,['pending','accepted','rejected'],true)){ $q=db()->prepare('UPDATE registrations SET status=? WHERE id=?');$q->execute([$s,$id]);}
  }elseif($action==='edit'){
   $id=(int)($_POST['id']??0);
   $first=trim((string)($_POST['first_name']??'')); $last=trim((string)($_POST['last_name']??''));
   $email=strtolower(trim((string)($_POST['email']??''))); $phone=trim((string)($_POST['phone']??''));
   $faculty=trim((string)($_POST['faculty']??'')); $year=trim((string)($_POST['academic_year']??''));
   if($id&&$first!==''&&$last!==''&&filter_var($email,FILTER_VALIDATE_EMAIL)&&preg_match('/^[0-9+\\s-]{8,20}$/',$phone)&&$faculty!==''&&$year!==''){
    $q=db()->prepare('UPDATE registrations SET first_name=?,last_name=?,email=?,phone=?,faculty=?,academic_year=? WHERE id=?');
    $q->execute([$first,$last,$email,$phone,$faculty,$year,$id]);
   }
  }elseif($action==='delete'){
   $id=(int)($_POST['id']??0);$q=db()->prepare('SELECT photo_path FROM registrations WHERE id=?');$q->execute([$id]);$photo=$q->fetchColumn();
   db()->prepare('DELETE FROM registrations WHERE id=?')->execute([$id]);
   if($photo&&str_starts_with($photo,'uploads/')&&is_file(__DIR__.'/'.$photo))unlink(__DIR__.'/'.$photo);
  }elseif($action==='settings'){
   $concepts=array_slice(array_values(array_filter(array_map('trim',preg_split('/\R/u',(string)($_POST['concepts']??''))))),0,10);
   $animation=['enabled'=>isset($_POST['enabled']),'mouse_effect'=>isset($_POST['mouse']),'speed'=>max(0,min(1.5,(float)($_POST['speed']??.28)))];
   $q=db()->prepare('INSERT INTO site_settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
   $q->execute(['concepts',json_encode($concepts,JSON_UNESCAPED_UNICODE)]);
   $q->execute(['logo_animation',json_encode($animation,JSON_UNESCAPED_UNICODE)]);
  }
  header('Location:admin.php');exit;
 }
}
$in=!empty($_SESSION['admin_id']);
$rows=[];$counts=['all'=>0,'pending'=>0,'accepted'=>0,'rejected'=>0];$concepts=['الابتكار','ريادة الأعمال','الإبداع','القيادة','المعرفة','التعاون'];$anim=['enabled'=>true,'mouse_effect'=>true,'speed'=>.28];
if($in){
 foreach(db()->query('SELECT status,COUNT(*) n FROM registrations GROUP BY status') as $r)$counts[$r['status']]=(int)$r['n'];
 $counts['all']=$counts['pending']+$counts['accepted']+$counts['rejected'];
 $v=db()->query("SELECT setting_value FROM site_settings WHERE setting_key='concepts'")->fetchColumn();if($v)$concepts=json_decode($v,true)?:$concepts;
 $v=db()->query("SELECT setting_value FROM site_settings WHERE setting_key='logo_animation'")->fetchColumn();if($v)$anim=array_merge($anim,json_decode($v,true)?:[]);
 $where=[];$params=[];$status=$_GET['status']??'all';$search=trim((string)($_GET['q']??''));
 if(in_array($status,['pending','accepted','rejected'],true)){$where[]='status=?';$params[]=$status;}
 if($search!==''){$where[]='(first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR phone LIKE ?)';$like="%$search%";array_push($params,$like,$like,$like,$like);}
 $sql='SELECT * FROM registrations'.($where?' WHERE '.implode(' AND ',$where):'').' ORDER BY created_at DESC';
 $q=db()->prepare($sql);$q->execute($params);$rows=$q->fetchAll();
 $editRow=null;
 if(isset($_GET['edit'])&&(int)$_GET['edit']>0){$q=db()->prepare('SELECT * FROM registrations WHERE id=?');$q->execute([(int)$_GET['edit']]);$editRow=$q->fetch()?:null;}
}
function post_token(): string{return e($_SESSION['csrf_token']??'');}
?>
<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>إدارة آفاق</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#171c3a;color:#fff;font-family:Tahoma,Arial,sans-serif}.wrap{max-width:1250px;margin:30px auto;padding:0 16px}
header,.panel,.stat,.login{background:#222850;border:1px solid #ffffff22;border-radius:15px;padding:20px;margin-bottom:16px}header{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
h1{font-size:25px}h2{font-size:19px}input,textarea,select{max-width:100%;padding:11px;border-radius:8px;border:1px solid #ffffff40;background:#171c3a;color:white;margin:7px 0 13px}
button{border:0;border-radius:8px;padding:10px 14px;background:#f08429;color:#171c3a;font-weight:bold;cursor:pointer}.danger{background:#a83d4b;color:white}.muted{color:#c5c9da}.error{color:#ff9d9d}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}.stat strong{display:block;color:#f08429;font-size:27px;margin-top:8px}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}.table-wrap{overflow:auto}table{width:100%;min-width:900px;border-collapse:collapse}td,th{text-align:right;padding:11px;border-bottom:1px solid #ffffff22;vertical-align:middle}
form label{display:block}.inline{display:flex;gap:6px;align-items:center}.inline form{display:flex;gap:5px;align-items:center}.inline select{margin:0;width:120px}.photo{width:45px;height:45px;object-fit:cover;border-radius:50%}
.login{max-width:420px;margin:10vh auto}@media(max-width:750px){.stats{grid-template-columns:repeat(2,1fr)}.grid{grid-template-columns:1fr}}
</style></head><body><div class="wrap">
<?php if(!$in): ?><form class="login" method="post"><h1>لوحة إدارة نادي آفاق</h1><p class="muted">تسجيل دخول المسؤول</p><?php if($error):?><p class="error"><?=e($error)?></p><?php endif;?>
<input type="hidden" name="csrf_token" value="<?=post_token()?>"><input type="hidden" name="action" value="login">
<label>اسم المستخدم</label><input name="username" required autocomplete="username"><label>كلمة المرور</label><input type="password" name="password" required autocomplete="current-password"><button>دخول</button></form>
<?php else: ?>
<header><div><h1>لوحة تحكم نادي آفاق</h1><span class="muted">مرحباً <?=e($_SESSION['admin_username'])?></span></div><form method="post"><input type="hidden" name="csrf_token" value="<?=post_token()?>"><input type="hidden" name="action" value="logout"><button>تسجيل الخروج</button></form></header>
<div class="stats"><?php foreach(['all'=>'كل الطلبات','pending'=>'قيد الانتظار','accepted'=>'مقبولة','rejected'=>'مرفوضة'] as $k=>$label):?><div class="stat"><?=$label?><strong><?=$counts[$k]?></strong></div><?php endforeach;?></div>
<div class="grid">
<section class="panel"><h2>مفاهيم النادي وحركة الشعار</h2><form method="post"><input type="hidden" name="csrf_token" value="<?=post_token()?>"><input type="hidden" name="action" value="settings">
<label>المفاهيم (كل كلمة في سطر، حتى 10)</label><textarea name="concepts" rows="7" style="width:100%"><?=e(implode("\n",$concepts))?></textarea>
<label><input type="checkbox" name="enabled" <?=$anim['enabled']?'checked':''?>> تفعيل حركة الشعار</label>
<label><input type="checkbox" name="mouse" <?=$anim['mouse_effect']?'checked':''?>> تفعيل تفاعل الشعار مع الفأرة</label>
<label>سرعة الحركة: <output id="speed"><?=e((string)$anim['speed'])?></output></label><input type="range" name="speed" min="0" max="1.5" step=".05" value="<?=e((string)$anim['speed'])?>" oninput="document.getElementById('speed').value=this.value"><button>حفظ الإعدادات</button></form></section>
<section class="panel"><h2>البحث والتصفية</h2><form method="get"><label>بحث بالاسم أو البريد أو الهاتف</label><input name="q" value="<?=e($search??'')?>" placeholder="بحث..."><label>الحالة</label><select name="status"><option value="all">الكل</option><?php foreach(['pending'=>'قيد الانتظار','accepted'=>'مقبول','rejected'=>'مرفوض'] as $k=>$v):?><option value="<?=$k?>" <?=($status??'')===$k?'selected':''?>><?=$v?></option><?php endforeach;?></select><button>تطبيق</button></form></section></div>
<?php if($editRow): ?>
<section class="panel"><h2>تعديل طلب التسجيل #<?=(int)$editRow['id']?></h2>
<form method="post" class="grid"><input type="hidden" name="csrf_token" value="<?=post_token()?>"><input type="hidden" name="action" value="edit"><input type="hidden" name="id" value="<?=(int)$editRow['id']?>">
<label>الاسم الأول<input name="first_name" required value="<?=e($editRow['first_name'])?>"></label>
<label>اللقب<input name="last_name" required value="<?=e($editRow['last_name'])?>"></label>
<label>البريد الإلكتروني<input type="email" name="email" required value="<?=e($editRow['email'])?>"></label>
<label>الهاتف<input name="phone" required value="<?=e($editRow['phone'])?>"></label>
<label>الكلية<input name="faculty" required value="<?=e($editRow['faculty'])?>"></label>
<label>السنة الدراسية<input name="academic_year" required value="<?=e($editRow['academic_year'])?>"></label>
<div><button>حفظ التعديلات</button> <a href="admin.php">إلغاء</a></div></form></section>
<?php endif; ?>
<section class="panel"><h2>طلبات التسجيل (<?=count($rows)?>)</h2><div class="table-wrap"><table><thead><tr><th>#</th><th>الاسم</th><th>البريد</th><th>الهاتف</th><th>الكلية</th><th>السنة</th><th>الصورة</th><th>الحالة</th><th>إجراء</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><?=$r['id']?></td><td><?=e($r['first_name'].' '.$r['last_name'])?></td><td><?=e($r['email'])?></td><td><?=e($r['phone'])?></td><td><?=e($r['faculty'])?></td><td><?=e($r['academic_year'])?></td><td><?php if($r['photo_path']):?><a href="<?=e($r['photo_path'])?>" target="_blank"><img class="photo" src="<?=e($r['photo_path'])?>" alt="الصورة"></a><?php else:?>—<?php endif;?></td><td><?=['pending'=>'قيد الانتظار','accepted'=>'مقبول','rejected'=>'مرفوض'][$r['status']]?></td><td><div class="inline">
<a href="admin.php?edit=<?=(int)$r['id']?>" style="color:#f08429">تعديل</a>
<form method="post"><input type="hidden" name="csrf_token" value="<?=post_token()?>"><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?=$r['id']?>"><select name="status"><option value="pending" <?=$r['status']==='pending'?'selected':''?>>انتظار</option><option value="accepted" <?=$r['status']==='accepted'?'selected':''?>>قبول</option><option value="rejected" <?=$r['status']==='rejected'?'selected':''?>>رفض</option></select><button>حفظ</button></form>
<form method="post" onsubmit="return confirm('حذف الطلب نهائياً؟')"><input type="hidden" name="csrf_token" value="<?=post_token()?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="danger">حذف</button></form></div></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="9">لا توجد طلبات.</td></tr><?php endif;?></tbody></table></div></section>
<?php endif;?></div></body></html>
