<?php
session_start();
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
require_role('customer');
$secretKey=getenv('PAYSTACK_SECRET_KEY')?:'';
$reference=trim($_GET['reference']??'');
if(!$secretKey||!$reference||!function_exists('curl_init')){set_flash('Payment could not be verified. Check Paystack configuration.');header('Location: dashboard.php');exit;}
$q=$pdo->prepare('SELECT p.*,d.customer_id FROM payments p JOIN deliveries d ON d.id=p.delivery_id WHERE p.reference=? AND d.customer_id=?');
$q->execute([$reference,current_user()['id']]);$payment=$q->fetch();
if(!$payment){http_response_code(404);exit('Payment reference not found.');}
$ch=curl_init('https://api.paystack.co/transaction/verify/'.rawurlencode($reference));
curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_HTTPHEADER=>['Authorization: Bearer '.$secretKey],CURLOPT_TIMEOUT=>20]);
$response=curl_exec($ch);$http=curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);
$data=json_decode((string)$response,true);
$success=$http<400&&!empty($data['status'])&&($data['data']['status']??'')==='success'
 &&(int)($data['data']['amount']??0)===(int)$payment['amount_pesewas'];
if($success){
 $pdo->beginTransaction();
 $pdo->prepare("UPDATE payments SET status='success',verified_at=NOW() WHERE id=?")->execute([$payment['id']]);
 $pdo->prepare("UPDATE deliveries SET payment_status='paid' WHERE id=?")->execute([$payment['delivery_id']]);
 $pdo->commit();set_flash('Paystack test payment verified successfully.');
}else{
 $pdo->prepare("UPDATE payments SET status='failed' WHERE id=?")->execute([$payment['id']]);
 $pdo->prepare("UPDATE deliveries SET payment_status='failed' WHERE id=?")->execute([$payment['delivery_id']]);
 set_flash('Payment was not verified as successful.');
}
header('Location: dashboard.php');exit;
