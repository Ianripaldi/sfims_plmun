<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit();
}

$user_id = $_SESSION['user_id'];

// Include files
require_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/db-handlers/db-orders.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/classes/to-ship-class.php';

$deptOrders = new DeptOrders();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        
        // Mark as delivered
        case 'mark_shipped':
            $order_id = intval($_POST['order_id'] ?? 0);
            $result = $deptOrders->markShipped($order_id);
            echo json_encode($result);
            break;
        
        // Approve all orders
        case 'ship_all_orders':
            $order_id = intval($_POST['order_id'] ?? 0);
            $result = $deptOrders->shipAllOrders();
            echo json_encode($result);
            break;
        
        // Approve single order
        case 'ship_order':
            $order_id = intval($_POST['order_id'] ?? 0);
            $result = $deptOrders->shipSingleOrder($order_id);
            echo json_encode($result);
            break;
        
        // Deny/Reject order
        case 'cancel_shipment':
            $order_id = intval($_POST['order_id'] ?? 0);
            $result = $deptOrders->cancelShipment($order_id);
            echo json_encode($result);
            break;
        
        
        
        // Get pending orders
        case 'get_toShip_orders':
            $orders = $deptOrders->getToShipOrder();
            echo json_encode(['success' => true, 'orders' => $orders]);
            break;
        
        // Get order count
        case 'get_order_count':
            $status = $_GET['status'] ?? 'Pending';
            $count = $deptOrders->getOrderCount($status);
            echo json_encode(['success' => true, 'count' => $count]);
            break;
        
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
    
} catch (Exception $e) {
    error_log("Order API Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
}
