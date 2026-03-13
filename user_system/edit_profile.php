<?php
session_start();
include "db.php";

$id = $_SESSION['user_id'];

$user = $conn->query("SELECT * FROM users WHERE id='$id'")->fetch_assoc();

if(isset($_POST['update'])){

$name = $_POST['fullname'];
$skills = $_POST['skills'];

$conn->query("UPDATE users SET full_name='$name', skills='$skills' WHERE id='$id'");

header("Location: profile.php");

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Profile</title>

<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">

</head>

<body>

<div class="container">

<h2>Edit Profile</h2>

<form method="POST">

<input type="text" name="fullname" value="<?php echo $user['full_name']; ?>">

<input type="text" name="skills" value="<?php echo $user['skills']; ?>">

<button name="update">Update Profile</button>

</form>

</div>

</body>
</html>