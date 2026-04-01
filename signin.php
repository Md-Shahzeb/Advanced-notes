<?php
// 🔐 Secure session settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
session_start();

include("connect.php");

// 🔐 Session timeout (15 min)
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 900)) {
    session_unset();
    session_destroy();
    header("Location: signin.php");
    exit();
}
$_SESSION['LAST_ACTIVITY'] = time();

// 🔐 Initialize login attempts
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}

if(isset($_POST['submit'])) {

    // 🔐 Limit attempts
    if ($_SESSION['login_attempts'] >= 5) {
        die("Too many login attempts. Try again later.");
    }

    $Email = trim($_POST['email']);
    $Password = $_POST['password'];

    // 🔐 Validate email
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format");
    }

    // 🔐 Prepared statement
    $stmt = $conn->prepare("SELECT * FROM users WHERE Email = ?");
    $stmt->bind_param("s", $Email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){

        $row = $result->fetch_assoc();

        // 🔐 Verify password
        if(password_verify($Password, $row['Password'])) {

            session_regenerate_id(true);

            $_SESSION['valid'] = true;
            $_SESSION['fullname'] = $row['FullName'];
            $_SESSION['contactnumber'] = $row['ContactNumber'];
            $_SESSION['id'] = $row['Id'];

            // 🔐 Store user device info
            $_SESSION['ip'] = $_SERVER['REMOTE_ADDR'];
            $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];

            $_SESSION['login_attempts'] = 0;

            
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header('dashboard.php');
            exit;
        }

            header("Location: index.php");
            exit();

        } else {
            $_SESSION['login_attempts']++;
            echo "<script>alert('Wrong Email or Password');</script>";
        }

    } else {
        $_SESSION['login_attempts']++;
        echo "<script>alert('Wrong Email or Password');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Smart Notes Login</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
height:100vh;
display:flex;
align-items:center;
justify-content:center;
background:linear-gradient(135deg,#43c6ac,#3a7bd5);
}

.login-card{
width:420px;
padding:45px;
background:rgba(255,255,255,0.18);
backdrop-filter:blur(18px);
border-radius:20px;
box-shadow:0 15px 40px rgba(0,0,0,0.25);
color:white;
}

.logo{
text-align:center;
font-size:32px;
margin-bottom:10px;
}

.subtitle{
text-align:center;
opacity:0.8;
margin-bottom:30px;
}

.input-box{
position:relative;
margin-bottom:20px;
}

.input-box i{
position:absolute;
left:12px;
top:14px;
color:#fff;
}

.input-box input{
width:100%;
padding:12px 12px 12px 40px;
border:none;
border-radius:10px;
background:rgba(255,255,255,0.25);
color:white;
font-size:15px;
outline:none;
}

.input-box input::placeholder{
color:#eee;
}

.login-btn{
width:100%;
padding:13px;
border:none;
border-radius:10px;
background:white;
color:#3a7bd5;
font-size:16px;
font-weight:600;
cursor:pointer;
transition:0.3s;
}

.login-btn:hover{
transform:translateY(-2px);
box-shadow:0 6px 15px rgba(0,0,0,0.25);
}

.bottom-text{
text-align:center;
margin-top:20px;
font-size:14px;
}

.bottom-text a{
color:white;
font-weight:600;
text-decoration:none;
}
/* 📱 MOBILE OPTIMIZATION */
@media (max-width:480px){

.login-card{
padding:30px 20px;
border-radius:15px;
}

.logo{
font-size:24px;
}

.subtitle{
font-size:13px;
}

.input-box input{
font-size:13px;
padding:11px 11px 11px 38px;
}

.login-btn{
font-size:14px;
padding:11px;
}

}
</style>
</head>

<body>

<div class="login-card">

<div class="logo">
<i class="fa-solid fa-note-sticky"></i> Smart Notes
</div>

<div class="subtitle">
Login to manage your inventory
</div>

<form method="POST">

<div class="input-box">
<i class="fa-solid fa-envelope"></i>
<input type="email" name="email" placeholder="Email Address" required>
</div>

<div class="input-box">
<i class="fa-solid fa-lock"></i>
<input type="password" name="password" placeholder="Password" required>
</div>

<button class="login-btn" name="submit">
<i class="fa-solid fa-right-to-bracket"></i> Login
</button>

</form>

<div class="bottom-text">
Don't have an account? <a href="signup.php">Sign Up</a>
</div>

</div>

</body>
</html>