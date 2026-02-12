<?php 
$connection = new mysqli("db", "user", "user", "esperienzachatroom"); 
if ($connection->connect_error) 
{ 
    die("Errore DB"); 
} 
?>