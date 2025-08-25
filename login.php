<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <script src="jquery-3.7.1.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<!-- Header -->
    <header class="main-header">
        <nav class="navbar">
            <div class="logo">
                <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="index_sau_login.php">EduHub</a>
                <?php else: ?>
                    <a href="index.php">EduHub</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>
<?php
session_start();
$host="localhost";
$user="root";
$pass="";
$db="coursera";
$port=3307;
$conn=new mysqli($host,$user,$pass,$db,$port);
if($conn->connect_error){
    echo "Failed to connect DB".$conn->connect_error;
}

$signup_error_message = "";
$signin_error_message = "";

if(isset($_POST['signUp'])){
    $firstName=$_POST['fName'];
    $lastName=$_POST['lName'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    
    $checkEmail="SELECT * From users where email='$email'";
    $result=$conn->query($checkEmail);
    if($result->num_rows>0){
        $signup_error_message = "Email Address Already Exists !";
    }
    else{
        $insertQuery="INSERT INTO users(fname,lname,email,password)
                    VALUES ('$firstName','$lastName','$email','$password')";
            if($conn->query($insertQuery)==TRUE){
                header("location: login.php?register_success=1");
                exit();
            }
            else{
                $signup_error_message = "Error:".$conn->error;
            }
    }
}

if(isset($_POST['signIn'])){
$email=$_POST['email'];
$password=$_POST['password'];

$sql="SELECT * FROM users WHERE email='$email' and password='$password'";
$result=$conn->query($sql);
if($result->num_rows>0){
    $row=$result->fetch_assoc();
    $_SESSION['user_id'] = $row['user_id'];
    $_SESSION['email'] = $row['email'];
    $_SESSION['first_name'] = $row['fname'];
    $_SESSION['last_name'] = $row['lname'];
    header("Location: index_sau_login.php");
    exit();
}
else{
    $signin_error_message = "Incorrect Email or Password";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register & Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<style>
    .container{
    background:var(--bg-1);
    width:450px;
    padding:1.5rem;
    margin:225px auto;   
    box-shadow:var(--card-shadow);
}
.form-title{text-align:center;}
input{
    width:100%;   
    border:none;
    background-color:transparent;
    border-bottom:1px solid var(--border-color);
    padding-left:1.5rem;
}
.input-group i{position:absolute;}
input:focus{
    outline:transparent;
    border-bottom:2px solid var(--bg-2);
}
input::placeholder{
    color:transparent;
}
label{
    color:var(--text-color-dark);
    position:relative;
    left: 1.6em ;
    top: -2em;
    cursor:auto;
    transition:0.3s ease all;
}
input:focus~label,input:not(:placeholder-shown)~label{
    top:-3em;
    color:#88074e; 
    font-size:15px;
}
.or{
    font-size:1.1rem;
    margin-top:0.5rem;
    text-align:center;
}

.links{
    display:flex;
    justify-content:space-around;
    padding:0 4rem;
    margin-top:0.9rem;
    font-weight:bold;
}
button{
    color:var(--bg-2);
    border:none;
    font-size:1rem;
    font-weight:bold;
}
button:hover{text-decoration:underline;}
.error-box {
    background-color: #f8d7da; 
    color: #721c24; 
    margin-bottom:1.5rem;
    border-radius: var(--border-radius-md);
    text-align: center;
}
</style>
<body>
    <div class="container" id="signup" <?php echo ($signup_error_message != "") ? 'style="display:block;"' : 'style="display:none;"'; ?>>
      <h1 class="form-title">Register</h1>
      <form method="post" action="login.php">
        <div class="input-group">
           <i class="fas fa-user"></i>
           <input type="text" name="fName" id="fName" placeholder="First Name" value="<?php echo isset($firstName) ? htmlspecialchars($firstName) : ''; ?>" required>
           <label for="fname">First Name</label>
        </div>
        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" name="lName" id="lName" placeholder="Last Name" value="<?php echo isset($lastName) ? htmlspecialchars($lastName) : ''; ?>" required>
            <label for="lName">Last Name</label>
        </div>
        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" id="email" placeholder="Email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
            <label for="email">Email</label>
        </div>
        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" id="password" placeholder="Password" required>
            <label for="password">Password</label>
        </div>
        <div id="signup-error-message" class="error-box" <?php echo ($signup_error_message != "") ? 'style="display:block;"' : ''; ?>>
          <?php echo $signup_error_message; ?>
        </div>
       <input type="submit" class="btn-sign-up" value="Sign Up" name="signUp">
      </form>
      <div class="links">
        <p>Already Have Account ?</p>
        <button id="signInButton">Sign In</button>
      </div>
    </div>

    <div class="container" id="signIn" <?php echo ($signin_error_message != "" || (isset($_GET['register_success']) && $_GET['register_success'] == 1) || (!isset($_POST['signUp']) && !isset($_POST['signIn']))) ? 'style="display:block;"' : 'style="display:none;"'; ?>>
        <h1 class="form-title">Sign In</h1>
        <form method="post" action="login.php">
          <div class="input-group">
              <i class="fas fa-envelope"></i>
              <input type="email" name="email" id="email" placeholder="Email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
              <label for="email">Email</label>
          </div>
          <div class="input-group">
              <i class="fas fa-lock"></i>
              <input type="password" name="password" id="password" placeholder="Password" required>
              <label for="password">Password</label>
          </div>
          <div id="signin-error-message" class="error-box" <?php echo ($signin_error_message != "") ? 'style="display:block;"' : ''; ?>>
            <?php echo $signin_error_message; ?>
          </div>
         <input type="submit" class="btn-sign-in" value="Sign In" name="signIn">
        </form>
        <div class="links">
          <p>Don't have account yet?</p>
          <button id="signUpButton">Sign Up</button>
        </div>
      </div>
      <script>
    const signUpButton=document.getElementById('signUpButton'); // Lấy nút "Sign Up"
    const signInButton=document.getElementById('signInButton');  // Lấy nút "Sign In"
    const signInForm=document.getElementById('signIn');     // Lấy form đăng nhập
    const signUpForm=document.getElementById('signup');   // Lấy form đăng ký

    // Khi nút Sign Up được nhấn, ẩn form đăng nhập và hiển thị form đăng ký
    signUpButton.addEventListener('click',function(){ 
    signInForm.style.display="none";    // Ẩn form Đăng nhập
    signUpForm.style.display="block";   // Hiện form Đăng ký
    })

    // Khi nút "Sign In" được nhấp:
    signInButton.addEventListener('click', function(){
    signInForm.style.display="block"; // Hiện form Đăng nhập
    signUpForm.style.display="none";  // Ẩn form Đăng ký      
    })
      </script>

</body>
</html>
