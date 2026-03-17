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
require_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/classes/cancelled-class.php';

$deptOrders = new DeptOrders();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        
        // Mark as delivered
        case 'mark_delivered':
            $order_id = intval($_POST['order_id'] ?? 0);
            $result = $deptOrders->markAsDelivered($order_id);
            echo json_encode($result);
            break;
        
        // Approve all orders
        case 'mark_all_delivered':
            $result = $deptOrders->markAllDeliverd();
            echo json_encode($result);
            break;
        
        // Approve single order
        case 'cancel_order':
            $order_id = intval($_POST['order_id'] ?? 0);
            $result = $deptOrders->cancelOrder($order_id);
            echo json_encode($result);
            break;
        
        // admin
        case 'get_cancelled_orders':
          $orders = $deptOrders->getCancelledAdmin();
          echo json_encode(['success' => true, 'orders' => $orders]);
          break;
        
        // Delete order
        case 'delete_order':
            $order_id = intval($_POST['order_id'] ?? 0);
            $result = $deptOrders->deleteOrder($order_id);
            echo json_encode($result);
            break;
        
        // dean
        case 'get_cancelled_orders':
          $orders = $deptOrders->getCancelledDean();
          echo json_encode(['success' => true, 'orders' => $orders]);
          break;
        
        // Get emp
        case 'get_cancelled_orders':
            $orders = $deptOrders->getCancelledOrder();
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
?>