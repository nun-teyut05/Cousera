<?php
session_start();

// Xóa tất cả dữ liệu session
$_SESSION = array();

// Xóa cookie session nếu có
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Xóa cookie remember_admin nếu có
if (isset($_COOKIE['remember_admin'])) {
    setcookie('remember_admin', '', time() - 3600, '/', '', true, true);
}

// Hủy session
session_destroy();

// Chuyển hướng về trang đăng nhập
header("Location: login_admin.php");
exit;
?>