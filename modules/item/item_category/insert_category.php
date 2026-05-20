<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $category_name = trim($_POST['category_name']);

    if (empty($category_name)) {

        $message = "Category Name is required";

    }
    else {

        $sql = "INSERT INTO item_categories
        (category_name)

        VALUES

        ('$category_name')";

        if ($conn->query($sql) === TRUE) {

            header("Location: category.php");
            exit();

        }
    }
}

?>