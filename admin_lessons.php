<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'coursera',3307) or die('Kết nối thất bại');
$courses = mysqli_query($conn, "SELECT course_id, name FROM courses");

if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['action'] == 'add' && isset($_POST['new_title'])) {
    $lessons_course = $_POST['lesson_course'] ?? '';
    $new_title = $_POST['new_title'] ?? '';
    $new_content = $_POST['new_content'] ?? '';
    $video_url = $_POST['video_url'] ?? '';
    $lesson_order = $_POST['lesson_order'] ?? '';
    $lesson_duration = $_POST['lesson_duration_minutes'] ?? '';
    $teacher = $_POST['teacher'] ?? '';

    if ($lessons_course === '') {
        echo "<script>alert('Vui lòng chọn khóa học cho bài học.');</script>";
    } else {
        $sql_add = "INSERT INTO lessons (course_id, title, content, video_url, lesson_order, lesson_duration_minutes, teacher) 
                    VALUES ('$lessons_course', '$new_title', '$new_content', '$video_url', '$lesson_order', '$lesson_duration', '$teacher')";
        if (mysqli_query($conn, $sql_add)) {
            $courses = mysqli_query($conn, "SELECT course_id, name FROM courses");
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['action'] == 'del' && isset($_POST['lesson_id'])) {
    $lesson_id = $_POST['lesson_id'];
    $sql_del = "DELETE FROM lessons WHERE lesson_id = '$lesson_id'";
    mysqli_query($conn, $sql_del);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['action'] == 'update' && isset($_POST['new_title'])) {
    $new_title = $_POST['new_title'];
    $lesson_id = $_POST['lesson_id'];
    $new_content = $_POST['new_content'];
    $video_url = $_POST['video_url'];
    $lesson_order = $_POST['lesson_order'];
    $lesson_duration = $_POST['lesson_duration_minutes'];
    $teacher = $_POST['teacher'];
    $sql_update = "UPDATE lessons SET title = '$new_title', content = '$new_content', video_url = '$video_url',
                   lesson_order = '$lesson_order', lesson_duration_minutes = '$lesson_duration', teacher = '$teacher'
                   WHERE lesson_id = '$lesson_id'";
    mysqli_query($conn, $sql_update);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang quản lý môn học</title>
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
        form {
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
            margin: 5px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
            width: 100%;
        }
        label[for="lesson_id"],
        select[name="lesson_id"] {
            font-family: 'Times New Roman', serif;
            font-size: 17px;
        }

        form label {
            font-family: 'Times New Roman', serif;
            font-size: 17px;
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
       
    </style>
</head>
<body>

<div class="top-bar">
    <h1><i class="fas fa-user-shield"></i> Xin chào, Quản Trị Viên</h1>
    <button class="logout-btn" onclick="if(confirm('Bạn có chắc muốn đăng xuất?')) window.location.href='logout_admin.php'"> <i class="fas fa-sign-out-alt"></i> Đăng xuất </button>
</div>
<h1><i class="fas fa-list"></i> Điều hướng </h1>
<div class="nav-links">
    <a href="admin_topic.php"><i class="fas fa-cogs"></i> Quản lý ngành</a>
    <a href="admin_courses.php"><i class="fas fa-book"></i> Quản lý khóa học</a>
    <a href="admin_lessons.php"><i class="fas fa-chalkboard-teacher"></i> Quản lý môn học</a>
    <a href="admin_users.php"><i class="fas fa-users"></i> Quản lý người dùng</a>
</div>
<h1><i class="fas fa-chalkboard-teacher"></i> Quản lý môn học</h1>

<form method="POST">
    <label for="lesson_id"><i class="fa-solid fa-list"></i> Các bài học</label>
    <select name="lesson_id">
        <option value="">-- Chọn bài học --</option>
        <?php
        while ($course = mysqli_fetch_assoc($courses)) {
            echo '<optgroup label="' . htmlspecialchars($course['name']) . '">';
            $course_id = $course['course_id'];
            $lessons = mysqli_query($conn, "SELECT lesson_id, title FROM lessons WHERE course_id = '$course_id'");
            while ($lesson = mysqli_fetch_assoc($lessons)) {
                echo '<option value="' . htmlspecialchars($lesson['lesson_id']) . '">' . htmlspecialchars($lesson['title']) . '</option>';
            }
            echo '</optgroup>';
        }
        ?>
    </select>
    <button type="submit" name="action" value="add"><i class="fa-solid fa-plus"></i> Thêm</button>
    <button type="submit" name="action" value="del"><i class="fa-solid fa-trash"></i> Xóa</button>
    <button type="submit" name="action" value="update"><i class="fa-solid fa-edit"></i> Sửa</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['action'] == 'add' && empty($_POST['new_title'])) {

    echo '<form method="POST">';
    echo '<div class=" popup-form">';
    echo '<input type="hidden" name="action" value="add">';
    $courses = mysqli_query($conn, "SELECT course_id, name FROM courses");
    echo '<div class="radio-group">';
    while ($course = mysqli_fetch_assoc($courses)) {
        echo '<label><input type="radio" name="lesson_course" value="' . htmlspecialchars($course['course_id']) . '" required> ' . htmlspecialchars($course['name']) . '</label>';
    }
    echo '</div>';

    echo '<input type="text" name="new_title" placeholder="Tên bài học mới" required>';
    echo '<input type="text" name="new_content" placeholder="Mô tả về bài học" required>';
    echo '<input type="text" name="video_url" placeholder="Link đường dẫn bài học" required>';
    echo '<input type="text" name="lesson_order" placeholder="Thứ tự bài học trong môn" required>';
    echo '<input type="text" name="lesson_duration_minutes" placeholder="Thời lượng bài học (phút)" required>';
    echo '<input type="text" name="teacher" placeholder="Tên giảng viên" required>';
    echo '<button type="submit"><i class="fa-solid fa-save"></i> Lưu</button>';
    echo '</form>';
    echo '</div>';
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['action'] == 'update' && !isset($_POST['new_title'])) {
    $lesson_id = $_POST['lesson_id'];
    $sql_get = "SELECT * FROM lessons WHERE lesson_id = '$lesson_id'";
    $result = mysqli_query($conn, $sql_get);
    $d = mysqli_fetch_array($result);

if ($d) {   
    echo '<form method="POST">';
    echo '<div class="popup-form">';
    echo '<input type="hidden" name="action" value="update">';
    echo '<input type="hidden" name="lesson_id" value="' . htmlspecialchars($d['lesson_id']) . '">';
    echo '<input type="text" name="new_title" value="' . htmlspecialchars($d['title']) . '" required>';
    echo '<input type="text" name="new_content" value="' . htmlspecialchars($d['content']) . '" required>';
    echo '<input type="text" name="video_url" value="' . htmlspecialchars($d['video_url']) . '" required>';
    echo '<input type="text" name="lesson_order" value="' . htmlspecialchars($d['lesson_order']) . '" required>';
    echo '<input type="text" name="lesson_duration_minutes" value="' . htmlspecialchars($d['lesson_duration_minutes']) . '" required>';
    echo '<input type="text" name="teacher" value="' . htmlspecialchars($d['teacher']) . '" required>';
    echo '<button type="submit"><i class="fa-solid fa-pen-to-square"></i> Lưu cập nhật</button>';
    echo '</form>';
    echo '</div>';
}
}
?>
<script> // Đóng tất cả các form khi click ra ngoài
  document.addEventListener("click", function(event) {
    const forms = document.querySelectorAll(".popup-form");
  forms.forEach(function(formWrapper) {
    if (!formWrapper.contains(event.target)) {
      formWrapper.style.display = "none";
    }
  });
});
</script>

</body>
</html>
