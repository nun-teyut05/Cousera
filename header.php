<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Kết nối database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coursera";
$port = 3307;
$conn = new mysqli($servername, $username, $password, $dbname, $port);
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Xử lý tìm kiếm KHÓA HỌC
$searchError = "";
$searchValue = "";

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $searchValue = trim($_GET['search']);
    $stmt = $conn->prepare("SELECT course_id FROM courses WHERE name COLLATE utf8mb4_general_ci LIKE CONCAT('%', ?, '%') LIMIT 1");
    $stmt->bind_param("s", $searchValue);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        header("Location: mon_detail.php?course_id=" . $row['course_id']);
        exit();
    } else {
        $searchError = "Không tìm thấy khóa học phù hợp!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduHub</title>
    <link rel="stylesheet" href="style.css">
    <script src="jquery-3.7.1.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<!-- Header -->
<header class="main-header">
    <nav class="navbar">
        <div class="logo">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="index_sau_login.php">EduHub</a>
            <?php else: ?>
                <a href="index.php">EduHub</a>
            <?php endif; ?>
        </div>
        <div class="nav-links">
            <a href="trangtonghop.php" class="explore-btn">
                <span>Khám phá</span>
            </a>
        </div>
        <div class="search-bar">
            <form method="GET" action="">
                <input type="text" name="search" placeholder="Bạn muốn học gì ?" value="<?= htmlspecialchars($searchValue) ?>" required>
                <button type="submit" hidden></button> <!-- Cho phép Enter để submit -->
            </form>
        </div>
        <div class="nav-links">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span>Xin chào, <b><?= htmlspecialchars($_SESSION['first_name']) ?></b></span> |
                <a href="logout.php" class="register-btn">Đăng xuất</a>
            <?php else: ?>
                <a href="login.php">Đăng nhập</a>
                <a href="login.php#signup" class="register-btn">Tham gia miễn phí</a>
            <?php endif; ?>
        </div>
    </nav>
</header>

<?php if (!empty($searchError)): ?>
    <script>alert("<?= $searchError ?>");</script>
<?php endif; ?>
