<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'coursera',3307) or die('Kết nối thất bại');
$search = $_GET['search'] ?? '';

$sql = "SELECT u.*, COUNT(e.course_id) AS course_count
    FROM users u
    LEFT JOIN enrollments e ON u.user_id = e.user_id";

if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $sql .= " WHERE u.fname LIKE '%$search%' OR u.lname LIKE '%$search%' OR u.email LIKE '%$search%'";
}

$sql .= " GROUP BY u.user_id ORDER BY u.user_id ASC";
$kq = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang quản lý người dùng</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Times New Roman';
            background: linear-gradient(to right, #74ebd5, #ACB6E5);
            color: #333;
            padding: 20px;
        }
        h1, h2 { 
            color: #222; 
        }
        .top-bar { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            background-color: #fff; 
            padding: 10px 20px; 
            border-radius: 8px; 
            box-shadow: 0 2px 6px rgba(0,0,0,0.1); 
            margin-bottom: 20px; 
        }
        form, .search-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            background: #ffffffdd;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        select, input[type="text"] {
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
            width: 100%;
        }
        button {
            font-family: 'Times New Roman', serif;
            font-size: 15px;
            display: flex;
            gap: 8px;
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            background: #a39cf3ff;
            color: white;
            transition: background-color 0.3s ease;
        }
        button:hover { 
            background: #8e87e6; 
        }
        .nav-links a {
            display: inline-block;
            margin-right: 15px;
            margin-top: 10px;
            text-decoration: none;
            color: #ffffff;
            background: #607d8b;
            padding: 10px 16px;
            border-radius: 8px;
            font-weight: 600;
        }
        .nav-links a:hover {
            background: #455a64; 
        }
        .radio-group { 
            display: flex; 
            flex-direction: column; 
            gap: 8px; 
            margin-bottom: 15px; 
        }
        .search-bar label { 
            font-family: 'Times New Roman', serif; 
            font-size: 17px; 
            font-weight: bold; 
            margin-right: 5px; 
            white-space: nowrap; 
        }
        .search-bar input[type="text"] { 
            padding: 8px; 
            border-radius: 6px; 
            border: 1px solid #ccc; 
            width: 1030px; 
            font-family: 'Times New Roman', serif; 
            font-size: 16px; 
            line-height: 1.75; 
        }
        .custom-details { 
            margin-top: 10px; 
        }
        .custom-summary { 
            cursor: pointer; 
            font-weight: bold; 
            color: #3f51b5; 
            display: flex; 
            align-items: center; gap: 6px; transition: color 0.3s; 
        }
        .custom-summary:hover { 
            color: #303f9f; 
        }
        .custom-summary i { 
            transition: transform 0.3s ease; 
        }
        .custom-details.open .custom-summary i { 
            transform: rotate(90deg); 
        }
        .custom-content { 
            overflow: hidden; max-height: 0; transition: max-height 0.5s ease; 
        }
        .course-table {
            width: 100%;
            border-collapse: collapse;
            font-family: Times New Roman;
            margin-top: 10px;
        }
        .course-table th, .course-table td {
            border: 1px solid #666;
            padding: 8px;
            text-align: center;
        }
        .course-table thead {
            background-color: #6ab890ff;
            color: white;
        }
        .course-table tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .course-table tbody tr:hover {
            background-color: #ddd;
        }   
    </style>
</head>
<body>

<div class="top-bar">
    <h1><i class="fas fa-user-shield"></i> Xin chào, Quản Trị Viên</h1>
    <button onclick="if(confirm('Bạn có chắc muốn đăng xuất?')) window.location.href='logout_admin.php'"> <i class="fas fa-sign-out-alt"></i> Đăng xuất </button>
</div>

<h1><i class="fas fa-list"></i> Điều hướng </h1>
<div class="nav-links">
    <a href="admin_topic.php"><i class="fas fa-cogs"></i> Quản lý ngành</a>
    <a href="admin_courses.php"><i class="fas fa-book"></i> Quản lý khóa học</a>
    <a href="admin_lessons.php"><i class="fas fa-chalkboard-teacher"></i> Quản lý môn học</a>
    <a href="admin_users.php"><i class="fas fa-users"></i> Quản lý người dùng</a>
</div>

<h1><i class="fas fa-users"></i> Quản lý người dùng</h1>

<form class="search-bar" method="GET" action="admin_users.php">
  <label for="search">Tìm kiếm</label>
  <input type="text" name="search" id="search" placeholder="Nhập họ tên hoặc email" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
  <button type="submit">Lọc dữ liệu</button>
</form>

<?php if (mysqli_num_rows($kq) > 0): ?>
<table border="1" cellpadding="10" cellspacing="0" style="width:100%; background-color: #fff; border-collapse: collapse; margin-top: 20px;">
    <thead style="background-color: #607d8b; color: white;">
        <tr>
            <th>ID</th><th>Tên</th><th>Họ</th><th>Email</th><th>Ngày tạo</th><th>Khóa học đã đăng ký</th><th>Chi tiết khóa học</th>
        </tr>
    </thead>
    <tbody>
    <?php while($row = mysqli_fetch_assoc($kq)): ?>
        <tr>
            <td><?= htmlspecialchars($row['user_id']) ?></td>
            <td><?= htmlspecialchars($row['fname']) ?></td>
            <td><?= htmlspecialchars($row['lname']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
            <td><?= $row['course_count'] ?></td>
            <td>
                <?php
                    $uid = $row['user_id'];
                    $sql_courses = "SELECT name, price, is_free FROM courses WHERE course_id IN (SELECT course_id FROM enrollments WHERE user_id = $uid)";
                    $course_result = $conn->query($sql_courses);
                    ob_start();
                    if ($course_result->num_rows > 0) {
                        echo "<table class='course-table'>";
                        echo "<thead><tr><th>Tên khóa học</th><th>Loại</th><th>Giá</th></tr></thead>";
                        while ($course = $course_result->fetch_assoc()) {
                            $course_name = htmlspecialchars($course['name']);
                            $isFree = isset($course['is_free']) && $course['is_free'];
                            $type = $isFree ? "Miễn phí" : "Tính phí";
                            $price = $isFree ? "0 VND" : number_format($course['price'], 0, ',', '.') . " VND";
                            echo "<tr>
                                    <td>$course_name</td>
                                    <td>$type</td>
                                    <td>$price</td>
                                  </tr>";
                        }
                        echo "</tbody></table>";
                    } else {
                        echo "<p style='margin-top:10px'>Chưa đăng ký khóa học nào.</p>";
                    }
                    $content = ob_get_clean();
                ?>
                <div class="custom-details">
                    <div class="custom-summary">Xem <i class="fas fa-chevron-right"></i></div>
                    <div class="custom-content"> <?= $content ?> </div>
                </div>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?><p>Không có người dùng nào.</p><?php endif; ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const details = document.querySelectorAll('.custom-details');
    details.forEach(item => {
        const summary = item.querySelector('.custom-summary');
        const content = item.querySelector('.custom-content');
        summary.addEventListener('click', function () {
            const isOpen = item.classList.contains('open');
            if (isOpen) {
                content.style.maxHeight = null;
                item.classList.remove('open');
            } else {
                content.style.maxHeight = content.scrollHeight + 'px';
                item.classList.add('open');
            }
        });
    });
});
</script>
</body>
</html>
