<?php
session_start();
include("connect.php");

// ✅ FIX 1: Check 'id' not 'valid'
if(!isset($_SESSION['id'])){
    header("Location: signin.php");
    exit();
}

// ✅ FIX 2: Cast to int — prevents empty string being used in queries
$id = (int)$_SESSION['id'];

if($id <= 0){
    header("Location: signin.php");
    exit();
}

// ✅ FIX 3: Use $id safely in query
$userQuery = mysqli_query($conn, "SELECT * FROM users WHERE Id='$id'");

// ✅ FIX 4: Check if user actually exists
if(!$userQuery || mysqli_num_rows($userQuery) == 0){
    session_destroy();
    header("Location: signin.php");
    exit();
}

$user = mysqli_fetch_assoc($userQuery);

$res_FullName      = $user['FullName'];
$res_Email         = $user['Email'];
$res_ContactNumber = $user['ContactNumber'];
$res_id            = $user['Id'];

// ✅ FIX 5: Use int $id in JOIN query (no quotes needed for int)
$sql = "SELECT notes.*, users.Email 
        FROM notes 
        INNER JOIN users 
        ON notes.user_id = users.Id
        WHERE notes.user_id = $id
        ORDER BY notes.id DESC";

$result = mysqli_query($conn, $sql) or die("Query Error: " . mysqli_error($conn));

$total      = 0;
$expired    = 0;
$expiring   = 0;
$fresh      = 0;
$veryFresh  = 0;
$totalValue = 0;
$today      = date("Y-m-d");
$items      = [];

while ($row = mysqli_fetch_assoc($result)) {

    $total++;
    $expiry      = $row["ExpiryDate"];
    $amount      = (float)$row["Amount"];
    $totalValue += $amount;

    $daysLeft = (strtotime($expiry) - strtotime($today)) / (60 * 60 * 24);

    if ($daysLeft < 0) {
        $status = "Expired";
        $badge  = "bg-danger";
        $expired++;
    } elseif ($daysLeft <= 7) {
        $status = "Expiring Soon";
        $badge  = "bg-warning text-dark";
        $expiring++;
    } elseif ($daysLeft <= 30) {
        $status = "Fresh";
        $badge  = "bg-primary";
        $fresh++;
    } else {
        $status = "Very Fresh";
        $badge  = "bg-success";
        $veryFresh++;
    }

    $row["status"]   = $status;
    $row["badge"]    = $badge;
    $row["daysLeft"] = floor($daysLeft);
    $items[]         = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Expiry Tracker Pro</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6fb;
    font-family:'Segoe UI',sans-serif;
}

