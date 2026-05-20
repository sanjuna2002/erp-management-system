<?php

include('../../../config/database.php');

$message = "";

/*
|--------------------------------------------------------------------------
| INSERT SUB CATEGORY
|--------------------------------------------------------------------------
*/

include('insert_subcategory.php');

/*
|--------------------------------------------------------------------------
| FETCH SUB CATEGORIES
|--------------------------------------------------------------------------
*/

include('fetch_subcategories.php');

/*
|--------------------------------------------------------------------------
| FETCH CATEGORIES
|--------------------------------------------------------------------------
*/

$categories = $conn->query(

    "SELECT * FROM item_categories ORDER BY category_name ASC"

);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Item Sub Categories</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">
<?php include('../../../includes/navbar.php'); ?>

<div class="container mt-5">

    <!-- PAGE TITLE -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Item Sub Categories</h2>
    </div>

    <!-- FORM -->

    <div class="card shadow mb-5">

        <div class="card-header bg-primary text-white">

            <h4>Add Item Sub Category</h4>

        </div>

        <div class="card-body">

            <!-- MESSAGE -->

            <?php if($message != "") { ?>

                <div class="alert alert-danger">

                    <?php echo $message; ?>

                </div>

            <?php } ?>

            <!-- FORM -->

            <form method="POST" id="subcategoryForm">

                <!-- CATEGORY -->

                <div class="mb-3">

                    <label class="form-label">
                        Select Category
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
                        Sub Category Name
                    </label>

                    <input type="text"
                           name="sub_category_name"
                           id="sub_category_name"
                           class="form-control"
                           placeholder="Enter Sub Category Name">

                </div>

                <!-- BUTTON -->

                <button type="submit"
                        class="btn btn-success w-100">

                    Save Sub Category

                </button>

            </form>

        </div>

    </div>

    <!-- TABLE -->

    <div class="card shadow">

        <div class="card-header bg-dark text-white">

            <h4>Existing Sub Categories</h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-light">

                <tr>

                    <th>ID</th>
                    <th>Category</th>
                    <th>Sub Category</th>
                    <th width="180">Actions</th>

                </tr>

                </thead>

                <tbody>

                <?php if($subcategories->num_rows > 0) { ?>

                    <?php while($row = $subcategories->fetch_assoc()) { ?>

                        <tr>

                            <td>

                                <?php echo $row['id']; ?>

                            </td>

                            <td>

                                <?php echo $row['category_name']; ?>

                            </td>

                            <td>

                                <?php echo $row['sub_category_name']; ?>

                            </td>

                            <td>

                                <!-- EDIT -->

                                <a href="edit.php?id=<?php echo $row['id']; ?>"
                                   class="btn btn-warning btn-sm">

                                    Edit

                                </a>

                                <!-- DELETE -->

                                <a href="delete.php?id=<?php echo $row['id']; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this sub category?')">

                                    Delete

                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>

                        <td colspan="4"
                            class="text-center text-muted">

                            No Sub Categories Found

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

document.getElementById("subcategoryForm").addEventListener("submit", function(e) {

    let category = document.getElementById("category_id").value;

    let subCategory = document.getElementById("sub_category_name").value.trim();

    if(category === "") {

        alert("Please Select Category");

        e.preventDefault();

        return;

    }

    if(subCategory === "") {

        alert("Sub Category Name is required");

        e.preventDefault();

        return;

    }

});

</script>

</body>
</html>