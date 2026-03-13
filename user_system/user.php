<?php
include "db.php";

/* check if id exists */

if(!isset($_GET['id'])){
die("User not found.");
}

$id = $_GET['id'];

/* get user from database */

$result = $conn->query("SELECT * FROM users WHERE id='$id'");

if($result->num_rows == 0){
die("User does not exist.");
}

$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>

<head>

<title>User Profile</title>

<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">

</head>

<body>

<div class="glass-container">

<h1 class="system-title">BSIT User System</h1>

<h2><?php echo $user['full_name']; ?></h2>

<div class="profile-card">

<?php
if(!empty($user['profile_pic'])){
echo "<img src='uploads/".$user['profile_pic']."'>";
}
?>

<h3><?php echo $user['full_name']; ?></h3>

<div class="skills">

<?php

if(!empty($user['skills'])){

$skills = explode(",", $user['skills']);

foreach($skills as $skill){
echo "<span class='skill-tag'>".$skill."</span>";
}

}

?>

</div>

</div>

<br>

<a href="search.php">
<button>Back to Users</button>
</a>

</div>

</body>

</html>