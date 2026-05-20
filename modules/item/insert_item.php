<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $item_code = trim($_POST['item_code']);

    $item_name = trim($_POST['item_name']);

    $category_id = trim($_POST['category_id']);

    $sub_category_id = trim($_POST['sub_category_id']);

    $quantity = trim($_POST['quantity']);

    $unit_price = trim($_POST['unit_price']);

    // VALIDATION

    if (
        empty($item_code) ||
        empty($item_name) ||
        empty($category_id) ||
        empty($sub_category_id) ||
        empty($quantity) ||
        empty($unit_price)
    ) {

        $message = "All fields are required!";

    }
    else {

        $sql = "INSERT INTO items

        (
            item_code,
            item_name,
            category_id,
            sub_category_id,
            quantity,
            unit_price
        )

        VALUES

        (
            '$item_code',
            '$item_name',
            '$category_id',
            '$sub_category_id',
            '$quantity',
            '$unit_price'
        )";

        if ($conn->query($sql) === TRUE) {

            header("Location: item.php");

            exit();

        }
        else {

            $message = "Database Error : " . $conn->error;

        }
    }
}

?>