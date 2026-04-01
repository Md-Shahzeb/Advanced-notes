<?php
session_start();
include("connect.php");

if (isset($_GET['id'])) {

    $id = $_GET['id'];
    $user_id = $_SESSION['id'];

    mysqli_query($conn, 
        "DELETE FROM notes WHERE id='$id' AND user_id='$user_id'"
    );

    $_SESSION["delete"] = "Notes Deleted Successfully";
    header("Location:index.php");
}
?>