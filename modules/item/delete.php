<?php

include('../../config/database.php');

$id = $_GET['id'];

$conn->query(

"DELETE FROM items
WHERE id = $id"

);

header("Location: item.php");

exit();

?>