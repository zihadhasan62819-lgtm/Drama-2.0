<?php
require 'common/functions.php';
$x=q('SELECT * FROM episodes WHERE id=?',[(int)($_GET['id']??0)])->fetch()?:go('index.php');
if(!can_watch($x)){need_user();go('subscription.php');}
$src='';
if($x['video_provider']=='youtube')$src='https://www.youtube.com/embed/'.$x['video_id'].'?playsinline=1&autoplay=1';
elseif(BUNNY_LIBRARY&&BUNNY_TOKEN_KEY){$exp=time()+7200;
 $src='https://iframe.mediadelivery.net/embed/'.BUNNY_LIBRARY.'/'.$x['video_id'].'?token='.hash('sha256',BUNNY_TOKEN_KEY.$x['video_id'].$exp)."&expires=$exp&autoplay=true";}
function ep($x,$dir){[$op,$o]=$dir>0?['>','ASC']:['<','DESC'];return q("SELECT id FROM episodes WHERE drama_id=? AND episode_number $op ? ORDER BY episode_number $o LIMIT 1",[$x['drama_id'],$x['episode_number']])->fetchColumn();}
head($x['title'],false);?><header><a href="drama.php?id=<?=$x['drama_id']?>">‹</a> পর্ব <?=bn($x['episode_number'])?></header>
<?php if($src):?><iframe src="<?=e($src)?>" style="width:100%;height:75dvh;border:0;background:#000" allow="autoplay;fullscreen;picture-in-picture;encrypted-media" allowfullscreen></iframe>
<?php else:?><main class="err">ভিডিও সার্ভিস সেট করা হয়নি।</main><?php endif?>
<main style="display:flex;gap:10px"><?php if($p=ep($x,-1)):?><a class="btn" href="?id=<?=$p?>">আগের পর্ব</a><?php endif;if($n=ep($x,1)):?><a class="btn" href="?id=<?=$n?>">পরের পর্ব</a><?php endif?></main><?php foot();
