<?php
session_start(); // Khởi tạo session

// Xóa tất cả các biến session
$_SESSION = array();


header("Location: login.php");
exit();
?>