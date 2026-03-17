<?php
session_start();

if (!isset($_GET['id']) || !isset($_GET['quantity'])) {
    header("location: /SFIMS/admin/supply.php?error=invalidrequest");
    exit();
}

$item_id = intval($_GET['id']);
$new_quantity = intval($_GET['quantity']);

if ($new_quantity < 0) {
    header("location: /SFIMS/admin/supply.php?error=invalidquantity");
    exit();
}

include $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/db-handlers/db-supply.php";
include $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/classes/supply.class.php";

$supplyModel = new AddItem();

if ($supplyModel->updateQuantity($item_id, $new_quantity)) {
    header("location: /SFIMS/admin/supply.php?success=quantityupdated");
} else {
    header("location: /SFIMS/admin/supply.php?error=updatefailed");
}
exit();
?>