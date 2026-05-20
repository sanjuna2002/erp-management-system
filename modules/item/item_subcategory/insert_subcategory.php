<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $category_id = trim($_POST['category_id']);

    $sub_category_name = trim($_POST['sub_category_name']);

    // VALIDATION

    if (
        empty($category_id) ||
        empty($sub_category_name)
    ) {

        $message = "All fields are required!";

    }
    else {

        $sql = "INSERT INTO item_sub_categories

        (category_id, sub_category_name)

        VALUES

        ('$category_id', '$sub_category_name')";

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