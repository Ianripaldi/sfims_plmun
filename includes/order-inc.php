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
require_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/classes/order-class.php';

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
        case 'approve_all_orders':
            $result = $deptOrders->approveAllOrders();
            echo json_encode($result);
            break;
        
        // Approve single order
        case 'approve_order':
            $order_id = intval($_POST['order_id'] ?? 0);
            $result = $deptOrders->approveSingleOrder($order_id);
            echo json_encode($result);
            break;
        
        // Deny/Reject order
        case 'deny_order':
            $order_id = intval($_POST['order_id'] ?? 0);
            $result = $deptOrders->denyOrder($order_id);
            echo json_encode($result);
            break;
        
        // Delete order
        case 'delete_order':
            $order_id = intval($_POST['order_id'] ?? 0);
            $result = $deptOrders->deleteOrder($order_id);
            echo json_encode($result);
            break;
        
        // Deliver all approved orders
        case 'deliver_all_orders':
            $result = $deptOrders->deliverAllOrders();
            echo json_encode($result);
            break;
        
        // Get pending orders
        case 'get_pending_orders':
            $orders = $deptOrders->getPendingOrder();
            echo json_encode(['success' => true, 'orders' => $orders]);
            break;
        
        // Get approved orders
        case 'get_approved_orders':
            $orders = $deptOrders->getApprovedOrders();
            echo json_encode(['success' => true, 'orders' => $orders]);
            break;
        
        // Get all orders
        case 'get_all_orders':
            $orders = $deptOrders->getAllOrderItems();
            echo json_encode(['success' => true, 'orders' => $orders]);
            break;
        
        // Get order count
        case 'get_order_count':
            $status = $_GET['status'] ?? 'Pending';
            $count = $deptOrders->getOrderCount($status);
            echo json_encode(['success' => true, 'count' => $count]);
            break;
        
            case 'get_order_status':
            $orders = $deptOrders->getOrderStatus();
            echo json_encode(['success' => true, 'orders' => $orders]);
            break;
        
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
    
} catch (Exception $e) {
    error_log("Order API Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
}
