<?php
include_once 'header.php';


    $course_id = null; // Tên biến rõ ràng hơn
    $course_data = null;
    $lessons_data = [];

    // Lấy course_id từ URL
    if (isset($_GET['course_id']) && is_numeric($_GET['course_id'])) {
        $course_id = (int)$_GET['course_id'];

        // Truy vấn thông tin chi tiết khóa học
        $sql_course = "SELECT * FROM courses WHERE course_id = ?";
        $stmt_course = $conn->prepare($sql_course);
        $stmt_course->bind_param("i", $course_id);
        $stmt_course->execute();
        $result_course = $stmt_course->get_result();

        if ($result_course->num_rows > 0) {
            $course_data = $result_course->fetch_assoc();
        } else {
            // Xử lý trường hợp không tìm thấy khóa học với ID này
            echo "<p class='error' style='text-align:center; padding-top: 100px;'>Không tìm thấy khóa học với ID: " . htmlspecialchars($course_id) . "</p>";
            echo "<p class='no-data' style='text-align:center;'><a href='index.php'>Quay lại trang chủ</a></p>";
            $conn->close();
            exit();
        }
        $stmt_course->close();

        // Truy vấn danh sách các bài học (lessons)
        $sql_lessons = "SELECT * FROM lessons WHERE course_id = ? ORDER BY lesson_id ASC";
        $stmt_lessons = $conn->prepare($sql_lessons);
        $stmt_lessons->bind_param("i", $course_id);
        $stmt_lessons->execute();
        $result_lessons = $stmt_lessons->get_result();

        if ($result_lessons->num_rows > 0) {
            while ($row = $result_lessons->fetch_assoc()) {
                $lessons_data[] = $row;
            }
        }
        $stmt_lessons->close();

    } else {
        // Xử lý khi không có course_id hoặc không hợp lệ
        echo "<p class='error' style='text-align:center; padding-top: 100px;'>Không có ID khóa học được chỉ định hoặc ID không hợp lệ.</p>";
        echo "<p class='no-data' style='text-align:center;'><a href='index.php'>Quay lại trang chủ</a></p>";
        $conn->close();
        exit();
    }
    // Kiểm tra đã đăng ký khóa học chưa
    $enrolled = false;
    if (isset($_SESSION['user_id'])) {
    $stmt3 = $conn->prepare("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?");
    $stmt3->bind_param("ii", $_SESSION['user_id'], $course_id);
    $stmt3->execute();
    $enrolled = $stmt3->get_result()->num_rows > 0;
    }
    ?>

    <?php
    ?>
    <main>
        <!-- Thông tin khóa học -->
        <?php if ($course_data): // Kiểm tra nếu có dữ liệu khóa học ?>
        <section class="detail-course">
            <div class="detail-course-info">
                <h1><?php echo htmlspecialchars($course_data['name']); ?></h1>
                <div class="provider">
                    <?php
                    if (!empty($course_data['provider'])) {
                        echo htmlspecialchars('Nhà cung cấp: ' . $course_data['provider']);
                    } else {
                        echo 'Đang cập nhật';
                    }
                    ?>
                </div>
                <div class="course-desc">
                    <?php echo nl2br(htmlspecialchars($course_data['description'] ?? 'Chưa có mô tả.')); ?>
                </div>
                <div class="course-features">
                    <span><i class="fas fa-certificate"></i> Chứng chỉ hoàn thành</span>
                    <span class="divider">|</span>
                    <span><i class="fas fa-list"></i> 10 bài học</span>
                    <span><i class="fas fa-infinity"></i> Truy cập trọn đời</span>
                    <span class="divider">|</span>
                    <span><i class="fas fa-file-alt"></i> Tài liệu tải về</span>
                </div>
                <div class="price">
                    <?php echo (!empty($course_data['is_free']) && $course_data['is_free']) ? "Miễn phí" : number_format($course_data['price']) . " VNĐ"; ?>
                </div>
                <?php if (!$enrolled): ?>
                    <button class="enroll-btn" onclick="window.location.href='checkout_test.php?course_id=<?= $course_id ?>'">Đăng ký học</button>
                <?php else: ?>
                    <button class="enroll-btn" onclick="window.location.href='mon_detail.php?course_id=<?= $course_id ?>'">Vào học</button>
                <?php endif; ?>
            </div>
            <div class="detail-image">
                <img src="img/<?php echo htmlspecialchars($course_data['course_url']); ?>" alt="<?php echo htmlspecialchars($course_data['name']); ?>">
            </div>
        </section>

        <section class="detail-section">
            <h2>Nội dung môn học</h2>
<?php
// Kiểm tra trạng thái đăng nhập và mua khóa học
$is_logged_in = isset($_SESSION['user_id']);
$is_enrolled = false;
if ($is_logged_in) {
    $stmt = $conn->prepare("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?");
    $stmt->bind_param("ii", $_SESSION['user_id'], $course_id);
    $stmt->execute();
    $is_enrolled = $stmt->get_result()->num_rows > 0;
    $stmt->close();
}
?>

<ul class="detail-outline">
<?php foreach ($lessons_data as $lesson): ?>
    <li>
        <div class="lesson-title">
            <?php if ($is_logged_in && $is_enrolled && !empty($lesson['video_url'])): ?>
                <!-- Đã mua: cho phép nhấp vào link video -->
                <a href="<?php echo htmlspecialchars($lesson['video_url']); ?>" target="_blank">
                    <?php echo htmlspecialchars($lesson['title']); ?>
                </a>
            <?php else: ?>
                <!-- Chưa mua hoặc chưa đăng nhập: chỉ hiển thị text -->
                <?php echo htmlspecialchars($lesson['title']); ?>
            <?php endif; ?>
        </div>
            <div class="lesson-desc"><?php echo nl2br(htmlspecialchars($lesson['content'] ?? '')); ?></div>
            <div class="lesson-info">
                <span class="lesson-teacher">Giảng viên: <?php echo htmlspecialchars($lesson['teacher'] ?? 'Đang cập nhật'); ?></span>
                <span class="lesson-time"><i class="fas fa-clock"></i> <?php echo htmlspecialchars($lesson['lesson_duration_minutes'] ?? 'N/A'); ?> phút</span>
            </div>
    </li>
<?php endforeach; ?>
</ul>

 <!-- Nội dung bài học (hiện chỉ khi đã đăng ký) -->
        <?php
        $can_access = false;
        if (isset($_SESSION['user_id'])) {
            $stmt = $conn->prepare("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?");
            $stmt->bind_param("ii", $_SESSION['user_id'], $course_id);
            $stmt->execute();
            $can_access = $stmt->get_result()->num_rows > 0;
        }
        ?>
        <?php if ($can_access): ?>
            <!-- Hiển thị nội dung bài học -->
        <?php else: ?>
            <div style="color:red; text-align: center; margin: 2rem 0;">Bạn cần đăng ký khóa học để xem nội dung bài học.</div>
        <?php endif; ?>
            </ul>
        </section>
        <?php else: ?>
            <p class='error' style='text-align:center; padding-top: 100px;'>Không thể tải thông tin khóa học. Vui lòng thử lại.</p>
            <p class='no-data' style='text-align:center;'><a href='index.php'>Quay lại trang chủ</a></p>
        <?php endif; ?>
    </main>

    <?php
    include_once 'footer.php';
    ?>
    <?php
include 'backtotop.php';
?>
</body>
</html>