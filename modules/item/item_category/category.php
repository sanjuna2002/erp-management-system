<?php

include('../../../config/database.php');

$message = "";

include('insert_category.php');

include('fetch_categories.php');

?>

<!DOCTYPE html>
<html>

<head>

    <title>Item Categories</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">
           <?php include('../../../includes/navbar.php'); ?>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-4">

        <h2>Item Categories</h2>

    </div>

    <!-- FORM -->

    <div class="card shadow mb-5">

        <div class="card-header bg-primary text-white">

            <h4>Add Category</h4>

        </div>

        <div class="card-body">

            <?php if($message != "") { ?>

                <div class="alert alert-danger">

                    <?php echo $message; ?>

                </div>

            <?php } ?>

            <form method="POST">

                <div class="mb-3">

                    <label>
                        Category Name
                    </label>

                    <input type="text"
                           name="category_name"
                           class="form-control">

                </div>

                <button type="submit"
                        class="btn btn-success">

                    Save Category

                </button>

            </form>

        </div>

    </div>

    <!-- TABLE -->

    <div class="card shadow">

        <div class="card-header bg-dark text-white">

            <h4>Existing Categories</h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>

                    <th>ID</th>
                    <th>Category Name</th>
                    <th width="180">Actions</th>

                </tr>

                <?php while($row = $categories->fetch_assoc()) { ?>

                    <tr>

                        <td><?php echo $row['id']; ?></td>

                        <td><?php echo $row['category_name']; ?></td>

                        <td>

                            <a href="edit.php?id=<?php echo $row['id']; ?>"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <a href="delete.php?id=<?php echo $row['id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this category?')">

                                Delete

                            </a>

                        </td>

                    </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>