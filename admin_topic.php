<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'coursera',3307) or die('Kết nối thất bại');
$sql = "SELECT topic_id, name,description,topic_url FROM topics";
$kq = mysqli_query($conn, $sql);

if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['action'] == 'add' && isset($_POST['new_topic'])) {
    $new_topic = $_POST['new_topic'];
    $new_description = $_POST['new_description'];
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_save = 'img/';
        $filename = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_save . $filename);
        $image_path = $filename;
    }

    if ($new_topic !== '') {
        $sql_add = "INSERT INTO topics (name, description, topic_url) VALUES ('$new_topic', '$new_description', '$image_path')";
        mysqli_query($conn, $sql_add);
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['action'] == 'del' && isset($_POST['topic_id'])) {
    $topic_id = $_POST['topic_id'];

    // XÓA ẢNH TOPIC
    $get_topic = mysqli_query($conn, "SELECT topic_url FROM topics WHERE topic_id = '$topic_id'");
    $topic_data = mysqli_fetch_assoc($get_topic);
    $topic_img_path = 'img/' . $topic_data['topic_url'];

    // XÓA ẢNH CÁC COURSE THUỘC TOPIC
    $get_courses = mysqli_query($conn, "SELECT course_url FROM courses WHERE topic_id = '$topic_id'");
    while ($course = mysqli_fetch_assoc($get_courses)) {
        $course_img_path = 'img/' . $course['course_url'];
        if (!empty($course['course_url']) && file_exists($course_img_path)) {
            unlink($course_img_path);
        }
    }

    // XÓA TOPIC (tự động xóa course + lesson nhờ ON DELETE CASCADE)
    $sql_del = "DELETE FROM topics WHERE topic_id = '$topic_id'";
    $delete_query = mysqli_query($conn, $sql_del);

    // XÓA ẢNH TOPIC SAU CÙNG
    if ($delete_query && !empty($topic_data['topic_url']) && file_exists($topic_img_path)) {
        unlink($topic_img_path);
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['action'] == 'update' && isset($_POST['new_topic'])) {
    $new_topic = $_POST['new_topic'];
    $new_description = $_POST['new_description'];
    $topic_id = $_POST['topic_id'];

    // Nếu có upload hình mới
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_dir = 'img/';
        $filename = time() . '_' . basename($_FILES['image']['name']);
        $target_path = $upload_dir . $filename;

        // Lấy tên ảnh cũ
        $get_old = mysqli_query($conn, "SELECT topic_url FROM topics WHERE topic_id = '$topic_id'");
        $old_row = mysqli_fetch_assoc($get_old);
        $old_image_path = 'img/' . $old_row['topic_url'];

        // Xóa ảnh cũ nếu tồn tại
        if (!empty($old_row['topic_url']) && file_exists($old_image_path)) {
            unlink($old_image_path);
        }

        // Lưu ảnh mới
        move_uploaded_file($_FILES['image']['tmp_name'], $target_path);

        // Cập nhật DB với ảnh mới
        $sql_update = "UPDATE topics 
                       SET name='$new_topic', description='$new_description', topic_url='$filename' 
                       WHERE topic_id='$topic_id'";
    } else {
        // Không thay ảnh → chỉ cập nhật tên và mô tả
        $sql_update = "UPDATE topics 
                       SET name='$new_topic', description='$new_description' 
                       WHERE topic_id='$topic_id'";
    }

    mysqli_query($conn, $sql_update);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang quản lý ngành</title>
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
        label[for="topic_id"],
        select[name="topic_id"] {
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
    <button class="logout-btn" onclick="if(confirm('Bạn có chắc muốn đăng xuất?')) window.location.href='logout_admin.php'"> <i class="fas fa-sign-out-alt"> </i> Đăng xuất </button>
</div>
<h1><i class="fas fa-list"></i> Điều hướng</h1>
<div class="nav-links">
    <a href="admin_topic.php"><i class="fas fa-cogs"></i> Quản lý ngành</a>
    <a href="admin_courses.php"><i class="fas fa-book"></i> Quản lý khóa học</a>
    <a href="admin_lessons.php"><i class="fas fa-chalkboard-teacher"></i> Quản lý môn học</a>
    <a href="admin_users.php"><i class="fas fa-users"></i> Quản lý người dùng</a>
</div>
<h1><i class="fas fa-cogs"></i> Quản lý ngành</h1>

<form method="POST">
<label for="topic_id"><i class="fa-solid fa-list"></i> Các đề tài</label>
    <select name="topic_id">
        <option value="">-- Chọn đề tài --</option>
    <?php while ($d = mysqli_fetch_array($kq)) { ?>
        <option value="<?php echo htmlspecialchars($d['topic_id']); ?>">
            <?php echo htmlspecialchars($d['name']); ?>
        </option>
    <?php } ?>
    </select>
    <button type="submit" name="action" value="add"><i class="fas fa-plus"></i> Thêm</button>
    <button type="submit" name="action" value="del"><i class="fas fa-trash"></i> Xóa</button>
    <button type="submit" name="action" value="update"><i class="fas fa-edit"></i> Sửa</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['action'] == 'add' && !isset($_POST['new_topic'])) {
    echo '<div class="popup-form">';
    echo '<form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="add">
            <input type="text" name="new_topic" placeholder="Nhập tên chủ đề mới" required>
            <input type="text" name="new_description" placeholder="Nhập mô tả" required>
            <input type="file" name="image" accept="image/*" required>
            <button type="submit">Lưu</button>
          </form>';
    echo '</div>';
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['action'] == 'update' && !isset($_POST['new_topic'])) {
    $topic_id = $_POST['topic_id'];
    $sql_get = "SELECT * FROM topics WHERE topic_id = '$topic_id'";
    $result = mysqli_query($conn, $sql_get);
    $d = mysqli_fetch_array($result);

if ($d) {
    echo '<div class="popup-form">';
    echo '<form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="topic_id" value="' . htmlspecialchars($d['topic_id']) . '">
        <input type="text" name="new_topic" value="' . htmlspecialchars($d['name']) . '" required>
        <input type="text" name="new_description" value="' . htmlspecialchars($d['description']) . '" required>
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