<?php

include('../../../config/database.php');

$message = "";

/*
|--------------------------------------------------------------------------
| GET RECORD
|--------------------------------------------------------------------------
*/

if (!isset($_GET['id'])) {

    header("Location: subcategory.php");
    exit();

}

$id = $_GET['id'];

$result = $conn->query(

"SELECT * FROM item_sub_categories
WHERE id = $id"

);

$row = $result->fetch_assoc();

/*
|--------------------------------------------------------------------------
| FETCH CATEGORIES
|--------------------------------------------------------------------------
*/

$categories = $conn->query(

"SELECT * FROM item_categories"

);

/*
|--------------------------------------------------------------------------
| UPDATE
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $category_id = trim($_POST['category_id']);

    $sub_category_name = trim($_POST['sub_category_name']);

    if (
        empty($category_id) ||
        empty($sub_category_name)
    ) {

        $message = "All fields are required!";

    }
    else {

        $sql = "UPDATE item_sub_categories SET

        category_id = '$category_id',
        sub_category_name = '$sub_category_name'

        WHERE id = $id";

        if ($conn->query($sql) === TRUE) {

            header("Location: subcategory.php");
            exit();

        }
        else {

            $message = "Database Error : " . $conn->error;

        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Sub Category</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">
<?php include('../../../includes/navbar.php'); ?>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-4">


        <h2>Edit Sub Category</h2>

        <a href="subcategory.php"
           class="btn btn-dark">

            Back

        </a>

    </div>

    <div class="card shadow">

        <div class="card-header bg-warning">

            <h4>Update Sub Category</h4>

        </div>

        <div class="card-body">

            <?php if($message != "") { ?>

                <div class="alert alert-danger">

                    <?php echo $message; ?>

                </div>

            <?php } ?>

            <form method="POST">

                <!-- CATEGORY -->

                <div class="mb-3">

                    <label>
                        Category
                    </label>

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

                <!-- SUB CATEGORY -->

                <div class="mb-3">

                    <label>
                        Sub Category Name
                    </label>

                    <input type="text"
                           name="sub_category_name"
                           class="form-control"
                           value="<?php echo $row['sub_category_name']; ?>">

                </div>

                <button type="submit"
                        class="btn btn-success w-100">

                    Update Sub Category

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>