<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/functions.php';
$user = current_user();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle ?? 'DropLink') ?></title><link rel="stylesheet" href="assets/style.css"></head><body>
<header class="topbar"><a class="brand" href="index.php">Drop<span>Link</span></a>
<nav><a href="track.php">Track delivery</a>
<?php if ($user): ?>
<a href="dashboard.php">Dashboard</a><a href="logout.php">Logout (<?= e($user['name']) ?>)</a>
<?php else: ?><a href="login.php">Login</a><a href="register.php">Create account</a><?php endif; ?>
</nav></header><main class="container">
<?php if ($msg = flash()): ?><div class="notice"><?= e($msg) ?></div><?php endif; ?>
