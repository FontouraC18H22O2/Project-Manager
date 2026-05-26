<?php
//Conexao a bd
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "PM";

$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8");

?>