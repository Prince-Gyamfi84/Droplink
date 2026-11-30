<?php
session_start();require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../includes/functions.php';require_role('customer');$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $pickup=trim($_POST['pickup']??'');$dest=trim($_POST['destination']??'');$parcel=trim($_POST['parcel_description']??'');$phone=trim($_POST['recipient_phone']??'');
 if(!$pickup||!$dest||!$parcel||!$phone)$error='Complete all fields.';
 else{$code=tracking_code();$st=$pdo->prepare("INSERT INTO deliveries(customer_id,tracking_code,pickup_address,destination,parcel_description,recipient_phone,fee,status) VALUES(?,?,?,?,?,?,?, 'pending')");
 $st->execute([current_user()['id'],$code,$pickup,$dest,$parcel,$phone,25.00]);set_flash("Delivery request submitted. Tracking code: {$code}");header('Location: dashboard.php');exit;}
}
$pageTitle='Request delivery';require_once __DIR__.'/../includes/header.php';?>
<h1>Request a delivery</h1><?php if($error):?><div class="error"><?=e($error)?></div><?php endif;?>
<form class="form" method="post"><label>Pickup address</label><input name="pickup" required><label>Destination address</label><input name="destination" required><label>Parcel description</label><textarea name="parcel_description" required></textarea><label>Recipient phone</label><input name="recipient_phone" required><p class="muted">Prototype delivery fee: GH₵25.00</p><button>Submit request</button></form>
<?php require_once __DIR__.'/../includes/footer.php';?>