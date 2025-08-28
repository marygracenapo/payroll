<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Registration Successful</h4>
        </div>
        <div class="card-body">
            <?php
            if ($_SERVER['REQUEST_MERTHOD'] == "POST") {
                $employee_name = $_POST['employee_name'];
                $total_days_of_work = $_POST['total_days_of_work'];
                $daily_rate = $_POST['daily_rate'];
                $cash_advance = $_POST['cash_advance'];
            } else {
                echo "<div class='alert-danger'>No Data Received.</div";
                exit;
            }
            ?>
       
            <p class="lead">Here are the details you submitted:</p>
           
            <ul class="list-group">
                <li class="list-group-item"><strong>employee_name:</strong> <?php echo $employee_name; ?> </li>
                <li class="list-group-item"><strong>total_days_of_work:</strong> <?php echo $total_days_of_work; ?> </li>
                <li class="list-group-item"><strong>daily_rate:</strong> <?php echo $daily_rate; ?> </li>
                <li class="list-group-item"><strong>cash_advance:</strong> <?php echo $cash_advance; ?> </li>
            </ul>

            <div class="mt-4">
                <a href="index.php" class="btn btn-primary">print payslip</a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>