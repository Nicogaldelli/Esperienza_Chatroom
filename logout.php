<?php
session_start(); 
session_destroy(); 
header("Location: login.php");
?>
<h1>Logout</h1>