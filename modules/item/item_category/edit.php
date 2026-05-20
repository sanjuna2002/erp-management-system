<?php

include('../../../config/database.php');

$message = "";

/*
|--------------------------------------------------------------------------
| CHECK ID
|--------------------------------------------------------------------------
*/

if (!isset($_GET['id'])) {

    header("Location: category.php");

    exit();

}

$id = $_GET['id'];

/*
|--------------------------------------------------------------------------
| FETCH CATEGORY
|--------------------------------------------------------------------------
*/

$result = $conn->query(

    "SELECT * FROM item_categories
    WHERE id = $id"

);

if ($result->num_rows == 0) {

    header("Location: category.php");

    exit();

}

$row = $result->fetch_assoc();

/*
|--------------------------------------------------------------------------
| UPDATE CATEGORY
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $category_name = trim($_POST['category_name']);

    // VALIDATION

    if (empty($category_name)) {

        $message = "Category Name is required!";

    }
    else {

        $sql = "UPDATE item_categories SET

        category_name = '$category_name'

        WHERE id = $id";

        if ($conn->query($sql) === TRUE) {

            header("Location: category.php");

            exit();

        }
        else {

            $message = "Database Error : " . $conn->error;

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Edit Category</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<!-- NAVBAR -->

<?php include('../../../includes/navbar.php'); ?>

<div class="container mt-5">

    <!-- PAGE TITLE -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Edit Item Category</h2>

        <a href="category.php"
           class="btn btn-dark">

            Back

        </a>

    </div>

    <!-- CARD -->

    <div class="card shadow">

        <div class="card-header bg-warning">

            <h4>Update Category</h4>

        </div>

        <div class="card-body">

            <!-- MESSAGE -->

            <?php if($message != "") { ?>

                <div class="alert alert-danger">

                    <?php echo $message; ?>

                </div>

            <?php } ?>

            <!-- FORM -->

            <form id="categoryForm" method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Category Name
                    </label>

                    <input type="text"
                           name="category_name"
                           id="category_name"
                           class="form-control"
                           value="<?php echo $row['category_name']; ?>">

                </div>

                <!-- BUTTON -->

                <button type="submit"
                        class="btn btn-success w-100">

                    Update Category

                </button>

            </form>

        </div>

    </div>

</div>

<!-- JAVASCRIPT VALIDATION -->

<script>

document.getElementById("categoryForm").addEventListener("submit", function(e) {

    let categoryName = document.getElementById("category_name").value.trim();

    if(categoryName === "") {

        alert("Category Name is required");

        e.preventDefault();

        return;

    }

});

</script>

</body>
</html>