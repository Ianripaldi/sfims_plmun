<?php

class Request extends Checkout {

    // Get cart items for user
    public function getCartItems($user_id) {
        try {
            $sql = "SELECT
                        c.cart_id,
                        c.user_id,
                        c.item_id,
                        c.item_name,
                        c.item_type,
                        c.quantity,
                        c.item_image,
                        COALESCE(a.quantity, 0) AS available_quantity
                    FROM cart c
                    LEFT JOIN add_item a ON c.item_id = a.item_id
                    WHERE c.user_id = ?
                    ORDER BY c.cart_id ASC";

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

    // Update cart quantity
    public function updateQuantity($cart_id, $user_id, $new_quantity) {
        try {
            if ($new_quantity < 1) {
                return $this->removeFromCart($cart_id, $user_id);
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

    // Checkout - Move ALL cart items to requests table (NO NOTES)
    public function checkoutCart($user_id) {
        try {
            $db = $this->connect();
            $db->beginTransaction();

            // Get user info
            $userSql = "SELECT email, department FROM professor WHERE user_id = ?";
            $userStmt = $db->prepare($userSql);
            $userStmt->execute([$user_id]);
            $user = $userStmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                $db->rollBack();
                return ['success' => false, 'message' => 'User not found'];
            }

            // Get cart items with validation
            $cartSql = "SELECT
                    c.cart_id,
                    c.user_id,
                    c.item_id,
                    c.item_name,
                    c.item_type,
                    c.quantity,
                    c.item_image,
                    a.item_id as add_item_exists
                FROM cart c
                LEFT JOIN add_item a ON c.item_id = a.item_id
                WHERE c.user_id = ?";
            
            $cartStmt = $db->prepare($cartSql);
            $cartStmt->execute([$user_id]);
            $cartItems = $cartStmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($cartItems)) {
                $db->rollBack();
                return ['success' => false, 'message' => 'Cart is empty'];
            }

            // Filter out items that no longer exist in add_item
            $validItems = [];
            $removedItems = [];
            
            foreach ($cartItems as $item) {
                if ($item['add_item_exists']) {
                    $validItems[] = $item;
                } else {
                    $removedItems[] = $item['item_name'];
                    $this->removeFromCart($item['cart_id'], $user_id);
                }
            }

            if (empty($validItems)) {
                $db->rollBack();
                $message = 'All items in your cart no longer exist in inventory';
                if (!empty($removedItems)) {
                    $message .= ': ' . implode(', ', $removedItems);
                }
                return ['success' => false, 'message' => $message];
            }

            // Insert into request table (WITHOUT notes column)
            $requestSql = "INSERT INTO request (
                    user_id, item_id, item_name, email,
                    item_type, department, quantity,
                    item_image, status
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')";
            
            $requestStmt = $db->prepare($requestSql);

            foreach ($validItems as $item) {
                $requestStmt->execute([
                    $user_id,
                    $item['item_id'],
                    $item['item_name'],
                    $user['email'],
                    $item['item_type'],
                    $user['department'],
                    $item['quantity'],
                    $item['item_image']
                ]);
            }

            // Clear cart
            $this->clearCart($user_id);
            
            $db->commit();

            $message = count($validItems) . ' item(s) submitted as requests!';
            if (!empty($removedItems)) {
                $message .= ' (Removed invalid items: ' . implode(', ', $removedItems) . ')';
            }

            return ['success' => true, 'message' => $message];

        } catch (Exception $e) {
            if (isset($db)) {
                $db->rollBack();
            }
            error_log("Checkout error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Checkout failed: ' . $e->getMessage()];
        }
    }

    // Request SINGLE item from cart (NO NOTES)
    public function requestSingleItem($cart_id, $user_id) {
        try {
            $db = $this->connect();

            // Get user info
            $userSql = "SELECT email, department FROM professor WHERE user_id = ?";
            $userStmt = $db->prepare($userSql);
            $userStmt->execute([$user_id]);
            $user = $userStmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                return ['success' => false, 'message' => 'User not found'];
            }

            // Get cart item AND verify item exists in add_item
            $cartSql = "SELECT
                    c.cart_id,
                    c.user_id,
                    c.item_id,
                    c.item_name,
                    c.item_type,
                    c.quantity,
                    c.item_image,
                    a.item_id as add_item_exists
                FROM cart c
                LEFT JOIN add_item a ON c.item_id = a.item_id
                WHERE c.cart_id = ? AND c.user_id = ?";
            
            $cartStmt = $db->prepare($cartSql);
            $cartStmt->execute([$cart_id, $user_id]);
            $item = $cartStmt->fetch(PDO::FETCH_ASSOC);

            if (!$item) {
                return ['success' => false, 'message' => 'Item not found in cart'];
            }

            // Check if item still exists in add_item table
            if (!$item['add_item_exists']) {
                $this->removeFromCart($cart_id, $user_id);
                return ['success' => false, 'message' => 'This item no longer exists in inventory'];
            }

            // Insert into request table (WITHOUT notes column)
            $requestSql = "INSERT INTO request (
                    user_id, item_id, item_name, email,
                    item_type, department, quantity,
                    item_image, status
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')";
            
            $requestStmt = $db->prepare($requestSql);
            $requestStmt->execute([
                $user_id,
                $item['item_id'],
                $item['item_name'],
                $user['email'],
                $item['item_type'],
                $user['department'],
                $item['quantity'],
                $item['item_image']
            ]);

            // Remove from cart
            $this->removeFromCart($cart_id, $user_id);

            return ['success' => true, 'message' => 'Request submitted!'];

        } catch (Exception $e) {
            error_log("Single request error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Request failed: ' . $e->getMessage()];
        }
    }

    // Get user requests
    public function getUserRequests($user_id) {
        try {
            $sql = "SELECT * FROM request WHERE user_id = ? ORDER BY req_date DESC";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$user_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Get user requests error: " . $e->getMessage());
            return [];
        }
    }

    // Get all requests (for admin)
    public function getAllRequests() {
        try {
            $sql = "SELECT r.*, p.fname, p.lname 
                   FROM request r 
                   LEFT JOIN professor p ON r.user_id = p.user_id 
                   ORDER BY r.req_date DESC";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Get all requests error: " . $e->getMessage());
            return [];
        }
    }
}