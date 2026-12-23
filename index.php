<?php
require 'common/functions.php';
$cat=(int)($_GET['cat']??0);$s=trim($_GET['q']??'');
$rows=q('SELECT * FROM dramas WHERE (?=0 OR category_id=?) AND title LIKE ? ORDER BY created_at DESC,id DESC',[$cat,$cat,"%$s%"])->fetchAll();
head(APP_NAME);?><header><?=e(APP_NAME)?></header><main>
<form><input type="search" name="q" value="<?=e($s)?>" placeholder="ড্রামা খুঁজুন"></form>
<div class="tabs"><a href="index.php" class="<?=$cat?'':'on'?>">সব</a><?php foreach(q('SELECT * FROM categories ORDER BY name') as $c):?>
<a href="?cat=<?=$c['id']?>" class="<?=$cat==$c['id']?'on':''?>"><?=e($c['name'])?></a><?php endforeach?></div>
<div class="grid"><?php foreach($rows as $d):?><a href="drama.php?id=<?=$d['id']?>"><img class="c" loading="lazy" src="assets/images/covers/<?=e($d['cover_image'])?>" alt="<?=e($d['title'])?>"></a><?php endforeach?></div>
<?php if(!$rows):?><p class="muted">এখনো কোনো ড্রামা নেই।</p><?php endif?></main><?php foot();
