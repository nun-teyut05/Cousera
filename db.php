<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coursera";
$port = 3307; // Port for XAMPP MySQL
$conn = new mysqli($servername, $username, $password, $dbname, $port);
$conn->set_charset("utf8");
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>