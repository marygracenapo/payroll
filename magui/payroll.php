<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Payroll Calculator</h4>
        </div>
        <div class="card-body">
            <form action="process_registration.php" method="POST">
                <!-- employee_name -->
                <div class="mb-3">
                    <label for="employee_name" class="form-label">Employee Name</label>
                    <input type="text" name="employee_name" id="employee_name" class="form-control" required>
                </div>

                <!-- total_days_of_work -->
                <div class="mb-3">
                    <label for="total_days" class="form-label">Total Days of Work</label>
                    <input type="total_days" name="total_days" id="total_days" class="form-control" required>
                </div>

                <!-- daily_rate -->
                <div class="mb-3">
                    <label for="daily_rate" class="form-label">Daily Rate</label>
                    <textarea name="daily_rate" id="daily_rate" class="form-control" rows="2" required></textarea>
                </div>

                <!-- cash_advance -->
                <div class="mb-3">
                    <label for="cash" class="form-label">Cash Advance</label>
                    <input type="number" name="cash_advance" id="cash_advance" class="form-control" required>
                </div>

                <!-- Submit Button -->
                <div class="text-end">
                    <button type="submit" class="btn btn-success">Generate Payslip</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>