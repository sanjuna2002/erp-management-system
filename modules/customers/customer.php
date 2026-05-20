<?php

include('../../config/database.php');

$message = "";

include('insert_customer.php');
include('fetch_customers.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
    <title>Customer Module</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
                <?php include('../../includes/navbar.php'); ?>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Customer Management</h2>
    </div>

    <div class="card shadow mb-5">
        <div class="card-header bg-primary text-white">
            <h4>Register Customer</h4>
        </div>
        <div class="card-body">
            <?php if ($message != "") { ?>
                <div class="alert alert-danger">
                    <?php echo $message; ?>
                </div>
                <?php } ?>

            <form id="customerForm" method="POST">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <select name="title" class="form-control">
                        <option value="">Select Title</option>
                        <option>Mr</option>
                        <option>Mrs</option>
                        <option>Miss</option>
                        <option>Dr</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" id="first_name" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" id="last_name" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Contact Number</label>
                    <input type="text" name="contact_number" id="contact_number" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">District</label>
                    <input type="text" name="district" id="district" class="form-control">
                </div>
                <button type="submit" class="btn btn-success w-100"> Save Customer</button>
            </form>
        </div>
    </div>

    <!-- CUSTOMER TABLE -->

    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h4>Existing Customers</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Contact</th>
                    <th>District</th>
                    <th width="180">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php while($row = $customers->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['title']; ?></td>
                        <td><?php echo $row['first_name']; ?></td>
                        <td><?php echo $row['last_name']; ?></td>
                        <td><?php echo $row['contact_number']; ?></td>
                        <td><?php echo $row['district']; ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $row['id']; ?>"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>
                            <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this customer?')">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>

document.getElementById("customerForm").addEventListener("submit", function(e) {
    let firstName = document.getElementById("first_name").value.trim();
    let lastName = document.getElementById("last_name").value.trim();
    let contactNumber = document.getElementById("contact_number").value.trim();
    let district = document.getElementById("district").value.trim();
    let phonePattern = /^(0)(7[0-9]{8}|[1-9][0-9]{8})$/;
    if (firstName === "") {
        alert("First Name is required");
        e.preventDefault();
    }
    if (lastName === "") {
        alert("Last Name is required");
        e.preventDefault();
    }
    if (district === "") {
        alert("District is required");
        e.preventDefault();
    }

    if (!phonePattern.test(contactNumber)) {
        alert("Invalid Contact Number");
        e.preventDefault();

    }

});

</script>

</body>
</html>