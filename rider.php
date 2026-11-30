<?php
session_start();require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../includes/functions.php';require_role('rider');$u=current_user();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $id=(int)$_POST['delivery_id'];$to=$_POST['status']??'';$q=$pdo->prepare('SELECT status FROM deliveries WHERE id=? AND rider_id=?');$q->execute([$id,$u['id']]);$d=$q->fetch();
 if($d && allowed_status_transition($d['status'],$to)){
  $pdo->beginTransaction();$pdo->prepare('UPDATE deliveries SET status=? WHERE id=?')->execute([$to,$id]);
  $pdo->prepare('INSERT INTO delivery_updates(delivery_id,status,note,updated_by) VALUES(?,?,?,?)')->execute([$id,$to,'Status updated by rider',$u['id']]);$pdo->commit();set_flash('Delivery status updated.');
 }else set_flash('That status change is not allowed.');
 header('Location: rider.php');exit;
}
$q=$pdo->prepare('SELECT * FROM deliveries WHERE rider_id=? ORDER BY created_at DESC');$q->execute([$u['id']]);$rows=$q->fetchAll();
$pageTitle='Rider dashboard';require_once __DIR__.'/../includes/header.php';?>
<h1>Rider dashboard</h1><p>Assigned jobs and delivery status updates.</p><div class="grid">
<?php foreach($rows as $r):?><div class="card"><h3><?=e($r['tracking_code'])?></h3><p><b>Pickup:</b> <?=e($r['pickup_address'])?></p><p><b>Destination:</b> <?=e($r['destination'])?></p><p>Status: <span class="pill"><?=e($r['status'])?></span></p>
<?php $next=['assigned'=>'picked_up','picked_up'=>'in_transit','in_transit'=>'delivered'][$r['status']]??null;if($next):?><form method="post"><input type="hidden" name="delivery_id" value="<?=$r['id']?>"><input type="hidden" name="status" value="<?=$next?>"><button>Mark <?=e(str_replace('_',' ',$next))?></button></form><?php endif;?></div><?php endforeach;?>
<?php if(!$rows):?><div class="card">No jobs assigned yet.</div><?php endif;?></div>
<?php require_once __DIR__.'/../includes/footer.php';?>