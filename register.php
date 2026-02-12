<?php 
session_start(); 
require "db.php"; 
if ($_POST) 
{ 
    $username = trim($_POST["username"]); 
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT); 
    
    $stmt = $connection->prepare("INSERT INTO utenti (username, password_hash) VALUES (?, ?)"); 
    $stmt->bind_param("ss", $username, $password); 
    $stmt->execute(); 
    
    header("Location: login.php"); 
} 
?> 

<h1>Registrazione </h1>
<form method="post"> 
    <input name="username" placeholder="Username" required> 
    <input type="password" name="password" placeholder="Password" required> 
    <button>Registrati</button> 
</form> 
<a href="login.php">Login</a>