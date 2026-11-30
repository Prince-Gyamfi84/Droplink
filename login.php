<?php
session_start(); require_once __DIR__.'/../config/database.php'; require_once __DIR__.'/../includes/functions.php'; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $st=$pdo->prepare('SELECT id,name,email,password_hash,role FROM users WHERE email=?');$st->execute([trim($_POST['email']??'')]);$u=$st->fetch();
 if($u && password_verify($_POST['password']??'',$u['password_hash'])){unset($u['password_hash']);$_SESSION['user']=$u;header('Location: dashboard.php');exit;}
 $error='Invalid email or password.';
}
$pageTitle='Login';require_once __DIR__.'/../includes/header.php';?>
<h1>Sign in</h1><?php if($error):?><div class="error"><?=e($error)?></div><?php endif;?>
<form class="form" method="post"><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><p><button>Login</button></p></form>
<?php require_once __DIR__.'/../includes/footer.php';?>