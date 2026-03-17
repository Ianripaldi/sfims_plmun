<?php
session_start();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("location: /SFIMS/admin/supply.php?error=invalidrequest");
    exit();
}

$item_id = intval($_GET['id']);

include $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/db-handlers/db-supply.php";
include $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/classes/supply.class.php";

$supplyModel = new AddItem();

if ($supplyModel->deleteItem($item_id)) {
    header("location: /SFIMS/admin/supply.php?success=itemdeleted");
} else {
    header("location: /SFIMS/admin/supply.php?error=deletefailed");
}
exit();
?>