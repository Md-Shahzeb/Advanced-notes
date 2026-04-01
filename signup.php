<?php
session_start();
include("connect.php");

if(isset($_POST['submit'])){

    $FullName = trim($_POST['FullName']);
    $Email = trim($_POST['Email']);
    $ContactNumber = trim($_POST['ContactNumber']);
    $Password = $_POST['Password'];
    $ConfirmPassword = $_POST['ConfirmPassword'];

    // ✅ Validation
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL)){
        die("Invalid Email");
    }

    if(strlen($Password) < 6){
        die("Password must be at least 6 characters");
    }

    // if($Password !== $ConfirmPassword){
    //     die("Passwords do not match");
    // }

    // 🔍 Check if email exists
    $stmt = $conn->prepare("SELECT Id FROM users WHERE Email = ?");
    $stmt->bind_param("s", $Email);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows > 0){
        die("Email already exists");
    }

    // 🔐 Hash password
    $hashedPassword = password_hash($Password, PASSWORD_DEFAULT);

    // ✅ Insert user
    $stmt = $conn->prepare("INSERT INTO users (FullName, Email, ContactNumber, Password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $FullName, $Email, $ContactNumber, $hashedPassword);

    if($stmt->execute()){

        $_SESSION['valid'] = true;
        $_SESSION['fullname'] = $FullName;
        $_SESSION['contactnumber'] = $ContactNumber;
        $_SESSION['id'] = $stmt->insert_id;

        header("Location:index.php");
        exit();

    } else {
        die("Registration failed");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Account</title>

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
min-height:100vh;
display:flex;
align-items:center;
justify-content:center;
background:linear-gradient(135deg,#43c6ac,#3a7bd5);
padding:20px;
}

.signup-card{
width:100%;
max-width:800px;
padding:40px;
background:rgba(255,255,255,0.15);
backdrop-filter:blur(20px);
border-radius:18px;
box-shadow:0 15px 40px rgba(0,0,0,0.25);
color:white;
}

.signup-card h2{
font-size:30px;
margin-bottom:8px;
}

.signup-card p{
opacity:0.85;
margin-bottom:25px;
}

form{
display:grid;
grid-template-columns:1fr 1fr;
gap:18px;
}

.full-width{
grid-column:span 2;
}

.input-box{
display:flex;
flex-direction:column;
}

.input-box label{
font-size:13px;
margin-bottom:5px;
opacity:0.85;
}

.input-box input{
width:100%;
padding:12px;
border:none;
border-radius:8px;
background:rgba(255,255,255,0.25);
color:white;
outline:none;
transition:0.3s;
}

.input-box input:focus{
background:rgba(255,255,255,0.35);
}

.input-box input::placeholder{
color:#eee;
}

.signup-btn{
width:100%;
padding:14px;
border:none;
border-radius:10px;
background:white;
color:#3a7bd5;
font-weight:bold;
font-size:17px;
cursor:pointer;
transition:0.3s;
grid-column:span 2;
}

.signup-btn:hover{
transform:scale(1.03);
box-shadow:0 8px 20px rgba(0,0,0,0.2);
}

.bottom-text{
margin-top:20px;
font-size:14px;
text-align:center;
}

.bottom-text a{
color:#fff;
font-weight:600;
text-decoration:none;
}

/* password message */
#password-message{
font-size:13px;
margin-top:5px;
}

@media(max-width:768px){
form{
grid-template-columns:1fr;
}

.signup-btn{
grid-column:span 1;
}
}
</style>
</head>

<body>

<div class="signup-card">

<h2>Create Account</h2>
<p>Register to start using Smart Notes</p>

<form method="POST" onsubmit="return validateForm()">

<div class="input-box">
<label>Full Name</label>
<input type="text" name="FullName" placeholder="Enter your name" required>
</div>

<div class="input-box">
<label>Email</label>
<input type="email" name="Email" placeholder="Enter your email" required>
</div>

<div class="input-box">
<label>Contact Number</label>
<input type="text" name="ContactNumber" placeholder="Enter your contact number" required>
</div>

<div class="input-box">
<label>Password</label>
<input type="password" id="password" name="Password" placeholder="Create password" required>
</div>

<div class="input-box">
<label>Confirm Password</label>
<input type="password" id="confirmPassword" name="ConfirmPassword" placeholder="Confirm password" required>
<div id="password-message"></div>
</div>

<button class="signup-btn" name="submit">Submit</button>

</form>

<div class="bottom-text">
Already have an account? <a href="signin.php">Sign In</a>
</div>

</div>

<!-- ✅ JavaScript -->
<script>
const password = document.getElementById("password");
const confirmPassword = document.getElementById("confirmPassword");
const message = document.getElementById("password-message");

// Live check
function checkPasswordMatch() {
    if (confirmPassword.value === "") {
        message.textContent = "";
        return;
    }

    if (password.value === confirmPassword.value) {
        message.textContent = "✔ Passwords match";
        message.style.color = "lightgreen";
    } else {
        message.textContent = "✖ Passwords do not match";
        message.style.color = "red";
    }
}

password.addEventListener("keyup", checkPasswordMatch);
confirmPassword.addEventListener("keyup", checkPasswordMatch);

// Prevent wrong submit
function validateForm() {
    if (password.value !== confirmPassword.value) {
        alert("Passwords do not match!");
        return false;
    }
    return true;
}
</script>

</body>
</html>