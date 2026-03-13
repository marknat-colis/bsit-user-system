<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
}

$id=$_SESSION['user_id'];

$user=$conn->query("SELECT * FROM users WHERE id='$id'")->fetch_assoc();

if(isset($_POST['upload'])){

$file=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"uploads/".$file);

$conn->query("UPDATE users SET profile_pic='$file' WHERE id='$id'");

header("Refresh:0");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Profile</title>

<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">

</head>

<body>

<div class="glass-container">

<h1 class="system-title">BSIT User System</h1>

<h2>Welcome, <?php echo $user['full_name']; ?>!</h2>

<div class="profile-card">

<?php
if($user['profile_pic']){
echo "<img src='uploads/".$user['profile_pic']."'>";
}else{
echo "<img src='https://i.imgur.com/0y0y0y0.png'>";
}
?>

<h3><?php echo $user['full_name']; ?></h3>

<div class="skills">

<?php

$skills=explode(",",$user['skills']);

foreach($skills as $skill){

echo "<span class='skill-tag'>$skill</span>";

}

?>

</div>

</div>

<form method="POST" enctype="multipart/form-data">

<div class="drop-area" onclick="document.getElementById('imageInput').click()">

<p>Click to Upload Profile Picture</p>

<input type="file" name="image" id="imageInput" required>

</div>

<button name="upload">Upload Picture</button>

</form>

<a href="edit_profile.php"><button>Edit Profile</button></a>

<a href="search.php"><button>Search Users</button></a>

<a href="delete_account.php"><button class="danger">Delete Account</button></a>

<a class="logout" href="logout.php">Logout</a>

<button onclick="toggleDarkMode()">Toggle Dark Mode</button>

</div>

<script>

function toggleDarkMode(){
document.body.classList.toggle("dark-mode");
}

</script>

</body>
</html>