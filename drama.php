<?php
require 'common/functions.php';
$d=q('SELECT * FROM dramas WHERE id=?',[(int)($_GET['id']??0)])->fetch()?:go('index.php');
$eps=q('SELECT * FROM episodes WHERE drama_id=? ORDER BY episode_number',[$d['id']])->fetchAll();
head($d['title']);?><header><a href="index.php">‹</a> <?=e($d['title'])?></header><main>
<img class="c" src="assets/images/covers/<?=e($d['cover_image'])?>" alt=""><p class="muted"><?=nl2br(e($d['description']))?></p>
<?php if($eps):?><a class="btn" href="watch.php?id=<?=$eps[0]['id']?>">এখনই দেখুন</a><?php endif?><h3>পর্ব (<?=bn(count($eps))?>)</h3>
<?php foreach($eps as $x):?><a class="row" href="watch.php?id=<?=$x['id']?>"><span><?=bn($x['episode_number'])?>. <?=e($x['title'])?></span><span class="muted"><?=$x['is_free']?'ফ্রি':(can_watch($x)?'প্রিমিয়াম':'🔒')?></span></a><?php endforeach?></main><?php foot();
