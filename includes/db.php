<?php
$host = "localhost";
$user = "root";
$password = "root"; // MAMP gebruikt meestal root als wachtwoord
$database = "nieuwsbrief_db";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Verbinding mislukt: " . mysqli_connect_error());
}
?>
