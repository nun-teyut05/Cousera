<?php
include_once 'header.php';

// Lấy topic_id từ URL
$topic_id = isset($_GET['topic_id']) ? intval($_GET['topic_id']) : 0;
if ($topic_id <= 0) {
    die("<h2>Không tìm thấy ngành học hợp lệ.</h2>");
}

// Lấy thông tin ngành học
$stmt = $conn->prepare("SELECT * FROM topics WHERE topic_id = ?");
$stmt->bind_param("i", $topic_id);
$stmt->execute();
$topic = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$topic) {
    die("<h2>Không tìm thấy ngành học với ID $topic_id</h2>");
}

// Lấy danh sách khóa học thuộc ngành này
$stmt2 = $conn->prepare("SELECT * FROM courses WHERE topic_id = ? ORDER BY course_id ASC");
$stmt2->bind_param("i", $topic_id);
$stmt2->execute();
$courses = $stmt2->get_result();
$stmt2->close();

// Lấy feedback mới nhất
$kq = mysqli_query($conn, "SELECT * FROM feedback_nganh WHERE topic_id = $topic_id");
?>
<title><?= htmlspecialchars($topic['name']) ?> | EduHub</title>
<?php include_once 'header.php';?>
    <main>
        <!-- Hero Section -->
        <section class="topic-hero">
            <h1><?= htmlspecialchars($topic['name']) ?></h1>
            <div class="desc-box">
                <?= nl2br(htmlspecialchars($topic['description'])) ?>
            </div>
        </section>

        <!-- Danh sách khóa học thuộc ngành -->
        <section class="course-list-section">
            <h2>Khóa học thuộc ngành <?= htmlspecialchars($topic['name']) ?></h2>
            <ul class="course-list">
                <?php if ($courses->num_rows > 0): ?>
                    <?php foreach ($courses as $course): ?>
                        <li>
                            <img class="course-thumb" src="img/<?= htmlspecialchars($course['course_url']) ?>" alt="<?= htmlspecialchars($course['name']) ?>">
                            <div class="course-list-info">
                                <div class="course-title"><?= htmlspecialchars($course['name']) ?></div>
                                <div class="course-meta">
                                    <i class="fa-solid fa-user"></i> <?= htmlspecialchars($course['provider']) ?>
                                    &nbsp; | &nbsp;
                                    <i class="fa-solid fa-book"></i> <?= htmlspecialchars($course['course_reviews']) ?> đánh giá
                                </div>
                                <div class="course-desc"><?= htmlspecialchars($course['description']) ?></div>
                            </div>
                            <a class="course-link" href="mon_detail.php?course_id=<?= $course['course_id'] ?>">Xem chi tiết</a>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li>Chưa có khóa học nào trong ngành này.</li>
                <?php endif; ?>
            </ul>
        </section>

       <!-- feedbacks -->
       <section class="feedback">
            <h2>Học viên nói gì về chúng tôi</h2>
            <div class="feedback-container">
                <div class="feedback-slider">
                    <?php
                    while($d = mysqli_fetch_array($kq)) {
                        ?>
                        <div class="feedback-card">
                            <div class="feedback-user">
                                <div class="feedback-user-info">
                                    <p><?php echo htmlspecialchars($d['name_nganh']); ?>
                                    <br> <?php echo htmlspecialchars($d['position_nganh']); ?></p>
                                </div>
                            </div>
                            <div class="feedback-content">
                                <p><?php echo htmlspecialchars($d['message_nganh']); ?></p>
                            </div>
                        </div>  
                        <?php
                    }
                    ?>
                </div>
            </div>
        </section>
    </main>
  <?php include_once 'footer.php';?>
  <?php include 'backtotop.php';?>
</body>
</html>
<?php $conn->close(); ?>