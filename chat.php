<?php 
session_start(); 
require "db.php";

$chatroom_id = intval($_GET["id"]); 

$stmt = $connection->prepare
( 
    "SELECT * FROM partecipanti_chatroom WHERE utente_id=? AND chatroom_id=?" 
); 

$stmt->bind_param("ii", $_SESSION["user_id"], $chatroom_id); 
$stmt->execute(); 

if ($stmt->get_result()->num_rows === 0) 
{ 
    die("Non autorizzato"); 
} 

if ($_POST) 
{ 
    $testo = trim($_POST["testo"]); 
    $stmt = $connection->prepare
    ( 
        "INSERT INTO messaggi (testo, data_msg, utente_id, chatroom_id) 
        VALUES (?, NOW(), ?, ?)" 
    ); 
    
    $stmt->bind_param("sii", $testo, $_SESSION["user_id"], $chatroom_id); 
    $stmt->execute(); 
}

$stmt = $connection->prepare
( 
    "SELECT username, testo, data_msg 
    FROM messaggi m JOIN utenti u ON m.utente_id=u.id 
    WHERE chatroom_id=? 
    ORDER BY data_msg ASC" 
); 

$stmt->bind_param("i", $chatroom_id); 
$stmt->execute(); 
$res = $stmt->get_result(); 

?> 
<h2>Chat</h2> 

<?php while ($m = $res->fetch_assoc()): ?> 
    <p><b><?= htmlspecialchars($m['username']) ?></b>: 
        <?= htmlspecialchars($m['testo']) ?> 
        <i>(<?= $m['data_msg'] ?>)</i> 
    </p> 
<?php endwhile; ?> 

<form method="post"> 
    <input name="testo" required> 
    <button>Invia</button> 
</form> 

<a href="invite.php?id=<?= $chatroom_id ?>">Invita utenti</a><br> 
<a href="rooms.php">Indietro</a>