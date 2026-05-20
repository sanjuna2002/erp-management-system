<?php

include('../../config/database.php');

$message = "";

$id = $_GET['id'];

$result = $conn->query(

"SELECT * FROM items
WHERE id = $id"

);

$row = $result->fetch_assoc();

$categories = $conn->query(

"SELECT * FROM item_categories"

);

$subcategories = $conn->query(

"SELECT * FROM item_sub_categories"

);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $item_code = trim($_POST['item_code']);

    $item_name = trim($_POST['item_name']);

    $category_id = trim($_POST['category_id']);

    $sub_category_id = trim($_POST['sub_category_id']);

    $quantity = trim($_POST['quantity']);

    $unit_price = trim($_POST['unit_price']);

    $sql = "UPDATE items SET

    item_code = '$item_code',
    item_name = '$item_name',
    category_id = '$category_id',
    sub_category_id = '$sub_category_id',
    quantity = '$quantity',
    unit_price = '$unit_price'

    WHERE id = $id";

    if ($conn->query($sql) === TRUE) {

        header("Location: item.php");

        exit();

    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Item</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">
    <?php include('../../includes/navbar.php'); ?>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-warning">

            <h4>Edit Item</h4>

        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">

                    <label>Item Code</label>

                    <input type="text"
                           name="item_code"
                           class="form-control"
                           value="<?php echo $row['item_code']; ?>">

                </div>

                <div class="mb-3">

                    <label>Item Name</label>

                    <input type="text"
                           name="item_name"
                           class="form-control"
                           value="<?php echo $row['item_name']; ?>">

                </div>

                <div class="mb-3">

                    <label>Category</label>

                    <select name="category_id"
                            class="form-control">

                        <?php while($cat = $categories->fetch_assoc()) { ?>

                            <option value="<?php echo $cat['id']; ?>"

                            <?php
                            if($row['category_id'] == $cat['id']) {
                                echo "selected";
                            }
                            ?>>

                            <?php echo $cat['category_name']; ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="mb-3">

                    <label>Sub Category</label>

                    <select name="sub_category_id"
                            class="form-control">

                        <?php while($sub = $subcategories->fetch_assoc()) { ?>

                            <option value="<?php echo $sub['id']; ?>"

                            <?php
                            if($row['sub_category_id'] == $sub['id']) {
                                echo "selected";
                            }
                            ?>>

                            <?php echo $sub['sub_category_name']; ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="mb-3">

                    <label>Quantity</label>

                    <input type="number"
                           name="quantity"
                           class="form-control"
                           value="<?php echo $row['quantity']; ?>">

                </div>

                <div class="mb-3">

                    <label>Unit Price</label>

                    <input type="number"
                           step="0.01"
                           name="unit_price"
                           class="form-control"
                           value="<?php echo $row['unit_price']; ?>">

                </div>

                <button type="submit"
                        class="btn btn-success w-100">

                    Update Item

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>