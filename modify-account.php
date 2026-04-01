<?php
session_start();
include("connect.php");

// 🔒 Check login
if(!isset($_SESSION['id'])){
    header("Location: signin.php");
    exit();
}

$id = $_SESSION['id'];

// 📥 Fetch user data
$query = mysqli_query($conn, "SELECT * FROM users WHERE Id='$id'");
$user = mysqli_fetch_assoc($query);

// ✏️ Update account
if(isset($_POST['submit'])){

    $name = mysqli_real_escape_string($conn, $_POST['FullName']);
    $email = mysqli_real_escape_string($conn, $_POST['Email']);
    $contact = mysqli_real_escape_string($conn, $_POST['ContactNumber']);
    $password = $_POST['Password'];
    $confirm = $_POST['ConfirmPassword'];

    // ✅ Check passwords
    if($password !== $confirm){
        echo "<script>alert('Passwords do not match');</script>";
    } else {

        // 🔐 Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // 🔄 Update query
        $update = mysqli_query($conn, "
            UPDATE users 
            SET FullName='$name', Email='$email', ContactNumber='$contact', Password='$hashedPassword'
            WHERE Id='$id'
        ");

        if($update){
            // 🔄 Update session
            $_SESSION['fullname'] = $name;
            $_SESSION['email'] = $email;

            echo "<script>alert('Account updated successfully'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Update failed');</script>";
        }
    }
}
?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function(){

    $("#search").on("keyup", function(){
        let search = $(this).val();

        $.ajax({
            url: "search.php",
            method: "POST",
            data: {search: search},
            success: function(data){
                $("#table-data").html(data);
            }
        });
    });

});
</script>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Modify Account</title>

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

/* Glass card */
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

/* headings */
.signup-card h2{
font-size:30px;
margin-bottom:8px;
}

.signup-card p{
opacity:0.85;
margin-bottom:25px;
}

/* FORM GRID (MAIN CHANGE) */
form{
display:grid;
grid-template-columns:1fr 1fr;
gap:18px;
}

/* full width items */
.full-width{
grid-column:span 2;
}

/* inputs */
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

/* button */
.signup-btn{
width:100%;
padding:14px;
border:none;
border-radius:10px;
/* background:linear-gradient(90deg,#ff2ea6,#6a5af9);
color:white; */
background:white;
color:#3a7bd5;
font-size:17px;
cursor:pointer;
transition:0.3s;
grid-column:span 2;
}

.signup-btn:hover{
transform:scale(1.03);
box-shadow:0 8px 20px rgba(0,0,0,0.2);
}

/* bottom text */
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

/* message */
.message {
text-align:center;
background:#f9eded;
padding:12px;
border-radius:6px;
margin-bottom:15px;
color:red;
}

/* RESPONSIVE */
@media(max-width:768px){
form{
grid-template-columns:1fr;
}

.signup-btn{
grid-column:span 1;
}
}</style>
</head>

<body>

<div class="signup-card">

<h2>Modify Account</h2>
<p>Update your account details below to keep your Smart Notes profile up to date.</p>

<form method="POST">

<div class="input-box">
<label>Full Name</label>
<input type="text" name="FullName" value="<?php echo $user['FullName']; ?>" required>
</div>

<div class="input-box">
<label>Email</label>
<input type="email" name="Email" value="<?php echo $user['Email']; ?>" required>
</div>

<div class="input-box">
<label>Contact Number</label>
<input type="text" name="ContactNumber" value="<?php echo $user['ContactNumber']; ?>" required>
</div>

<div class="input-box">
<label>Password</label>
<input type="password" name="Password" placeholder="Enter new password" required>
</div>

<div class="input-box">
<label>Confirm Password</label>
<input type="password" name="ConfirmPassword" placeholder="Confirm password" required>
</div>

<button class="signup-btn" name="submit">Update Account</button>

</form>

<div class="bottom-text">
<a href="index.php">← Back to Dashboard</a>
</div>

</div>

</body>
</html>