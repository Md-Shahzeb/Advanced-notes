<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Notes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .form-control {
            border-radius: 10px;
        }

        .btn {
            border-radius: 10px;
            padding: 10px 20px;
        }

        .page-title {
            font-weight: 600;
            color: #667eea;
        }

        .form-label {
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="page-title">
                        <i class="bi bi-pencil-square"></i> Edit Notes
                    </h3>
                    <a href="index.php" class="btn btn-outline-light bg-white text-dark">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
                <?php 
                if (isset($_GET["id"])) {
                    $id = $_GET["id"];
                    include("connect.php");
                   session_start();
                    $user_id = $_SESSION['id'];
                    $sql = "SELECT * FROM notes 
                    WHERE id=$id AND user_id='$user_id'";
                    $result = mysqli_query($conn, $sql);
                    $row = mysqli_fetch_array($result);
                ?>

                <form action="process.php" method="post">

                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" 
                               name="title"
                               value="<?php echo $row["title"]; ?>" 
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Item Name</label>
                        <input type="text" class="form-control" 
                               name="Item_name"
                               value="<?php echo $row["Item_name"]; ?>" 
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Amount</label>
                        <input type="number" class="form-control" 
                               name="Amount"
                               value="<?php echo $row["Amount"]; ?>" 
                               min="1"
                               required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Purchase Date</label>
                            <input type="date" class="form-control" 
                                   name="purchaseDate"
                                   value="<?php echo $row["purchaseDate"]; ?>" 
                                   required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Expiry Date</label>
                            <input type="date" class="form-control" 
                                   name="ExpiryDate"
                                   value="<?php echo $row["ExpiryDate"]; ?>" 
                                   required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" 
                                  name="description" 
                                  rows="3"
                                  required><?php echo $row["description"]; ?></textarea>
                    </div>

                     <div class="mb-3">
                        <label class="form-label">ServiceKm</label>
                        <input type="number" class="form-control" 
                               name="ServiceKm"
                               value="<?php echo $row["ServiceKm"]; ?>" 
                               >
                    </div>

                     <div class="mb-3">
                        <label class="form-label">NextServieKm</label>
                        <input type="number" class="form-control" 
                               name="NextServiceKm"
                               value="<?php echo $row["NextServiceKm"]; ?>" 
                               >
                    </div>

                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                    <div class="d-grid">
                        <input type="submit" class="btn btn-success" name="edit" value="Update Notes">
                    </div>

                </form>

                <?php } ?>

            </div>

        </div>
    </div>
</div>

</body>
</html>