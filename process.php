<?php
session_start();
include("connect.php");

// ✅ FIX 1: Protect this file
if(!isset($_SESSION['id']) || !isset($_SESSION['valid'])){
    header("Location: signin.php");
    exit();
}

$user_id = (int)$_SESSION['id'];

// ================= CREATE =================
if (isset($_POST["create"])) {

    $title         = mysqli_real_escape_string($conn, trim($_POST["title"]));
    $Item_name     = mysqli_real_escape_string($conn, trim($_POST["Item_name"]));
    $Amount        = mysqli_real_escape_string($conn, trim($_POST["Amount"]));
    $purchaseDate  = mysqli_real_escape_string($conn, trim($_POST["purchaseDate"]));
    $ExpiryDate    = mysqli_real_escape_string($conn, trim($_POST["ExpiryDate"]));
    $description   = mysqli_real_escape_string($conn, trim($_POST["description"]));
    // ✅ FIX 2: Added missing fields
    $ServiceKm     = mysqli_real_escape_string($conn, trim($_POST["ServiceKm"] ?? ''));
    $NextServiceKm = mysqli_real_escape_string($conn, trim($_POST["NextServiceKm"] ?? ''));

    // ✅ FIX 3: Added ServiceKm and NextServiceKm to INSERT
    $sql = "INSERT INTO notes 
            (title, Item_name, Amount, purchaseDate, ExpiryDate, description, ServiceKm, NextServiceKm, user_id) 
            VALUES(
                '$title',
                '$Item_name',
                '$Amount',
                '$purchaseDate',
                '$ExpiryDate',
                '$description',
                '$ServiceKm',
                '$NextServiceKm',
                '$user_id'
            )";

    if(mysqli_query($conn, $sql)){
        $_SESSION["create"] = "Note Added Successfully";
        header("Location: index.php");
        exit();
    } else {
        // ✅ FIX 4: Show real error instead of hiding it
        die("INSERT ERROR: " . mysqli_error($conn));
    }
}

// ================= UPDATE =================
if (isset($_POST["edit"])) {

    $id            = (int)$_POST["id"]; // ✅ Cast to int
    $title         = mysqli_real_escape_string($conn, trim($_POST["title"]));
    $Item_name     = mysqli_real_escape_string($conn, trim($_POST["Item_name"]));
    $Amount        = mysqli_real_escape_string($conn, trim($_POST["Amount"]));
    $purchaseDate  = mysqli_real_escape_string($conn, trim($_POST["purchaseDate"]));
    $ExpiryDate    = mysqli_real_escape_string($conn, trim($_POST["ExpiryDate"]));
    $description   = mysqli_real_escape_string($conn, trim($_POST["description"]));
    $ServiceKm     = mysqli_real_escape_string($conn, trim($_POST["ServiceKm"] ?? ''));
    $NextServiceKm = mysqli_real_escape_string($conn, trim($_POST["NextServiceKm"] ?? ''));

    $sql = "UPDATE notes SET 
            title            = '$title',
            Item_name        = '$Item_name',
            Amount           = '$Amount',
            purchaseDate     = '$purchaseDate',
            ExpiryDate       = '$ExpiryDate',
            description      = '$description',
            ServiceKm        = '$ServiceKm',
            NextServiceKm    = '$NextServiceKm',
            modify_timestamp = NOW()
            WHERE id = $id AND user_id = $user_id";

    if(mysqli_query($conn, $sql)){
        $_SESSION["update"] = "Note Updated Successfully";
        header("Location: index.php");
        exit();
    } else {
        die("UPDATE ERROR: " . mysqli_error($conn));
    }
}

// ✅ Redirect if accessed directly
header("Location: index.php");
exit();
?>