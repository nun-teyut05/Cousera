<?php
include_once 'header.php';?>
<title>Các khóa học đã đăng ký</title>
<main>
    <section class="featured-courses">
        <div class="content-row">
            <!-- Danh sách khóa học bên phải -->
            <div class="courses">
                <h2>Các khóa học đã đăng ký</h2>
                <div class="course-grid">
                    <?php
                    $user_id = $_SESSION['user_id'];
                    $sl = "SELECT c.* FROM enrollments e JOIN courses c ON e.course_id = c.course_id WHERE e.user_id = $user_id";
                    $kq = mysqli_query($conn, $sl);
                    if ($kq && mysqli_num_rows($kq) > 0) {
                        while ($d = mysqli_fetch_assoc($kq)) {
                    ?>
                        <div class="course-card" data-topic-id="<?php echo htmlspecialchars($d['topic_id']); ?>" onclick="window.location.href='mon_detail.php?course_id=<?php echo $d['course_id']; ?>'">
                            <img src="img/<?php echo htmlspecialchars($d['course_url']); ?>" alt="<?php echo htmlspecialchars($d['name']); ?>">
                            <div class="course-content">
                                <div class="course-details-top">
                                    <p class="course-provider"><?php echo htmlspecialchars($d['provider']); ?></p>
                                    <h3><?php echo htmlspecialchars($d['name']); ?></h3>
                                    <p class="course-skills"><?php echo htmlspecialchars($d['description']); ?></p>
                                </div>
                                <div class="course-details-bottom">
                                    <div class="course-meta">
                                        <span style="color: var(--bg-2); font-weight: 600;">Tiếp tục</span>
                                        <span class="course-reviews" style="margin-left:10px;"><?php echo htmlspecialchars($d['course_reviews']); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php
                        }
                    } else {
                        echo '<p>Không có dữ liệu khóa học nào được tìm thấy.</p>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include_once 'footer.php';?>
<?php include 'backtotop.php';?>

<?php $conn->close(); ?>
