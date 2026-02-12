<?php 
session_start(); 
include "db.php"; 

if ($_POST)
{ 
    $stmt = $connection->prepare("SELECT id, password_hash FROM utenti WHERE username=?"); 
    $stmt->bind_param("s", $_POST["username"]); 
    $stmt->execute(); 
    $res = $stmt->get_result(); 
    
    if ($r = $res->fetch_assoc()) 
    { 
        if (password_verify($_POST["password"], $r["password_hash"])) 
        { 
            $_SESSION["user_id"] = $r["id"]; 
            $_SESSION["username"] = $_POST["username"]; 
            header("Location: rooms.php"); 
            exit; 
        } 
    }
    $error = "Credenziali errate"; 
} 
?> 

<h1>Accedi alla chatroom</h1>
<form method="post"> 
    <input name="username" placeholder="Username"> 
    <input type="password" name="password" placeholder="Password"> 
    <button>Login</button> 
</form> 
<?php if(isset($error)) echo $error; ?> 
<a href="register.php">Registrati</a>