<?php
require_once __DIR__.'/config.php'; header('Content-Type: application/json; charset=utf-8');
try{
 $rows=db()->query("SELECT setting_key,setting_value FROM site_settings WHERE setting_key IN ('concepts','logo_animation')")->fetchAll();
 $out=[]; foreach($rows as $r)$out[$r['setting_key']]=json_decode($r['setting_value'],true);
 echo json_encode($out,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}catch(Throwable $e){http_response_code(500);echo '{"error":"Settings unavailable"}';}
