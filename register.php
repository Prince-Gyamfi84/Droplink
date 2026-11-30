<?php
session_start(); require_once __DIR__.'/../config/database.php'; require_once __DIR__.'/../includes/functions.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $name=trim($_POST['name']??''); $email=filter_var(trim($_POST['email']??''),FILTER_VALIDATE_EMAIL);
 $phone=trim($_POST['phone']??''); $password=$_POST['password']??'';
 if (!$name || !$email || !$phone || strlen($password)<8) $error='Enter all fields and use a password of at least 8 characters.';
 else {
  try {$st=$pdo->prepare("INSERT INTO users(name,email,phone,password_hash,role) VALUES(?,?,?,?, 'customer')");
   $st->execute([$name,$email,$phone,password_hash($password,PASSWORD_DEFAULT)]);
   set_flash('Account created. You can now sign in.'); header('Location: login.php'); exit;
  } catch(PDOException $e){$error='That email address is already registered.';}
 }
}
$pageTitle='Create account'; require_once __DIR__.'/../includes/header.php'; ?>
<h1>Create customer account</h1><?php if($error):?><div class="error"><?=e($error)?></div><?php endif;?>
<form class="form" method="post"><label>Full name</label><input name="name" required><label>Email</label><input type="email" name="email" required><label>Phone</label><input name="phone" required><label>Password (minimum 8 characters)</label><input type="password" name="password" minlength="8" required><p><button>Create account</button></p></form>
<?php require_once __DIR__.'/../includes/footer.php'; ?>