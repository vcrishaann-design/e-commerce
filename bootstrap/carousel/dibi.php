<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "whisk_n_bake";

$conn = mysqli_connect ($server, $user, $pass, $db);

if (!$conn) {
    die ("Connection failed: " . mysqli_connect_error());
} echo "Connected successfully";

mysqli_close($conn);