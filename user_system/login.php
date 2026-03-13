<?php
session_start();
include "db.php";

if(isset($_POST['login'])){

$username=$_POST['username'];
$password=$_POST['password'];

$result=$conn->query("SELECT * FROM users WHERE username='$username'");
$user=$result->fetch_assoc();

if($user && password_verify($password,$user['password'])){

$_SESSION['user_id']=$user['id'];

header("Location: profile.php");

}else{
$error="Invalid login credentials";
}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>BSIT User System</title>

<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">

</head>

<body>

<div class="glass-container">

<h1 class="system-title">BSIT User System</h1>

<h2>Login</h2>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

<p>No account? <a href="register.php">Register</a></p>

</form>

</div>

</body>
</html>