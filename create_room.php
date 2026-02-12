<?php 
session_start(); 
require "db.php"; 

if ($_POST) 
{ 
    $nome = trim($_POST["nome"]); 
    
    $stmt = $connection->prepare("INSERT INTO chatroom (nome, creatore_id) VALUES (?, ?)"); 
    $stmt->bind_param("si", $nome, $_SESSION["user_id"]); 
    $stmt->execute(); 
    
    $id = $connection->insert_id; 
    
    $stmt = $connection->prepare
    ( 
        "INSERT INTO partecipanti_chatroom (utente_id, chatroom_id, ruolo, added_at) 
        VALUES (?, ?, 'creatore', NOW())" 
    ); 
    
    $stmt->bind_param("ii", $_SESSION["user_id"], $id); 
    $stmt->execute(); 
    
    header("Location: rooms.php"); 
} 
?> 
<form method="post"> 
    <input name="nome" placeholder="Nome chatroom" required> 
    <button>Crea</button> 
</form>