<?php

include('../../config/database.php');

$from_date = "";
$to_date = "";

/*
|--------------------------------------------------------------------------
| QUERY
|--------------------------------------------------------------------------
*/

$query = "

SELECT

invoices.invoice_number,
invoices.invoice_date,
invoices.total_amount,

customers.first_name,
customers.last_name,
customers.district,

COUNT(invoice_items.item_id) AS item_count

FROM invoices

INNER JOIN customers
ON invoices.customer_id = customers.id

INNER JOIN invoice_items
ON invoices.id = invoice_items.invoice_id

";

/*
|--------------------------------------------------------------------------
| DATE FILTER
|--------------------------------------------------------------------------
*/

if(isset($_GET['search'])) {

    $from_date = $_GET['from_date'];

    $to_date = $_GET['to_date'];

    $query .= "

    WHERE invoices.invoice_date
    BETWEEN '$from_date' AND '$to_date'

    ";

}

/*
|--------------------------------------------------------------------------
| GROUP & ORDER
|--------------------------------------------------------------------------
*/

$query .= "

GROUP BY invoices.id

ORDER BY invoices.id DESC

";

$result = $conn->query($query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Invoice Report</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<!-- NAVBAR -->

<?php include('../../includes/navbar.php'); ?>

<div class="container mt-5">

    <!-- TITLE -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Invoice Report</h2>

    </div>

    <!-- SEARCH FORM -->

    <div class="card shadow mb-4">

        <div class="card-header bg-primary text-white">

            <h4>Search Report</h4>

        </div>

        <div class="card-body">

            <form method="GET">

                <div class="row">

                    <!-- FROM DATE -->

                    <div class="col-md-4">

                        <label class="form-label">

                            From Date

                        </label>

                        <input type="date"
                               name="from_date"
                               class="form-control"
                               value="<?php echo $from_date; ?>">

                    </div>

                    <!-- TO DATE -->

                    <div class="col-md-4">

                        <label class="form-label">

                            To Date

                        </label>

                        <input type="date"
                               name="to_date"
                               class="form-control"
                               value="<?php echo $to_date; ?>">

                    </div>

                    <!-- BUTTON -->

                    <div class="col-md-4 d-flex align-items-end">

                        <button type="submit"
                                name="search"
                                class="btn btn-success w-100">

                            Search

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <!-- REPORT TABLE -->

    <div class="card shadow">

        <div class="card-header bg-dark text-white">

            <h4>Invoice Report</h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-light">

                <tr>

                    <th>Invoice Number</th>

                    <th>Date</th>

                    <th>Customer</th>

                    <th>District</th>

                    <th>Item Count</th>

                    <th>Invoice Amount</th>

                </tr>

                </thead>

                <tbody>

                <?php if($result->num_rows > 0) { ?>

                    <?php while($row = $result->fetch_assoc()) { ?>

                        <tr>

                            <!-- INVOICE NUMBER -->

                            <td>

                                <?php echo $row['invoice_number']; ?>

                            </td>

                            <!-- DATE -->

                            <td>

                                <?php echo $row['invoice_date']; ?>

                            </td>

                            <!-- CUSTOMER -->

                            <td>

                                <?php

                                echo $row['first_name'] . " " .
                                     $row['last_name'];

                                ?>

                            </td>

                            <!-- DISTRICT -->

                            <td>

                                <?php echo $row['district']; ?>

                            </td>

                            <!-- ITEM COUNT -->

                            <td>

                                <?php echo $row['item_count']; ?>

                            </td>

                            <!-- TOTAL -->

                            <td>

                                <?php echo number_format($row['total_amount'], 2); ?>

                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>

                        <td colspan="6"
                            class="text-center text-muted">

                            No Records Found

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>