<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Notes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 -->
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

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .form-control {
            border-radius: 10px;
        }

        .btn {
            border-radius: 10px;
            padding: 10px 20px;
        }

        .form-label {
            font-weight: 500;
        }

        .header-title {
            font-weight: 600;
            color: #4e73df;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="header-title">
                        <i class="bi bi-journal-plus"></i>+ Add New Notes
                    </h3>
                    <a href="index.php" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>

                <form action="process.php" method="post">

                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" placeholder="Enter title" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Item Name</label>
                        <input type="text" class="form-control" name="Item_name" placeholder="Enter item name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Amount</label>
                        <input type="number" class="form-control" name="Amount" placeholder="Enter amount" min="1" required>
                    </div>

                    <div class="row">
                       <div class="col-md-6 mb-3">
                            <label class="form-label">Purchase Date</label>
                            <input type="date" class="form-control" name="purchaseDate" 
                             value="<?php echo date('Y-m-d'); ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Expiry Date</label>
                            <input type="date" class="form-control" name="ExpiryDate">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Write note description..." required></textarea>
                    </div>

                     <div class="mb-2">
                        <label class="form-label">ServiceKM</label>
                        <input type="number" class="form-control" name="ServiceKm" placeholder="Enter kilometer">
                    </div>

                     <div class="mb-2">
                        <label class="form-label">NextServiceKM</label>
                        <input type="number" class="form-control" name="NextServiceKm" placeholder="Enter kilometer">
                    </div>
                    

                    
                    <div class="d-grid">
                        <input type="submit" class="btn btn-success" name="create" value="Add Notes">
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

</body>
</html>