<?php include_once 'header.php';?>
<title>EduHub - Nền Tảng Học Tập Trực Tuyến</title>
    <main>
                <!-- Banner Topic -->
<section class="banner-topic">
    <h2>Chọn ngành học của bạn</h2>
    <div class="role-cards">
        <?php
        $sl = "SELECT * FROM topics";
        $kq = mysqli_query($conn, $sl);
        if ($kq && mysqli_num_rows($kq) > 0) {
            while($row = mysqli_fetch_array($kq)) {
        ?>
            <div class="role-card">
                <div class="role-image">
                    <img src="img/<?php echo htmlspecialchars($row['topic_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                </div>
                <div class="role-info">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                    <a href="nganh_detail.php?topic_id=<?php echo $row['topic_id']; ?>" class="more-details"><strong>Chi tiết</strong></a>
                </div>
            </div>
        <?php 
            }
        } else {
            echo '<p>Không có ngành học nào được tìm thấy.</p>';
        }
        ?>
    </div>
</section>


        <!-- Các khóa học đã đăng ký -->
        <section class="enrolled-courses">
            <h2>Các khóa học đã đăng ký</h2>
            <div class="course-grid">
                <?php
                $user_id = $_SESSION['user_id'];
                $sl = "SELECT c.* FROM enrollments e JOIN courses c ON e.course_id = c.course_id WHERE e.user_id = $user_id ORDER BY e.course_id ASC LIMIT 4";
                $kq = mysqli_query($conn, $sl);

                if ($kq && mysqli_num_rows($kq) > 0) {
                    while ($d = mysqli_fetch_assoc($kq)) {
                        ?>
                        <div class="course-card" onclick="window.location.href='mon_detail.php?course_id=<?php echo $d['course_id']; ?>'">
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
                    echo '<p>Bạn chưa đăng ký khóa học nào.</p>';
                }
                ?>
            </div>
            <button class="view-more-btn"><a href="trangtonghop_sau_login.php">XEM THÊM</a></button>
        </section>

        <!-- Free Courses Grid -->
        <section class="free-courses">
            <h2>Các khóa học miễn phí</h2>
            <div class="course-grid">
                <?php
                $sl = "SELECT * FROM courses WHERE tag = 'free' ORDER BY course_id ASC LIMIT 4";
                $kq = mysqli_query($conn, $sl);

                if ($kq && mysqli_num_rows($kq) > 0) {
                    while ($d = mysqli_fetch_assoc($kq)) {
                        ?>
                        <div class="course-card" onclick="window.location.href='mon_detail.php?course_id=<?php echo $d['course_id']; ?>'">
                            <img src="img/<?php echo htmlspecialchars($d['course_url']); ?>" alt="<?php echo htmlspecialchars($d['name']); ?>">
                            <div class="course-content">
                                <div class="course-details-top">
                                    <p class="course-provider"><?php echo htmlspecialchars($d['provider']); ?></p>
                                    <h3><?php echo htmlspecialchars($d['name']); ?></h3>
                                    <p class="course-skills"><?php echo htmlspecialchars($d['description']); ?></p>
                                </div>
                                <div class="course-details-bottom">
                                    <div class="course-meta">
                                        <span style="color:var(--bg-2); font-weight: 600;">Miễn phí</span>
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
            <button class="view-more-btn"><a href="trangtonghop.php">XEM THÊM</a></button>
        </section>

       <!-- feedbacks -->
        <section class="feedback">
            <h2>Học viên nói gì về chúng tôi</h2>
            <div class="feedback-container">
                <div class="feedback-slider">
                    <?php
                    $kq = mysqli_query($conn, "SELECT * FROM feedback_nganh ORDER BY feedback_nganh_id ASC LIMIT 4");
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
