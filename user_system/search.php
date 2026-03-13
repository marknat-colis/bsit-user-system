<?php

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

include "db.php";

$result = $conn->query("SELECT * FROM users");

?>

<!DOCTYPE html>
<html>
<head>

<title>User Search</title>

<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">

</head>

<body>

<div class="glass-container">

<h1 class="system-title">BSIT User System</h1>

<h2>Users</h2>

<div class="user-list">

<?php

while($row = $result->fetch_assoc()){

?>

<div class="user-card">

<a href="user.php?id=<?php echo $row['id']; ?>">

<?php echo $row['full_name']; ?>

</a>

</div>

<?php
}
?>

</div>

<br>

<a href="profile.php">
<button>Back to Profile</button>
</a>

</div>

</body>
</html>