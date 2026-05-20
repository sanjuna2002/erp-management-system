<?php

$subcategories = $conn->query(

"SELECT

item_sub_categories.id,
item_sub_categories.sub_category_name,

item_categories.category_name

FROM item_sub_categories

INNER JOIN item_categories

ON item_sub_categories.category_id = item_categories.id

ORDER BY item_sub_categories.id DESC"

);

?>