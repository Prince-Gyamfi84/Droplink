<?php
session_start();require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../includes/functions.php';require_login();$u=current_user();
if($u['role']==='admin'){header('Location: admin.php');exit;}
if($u['role']==='rider'){header('Location: rider.php');exit;}
$st=$pdo->prepare('SELECT * FROM deliveries WHERE customer_id=? ORDER BY created_at DESC');$st->execute([$u['id']]);$rows=$st->fetchAll();
$pageTitle='Customer dashboard';require_once __DIR__.'/../includes/header.php';?>
<h1>Welcome, <?=e($u['name'])?></h1><p><a class="btn" href="new_delivery.php">+ Request a delivery</a></p><h2>Your deliveries</h2>
<div class="table-wrap"><table><tr><th>Tracking code</th><th>Destination</th><th>Fee</th><th>Status</th><th></th></tr>
<?php foreach($rows as $r):?><tr><td><?=e($r['tracking_code'])?></td><td><?=e($r['destination'])?></td><td>GH₵ <?=number_format((float)$r['fee'],2)?></td><td><span class="pill"><?=e($r['status'])?></span></td><td><a href="track.php?code=<?=e($r['tracking_code'])?>">Details</a> · <a href="payment.php?delivery_id=<?=$r['id']?>">Pay</a></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="5">No deliveries yet.</td></tr><?php endif;?></table></div>
<?php require_once __DIR__.'/../includes/footer.php';?>