<?php
session_start();
include "db.php";

$id = $_SESSION['user_id'];

$conn->query("DELETE FROM users WHERE id='$id'");

session_destroy();

header("Location: register.php");
?>