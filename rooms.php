<?php 
session_start(); 
require "db.php"; 

if (!isset($_SESSION["user_id"])) 
{ 
    header("Location: login.php"); 
    exit; 
} 

$stmt = $connection->prepare
( 
    "SELECT c.id, c.nome 
    FROM chatroom c 
    JOIN partecipanti_chatroom p ON c.id = p.chatroom_id 
    WHERE p.utente_id = ?" 
); 

$stmt->bind_param("i", $_SESSION["user_id"]); 
$stmt->execute(); $res = 
$stmt->get_result(); 
?> 
<h2>Le tue chatroom</h2> 

<?php while ($r = $res->fetch_assoc()): ?> 
    <p><a href="chat.php?id=<?= $r['id'] ?>"><?= htmlspecialchars($r['nome']) ?></a></p> 
<?php endwhile; ?> 

<a href="create_room.php">Crea nuova chatroom</a><br> 
<a href="logout.php">Logout</a>