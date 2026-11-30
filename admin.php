<?php
session_start();require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../includes/functions.php';require_role('admin');
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['assign'])){
 $id=(int)$_POST['delivery_id'];$rid=(int)$_POST['rider_id'];
 $pdo->beginTransaction();$q=$pdo->prepare("UPDATE deliveries SET rider_id=?,status='assigned' WHERE id=? AND status='pending'");$q->execute([$rid,$id]);
 if($q->rowCount()){$pdo->prepare("INSERT INTO delivery_updates(delivery_id,status,note,updated_by) VALUES(?,'assigned','Rider assigned',?)")->execute([$id,current_user()['id']]);}
 $pdo->commit();set_flash('Assignment saved (if the delivery was still pending).');header('Location: admin.php');exit;
}
$rows=$pdo->query("SELECT d.*,u.name customer,r.name rider FROM deliveries d JOIN users u ON u.id=d.customer_id LEFT JOIN users r ON r.id=d.rider_id ORDER BY d.created_at DESC")->fetchAll();
$riders=$pdo->query("SELECT id,name FROM users WHERE role='rider' AND is_active=1")->fetchAll();
$pageTitle='Admin dashboard';require_once __DIR__.'/../includes/header.php';?>
<h1>Administrator dashboard</h1><div class="grid"><div class="card"><div class="muted">Total deliveries</div><div class="stat"><?=count($rows)?></div></div><div class="card"><div class="muted">Registered riders</div><div class="stat"><?=count($riders)?></div></div></div><h2>Manage deliveries</h2>
<div class="table-wrap"><table><tr><th>Tracking</th><th>Customer</th><th>Route</th><th>Status</th><th>Rider / assign</th></tr>
<?php foreach($rows as $r):?><tr><td><?=e($r['tracking_code'])?></td><td><?=e($r['customer'])?></td><td><?=e($r['pickup_address'])?> → <?=e($r['destination'])?></td><td><?=e($r['status'])?></td><td><?php if($r['status']==='pending' && $riders):?><form method="post"><input type="hidden" name="delivery_id" value="<?=$r['id']?>"><select name="rider_id"><?php foreach($riders as $rd):?><option value="<?=$rd['id']?>"><?=e($rd['name'])?></option><?php endforeach;?></select><button name="assign" value="1">Assign</button></form><?php else:?><?=e($r['rider']??'—')?><?php endif;?></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="5">No delivery requests.</td></tr><?php endif;?></table></div>
<?php require_once __DIR__.'/../includes/footer.php';?>