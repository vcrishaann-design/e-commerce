<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "whisk_n_bake";

$conn = new mysqli ($server, $user, $pass, $db);

if ($conn->connect_error) {
    die ("Connection failed: " . $conn->connect_error);
}
?>