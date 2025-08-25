<?php
session_set_cookie_params(0); // Chỉ giữ session khi trình duyệt còn mở
session_start();
require_once 'db.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: admin_topic.php");
    exit;
}

// Kiểm tra cookie ghi nhớ đăng nhập
if (isset($_COOKIE['remember_admin']) && !isset($_SESSION['admin_id'])) {
    $cookie_data = json_decode($_COOKIE['remember_admin'], true);
    
    $stmt = $conn->prepare("SELECT id, password FROM admins WHERE email = ?");
    $stmt->bind_param("s", $cookie_data['email']);
    $stmt->execute();
    $stmt->bind_result($id, $hashed_password);

    if ($stmt->fetch() && $cookie_data['password'] === $hashed_password) {
        $_SESSION['admin_id'] = $id;
        header("Location: admin_topic.php");
        exit;
    }
    $stmt->close();
}

// Xử lý thông báo lỗi
$message = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case '1':
            $message = "Sai mật khẩu!";
            break;
        case '2':
            $message = "Không tìm thấy tài khoản admin!";
            break;
        default:
            $message = "Đã xảy ra lỗi khi đăng nhập!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0052a3;
            --primary-light: #007bff;
            --secondary-color: #28a745;
            --text-color: #333;
            --light-gray: #f5f5f5;
            --border-color: #ddd;
        }
        
        body {
            font-family: 'Times New Roman';
            background: linear-gradient(135deg, #009fe3, #0052a3);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: var(--text-color);
        }

        .login-container {
            background: #fff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 420px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .logo {
            width: 100px;
            height: auto;
            margin-bottom: 20px;
        }

        .title {
            color: var(--primary-color);
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 30px;
            position: relative;
        }

        .title:after {
            content: "";
            display: block;
            width: 50px;
            height: 3px;
            background: var(--primary-light);
            margin: 10px auto 0;
            border-radius: 3px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 17px;
        }

        .form-group label,
        .form-group input,
        button[type="submit"] {
            font-family: 'Times New Roman', serif;
            font-size: 17px;
        }

        .form-control {
            width: 90%;
            max-width: 385px;
            margin: 0 auto;
            display: block;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 15px;
            transition: border 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-light);
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        }

        .remember-me {
            display: flex;
            align-items: center;
            margin: 15px 0 25px;
        }

        .remember-me input {
            margin-right: 10px;
            width: 16px;
            height: 16px;
        }

        .remember-me label {
            font-size: 17px;
            color: #555;
            cursor: pointer;
        }

        .btn {
            font-family: 'Times New Roman';
            width: 98%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: var(--primary-light);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-color);
            transform: translateY(-2px);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .alert {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
            font-size: 14px;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 30px 20px;
                margin: 0 15px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <img src="img/logo.png" class="logo">
        <h1 class="title">🔐 QUẢN TRỊ VIÊN </h1>

        <?php if (!empty($message)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form action="login_process.php" method="post">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Nhập email" required>
            </div>
            
            <div class="form-group">
                <label for="password">Mật khẩu:</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Nhập mật khẩu" required>
            </div>
            
            <div class="remember-me">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Ghi nhớ đăng nhập</label>
            </div>
            
            <button type="submit" class="btn btn-primary">ĐĂNG NHẬP</button>
        </form>
    </div>
</body>
</html>