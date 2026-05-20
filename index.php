<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>ERP System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<!-- NAVBAR -->

<?php include('includes/navbar.php'); ?>

<!-- MAIN CONTENT -->

<div class="container mt-5">

    <!-- HERO SECTION -->

    <div class="text-center mb-5">

        <h1 class="fw-bold">

            ERP Management System

        </h1>

        <p class="lead text-muted">

            Customer, Inventory and Report Management

        </p>

    </div>

    <!-- MODULE CARDS -->

    <div class="row g-4">

        <!-- CUSTOMER MODULE -->

        <div class="col-md-4">

            <div class="card shadow h-100">

                <div class="card-body text-center">

                    <h3 class="mb-3">

                        Customer Module

                    </h3>

                    <p>

                        Manage customer registration,
                        updates and records.

                    </p>

                    <a href="modules/customers/customer.php"
                       class="btn btn-primary">

                        Open Module

                    </a>

                </div>

            </div>

        </div>

        <!-- ITEM MODULE -->

        <div class="col-md-4">

            <div class="card shadow h-100">

                <div class="card-body text-center">

                    <h3 class="mb-3">

                        Item Module

                    </h3>

                    <p>

                        Manage items, categories and
                        sub categories.

                    </p>

                    <a href="modules/item/item.php"
                       class="btn btn-success">

                        Open Module

                    </a>

                </div>

            </div>

        </div>

        <!-- REPORTS MODULE -->

        <div class="col-md-4">

            <div class="card shadow h-100">

                <div class="card-body text-center">

                    <h3 class="mb-3">

                        Reports Module

                    </h3>

                    <p>

                        Generate invoice, item and
                        inventory reports.

                    </p>

                    <a href="modules/reports/invoice_report.php"
                       class="btn btn-dark">

                        Open Reports

                    </a>

                </div>

            </div>

        </div>

    </div>


<!-- BOOTSTRAP JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>