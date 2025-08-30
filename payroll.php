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
            <h4 class="mb-0", style ="text-align:center">PAYROLL CALCULATOR</h4>
        </div>
        <div class="card-body">
            <form action="payslip.php" method="POST">
                <!-- Employee Name -->
                <div class="mb-3">
                    <label for="employee_name" class="form-label">Employee Name</label>
                    <input type="text" name="employee_name" id="employee_name" class="form-control" placeholder="Enter your full name" required>
                </div>

                <!-- Total Days of Work -->
                <div class="mb-3">
                    <label for="total days of work" class="form-label">Total Days of Work</label>
                    <input type="number" name="days" id="days" class="form-control" placeholder="Enter your total days of work" required>
                </div>

                <!-- Daily Rate -->
                <div class="mb-3">
                    <label for="daily rate" class="form-label">Daily Rate</label>
                    <input type="number" name="rate" id="rate" class="form-control" placeholder="Enter your daily rate" required>
                </div>

                <!-- Cash Advcance -->
                <div class="mb-3">
                    <label for="cash advance" class="form-label">Cash Advcance</label>
                    <input type="number" name="advance" id="advance" class="form-control" placeholder="Enter your cash advance" required>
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