<?php
$host = "localhost";
$user = "root"; 
$pass = "";    
$dbname = "teccartdating";
$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("OUPS Mervy ,la connexion a échoué  : " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");