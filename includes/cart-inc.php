<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit();
}

$user_id = $_SESSION['user_id'];

// Include cart files
require_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/db-handlers/db-cart.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/classes/cart-class.php';

$cart = new AddCart();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        
        case 'add_to_cart':
            $item_id = intval($_POST['item_id'] ?? 0);
            $quantity = intval($_POST['quantity'] ?? 1);
            
            if ($item_id <= 0) {
                echo json_encode(['success' => false, 'message' => 'Invalid item']);
                exit();
            }
            
            $result = $cart->addToCart($user_id, $item_id, $quantity);
            echo json_encode($result);
            break;
            
        case 'get_cart':
            $items = $cart->getCartItems($user_id);
            echo json_encode(['success' => true, 'items' => $items]);
            break;
            
        case 'get_cart_count':
            $count = $cart->getCartCount($user_id);
            echo json_encode(['success' => true, 'count' => $count]);
            break;
            
        case 'remove_from_cart':
            $cart_id = intval($_POST['cart_id'] ?? 0);
            $result = $cart->removeFromCart($cart_id, $user_id);
            echo json_encode($result);
            break;
            
        case 'update_quantity':
            $cart_id = intval($_POST['cart_id'] ?? 0);
            $quantity = intval($_POST['quantity'] ?? 1);
            $result = $cart->updateCartQuantity($cart_id, $user_id, $quantity);
            echo json_encode($result);
            break;
            
        case 'clear_cart':
            $result = $cart->clearCart($user_id);
            echo json_encode($result);
            break;
            
        case 'checkout':
            $notes = trim($_POST['notes'] ?? '');
            $result = $cart->checkout($user_id, $notes);
            echo json_encode($result);
            break;
            
        case 'get_user_requests':
            $requests = $cart->getUserRequests($user_id);
            echo json_encode(['success' => true, 'requests' => $requests]);
            break;

        case 'get_cart_count':
            $count = $cart->getCartCount($user_id);
            echo json_encode(['success' => true, 'count' => $count]);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
} catch (Exception $e) {
    error_log("Cart API Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred']);
}
?>