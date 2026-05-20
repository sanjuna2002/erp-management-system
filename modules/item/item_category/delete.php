<?php

include('../../../config/database.php');

$id = $_GET['id'];

$conn->query("DELETE FROM item_categories WHERE id = $id");

header("Location: category.php");

exit();

?>