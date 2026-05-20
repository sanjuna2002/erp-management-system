<?php

$items = $conn->query(

"SELECT

items.*,

item_categories.category_name,

item_sub_categories.sub_category_name

FROM items

INNER JOIN item_categories

ON items.category_id = item_categories.id

INNER JOIN item_sub_categories

ON items.sub_category_id = item_sub_categories.id"

);

?>