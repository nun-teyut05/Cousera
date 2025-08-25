
<?php include_once 'header.php';?>
<title>EduHub - Nền Tảng Học Tập Trực Tuyến</title>
    <main>
        <!-- Banner Section -->
        <section class="banner">
         <div class="banner">
          <div class="banner-overlay">
           <div class="banner-content">
             <h1>Học từ những<br>Chuyên gia hàng đầu</h1>
             <p>Khám phá hơn 1000+ khóa học chất lượng cao từ các trường đại học và công ty hàng đầu thế giới</p>
             <a href="trangtonghop.php" class="cta-button">BẮT ĐẦU HỌC NGAY</a>
           </div>
          </div>
         </div>
        </section>

        <!-- Partner Bar -->
        <section class="partner-bar">
            <p>Học từ 275+ đối tác hàng đầu</p>
            <div class="partner-logos">
                <img src="img/partner1.jpg" alt="Google">
                <img src="img/partner2.jpg" alt="IBM">
                <img src="img/partner3.jpg" alt="Microsoft">
                <img src="img/partner4.jpg" alt="Intel">
                <img src="img/partner5.jpg" alt="Meta">
            </div>
        </section>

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


   

        <!-- Featured Courses Grid -->
        <section class="featured-courses">
            <h2>Khám phá các khóa học hàng đầu</h2>
            <div class="course-grid">
                <?php
                $sl = "SELECT * FROM courses WHERE tag = 'hot' ORDER BY course_id ASC LIMIT 4";
                $kq = mysqli_query($conn, $sl);

                if ($kq && mysqli_num_rows($kq) > 0) {
                    while ($row = mysqli_fetch_assoc($kq)) {
                        ?>
                        <div class="course-card" onclick="window.location.href='mon_detail.php?course_id=<?php echo $row['course_id']; ?>'">
                            <img src="img/<?php echo htmlspecialchars($row['course_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                            <div class="course-content">
                                <div class="course-details-top">
                                    <p class="course-provider"><?php echo htmlspecialchars($row['provider']); ?></p>
                                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                                    <p class="course-skills"><?php echo htmlspecialchars($row['description']); ?></p>
                                </div>
                                <div class="course-details-bottom">
                                    <div class="course-meta">
                                        <span style="color: var(--bg-2); font-weight: 600;"><?php echo number_format($row['price']); ?> VNĐ</span>
                                        <span class="course-reviews" style="margin-left:10px;"><?php echo htmlspecialchars($row['course_reviews']); ?></span>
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

        <!-- Free Courses Grid -->
        <section class="free-courses">
            <h2>Các khóa học miễn phí</h2>
            <div class="course-grid">
                <?php
                $sl = "SELECT * FROM courses WHERE tag = 'free' ORDER BY course_id ASC LIMIT 4";
                $kq = mysqli_query($conn, $sl);

                if ($kq && mysqli_num_rows($kq) > 0) {
                    while ($row = mysqli_fetch_assoc($kq)) {
                        ?>
                        <div class="course-card" onclick="window.location.href='mon_detail.php?course_id=<?php echo $row['course_id']; ?>'">
                            <img src="img/<?php echo htmlspecialchars($row['course_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                            <div class="course-content">
                                <div class="course-details-top">
                                    <p class="course-provider"><?php echo htmlspecialchars($row['provider']); ?></p>
                                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                                    <p class="course-skills"><?php echo htmlspecialchars($row['description']); ?></p>
                                </div>
                                <div class="course-details-bottom">
                                    <div class="course-meta">
                                        <span style="color:var(--bg-2); font-weight: 600;">Miễn phí</span>
                                        <span class="course-reviews" style="margin-left:10px;"><?php echo htmlspecialchars($row['course_reviews']); ?></span>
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
                   $sl = "SELECT * FROM feedback_nganh ORDER BY feedback_nganh_id ASC LIMIT 4";
                   $kq = mysqli_query($conn, $sl);
                   if ($kq && mysqli_num_rows($kq) > 0) {
                    while ($row = mysqli_fetch_assoc($kq)) {
                        ?>
                        <div class="feedback-card">
                            <div class="feedback-user">
                                <div class="feedback-user-info">
                                    <p><?php echo htmlspecialchars($row['name_nganh']); ?>
                                    <br> <?php echo htmlspecialchars($row['position_nganh']); ?></p>
                                </div>
                            </div>
                            <div class="feedback-content">
                                <p><?php echo htmlspecialchars($row['message_nganh']); ?></p>
                            </div>
                        </div>  
                        <?php
                    }
                    } else {
                        echo '<p>Không có dữ liệu đánh giá nào được tìm thấy.</p>';
                    }
                    ?>
                </div>
            </div>
        </section>

        <!-- CTA Block -->
        <section class="cta-block">
            <div class="cta-content">
                <h2>EduHub Plus</h2>
                <p><strong>90% học viên </strong> cho biết họ đã nhận được lợi ích nghề nghiệp sau khóa học, như nâng cao kỹ năng, tăng thu nhập hoặc tìm được công việc mới<strong>(Theo Báo cáo Học viên 2024)</strong></p>
                <a href="login.php" class="cta-button">ĐĂNG KÝ NGAY</a>
            </div>
        </section>
    </main>
<?php include_once 'footer.php';?>
<?php include 'backtotop.php';?>
</body>
</html>
<?php $conn->close(); ?>
