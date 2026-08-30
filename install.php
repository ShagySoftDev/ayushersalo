<?php
/** Run once after importing database/beauty_salon.sql to create the requested demo accounts. */
require 'includes/functions.php';
try {
    $pdo=db(); $pdo->beginTransaction();
    $create=function(string $name,string $email,string $password,string $role) use($pdo): int { $q=$pdo->prepare('SELECT id FROM users WHERE email=?');$q->execute([$email]);$id=$q->fetchColumn();if($id)return (int)$id;$pdo->prepare('INSERT INTO users(full_name,email,password_hash,role)VALUES(?,?,?,?)')->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role]);return (int)$pdo->lastInsertId(); };
    $admin=$create('admin','admin@beautysalon.com','admin','admin');$pdo->prepare('INSERT IGNORE INTO administrators(user_id)VALUES(?)')->execute([$admin]);
    $customer=$create('Demo Customer','customer@example.com','Customer@12345','customer');$pdo->prepare('INSERT IGNORE INTO customers(user_id,phone,preferences)VALUES(?,?,?)')->execute([$customer,'08000000000','Prefers weekday appointments']);
    $pdo->commit();$message='Demo accounts created or already exist. Delete install.php after use.';
} catch(Throwable $e){if(isset($pdo)&&$pdo->inTransaction())$pdo->rollBack();$message='Installation could not finish. Confirm database configuration and imported schema.';}
$title='Install demo accounts';require 'includes/header.php';?><h1>Local setup</h1><div class="panel"><p><?=e($message)?></p><p>Admin username: <strong>admin</strong><br>Admin password: <strong>admin</strong><br>Customer: <strong>customer@example.com</strong></p><p><a class="btn" href="login.php">Go to login</a></p></div><?php require 'includes/footer.php'; ?>
