<?php
$id = (int) ($_GET["id"] ?? 0);
if ($id > 0) {
    $db = new Database();
    $db->delete("artikel", "id", $id);
}

header("Location: " . BASE_URL . "/artikel/index");
exit;
