<?php
// Run in terminal: php create_admin.php
if(PHP_SAPI!=='cli'){http_response_code(403);exit("CLI only\n");}
require_once __DIR__.'/config.php';
echo "Admin username: "; $u=trim((string)fgets(STDIN));
echo "Admin password (12+ characters): "; $p=trim((string)fgets(STDIN));
if(!preg_match('/^[A-Za-z0-9_.-]{3,60}$/',$u)||strlen($p)<12)exit("Invalid username/password.\n");
$q=db()->prepare('INSERT INTO admin_users(username,password_hash) VALUES(?,?)');
$q->execute([$u,password_hash($p,PASSWORD_DEFAULT)]); echo "Admin created.\n";
