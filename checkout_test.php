<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Kết nối CSDL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coursera";
$port = 3307;
$conn = new mysqli($servername, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
$conn->set_charset("utf8");

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

// Lấy course_id từ URL
if (!isset($_GET['course_id'])) {
    die("Thiếu thông tin khóa học.");
}
$course_id = intval($_GET['course_id']);

// Lấy thông tin khóa học
$stmt = $conn->prepare("SELECT * FROM courses WHERE course_id = ?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) {
    die("Khóa học không tồn tại.");
}
$course = $result->fetch_assoc();

// Kiểm tra đã mua chưa
$stmt = $conn->prepare("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?");
$stmt->bind_param("ii", $user_id, $course_id);
$stmt->execute();
$enrolled = $stmt->get_result()->num_rows > 0;

// Xử lý logic hiển thị thông báo
$message = "";
if ($enrolled) {
    $message = "<strong>🎉 Bạn đã mua khóa học này rồi.</strong>";
    $cta = "<a href='mon_detail.php?course_id=$course_id' class='cta-button'>Vào học</a>";
} elseif (!empty($course['is_free']) && $course['is_free']) {
    $stmt = $conn->prepare("INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $course_id);
    $stmt->execute();
    $message = "<strong>✅ Đăng ký khóa học miễn phí thành công.</strong>";
    $cta = "<a href='mon_detail.php?course_id=$course_id' class='cta-button'>Học ngay</a>";
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $method = $_POST['payment_method'] ?? '';

    if ($method === '') {
        $message = "<span style='color:red;'>⚠️ Vui lòng chọn phương thức thanh toán và nhập mã thanh toán.</span>";
        $cta = "";
    } else {
        $stmt = $conn->prepare("INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $user_id, $course_id);
        $stmt->execute();
        $message = "<strong>💳 Thanh toán bằng <span style='color:#1b5e20;'>$method</span> thành công.</strong>";
        $cta = "<a href='mon_detail.php?course_id=$course_id' class='cta-button'>Vào học</a>";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh toán khóa học</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        main {
            margin: 80px auto;
            max-width: 650px;
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .checkout-course img {
            width: 100%;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .course-provider {
            color: #777;
            font-size: 14px;
        }

        .course-content h3 {
            margin: 10px 0;
            color: #2c3e50;
        }

        .course-description {
            color: #555;
            margin-bottom: 10px;
        }

        .course-meta {
            margin-top: 10px;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .course-price {
            color: #e53935;
            font-size: 18px;
        }

        .course-reviews {
            color: #888;
            font-size: 14px;
        }

        .checkout-actions {
            margin-top: 30px;
        }

        .btn {
            background-color: #28a745;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #218838;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 16px;
            color: #444;
            text-decoration: none;
        }

        .message-box {
            background: #e0f7fa;
            border-left: 5px solid #00796b;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 16px;
            color: #004d40;
            text-align: center;
        }

        .message-content {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
            display: block;
        }

        .cta-wrapper {
            margin-top: 10px;
        }

        .cta-button {
            display: inline-block;
            background: #00796b;
            color: white;
            padding: 12px 22px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .cta-button:hover {
            background: #004d40;
        }


        .cta-button {
            display: inline-block;
            margin-top: 15px;
            background: #00796b;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        .cta-button:hover {
            background: #004d40;
        }

        form select, form input[type="text"] {
            width: 100%;
            padding: 10px;
            margin: 12px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        form label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }

        select:focus, input:focus {
            outline: none;
            border-color: #28a745;
            box-shadow: 0 0 4px rgba(40, 167, 69, 0.3);
        }

        .fa {
            margin-right: 6px;
        }

        @media (max-width: 600px) {
            main {
                margin: 40px 16px;
                padding: 20px;
            }
            .btn {
                font-size: 15px;
                padding: 12px;
            }
        }
    </style>
</head>
<body>

<main>
    <?php if ($message): ?>
    <div class="message-box">
        <div class="message-content"><?= $message ?></div>
        <?php if (isset($cta)) : ?>
            <div class="cta-wrapper"><?= $cta ?></div>
        <?php endif; ?>
    </div>
    <?php else: ?>

        <div class="checkout-course" data-topic-id="<?= htmlspecialchars($course['topic_id']) ?>">
            <img src="img/<?= htmlspecialchars($course['course_url']) ?>" alt="<?= htmlspecialchars($course['name']) ?>">
            <div class="course-content">
                <p class="course-provider"><i class="fa fa-building"></i> <?= htmlspecialchars($course['provider']) ?></p>
                <h3><i class="fa fa-book"></i> <?= htmlspecialchars($course['name']) ?></h3>
                <p class="course-description"><?= htmlspecialchars($course['description']) ?></p>
                <div class="course-meta">
                    <span class="course-price"><i class="fa fa-tag"></i> <?= number_format($course['price'], 0, ',', '.') ?> VNĐ</span>
                    <?php if (!empty($course['course_reviews'])): ?>
                        <span class="course-reviews"><i class="fa fa-star"></i> <?= htmlspecialchars($course['course_reviews']) ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="checkout-actions">
                <form method="POST">
                    <label for="payment_method"><i class="fa fa-credit-card"></i> Phương thức thanh toán:</label>
                    <select name="payment_method" id="payment_method" required>
                        <option value="">-- Chọn phương thức --</option>
                        <option value="Chuyển khoản ngân hàng">💳 Chuyển khoản ngân hàng</option>
                        <option value="VNPAY QR / Momo / ZaloPay">📱 VNPAY QR / Momo / ZaloPay</option>
                    </select>

                    <button type="submit" class="btn"><i class="fa fa-paper-plane"></i> Xác nhận thanh toán</button>
                </form>
                <a href="mon_detail.php?course_id=<?= $course_id ?>" class="back-link"><i class="fa fa-arrow-left"></i> Quay lại khóa học</a>
            </div>
        </div>
    <?php endif; ?>
</main>

</body>
</html>
