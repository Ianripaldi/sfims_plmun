<?php

class DeptRequest extends Request {
  
    /**
     * Get all request items for viewing (Dean/Admin view)
     */
    public function getAllRequestItems() {
        try {
            $sql = "SELECT
                        r.req_id,
                        r.user_id,
                        r.item_id,
                        r.item_name,
                        r.item_type,
                        r.email,
                        r.quantity,
                        r.item_image,
                        r.status,
                        r.req_date,
                        p.first_name,
                        p.last_name,
                        p.program,
                        COALESCE(a.quantity, 0) AS available_quantity
                    FROM request r
                    LEFT JOIN add_item a ON r.item_id = a.item_id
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

    /**
     * Get request items by department
     */
    public function getRequestItemsByDepartment($department) {
        try {
            $sql = "SELECT
                        r.req_id,
                        r.user_id,
                        r.item_id,
                        r.item_name,
                        r.item_type,
                        r.email,
                        r.quantity,
                        r.item_image,
                        r.status,
                        r.req_date,
                        p.first_name,
                        p.last_name,
                        p.program,
                        COALESCE(a.quantity, 0) AS available_quantity
                    FROM request r
                    LEFT JOIN add_item a ON r.item_id = a.item_id
                    LEFT JOIN professor p ON r.user_id = p.user_id
                    WHERE p.program = ?
                    ORDER BY r.req_date DESC";

            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$department]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Get requests by department error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get pending requests only
     */
    public function getPendingRequests() {
        try {
            $sql = "SELECT
                        r.req_id,
                        r.user_id,
                        r.item_id,
                        r.item_name,
                        r.item_type,
                        r.email,
                        r.quantity,
                        r.item_image,
                        r.status,
                        r.req_date,
                        p.first_name,
                        p.last_name,
                        p.program,
                        COALESCE(a.quantity, 0) AS available_quantity
                    FROM request r
                    LEFT JOIN add_item a ON r.item_id = a.item_id
                    LEFT JOIN professor p ON r.user_id = p.user_id
                    WHERE r.status = 'Pending'
                    ORDER BY r.req_date ASC";

            $stmt = $this->connect()->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Get pending requests error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Approve a single request (FIXED VERSION)
     */
    public function approveSingleRequest($req_id) {
        try {
            $db = $this->connect();
            $db->beginTransaction();

            // Get request details with user info
            $requestSql = "SELECT
                    r.req_id,
                    r.user_id,
                    r.item_id,
                    r.item_name,
                    r.item_type,
                    r.email,
                    r.quantity,
                    r.item_image,
                    p.program as department,
                    a.item_id as add_item_exists
                FROM request r
                LEFT JOIN add_item a ON r.item_id = a.item_id
                LEFT JOIN professor p ON r.user_id = p.user_id
                WHERE r.req_id = ?";
            
            $requestStmt = $db->prepare($requestSql);
            $requestStmt->execute([$req_id]);
            $request = $requestStmt->fetch(PDO::FETCH_ASSOC);

            if (!$request) {
                $db->rollBack();
                return ['success' => false, 'message' => 'Request not found'];
            }

            // Check if item still exists in add_item table
            if (!$request['add_item_exists']) {
                $db->rollBack();
                return ['success' => false, 'message' => 'This item no longer exists in inventory'];
            }

            // Update request status to Approved
            $updateSql = "UPDATE request SET status = 'Approved' WHERE req_id = ?";
            $updateStmt = $db->prepare($updateSql);
            $updateStmt->execute([$req_id]);

            // Insert into orders table
            $orderSql = "INSERT INTO orders (
                    user_id, 
                    item_id, 
                    item_name, 
                    email,
                    item_type, 
                    department, 
                    total_qty,
                    req_id, 
                    status, 
                    order_date
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Approved', CURDATE())";
            
            $orderStmt = $db->prepare($orderSql);
            $orderStmt->execute([
                $request['user_id'],
                $request['item_id'],
                $request['item_name'],
                $request['email'],
                $request['item_type'],
                $request['department'],
                $request['quantity'],
                $req_id
            ]);

            $db->commit();

            return ['success' => true, 'message' => 'Request approved successfully!'];

        } catch (Exception $e) {
            if (isset($db)) {
                $db->rollBack();
            }
            error_log("Approve request error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Approval failed: ' . $e->getMessage()];
        }
    }

    /**
     * Get user requests
     */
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

    /**
     * Deny/Reject a single request
     */
    public function denyRequest($req_id) {
        try {
            $sql = "UPDATE request SET status = 'Rejected' WHERE req_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$req_id]);

            return ['success' => true, 'message' => 'Request rejected'];
        } catch (Exception $e) {
            error_log("Deny request error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to reject request'];
        }
    }

    /**
     * Approve all pending requests
     */
    public function approveAllRequests() {
        try {
            $db = $this->connect();
            $db->beginTransaction();

            // Get all pending requests
            $pendingRequests = $this->getPendingRequests();

            if (empty($pendingRequests)) {
                $db->rollBack();
                return ['success' => false, 'message' => 'No pending requests to approve'];
            }

            // Update all to approved
            $updateSql = "UPDATE request SET status = 'Approved' WHERE status = 'Pending'";
            $updateStmt = $db->prepare($updateSql);
            $updateStmt->execute();

            // Insert all into orders
            $orderSql = "INSERT INTO orders (
                    user_id, item_id, item_name, email,
                    item_type, department, total_qty, req_id, status, order_date
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Approved', CURDATE())";
            
            $orderStmt = $db->prepare($orderSql);

            foreach ($pendingRequests as $request) {
                $orderStmt->execute([
                    $request['user_id'],
                    $request['item_id'],
                    $request['item_name'],
                    $request['email'],
                    $request['item_type'],
                    $request['program'],
                    $request['quantity'],
                    $request['req_id']
                ]);
            }

            $db->commit();

            $count = count($pendingRequests);
            return ['success' => true, 'message' => "$count request(s) approved"];
        } catch (Exception $e) {
            if (isset($db)) {
                $db->rollBack();
            }
            error_log("Approve all requests error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to approve requests'];
        }
    }

    /**
     * Delete a request
     */
    public function deleteRequest($req_id) {
        try {
            $sql = "DELETE FROM request WHERE req_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$req_id]);

            return ['success' => true, 'message' => 'Request deleted'];
        } catch (Exception $e) {
            error_log("Delete request error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to delete request'];
        }
    }

    /**
     * Get request count
     */
    public function getRequestCount() {
        try {
            $sql = "SELECT COUNT(*) as count FROM request WHERE status = 'Pending'";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'] ?? 0;
        } catch (Exception $e) {
            error_log("Get request count error: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Clear cart (helper method)
     */
    public function clearCart($user_id) {
        try {
            $sql = "DELETE FROM cart WHERE user_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$user_id]);
            return ['success' => true];
        } catch (Exception $e) {
            error_log("Clear cart error: " . $e->getMessage());
            return ['success' => false];
        }
    }

    /**
     * Remove from cart (helper method)
     */
    public function removeFromCart($cart_id, $user_id) {
        try {
            $sql = "DELETE FROM cart WHERE cart_id = ? AND user_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$cart_id, $user_id]);
            return ['success' => true];
        } catch (Exception $e) {
            error_log("Remove from cart error: " . $e->getMessage());
            return ['success' => false];
        }
    }
}