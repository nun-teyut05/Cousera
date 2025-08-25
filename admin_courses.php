<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'coursera', 3307) or die('Kết nối thất bại');
$topics = mysqli_query($conn, "SELECT topic_id, name FROM topics");

if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['action'] == 'add' && isset($_POST['new_course'])) 
{
    $course_topic = $_POST['course_topic'];
    $new_course = $_POST['new_course'];
    $new_description = $_POST['new_description'];
    $new_is_free = $_POST['new_is_free'];
    $new_price = $_POST['new_price'];
    $new_provider = $_POST['new_provider'];
    $course_review = $_POST['course_reviews'];
    $image_path = ''; 

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) 
    {
        $upload_save = 'img/';
        $filename = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_save . $filename);
        $image_path = $filename;
    }

    if ($new_course !== '') {
        $sql_add = "INSERT INTO courses (name, description, is_free, price, provider, course_url, topic_id, course_reviews) 
                    VALUES ('$new_course', '$new_description', '$new_is_free', '$new_price', '$new_provider', '$image_path', '$course_topic','$course_review')";
        mysqli_query($conn, $sql_add);
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['action'] == 'del' && isset($_POST['course_id'])) {
    $course_id = $_POST['course_id'];

   
    $get_image = mysqli_query($conn, "SELECT course_url FROM courses WHERE course_id = '$course_id'");
    $row = mysqli_fetch_assoc($get_image);
    $image_path = 'img/' . $row['course_url']; 

    
    $sql_del = "DELETE FROM courses WHERE course_id = '$course_id'";
    $delete_query = mysqli_query($conn, $sql_del);

    
    if ($delete_query && file_exists($image_path)) {
        unlink($image_path);
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['action'] == 'update' && isset($_POST['new_course'])) {
    $course_id = $_POST['course_id'];
    $new_course = $_POST['new_course'];
    $new_description = $_POST['new_description'];
    $new_is_free = $_POST['new_is_free'];
    $new_price = $_POST['new_price'];
    $new_provider = $_POST['new_provider'];
    $course_review = $_POST['course_reviews'];

    // Lấy đường dẫn ảnh cũ
    $get_image = mysqli_query($conn, "SELECT course_url FROM courses WHERE course_id = '$course_id'");
    $row = mysqli_fetch_assoc($get_image);
    $old_image = $row['course_url'];
    $new_image_path = $old_image; // mặc định giữ ảnh cũ

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_save = 'img/';
        $filename = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_save . $filename);
        $new_image_path = $filename;

        // Xóa ảnh cũ nếu tồn tại
        $old_image_path = $upload_save . $old_image;
        if (file_exists($old_image_path)) {
            unlink($old_image_path);
        }
    }

    // Cập nhật dữ liệu
    $sql_update = "UPDATE courses 
                   SET name='$new_course', description='$new_description', is_free='$new_is_free',
                       price='$new_price', provider='$new_provider', course_url='$new_image_path',
                       course_reviews='$course_review'
                   WHERE course_id='$course_id'";
    mysqli_query($conn, $sql_update);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang quản lý khóa học</title>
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
        select, input[type="text"], input[type="file"] {
            padding: 8px;
            margin: 5px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
            width: 100%;
        }
        label[for="course_id"],
        select[name="course_id"] {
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
    </style>
</head>
<body>
<div class="top-bar">
    <h1><i class="fas fa-user-shield"></i> Xin chào, Quản Trị Viên</h1>
    <button class="logout-btn" onclick="if(confirm('Bạn có chắc muốn đăng xuất?')) window.location.href='logout_admin.php'"> <i class="fas fa-sign-out-alt"></i> Đăng xuất </button>    
</div>
<h1><i class="fas fa-list"></i> Điều hướng</h1>
<div class="nav-links">
    <a href="admin_topic.php"><i class="fas fa-cogs"></i> Quản lý ngành</a>
    <a href="admin_courses.php"><i class="fas fa-book"></i> Quản lý khóa học</a>
    <a href="admin_lessons.php"><i class="fas fa-chalkboard-teacher"></i> Quản lý môn học</a>
    <a href="admin_users.php"><i class="fas fa-users"></i> Quản lý người dùng</a>
</div>
<h1><i class="fas fa-book"></i> Quản lý khóa học</h1>

<form method="POST">
<label for="lesson_id"><i class="fa-solid fa-list"></i> Các khóa học</label>
    <select name="course_id">
        <option value="">-- Chọn khóa học --</option>
        <?php
        while ($topic = mysqli_fetch_assoc($topics)) {
            echo '<optgroup label="' . htmlspecialchars($topic['name']) . '">';

            $topic_id = $topic['topic_id'];
            $courses = mysqli_query($conn, "SELECT course_id, name FROM courses WHERE topic_id = '$topic_id'");

            while ($course = mysqli_fetch_assoc($courses)) {
                echo '<option value="' . htmlspecialchars($course['course_id']) . '">' . htmlspecialchars($course['name']) . '</option>';
            }

            echo '</optgroup>';
        }
        ?>
    </select>
    <button type="submit" name="action" value="add"><i class="fas fa-plus"></i> Thêm</button>
    <button type="submit" name="action" value="del"><i class="fas fa-trash"></i> Xóa</button>
    <button type="submit" name="action" value="update"><i class="fas fa-edit"></i> Sửa</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['action'] == 'add' && !isset($_POST['new_course'])) {
    echo '<form method="POST" enctype="multipart/form-data">';
    echo '<div class="popup-form">';
          echo '<input type="hidden" name="action" value="add">';
          $topics = mysqli_query($conn, "SELECT topic_id, name FROM topics");
        while ($topic = mysqli_fetch_assoc($topics)) {
        echo '<label>';
        echo '<input type="radio" name="course_topic" value="' . htmlspecialchars($topic['topic_id']) . '"> ';
        echo htmlspecialchars($topic['name']);
        echo '</label><br>';
    }
            echo '<input type="text" name="new_course" placeholder="Tên khóa học" required><br>';
            echo '<input type="text" name="new_description" placeholder="Mô tả" required><br>';
            echo '<label><input type="radio" name="new_is_free" value="1" required> Miễn phí</label><br>';
            echo '<label><input type="radio" name="new_is_free" value="0"> Tính phí</label><br>';
            echo '<input type="text" name="new_price" placeholder="Giá tiền" required><br>';
            echo '<input type="text" name="new_provider" placeholder="Nhà cung cấp" required><br>';
            echo '<input type="file" name="image" accept="image/*" required><br>';
            echo '<input type="text" name="course_reviews" placeholder="đánh giá" required><br>';
            echo '<button type="submit">Lưu</button>';
            echo '</form>';
    echo '</div>';
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['action'] == 'update' && !isset($_POST['new_course'])) {
    $course_id = $_POST['course_id'];
    $sql_get = "SELECT * FROM courses WHERE course_id = '$course_id'";
    $result = mysqli_query($conn, $sql_get);
    $d = mysqli_fetch_array($result);

if ($d) {
    echo '<div class="popup-form">';
    echo '<form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="course_id" value="' . htmlspecialchars($d['course_id']) . '">
        <input type="text" name="new_course" value="' . htmlspecialchars($d['name']) . '" required>
        <input type="text" name="new_description" value="' . htmlspecialchars($d['description']) . '" required>';
        $is_free = (int)$d['is_free'];
        echo '<label><input type="radio" name="new_is_free" value="1"' . ($is_free === 1 ? ' checked' : '') . '> Miễn phí</label>';
        echo '<label><input type="radio" name="new_is_free" value="0"' . ($is_free === 0 ? ' checked' : '') . '> Tính phí</label>';
        echo '<input type="text" name="new_price" value="' . htmlspecialchars($d['price']) . '" required>
        <input type="text" name="new_provider" value="' . htmlspecialchars($d['provider']) . '" required>
        <input type="text" name="course_reviews" value="' . htmlspecialchars($d['course_reviews']) . '" required>
        <input type="file" name="image" accept="image/*">
        <button type="submit">Lưu cập nhật</button>
      </form>';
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

