<?php

include('../../../config/database.php');

$id = $_GET['id'];

$conn->query(

"DELETE FROM item_sub_categories
WHERE id = $id"

);

header("Location: subcategory.php");

exit();

?>