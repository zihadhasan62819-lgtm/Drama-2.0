<?php
require 'common/functions.php';
$err='';
if($_SERVER['REQUEST_METHOD']=='POST'){check_csrf();
 if(isset($_POST['back']))unset($_SESSION['otp_mobile']);
 elseif(isset($_POST['mobile'])){$m=mobile($_POST['mobile']);
  if(!$m)$err='সঠিক মোবাইল নম্বর দিন।';elseif(!($err=send_otp($m))){$_SESSION['otp_mobile']=$m;go('login.php');}}
 else{$m=$_SESSION['otp_mobile']??'';$r=q('SELECT * FROM otp_logs WHERE mobile=? AND expires_at>NOW() AND attempts<5',[$m])->fetch();
  if($r)q('UPDATE otp_logs SET attempts=attempts+1 WHERE id=?',[$r['id']]);
  if($r&&password_verify(trim($_POST['otp']??''),$r['otp_hash'])&&q('DELETE FROM otp_logs WHERE id=?',[$r['id']])->rowCount()){
   q('INSERT IGNORE INTO users(mobile) VALUES(?)',[$m]);session_regenerate_id(true);
   $_SESSION['uid']=q('SELECT id FROM users WHERE mobile=?',[$m])->fetchColumn();unset($_SESSION['otp_mobile'],$_SESSION['dev_otp']);go('index.php');}
  $err='OTP ভুল বা মেয়াদ শেষ।';}}
$m=$_SESSION['otp_mobile']??null;head('লগইন',false);?>
<header><?=e(APP_NAME)?></header><main><h2>যেকোনো সময় ছোট ড্রামা দেখুন</h2><form method="post"><?=csrf()?>
<?php if($m):?><p class="muted"><?=e(bn($m))?> নম্বরে কোড পাঠানো হয়েছে</p>
<?php if(OTP_DEV_MODE):?><p>টেস্ট OTP: <?=e($_SESSION['dev_otp']??'')?></p><?php endif?>
<input name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" placeholder="৬ সংখ্যার কোড (ইংরেজি সংখ্যা)"><button>যাচাই করুন</button>
<button name="back" value="1">নম্বর বদলান / আবার পাঠান</button>
<?php else:?><input name="mobile" type="tel" placeholder="01XXXXXXXXX" required><button>এগিয়ে যান</button><?php endif?>
<p class="err"><?=e($err)?></p></form></main><?php foot();
