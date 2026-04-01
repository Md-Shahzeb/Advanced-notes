<?php
include("connect.php");
session_start();

$id = (int)$_SESSION['id'];

if(isset($_POST['search'])){

    $search = mysqli_real_escape_string($conn, $_POST['search']);

    $sql = "SELECT notes.*, users.Email 
            FROM notes 
            INNER JOIN users 
            ON notes.user_id = users.Id
            WHERE notes.user_id = $id AND (
                notes.title LIKE '%$search%' OR
                notes.Item_name LIKE '%$search%' OR
                users.Email LIKE '%$search%'
            )
            ORDER BY notes.id DESC";

    $result = mysqli_query($conn, $sql);

    $serial = 1;

    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){

            $daysLeft = floor((strtotime($row["ExpiryDate"]) - time()) / (60*60*24));

            $status = $daysLeft < 0 ? "Expired" : "Active";
            $badge = $daysLeft < 0 ? "bg-danger" : "bg-success";

            echo "<tr>
                <td>".$serial++."</td>
                <td>".$row["title"]."</td>
                <td>".$row["Item_name"]."</td>
                <td>₹".$row["Amount"]."</td>
                <td>".$row["purchaseDate"]."</td>
                <td>".$row["ExpiryDate"]."</td>
                <td>".($daysLeft < 0 ? "Expired" : $daysLeft." days")."</td>
                <td><span class='badge $badge'>$status</span></td>
                <td>".$row["Email"]."</td>
                <td>
                    <a href='view.php?id=".$row["id"]."' class='btn btn-info btn-sm'>View</a>
                    <a href='edit.php?id=".$row["id"]."' class='btn btn-warning btn-sm'>Edit</a>
                    <a href='delete.php?id=".$row["id"]."' class='btn btn-danger btn-sm'>Delete</a>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='10'>No results found</td></tr>";
    }
}
?>