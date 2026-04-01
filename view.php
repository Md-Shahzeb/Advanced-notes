<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .details-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .detail-label {
            font-weight: 600;
            color: #4e73df;
        }

        .detail-value {
            background: #f8f9fc;
            padding: 10px 15px;
            border-radius: 10px;
        }

        .btn {
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">

            <div class="card details-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold text-primary">
                        <i class="bi bi-book"></i> Notes Details
                    </h3>
                    <a href="index.php" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>

                <?php
                if(isset($_GET["id"])) {
                    $id = $_GET["id"];
                    include("connect.php");
                    $sql = "SELECT * FROM notes WHERE id =$id";
                    $result = mysqli_query($conn, $sql);
                    $row = mysqli_fetch_array($result);
                ?>

                <div class="row g-4">

                    <div class="col-md-6">
                        <div class="detail-label">Title</div>
                        <div class="detail-value"><?php echo $row["title"]; ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-label">Item Name</div>
                        <div class="detail-value"><?php echo $row["Item_name"]; ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-label">Amount</div>
                        <div class="detail-value"><?php echo $row["Amount"]; ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-label">Purchase Date</div>
                        <div class="detail-value"><?php echo $row["purchaseDate"]; ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-label">Expiry Date</div>
                        <div class="detail-value"><?php echo $row["ExpiryDate"]; ?></div>
                    </div>

                    <div class="col-12">
                        <div class="detail-label">Description</div>
                        <div class="detail-value"><?php echo $row["description"]; ?></div>
                    </div>

                     <div class="col-md-6">
                        <div class="detail-label">Service Kilometer</div>
                        <div class="detail-value"><?php echo $row["ServiceKm"]; ?></div>
                    </div>

                     <div class="col-md-6">
                        <div class="detail-label">Next Service Kilometer</div>
                        <div class="detail-value"><?php echo $row["NextServiceKm"]; ?></div>
                    </div>

                </div>

                <?php } ?>

            </div>

        </div>
    </div>
</div>

</body>
</html>