.dashboard-header{
    background:linear-gradient(135deg,#7b2ff7,#f107a3);
    padding:30px;
    border-radius:20px;
    color:white;
    margin-top:30px;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
}
/* ===== HEADER ===== */
.bs-header {
    background: linear-gradient(90deg, #3a1060 0%, #7b1fa2 30%, #c2185b 70%, #e64a19 100%);
    /* border-radius: 14px; */
    padding: 0 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 125px;
    gap: 20px;
    margin-bottom: 24px;
}

/* White logo box */
.bs-logo-box {
    background: #ffffff;
    border-radius: 10px;
    padding: 8px 14px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    justify-content: center;
    min-width: 110px;
    flex-shrink: 0;
}
.bs-logo-box img {
    height: 46px;
    width: auto;
    object-fit: contain;
}
.bs-logo-line1 {
    font-size: 1rem; font-weight: 800;
    letter-spacing: 2px; text-transform: uppercase;
    font-family: 'Barlow', Arial, sans-serif; line-height: 1.15;
    color: #1a1a2e;
}
.bs-logo-line1 span { color: #e8430a; }
.bs-logo-line2 {
    font-size: 1rem; font-weight: 800;
    letter-spacing: 2px; text-transform: uppercase;
    color: #e8430a;
    font-family: 'Barlow', Arial, sans-serif; line-height: 1.15;
}

/* Divider */
.bs-vdivider {
    width: 2px; height: 44px; flex-shrink: 0;
    background: linear-gradient(180deg, transparent, rgba(255,255,255,0.6), transparent);
    border-radius: 2px;
}

/* Tagline */
.bs-tagline { flex: 1; display: flex; flex-direction: column; gap: 4px; }
.bs-tagline-top {
    font-size: 0.82rem; font-weight: 700;
    color: #ffffff; letter-spacing: 2.5px;
    text-transform: uppercase;
    font-family: 'Barlow', Arial, sans-serif;
    display: flex; align-items: center; gap: 8px;
}
.bs-highlight {
    background: rgba(255,255,255,0.22);
    border: 1px solid rgba(255,255,255,0.35);
    border-radius: 4px;
    padding: 1px 8px;
    font-size: 0.82rem; font-weight: 700;
    letter-spacing: 2px; color: #ffffff;
}
.bs-tagline-sub {
    font-size: 0.62rem; font-weight: 400;
    color: rgba(255,255,255,0.7);
    letter-spacing: 2px; text-transform: uppercase;
    font-family: 'Barlow', Arial, sans-serif;
}

/* Buttons */
.bs-header-right { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
.bs-btn {
    font-size: 0.82rem; font-weight: 600;
    padding: 9px 20px; border-radius: 8px;
    border: none; cursor: pointer; text-decoration: none;
    font-family: 'Barlow', Arial, sans-serif;
    display: inline-flex; align-items: center; gap: 6px;
    white-space: nowrap;
}
.bs-btn-ghost {
    background: rgba(255,255,255,0.15);
    color: #ffffff;
    border: 1.5px solid rgba(255,255,255,0.4);
}
.bs-btn-ghost:hover { background: rgba(255,255,255,0.25); }
.bs-btn-solid {
    background: #ffffff;
    color: #3a1060;
    font-weight: 700;
}
.bs-btn-solid:hover { background: #f0e6ff; }

/* CARD BASE */
.stat-card{
    border-radius:18px;
    padding:20px;
    color:white;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    transition:0.3s;
    position:relative;
    overflow:hidden;
}

/* HOVER EFFECT */
.stat-card:hover{
    transform:translateY(-5px);
    box-shadow:0 12px 25px rgba(0,0,0,0.15);
}

/* TITLE */
.stat-title{
    font-size:13px;
    letter-spacing:1px;
    text-transform:uppercase;
    opacity:0.85;
    font-weight:600;
}

/* NUMBER */
.stat-number{
    font-size:28px;
    font-weight:700;
    margin-top:8px;
}

/* COLORS (GRADIENTS) */
.card-purple{ background:linear-gradient(135deg,#667eea,#764ba2); }
.card-red{ background:linear-gradient(135deg,#ff416c,#ff4b2b); }
.card-orange{ background:linear-gradient(135deg,#f7971e,#ffd200); }
.card-blue{ background:linear-gradient(135deg,#36d1dc,#5b86e5); }
.card-green{ background:linear-gradient(135deg,#11998e,#38ef7d); }

/* MOBILE IMPROVEMENTS */
@media (max-width:768px){

    .stat-card{
        padding:16px;
        border-radius:14px;
    }

    .stat-number{
        font-size:22px;
    }

    .stat-title{
        font-size:11px;
    }
}

.stat-card{
    border-radius:20px;
    padding:30px;
     margin: 0 4px;
    color:white;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    transition:0.3s;
}
.stat-card:hover{ transform:translateY(-5px); }

.card-purple{ background:linear-gradient(135deg,#667eea,#764ba2); }
.card-red{ background:linear-gradient(135deg,#ff416c,#ff4b2b); }
.card-orange{ background:linear-gradient(135deg,#f7971e,#ffd200); }
.card-blue{ background:linear-gradient(135deg,#36d1dc,#5b86e5); }
.card-green{ background:linear-gradient(135deg,#11998e,#38ef7d); }

.stat-number{
    font-size:28px;
    font-weight:bold;
}

.table-card{
    background:white;
    border-radius:20px;
    padding:25px;
    margin-top:30px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.table thead{
    background:#7b2ff7;
    color:white;
}

.badge{
    padding:8px 12px;
    font-size:12px;
}
.account-menu{
    position:absolute;
    top:35px;
    right:205px;
}

/* Account Button */
.account-btn{
    background:#ffffff;
    border:none;
    padding: 8px 14px;
    font-size:15px;
    cursor:pointer;
    border-radius:6px;
    box-shadow:0 2px 8px rgba(0,0,0,0.2);
}

/* Dropdown */
.dropdown-content{
    display:none;
    position:absolute;
    right:0;
    background:#fff;
    min-width:160px;
    box-shadow:0 4px 10px rgba(0,0,0,0.15);
    border-radius:6px;
    margin-top:8px;
}

/* Dropdown links */
.dropdown-content a{
    display:block;
    padding:12px;
    text-decoration:none;
    color:#333;
}

.dropdown-content a:hover{
    background:#f1f1f1;
}

.show{
    display:block;
}
/* ===== ACCOUNT DROPDOWN ===== */
.bs-account-wrapper {
    position: relative;
    display: inline-block;
}

.bs-dropdown {
    display: none;
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    background: #ffffff;
    border-radius: 10px;
    min-width: 180px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.18), 0 2px 6px rgba(0,0,0,0.10);
    z-index: 999;
    overflow: hidden;
    animation: dropFade 0.18s ease;
}

/* Arrow pointer on top */
.bs-dropdown::before {
    content: '';
    position: absolute;
    top: -7px;
    right: 18px;
    width: 14px;
    height: 14px;
    background: #ffffff;
    transform: rotate(45deg);
    border-radius: 2px;
    box-shadow: -2px -2px 5px rgba(0,0,0,0.06);
}

.bs-dropdown.open {
    display: block;
}

@keyframes dropFade {
    from { opacity: 0; transform: translateY(-6px); }
    to   { opacity: 1; transform: translateY(0); }
}

.bs-dropdown-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 18px;
    font-size: 0.85rem;
    font-weight: 500;
    color: #1a1a2e;
    text-decoration: none;
    font-family: Arial, sans-serif;
    transition: background 0.15s;
}

.bs-dropdown-item:hover {
    background: #f4f0ff;
    color: #6a0dad;
}

.bs-drop-icon {
    font-size: 1rem;
    width: 18px;
    text-align: center;
}

.bs-dropdown-divider {
    height: 1px;
    background: #eeeeee;
    margin: 2px 0;
}

/* Logout in red */
.bs-logout {
    color: #c0392b;
}

.bs-logout:hover {
    background: #fff0f0;
    color: #a93226;
}
/* HAMBURGER */
/* LEFT SIDE */
/* LEFT SIDE */
.bs-left{
    display:flex;
    align-items:center;
    gap:10px;
}

/* HAMBURGER */
.bs-hamburger{
    display:none;
    font-size:26px;
    background:none;
    border:none;
    color:white;
    cursor:pointer;
}

/* MOBILE MENU */
.bs-mobile-menu{
    position:absolute;
    top:90px;
    right:20px;
    width:250px;

    display:none;
    flex-direction:column;

    background:#fff;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    overflow:hidden;
    z-index:999;
}

/* SHOW MENU */
.bs-mobile-menu.active{
    display:flex;
}

/* MENU ITEMS */
.bs-mobile-menu a{
    padding:14px;
    text-decoration:none;
    color:#333;
    border-bottom:1px solid #eee;
    font-weight:500;
}

.bs-mobile-menu a:hover{
    background:#f4f0ff;
}

.bs-mobile-menu a:last-child{
    border:none;
}

/* MOBILE VIEW */
@media (max-width:768px){

    .bs-vdivider,
    .bs-tagline,
    .bs-header-right{
        display:none;
    }

    .bs-left{
        width:100%;
        justify-content:space-between;
    }

    .bs-hamburger{
        display:block;
    }

    .bs-header{
        height:auto;
        padding:15px;
    }
}
/* ✅ THIS MAKES IT OPEN */
.bs-mobile-menu.active{
    display:flex;
}

/* ✅ MOBILE FIX */
@media (max-width:768px){

    .bs-vdivider,
    .bs-tagline,
    .bs-header-right{
        display:none;
    }

    .bs-left{
        width:100%;
        justify-content:space-between; /* 🔥 THIS pushes hamburger to right */
    }

    .bs-hamburger{
        display:block;
    }
}
/* DESKTOP MENU */
.bs-desktop-menu{
    display:flex;
    align-items:center;
    gap:10px;
}
@media (max-width: 768px) {
    table thead {
        display: none;
    }
}

/* MOBILE VIEW */
@media (max-width:768px){

    .bs-vdivider{
        display:none;
    }

    .bs-tagline{
        display:none;
    }

    .bs-desktop-menu{
        display:none;
    }

    .bs-hamburger{
        display:block;
    }

    .bs-header{
        height:auto;
        padding:15px;
    }
}
/* MOBILE FIXES */
@media (max-width:768px){
    .bs-header{
        flex-direction:column;
        align-items:flex-start;
    }

    table{
        font-size:12px;
    }

    .btn-sm{
        font-size:11px;
        padding:4px 6px;
    }
    
}
.bs-welcome {
    margin-top: 6px;
    font-size: 14px;
    color: #ffffffcc;
    font-weight: 400;
}

.bs-welcome span {
    color: #fff;
    font-weight: 600;
}
/* 📱 Tablet */
@media (max-width: 992px) {
    .bs-welcome {
        font-size: 13px;
    }
}

/* 📱 Mobile */
@media (max-width: 768px) {
    .bs-welcome {
        display: none; /* hide for clean mobile header */
    }
}

</style>
</head>

<body>


<!-- Header -->
<!-- HEADER -->
 <!-- HEADER -->
<div class="bs-header">

    <!-- LEFT (Logo + Hamburger) -->
    <div class="bs-left">
        <div class="bs-logo-box">
            <img src="img/bs-logo-Awv9KMW32buJvjxW.png" alt="Bharat Synergies">
        </div>

        <!-- Hamburger -->
        <button class="bs-hamburger" onclick="toggleMobileMenu()">☰</button>
    </div>

    <!-- Divider -->
    <div class="bs-vdivider"></div>

    <!-- Tagline -->
    <div class="bs-tagline">
        <div class="bs-tagline-top">
            SMART <span class="bs-highlight">NOTES MANAGEMENT</span>
        </div>
        <!-- <div class="bs-tagline-sub">& EXPIRY MANAGEMENT</div> -->
        <div class="bs-welcome">
         Hey <span><?php echo htmlspecialchars($res_Email); ?></span> <br>Glad you're back—let’s keep things organized.
    </div>
    </div>

    <!-- RIGHT SIDE (Desktop only) -->
    <div class="bs-header-right">
        <div class="bs-desktop-menu">

            <div class="bs-account-wrapper">
                <button onclick="toggleMenu()" class="bs-btn bs-btn-ghost">Account ▾</button>

                <div id="accountDropdown" class="bs-dropdown">
                    <a href="modify-account.php" class="bs-dropdown-item">⚙ Modify Account</a>
                    <div class="bs-dropdown-divider"></div>
                    <a href="signin.php" class="bs-dropdown-item bs-logout">⏻ Logout</a>
                </div>
            </div>
            
            <a href="create.php" class="bs-btn bs-btn-solid">+ Add New Item</a>

        </div>
    </div>

</div>

<!-- ✅ MOBILE MENU (IMPORTANT: OUTSIDE HEADER) -->
<div id="mobileMenu" class="bs-mobile-menu">
    <a href="create.php">➕ Add New Item</a>
    <a href="modify-account.php">⚙ Modify Account</a>
    <a href="signin.php">⏻ Logout</a>
</div>

<div class="row mt-4 g-3">

    <div class="col-6 col-md-2">
        <div class="stat-card card-purple">
            <div class="stat-title">Total Items</div>
            <div class="stat-number"><?php echo $total; ?></div>
        </div>
    </div>

    <div class="col-6 col-md-2">
        <div class="stat-card card-red">
            <div class="stat-title">Expired</div>
            <div class="stat-number"><?php echo $expired; ?></div>
        </div>
    </div>

    <div class="col-6 col-md-2">
        <div class="stat-card card-orange">
            <div class="stat-title">Expiring Soon</div>
            <div class="stat-number"><?php echo $expiring; ?></div>
        </div>
    </div>

    <div class="col-6 col-md-2">
        <div class="stat-card card-blue">
            <div class="stat-title">Fresh</div>
            <div class="stat-number"><?php echo $fresh; ?></div>
        </div>
    </div>

    <div class="col-6 col-md-2">
        <div class="stat-card card-green">
            <div class="stat-title">Very Fresh</div>
            <div class="stat-number"><?php echo $veryFresh; ?></div>
        </div>
    </div>

    <div class="col-6 col-md-2">
        <div class="stat-card card-purple">
            <div class="stat-title">Total Value</div>
            <div class="stat-number">₹<?php echo $totalValue; ?></div>
        </div>
    </div>

</div><!-- Table -->
<div class="table-card">
      <div class="d-flex justify-content-between align-items-center mb-3">
<h4 class="mb-3">Inventory List</h4>
 <!-- <div class="d-flex gap-2"> -->
      <input type="text" 
       id="inventorySearch" 
       class="form-control w-50 w-md-25" 
       placeholder="🔍 Search items...">
    </div> 

<div class="table-responsive">
<table class="table table-hover table-bordered text-center align-middle">
<thead>
<tr>
<th>#</th>
<th>Title</th>
<th>Item Name</th>
<th>Amount</th>
<th>Purchase Date</th>
<th>Expiry Date</th>
<th>Days Left</th>
<th>Status</th>
<th>Email</th> <!-- ✅ NEW COLUMN -->
<th>Actions</th>
</tr>
</thead>

<tbody id="table-data">

<?php
$serial = 1;
foreach ($items as $row) {
?>

<tr>
<td><?php echo $serial++; ?></td>
<td><?php echo $row["title"]; ?></td>
<td><?php echo $row["Item_name"]; ?></td>
<td>₹<?php echo $row["Amount"]; ?></td>
<td><?php echo $row["purchaseDate"]; ?></td>
<td><?php echo $row["ExpiryDate"]; ?></td>

<td>
<?php 
if($row["daysLeft"] < 0){
    echo "Expired";
}else{
    echo $row["daysLeft"] . " days";
}
?>
</td>

<td>
<span class="badge <?php echo $row["badge"]; ?>">
<?php echo $row["status"]; ?>
</span>
</td>

<!-- ✅ SHOW EMAIL -->
<td><?php echo $row["Email"]; ?></td>

<td>
<a href="view.php?id=<?php echo $row["id"]; ?>" class="btn btn-info btn-sm">View</a>
<a href="edit.php?id=<?php echo $row["id"]; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="delete.php?id=<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>

<?php } ?>

</tbody>
</table>
</div>
</div></div>
</div>

</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
/* ===== TOGGLE SCRIPT ===== */
/* MOBILE MENU TOGGLE */
function toggleMobileMenu(){
    const menu = document.getElementById("mobileMenu");
    menu.classList.toggle("active");
}

/* ACCOUNT DROPDOWN */
function toggleMenu() {
    const dropdown = document.getElementById('accountDropdown');
    dropdown.classList.toggle('open');
}

/* CLOSE MENUS WHEN CLICK OUTSIDE */
document.addEventListener("click", function(e){

    const mobileMenu = document.getElementById("mobileMenu");
    const hamburger = document.querySelector(".bs-hamburger");

    if(!mobileMenu.contains(e.target) && !hamburger.contains(e.target)){
        mobileMenu.classList.remove("active");
    }

    const dropdown = document.getElementById('accountDropdown');
    const wrapper = document.querySelector('.bs-account-wrapper');

    if(wrapper && !wrapper.contains(e.target)){
        dropdown.classList.remove('open');
    }

})
function toggleMenu() {
    const dropdown = document.getElementById('accountDropdown');
    dropdown.classList.toggle('open');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    const wrapper = document.querySelector('.bs-account-wrapper');
    if (!wrapper.contains(e.target)) {
        document.getElementById('accountDropdown').classList.remove('open');
    }
})
$(document).ready(function(){

    $("#inventorySearch").on("keyup", function(){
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

</body>
</html>