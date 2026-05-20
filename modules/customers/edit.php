<?php

include('../../config/database.php');

$message = "";


if (!isset($_GET['id'])) {
    header("Location: customer.php");
    exit();
}
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM customers WHERE id = $id");
if ($result->num_rows == 0) {
    header("Location: customer.php");
    exit();
}

$row = $result->fetch_assoc();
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
        $message = "Enter a valid Sri Lankan contact number";
    }
    else {
        $sql = "UPDATE customers SET

        title = '$title',
        first_name = '$first_name',
        last_name = '$last_name',
        contact_number = '$contact_number',
        district = '$district'
        WHERE id = $id";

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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Customer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
            <?php include('../../includes/navbar.php'); ?>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
    </div>
    <div class="card shadow">
        <div class="card-header bg-warning">
            <h4>Update Customer Details</h4>
        </div>
        <div class="card-body">
            <?php if ($message != "") { ?>
                <div class="alert alert-danger">
                    <?php echo $message; ?>
                </div>
            <?php } ?>
            <form id="editCustomerForm" method="POST">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <select name="title"class="form-control">
                        <option value="Mr"<?php if($row['title']=="Mr") echo "selected"; ?>> Mr</option>
                        <option value="Mrs"<?php if($row['title']=="Mrs") echo "selected"; ?>> Mrs</option>
                        <option value="Miss"<?php if($row['title']=="Miss") echo "selected"; ?>>Miss</option>
                        <option value="Dr"<?php if($row['title']=="Dr") echo "selected"; ?>>Dr</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label"> First Name</label>
                    <input type="text" name="first_name" id="first_name" class="form-control" value="<?php echo $row['first_name']; ?>">

                </div>
                <div class="mb-3">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" id="last_name" class="form-control" value="<?php echo $row['last_name']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label"> Contact Number</label>
                    <input type="text" name="contact_number" id="contact_number" class="form-control" value="<?php echo $row['contact_number']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">District</label>
                    <input type="text" name="district"  id="district" class="form-control" value="<?php echo $row['district']; ?>">
                </div>
                <button type="submit" class="btn btn-success w-100">Update Customer</button>
            </form>
        </div>
    </div>
</div>



<script>

document.getElementById("editCustomerForm").addEventListener("submit", function(e) {
    let firstName = document.getElementById("first_name").value.trim();
    let lastName = document.getElementById("last_name").value.trim();
    let contactNumber = document.getElementById("contact_number").value.trim();
    let district = document.getElementById("district").value.trim();
    let phonePattern = /^(0)(7[0-9]{8}|[1-9][0-9]{8})$/;

    if (firstName === "") {
        alert("First Name is required");
        e.preventDefault();
        return;

    }

    if (lastName === "") {
        alert("Last Name is required");
        e.preventDefault();
        return;

    }

    if (district === "") {
        alert("District is required");
        e.preventDefault();
        return;
    }

    if (!phonePattern.test(contactNumber)) {
        alert("Enter a valid Sri Lankan contact number");
        e.preventDefault();
        return;
    }
});

</script>

</body>
</html>