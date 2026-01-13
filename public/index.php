<?php
require '../vendor/autoload.php';
 use App\Models\User;

 $user= new User();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $user->create($_POST['name'],$_POST['email']);
    header("location:" .$_SERVER['PHP_SELF']);
    exit;
 };

$users=$user->all();
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>
</head>
<body>

<h2>Add User</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <button>Add</button>
</form>

<h2>Users</h2>
<ul>
    <?php foreach ($users as $u): ?>
        <li><?= $u['name'] ?> - <?= $u['email'] ?></li>
    <?php endforeach; ?>
</ul>

</body>
</html>
