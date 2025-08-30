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
            <h4 class="mb-0", style ="text-align:center">EMPLOYEE PAYSLIP</h4>
        </div>
        <div class="card-body">
            <?php

                $days = htmlspecialchars($_POST ['days']);
                $rate = htmlspecialchars($_POST ['rate']);
                $advance = htmlspecialchars($_POST ['advance']);
                $gross = $days * $rate;
                $tax = $gross * 0.02;
                $sss = $gross * 0.015;
                $pagibig = 50;
                $deductions = $tax + $sss + $pagibig + $advance;
                $net = $gross - $deductions;

            if($_SERVER['REQUEST_METHOD'] == "POST"){
                $employee_name = htmlspecialchars($_POST['employee_name']);
                $total_days_of_work = htmlspecialchars($_POST['days']);
                $daily_rate = htmlspecialchars($_POST['rate']);
            }
            else{
                echo "<div class='alert alert-danger'>No data received.</div";
                exit();
            }
            ?>
            <p class="lead">Here are the details you submitted:</p>
           
            <ul class="list-group">
                <li class="list-group-item"><strong>Employee Name:</strong> <?=$employee_name;?> </li>
                <li class="list-group-item"><strong>Total Days of Work:</strong> <?=$days;?> </li>
                <li class="list-group-item"><strong>Daily Rate:</strong> <?=$rate;?> </li>
            </ul>

            <hr>

            <ul>
                <li><strong>Gross Pay:</strong> ₱<?=$gross;?> </li>
                <li><strong>Tax (2%):</strong> ₱<?=$tax?> </li>
                <li><strong>SSS (1.5%):</strong> ₱<?=$sss?> </li>
                <li><strong>Pag-ibig:</strong> ₱<?=$pagibig;?> </li>
                <li><strong>Cash Advance:</strong> ₱<?=$advance;?> </li>
            </ul>

            <hr>

            <ul>
                <li><strong>Total Deductions:</strong> ₱<?= $deductions?></li>
                <li class="net", style = "color:green"><strong>Net Pay:</strong> ₱<?=$net?></li>
            </ul>

            <div class="mt-4", style ="text-align:right">
                <a href="payroll.php" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>