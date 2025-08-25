<?php include_once 'header.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Liên hệ</title>
  <style>
    body {
      background-color: #f1f5f9;
    }

    .page-wrapper {
      padding-top: 120px;
      padding-bottom: 80px;
      display: flex;
      justify-content: center;
    }

    .contact-container {
      max-width: 900px;
      width: 100%;
      padding: 40px;
      background-color: #fff;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      border-radius: 12px;
      font-family: 'Segoe UI', Tahoma, sans-serif;
      color: #333;
    }

    .contact-container h1 {
      font-size: 32px;
      font-weight: bold;
      color: #2c3e50;
      margin-bottom: 30px;
      text-align: center;
    }

    .contact-container h3 {
      margin-top: 30px;
      color: #2c3e50;
    }

    .contact-container p {
      font-size: 16px;
      margin-bottom: 20px;
      line-height: 1.8;
    }

    .contact-container ul {
      padding-left: 20px;
      font-size: 16px;
    }

    .contact-container li {
      margin-bottom: 10px;
    }

    .contact-container a {
      color: #2563eb;
      text-decoration: none;
    }

    .contact-container a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="page-wrapper">
    <div class="contact-container">
      <h1>Liên hệ với chúng tôi</h1>
      <p>Nếu bạn cần hỗ trợ trong quá trình học, có góp ý hoặc muốn hợp tác, bạn có thể liên hệ với chúng tôi thông qua các kênh bên dưới. Đội ngũ của chúng tôi sẽ phản hồi trong thời gian sớm nhất.</p>

      <h3>Thông tin liên hệ trực tiếp:</h3>
      <ul>
        <li><strong>Email hỗ trợ:</strong> support@khoahoconline.vn</li>
        <li><strong>Hotline:</strong> 0123 456 789 (8:00 - 22:00 hàng ngày)</li>
        <li><strong>Facebook:</strong> <a href="#">fb.com/khoahoconline</a></li>
        <li><strong>Văn phòng:</strong> 123 Đường Học Tập, P.7, Q.1, TP.HCM</li>
      </ul>

      <h3>Hợp tác & Truyền thông:</h3>
      <ul>
        <li><strong>Email đối tác:</strong> partners@khoahoconline.vn</li>
        <li><strong>Email kỹ thuật:</strong> tech@khoahoconline.vn</li>
        <li><strong>Email góp ý chất lượng:</strong> quality@khoahoconline.vn</li>
      </ul>
    </div>
  </div>

  <?php include_once 'footer.php'; ?>
</body>
</html>

<?php include 'backtotop.php'; ?>