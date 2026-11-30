<?php
session_start();
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
require_role('customer');
$secretKey=getenv('PAYSTACK_SECRET_KEY')?:'';
$error='';
$deliveryId=(int)($_GET['delivery_id']??$_POST['delivery_id']??0);
$q=$pdo->prepare('SELECT * FROM deliveries WHERE id=? AND customer_id=?');
$q->execute([$deliveryId,current_user()['id']]);
$delivery=$q->fetch();
if(!$delivery){http_response_code(404);exit('Delivery not found.');}
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!$secretKey){$error='Paystack test secret key is not configured.';}
 elseif(!function_exists('curl_init')){$error='PHP cURL extension is required. Enable extension=curl in php.ini and restart Apache.';}
 else{
  $reference='DL'.bin2hex(random_bytes(10));
  $amount=(int)round(((float)$delivery['fee'])*100);
  $payload=['email'=>current_user()['email'],'amount'=>$amount,'reference'=>$reference,
   'callback_url'=>'http://localhost/DropLink/public/payment_callback.php'];
  $ch=curl_init('https://api.paystack.co/transaction/initialize');
  curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,
   CURLOPT_HTTPHEADER=>['Authorization: Bearer '.$secretKey,'Content-Type: application/json'],
   CURLOPT_POSTFIELDS=>json_encode($payload),CURLOPT_TIMEOUT=>20]);
  $response=curl_exec($ch);$http=curl_getinfo($ch,CURLINFO_HTTP_CODE);$curlError=curl_error($ch);curl_close($ch);
  $data=json_decode((string)$response,true);
  if($curlError||$http>=400||empty($data['status'])||empty($data['data']['authorization_url'])){
   $error='Could not initialize Paystack checkout. Check test keys, internet and PHP cURL. '.$curlError;
  }else{
   $ins=$pdo->prepare("INSERT INTO payments(delivery_id,reference,amount_pesewas,status) VALUES(?,?,?,'initialized')");
   $ins->execute([$deliveryId,$reference,$amount]);
   $pdo->prepare("UPDATE deliveries SET payment_status='pending' WHERE id=?")->execute([$deliveryId]);
   header('Location: '.$data['data']['authorization_url']);exit;
  }
 }
}
$pageTitle='Pay delivery fee';require_once __DIR__.'/../includes/header.php';?>
<h1>Pay delivery fee</h1><section class="panel">
<p><b>Tracking code:</b> <?=e($delivery['tracking_code'])?></p>
<p><b>Amount:</b> GH₵ <?=number_format((float)$delivery['fee'],2)?></p>
<p><b>Payment status:</b> <?=e($delivery['payment_status'])?></p>
<?php if($error):?><div class="error"><?=e($error)?></div><?php endif;?>
<form method="post"><input type="hidden" name="delivery_id" value="<?=$deliveryId?>"><button>Continue to Paystack test checkout</button></form>
<p class="muted small">Use test credentials and test payment details only. No live charge is intended.</p>
</section><?php require_once __DIR__.'/../includes/footer.php';?>