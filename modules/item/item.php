<?php

include('../../config/database.php');

$message = "";

/*
|--------------------------------------------------------------------------
| INSERT ITEM
|--------------------------------------------------------------------------
*/

include('insert_item.php');

/*
|--------------------------------------------------------------------------
| FETCH ITEMS
|--------------------------------------------------------------------------
*/

include('fetch_items.php');

/*
|--------------------------------------------------------------------------
| FETCH CATEGORIES
|--------------------------------------------------------------------------
*/

$categories = $conn->query(

    "SELECT * FROM item_categories ORDER BY category_name ASC"

);

/*
|--------------------------------------------------------------------------
| FETCH SUB CATEGORIES
|--------------------------------------------------------------------------
*/

$subcategories = $conn->query(

    "SELECT * FROM item_sub_categories ORDER BY sub_category_name ASC"

);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Items</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">
            <?php include('../../includes/navbar.php'); ?>

<div class="container mt-5">

    <!-- TITLE -->

    <div class="d-flex justify-content-between align-items-center mb-4">


        <h2>Item Management</h2>

    </div>

    <!-- FORM -->

    <div class="card shadow mb-5">

        <div class="card-header bg-primary text-white">

            <h4>Add Item</h4>

        </div>

        <div class="card-body">

            <?php if($message != "") { ?>

                <div class="alert alert-danger">

                    <?php echo $message; ?>

                </div>

            <?php } ?>

            <form method="POST" id="itemForm">

                <!-- ITEM CODE -->

                <div class="mb-3">

                    <label class="form-label">
                        Item Code
                    </label>

                    <input type="text"
                           name="item_code"
                           id="item_code"
                           class="form-control"
                           placeholder="Enter Item Code">

                </div>

                <!-- ITEM NAME -->

                <div class="mb-3">

                    <label class="form-label">
                        Item Name
                    </label>

                    <input type="text"
                           name="item_name"
                           id="item_name"
                           class="form-control"
                           placeholder="Enter Item Name">

                </div>

                <!-- CATEGORY -->

                <div class="mb-3">

                    <label class="form-label">
                        Category
                    </label>

                    <select name="category_id"
                            id="category_id"
                            class="form-control">

                        <option value="">
                            Select Category
                        </option>

                        <?php while($cat = $categories->fetch_assoc()) { ?>

                            <option value="<?php echo $cat['id']; ?>">

                                <?php echo $cat['category_name']; ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <!-- SUB CATEGORY -->

                <div class="mb-3">

                    <label class="form-label">
                        Sub Category
                    </label>

                    <select name="sub_category_id"
                            id="sub_category_id"
                            class="form-control">

                        <option value="">
                            Select Sub Category
                        </option>

                        <?php while($sub = $subcategories->fetch_assoc()) { ?>

                            <option value="<?php echo $sub['id']; ?>">

                                <?php echo $sub['sub_category_name']; ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <!-- QUANTITY -->

                <div class="mb-3">

                    <label class="form-label">
                        Quantity
                    </label>

                    <input type="number"
                           name="quantity"
                           id="quantity"
                           class="form-control">

                </div>

                <!-- UNIT PRICE -->

                <div class="mb-3">

                    <label class="form-label">
                        Unit Price
                    </label>

                    <input type="number"
                           step="0.01"
                           name="unit_price"
                           id="unit_price"
                           class="form-control">

                </div>

                <!-- BUTTON -->

                <button type="submit"
                        class="btn btn-success w-100">

                    Save Item

                </button>

            </form>

        </div>

    </div>

    <!-- TABLE -->

    <div class="card shadow">

        <div class="card-header bg-dark text-white">

            <h4>Existing Items</h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-light">

                <tr>

                    <th>ID</th>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Sub Category</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th width="180">Actions</th>

                </tr>

                </thead>

                <tbody>

                <?php if($items->num_rows > 0) { ?>

                    <?php while($row = $items->fetch_assoc()) { ?>

                        <tr>

                            <td><?php echo $row['id']; ?></td>

                            <td><?php echo $row['item_code']; ?></td>

                            <td><?php echo $row['item_name']; ?></td>

                            <td><?php echo $row['category_name']; ?></td>

                            <td><?php echo $row['sub_category_name']; ?></td>

                            <td><?php echo $row['quantity']; ?></td>

                            <td><?php echo $row['unit_price']; ?></td>

                            <td>

                                <a href="edit.php?id=<?php echo $row['id']; ?>"
                                   class="btn btn-warning btn-sm">

                                    Edit

                                </a>

                                <a href="delete.php?id=<?php echo $row['id']; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this item?')">

                                    Delete

                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>

                        <td colspan="8"
                            class="text-center text-muted">

                            No Items Found

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- JAVASCRIPT -->

<script>

document.getElementById("itemForm").addEventListener("submit", function(e) {

    let itemCode = document.getElementById("item_code").value.trim();

    let itemName = document.getElementById("item_name").value.trim();

    let category = document.getElementById("category_id").value;

    let subCategory = document.getElementById("sub_category_id").value;

    let quantity = document.getElementById("quantity").value;

    let unitPrice = document.getElementById("unit_price").value;

    if(itemCode === "") {

        alert("Item Code is required");

        e.preventDefault();

        return;

    }

    if(itemName === "") {

        alert("Item Name is required");

        e.preventDefault();

        return;

    }

    if(category === "") {

        alert("Please Select Category");

        e.preventDefault();

        return;

    }

    if(subCategory === "") {

        alert("Please Select Sub Category");

        e.preventDefault();

        return;

    }

    if(quantity <= 0) {

        alert("Quantity must be greater than 0");

        e.preventDefault();

        return;

    }

    if(unitPrice <= 0) {

        alert("Unit Price must be greater than 0");

        e.preventDefault();

        return;

    }

});

</script>

</body>
</html>