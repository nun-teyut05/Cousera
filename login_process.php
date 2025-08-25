<?php
session_set_cookie_params(0); // Chỉ giữ session khi trình duyệt còn mở
session_start();
require_once 'db.php'; // chứa kết nối MySQLi

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $remember = isset($_POST['remember']) ? true : false;

    $stmt = $conn->prepare("SELECT id, password FROM admins WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    // Nếu tồn tại admin
    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id, $hashed_password);
        $stmt->fetch();

        if ($password === $hashed_password) {
            $_SESSION['admin_id'] = $id;
            
            // Xử lý ghi nhớ đăng nhập
            if ($remember) {
                $cookie_value = json_encode([
                    'email' => $email,
                    'password' => $hashed_password
                ]);
                setcookie('remember_admin', $cookie_value, time() + 86400, '/', '', true, true);
            }
            
            header("Location: admin_topic.php");
            exit;
        } else {
            header("Location: login_admin.php?error=1");
            exit;
        }
    } else {
        header("Location: login_admin.php?error=2");
        exit;
    }

    $stmt->close();
    $conn->close();
}
?>