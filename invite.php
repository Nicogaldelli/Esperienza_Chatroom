<?php 
session_start(); 
require "db.php"; 

$chatroom_id = intval($_GET["id"]); 
$stmt = $connection->prepare
( 
    "SELECT ruolo FROM partecipanti_chatroom WHERE utente_id=? AND chatroom_id=?" 
); 

$stmt->bind_param("ii", $_SESSION["user_id"], $chatroom_id); 
$stmt->execute(); 
$res = $stmt->get_result()->fetch_assoc(); 

if (!$res || ($res["ruolo"] !== "creatore" && $res["ruolo"] !== "membro")) 
{ 
    die("Non autorizzato"); 
} 

if ($_POST) 
{ 
    $username = trim($_POST["username"]); 
    
    $stmt = $connection->prepare("SELECT id FROM utenti WHERE username=?"); 
    $stmt->bind_param("s", $username); 
    $stmt->execute(); 
    $u = $stmt->get_result()->fetch_assoc(); 
    
    if ($u) 
    { 
        $stmt = $connection->prepare
        ( 
            "INSERT IGNORE INTO partecipanti_chatroom (utente_id, chatroom_id, ruolo, added_at) VALUES (?, ?, 'membro', NOW())"
        ); 
        $stmt->bind_param("ii", $u["id"], $chatroom_id); 
        $stmt->execute(); 
        $msg = "Utente invitato!"; 
    } 
    else 
    { 
        $msg = "Utente non trovato"; 
    } 
} 
?> <h2>Invita un utente</h2> 
<?php if(isset($msg)) echo $msg; ?> 

<form method="post"> 
    <input name="username" placeholder="Username" required> 
    <button>Invita</button>
</form> 

<a href="chat.php?id=<?= $chatroom_id ?>">Torna alla chat</a>