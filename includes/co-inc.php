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
require_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/db-handlers/db-checkout.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/classes/co-class.php';

$request = new Request();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        
        // Checkout ALL items in cart (NO NOTES)
        case 'checkout_all':
            $result = $request->checkoutCart($user_id);
            echo json_encode($result);
            break;
        
        // Request SINGLE item from cart (NO NOTES)
        case 'request_single':
            $cart_id = intval($_POST['cart_id'] ?? 0);
            $result = $request->requestSingleItem($cart_id, $user_id);
            echo json_encode($result);
            break;
        
        // Remove from cart
        case 'remove_from_cart':
            $cart_id = intval($_POST['cart_id'] ?? 0);
            echo json_encode($request->removeFromCart($cart_id, $user_id));
            break;
        
        // Clear entire cart
        case 'clear_cart':
            echo json_encode($request->clearCart($user_id));
            break;
        
        // Update quantity
        case 'update_quantity':
            $cart_id = intval($_POST['cart_id'] ?? 0);
            $qty = intval($_POST['quantity'] ?? 1);
            echo json_encode($request->updateQuantity($cart_id, $user_id, $qty));
            break;
        
        // Get user's requests
        case 'get_my_requests':
            $requests = $request->getUserRequests($user_id);
            echo json_encode(['success' => true, 'requests' => $requests]);
            break;
        
        // Get all requests (admin)
        case 'get_all_requests':
            $requests = $request->getAllRequests();
            echo json_encode(['success' => true, 'requests' => $requests]);
            break;
        
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
    
} catch (Exception $e) {
    error_log("Checkout API Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
}
?>