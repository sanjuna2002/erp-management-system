<?php

include('../../config/database.php');

/*
|--------------------------------------------------------------------------
| FETCH REPORT DATA
|--------------------------------------------------------------------------
*/

$result = $conn->query(

"SELECT

items.item_name,
items.quantity,

item_categories.category_name,

item_sub_categories.sub_category_name

FROM items

INNER JOIN item_categories
ON items.category_id = item_categories.id

INNER JOIN item_sub_categories
ON items.sub_category_id = item_sub_categories.id

GROUP BY items.item_name

ORDER BY items.item_name ASC"

);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Item Report</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<!-- NAVBAR -->

<?php include('../../includes/navbar.php'); ?>

<div class="container mt-5">

    <!-- TITLE -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Item Report</h2>

    </div>

    <!-- CARD -->

    <div class="card shadow">

        <div class="card-header bg-dark text-white">

            <h4>Item Report</h4>

        </div>

        <div class="card-body">

            <!-- TABLE -->

            <table class="table table-bordered table-hover">

                <thead class="table-light">

                <tr>

                    <th>Item Name</th>

                    <th>Category</th>

                    <th>Sub Category</th>

                    <th>Quantity</th>

                </tr>

                </thead>

                <tbody>

                <?php if($result->num_rows > 0) { ?>

                    <?php while($row = $result->fetch_assoc()) { ?>

                        <tr>

                            <!-- ITEM NAME -->

                            <td>

                                <?php echo $row['item_name']; ?>

                            </td>

                            <!-- CATEGORY -->

                            <td>

                                <?php echo $row['category_name']; ?>

                            </td>

                            <!-- SUB CATEGORY -->

                            <td>

                                <?php echo $row['sub_category_name']; ?>

                            </td>

                            <!-- QUANTITY -->

                            <td>

                                <?php echo $row['quantity']; ?>

                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>

                        <td colspan="4"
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