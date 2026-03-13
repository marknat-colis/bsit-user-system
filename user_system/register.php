<?php
include "db.php";

if(isset($_POST['register'])){

$fullname=$_POST['fullname'];
$username=$_POST['username'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);
$skills=$_POST['skills'];

$conn->query("INSERT INTO users(full_name,username,password,skills)
VALUES('$fullname','$username','$password','$skills')");

header("Location: login.php");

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

<h2>Create Account</h2>

<form method="POST">

<input type="text" name="fullname" placeholder="Full Name" required>

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" id="password" placeholder="Password" required>

<small id="strength"></small>

<input type="text" name="skills" placeholder="Skills">

<button name="register">Register</button>

<p>Already have an account? <a href="login.php">Login</a></p>

</form>

</div>

<script>

const password=document.getElementById("password");
const strength=document.getElementById("strength");

password.addEventListener("input",()=>{

let v=password.value;

if(v.length<6){
strength.innerText="Weak password";
strength.style.color="red";
}
else if(v.length<10){
strength.innerText="Medium password";
strength.style.color="orange";
}
else{
strength.innerText="Strong password";
strength.style.color="lightgreen";
}

});

</script>

</body>
</html>