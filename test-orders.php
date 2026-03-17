<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/db-handlers/db-orders.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/classes/order-class.php';

try {
    $deptOrders = new DeptOrders();
    $orders = $deptOrders->getPendingOrder();
    
    echo "<pre>";
    echo "Total orders: " . count($orders) . "\n\n";
    print_r($orders);
    echo "</pre>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>