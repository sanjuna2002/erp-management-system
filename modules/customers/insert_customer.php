<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $contact_number = trim($_POST['contact_number']);
    $district = trim($_POST['district']);

    if (
        empty($title) ||
        empty($first_name) ||
        empty($last_name) ||
        empty($contact_number) ||
        empty($district)
    ) {
        $message = "All fields are required!";
    }
    else if (!preg_match("/^(0)(7[0-9]{8}|[1-9][0-9]{8})$/", $contact_number)) {
        $message = "Enter a Contact number";
    }
    else {
        $sql = "INSERT INTO customers(title, first_name, last_name, contact_number, district)
        VALUES('$title', '$first_name', '$last_name', '$contact_number', '$district')";
        if ($conn->query($sql) === TRUE) {
            header("Location: customer.php");
            exit();
        }
        else {

            $message = "Database Error : " . $conn->error;

        }
    }
}
?>