<?php
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
include_once 'header.php';?>
<title>Khám phá môn học</title>
<main>
    <section class="featured-courses">
        <div class="content-row">
            <!-- Menu ngành học sidebar -->
            <div class="menu-sidebar">
                <table>
                    <tr>
                        <th class="theloai">Các ngành học</th>
                    </tr>
                    <?php
                    $sl = "SELECT topic_id, name FROM topics";
                    $kq_topics = mysqli_query($conn, $sl);
                    while($d = mysqli_fetch_array($kq_topics)) { ?>
                        <tr>
                            <td>
                                <a href="nganh_detail.php?topic_id=<?php echo $d['topic_id']; ?>" data-topic-id="<?php echo $d['topic_id']; ?>">
                                    <?php echo htmlspecialchars($d['name']); ?>
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
            
            <script>
            $(function() {
                // Lọc khóa học theo ngành (chỉ lọc trên trang, không chuyển trang)
                $('.menu-sidebar').on('click', 'a[data-topic-id]', function(e) {
                    // Nếu giữ Ctrl hoặc click chuột giữa thì cho phép mở tab mới
                    if (!e.ctrlKey && e.which !== 2) {
                        e.preventDefault();
                        var topicId = $(this).data('topic-id');
                        $('.course-card').hide().filter('[data-topic-id="' + topicId + '"]').show();
                    }
                });
                // Click vào tiêu đề để hiện tất cả
                $('.menu-sidebar').on('click', '.theloai', function(e) {
                    e.preventDefault();
                    $('.course-card').show();
                });
            });
            </script>

            <!-- Danh sách khóa học bên phải -->
            <div>
                <h2>Khám phá các khóa học</h2>
                <div class="course-grid">
                    <?php
                    $sl = ($search != '') 
                        ? "SELECT * FROM courses WHERE name LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'"
                        : "SELECT * FROM courses ORDER BY course_id ASC";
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
                                        <span style="color: var(--bg-2); font-weight: 600;">
                                            <?php echo (!empty($d['is_free']) && $d['is_free']) ? "Miễn phí" : number_format($d['price']) . " VNĐ"; ?>
                                        </span>
                                        <span style="margin-left:10px;"><?php echo htmlspecialchars($d['course_reviews']); ?></span>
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
