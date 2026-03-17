<?php

class AddCart extends Cart {

    // Add item to cart
    public function addToCart($user_id, $item_id, $quantity = 1) {
        try {
            // 1. Get item info from add_item table
            $itemSql = "SELECT item_id, item_name, item_image, item_type, quantity as available_quantity 
                       FROM add_item WHERE item_id = ?";
            $itemStmt = $this->connect()->prepare($itemSql);
            $itemStmt->execute([$item_id]);
            $item = $itemStmt->fetch(PDO::FETCH_ASSOC);

            if (!$item) {
                return ['success' => false, 'message' => 'Item not found'];
            }

            // 2. Check stock
            if ($item['available_quantity'] < $quantity) {
                return ['success' => false, 'message' => 'Insufficient stock'];
            }

            // 3. Check if item already in cart
            $checkSql = "SELECT cart_id, quantity FROM cart WHERE user_id = ? AND item_id = ?";
            $checkStmt = $this->connect()->prepare($checkSql);
            $checkStmt->execute([$user_id, $item_id]);
            $existing = $checkStmt->fetch(PDO::FETCH_ASSOC);

            if ($existing) {
                // Update existing cart item
                $newQty = $existing['quantity'] + $quantity;
                
                if ($newQty > $item['available_quantity']) {
                    return ['success' => false, 'message' => 'Quantity exceeds available stock'];
                }

                $updateSql = "UPDATE cart SET quantity = ? WHERE cart_id = ?";
                $updateStmt = $this->connect()->prepare($updateSql);
                $updateStmt->execute([$newQty, $existing['cart_id']]);

                return ['success' => true, 'message' => 'Cart updated'];
            } else {
                // Insert new cart item
                $insertSql = "INSERT INTO cart (user_id, item_id, item_name, item_type, quantity, item_image)
                             VALUES (?, ?, ?, ?, ?, ?)";
                $insertStmt = $this->connect()->prepare($insertSql);
                $insertStmt->execute([
                    $user_id,
                    $item['item_id'],
                    $item['item_name'],
                    $item['item_type'],
                    $quantity,
                    $item['item_image']
                ]);

                return ['success' => true, 'message' => 'Added to cart'];
            }

        } catch (Exception $e) {
            error_log("Add to cart error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to add to cart: ' . $e->getMessage()];
        }
    }

    // Get cart items for user
    public function getCartItems($user_id) {
        try {
            $sql = "SELECT c.*, a.quantity as available_quantity 
                   FROM cart c 
                   LEFT JOIN add_item a ON c.item_id = a.item_id 
                   WHERE c.user_id = ? 
                   ORDER BY c.cart_id DESC";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$user_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Get cart error: " . $e->getMessage());
            return [];
        }
    }

    // Get cart count
    public function getCartCount($user_id) {
        try {
            $sql = "SELECT COUNT(*) as count FROM cart WHERE user_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$user_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'] ?? 0;
        } catch (Exception $e) {
            error_log("Get cart count error: " . $e->getMessage());
            return 0;
        }
    }

    // Update cart item quantity
    public function updateCartQuantity($cart_id, $user_id, $new_quantity) {
        try {
            if ($new_quantity < 1) {
                return $this->removeFromCart($cart_id, $user_id);
            }

            // Check available quantity from add_item table
            $checkSql = "SELECT a.quantity as available_quantity 
                        FROM cart c 
                        JOIN add_item a ON c.item_id = a.item_id 
                        WHERE c.cart_id = ? AND c.user_id = ?";
            $checkStmt = $this->connect()->prepare($checkSql);
            $checkStmt->execute([$cart_id, $user_id]);
            $result = $checkStmt->fetch(PDO::FETCH_ASSOC);

            if (!$result) {
                return ['success' => false, 'message' => 'Cart item not found'];
            }

            if ($new_quantity > $result['available_quantity']) {
                return ['success' => false, 'message' => 'Quantity exceeds available stock'];
            }

            $sql = "UPDATE cart SET quantity = ? WHERE cart_id = ? AND user_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$new_quantity, $cart_id, $user_id]);

            return ['success' => true, 'message' => 'Quantity updated'];
        } catch (Exception $e) {
            error_log("Update quantity error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to update quantity'];
        }
    }

    // Remove item from cart
    public function removeFromCart($cart_id, $user_id) {
        try {
            $sql = "DELETE FROM cart WHERE cart_id = ? AND user_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$cart_id, $user_id]);

            return ['success' => true, 'message' => 'Item removed'];
        } catch (Exception $e) {
            error_log("Remove from cart error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to remove item'];
        }
    }

    // Clear entire cart
    public function clearCart($user_id) {
        try {
            $sql = "DELETE FROM cart WHERE user_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$user_id]);

            return ['success' => true, 'message' => 'Cart cleared'];
        } catch (Exception $e) {
            error_log("Clear cart error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to clear cart'];
        }
    }

    // Checkout - Move cart items to requests
    public function checkout($user_id, $notes = '') {
        try {
            // Get user info
            $userSql = "SELECT email, department FROM users WHERE user_id = ?";
            $userStmt = $this->connect()->prepare($userSql);
            $userStmt->execute([$user_id]);
            $user = $userStmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                return ['success' => false, 'message' => 'User not found'];
            }

            // Get cart items
            $cartItems = $this->getCartItems($user_id);

            if (empty($cartItems)) {
                return ['success' => false, 'message' => 'Cart is empty'];
            }

            // Insert each item into requests table
            $requestSql = "INSERT INTO requests (user_id, item_id, item_name, email, item_type, department, quantity, item_image, notes, status)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')";
            $requestStmt = $this->connect()->prepare($requestSql);

            foreach ($cartItems as $item) {
                $requestStmt->execute([
                    $user_id,
                    $item['item_id'],
                    $item['item_name'],
                    $user['email'],
                    $item['item_type'],
                    $user['department'],
                    $item['quantity'],
                    $item['item_image'],
                    $notes
                ]);
            }

            // Clear cart after successful checkout
            $this->clearCart($user_id);

            return ['success' => true, 'message' => 'Request submitted successfully!'];

        } catch (Exception $e) {
            error_log("Checkout error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Checkout failed: ' . $e->getMessage()];
        }
    }

    // Get user requests
    public function getUserRequests($user_id) {
        try {
            $sql = "SELECT * FROM requests WHERE user_id = ? ORDER BY req_date DESC";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$user_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Get user requests error: " . $e->getMessage());
            return [];
        }
    }
}