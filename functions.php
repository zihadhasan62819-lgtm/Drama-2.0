<?php
require __DIR__.'/config.php';
date_default_timezone_set('Asia/Dhaka');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]);
session_start();
function db($name=DB_NAME){static $p=[]; return $p[$name]??=new PDO('mysql:host='.DB_HOST.($name?";dbname=$name":'').';charset=utf8mb4',DB_USER,DB_PASS,
 [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::MYSQL_ATTR_INIT_COMMAND=>"SET time_zone='+06:00'"]);}
function q($sql,$a=[]){$s=db()->prepare($sql);$s->execute($a);return $s;}
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function bn($v){return strtr((string)$v,['0'=>'০','1'=>'১','2'=>'২','3'=>'৩','4'=>'৪','5'=>'৫','6'=>'৬','7'=>'৭','8'=>'৮','9'=>'৯']);}
function go($u){header("Location: $u");exit;}
function csrf(){$_SESSION['csrf']??=bin2hex(random_bytes(32));return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';}
function check_csrf(){if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(403);exit('পেজটি রিফ্রেশ করে আবার চেষ্টা করুন।');}}
function mobile($v){$v=strtr($v,array_combine(['০','১','২','৩','৪','৫','৬','৭','৮','৯'],range(0,9)));$v=preg_replace('/\D/','',$v);
 $v=preg_replace('/^880/','0',$v);if(strlen($v)==10&&$v[0]=='1')$v="0$v";return preg_match('/^01[3-9]\d{8}$/',$v)?$v:null;}
// $max বারের বেশি হলে false
function allow($key,$max,$sec){q('DELETE FROM attempts WHERE created_at<NOW()-INTERVAL 1 DAY');
 if(q("SELECT COUNT(*) FROM attempts WHERE k=? AND created_at>NOW()-INTERVAL $sec SECOND",[$key])->fetchColumn()>=$max)return false;
 q('INSERT INTO attempts(k) VALUES(?)',[$key]);return true;}
function send_otp($m){
 if(!OTP_DEV_MODE&&(!SMS_URL||!SMS_SUCCESS))return 'SMS গেটওয়ে এখনো সেট করা হয়নি।';
 if(!allow("cool$m",1,60))return '১ মিনিট পর আবার চেষ্টা করুন।';
 if(!allow("otp$m",5,86400)||!allow('ip'.$_SERVER['REMOTE_ADDR'],20,3600))return 'অনেকবার চেষ্টা হয়েছে। পরে আবার চেষ্টা করুন।';
 $otp=(string)random_int(100000,999999);
 if(OTP_DEV_MODE)$_SESSION['dev_otp']=$otp;else{
  $c=curl_init(strtr(SMS_URL,['{mobile}'=>"88$m",'{message}'=>rawurlencode(APP_NAME." OTP: $otp (৫ মিনিট)")]));
  curl_setopt_array($c,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>15]);$r=curl_exec($c);
  if($r===false||curl_getinfo($c,CURLINFO_HTTP_CODE)!=200||!str_contains($r,SMS_SUCCESS))return 'OTP পাঠানো যায়নি। একটু পরে চেষ্টা করুন।';}
 q('DELETE FROM otp_logs WHERE mobile=?',[$m]);
 q('INSERT INTO otp_logs(mobile,otp_hash,expires_at) VALUES(?,?,NOW()+INTERVAL 5 MINUTE)',[$m,password_hash($otp,PASSWORD_DEFAULT)]);
 return null;}
function user(){if(empty($_SESSION['uid']))return null;return q("SELECT * FROM users WHERE id=? AND status=1",[$_SESSION['uid']])->fetch()?:null;}
function need_user(){return user()??go('login.php');}
function can_watch($ep){if($ep['is_free'])return true;$u=user();
 return $u&&q("SELECT 1 FROM subscriptions WHERE user_id=? AND status IN('trial','active','cancelled') AND current_period_end>NOW()",[$u['id']])->fetchColumn();}
function head($title,$nav=true){$GLOBALS['nav']=$nav;?><!doctype html><html lang="bn"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><title><?=e($title)?></title>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
<style>*{box-sizing:border-box;margin:0;-webkit-tap-highlight-color:transparent}
body{background:#121314;color:#fff;font:14px/1.6 'Hind Siliguri',system-ui,sans-serif;max-width:480px;margin:auto;min-height:100dvh;padding-bottom:calc(76px + env(safe-area-inset-bottom))}
a{color:inherit;text-decoration:none}header{position:sticky;top:0;z-index:2;background:#121314;padding:calc(12px + env(safe-area-inset-top)) 16px 12px;font-size:20px;font-weight:700}
main{padding:0 16px}.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}img.c{width:100%;aspect-ratio:3/4;object-fit:cover;border-radius:10px;background:#1c1d1f;display:block}
.tabs{display:flex;gap:20px;overflow-x:auto;white-space:nowrap;margin-bottom:12px;border-bottom:1px solid #2a2b2e}.tabs a{color:#a1a4aa;padding:8px 0}.tabs a.on{color:#fff;border-bottom:3px solid #ff2d55}
input,select,textarea{width:100%;height:52px;background:#1c1d1f;color:#fff;border:1px solid #333;border-radius:10px;padding:0 14px;font:16px inherit;margin:6px 0}
button,.btn{display:block;width:100%;min-height:52px;line-height:52px;text-align:center;background:#ff2d55;color:#fff;border:0;border-radius:12px;font:600 16px 'Hind Siliguri',sans-serif;margin:10px 0}
.row{display:flex;justify-content:space-between;gap:12px;padding:14px 0;border-bottom:1px solid #26282b}.err{color:#ef4444}.muted{color:#a1a4aa}
nav{position:fixed;bottom:0;left:0;right:0;max-width:480px;margin:auto;display:flex;background:#0e0f10;padding-bottom:env(safe-area-inset-bottom)}nav a{flex:1;text-align:center;padding:16px 0}</style></head><body><?php }
function foot(){if($GLOBALS['nav'])echo '<nav><a href="index.php">হোম</a><a href="subscription.php">প্ল্যান</a><a href="'.(user()?'logout.php">লগআউট':'login.php">লগইন').'</a></nav>';echo '</body></html>';}
