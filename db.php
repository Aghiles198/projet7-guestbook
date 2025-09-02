<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "guestbook_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Erreur connexion : " . $conn->connect_error);
}
?>
