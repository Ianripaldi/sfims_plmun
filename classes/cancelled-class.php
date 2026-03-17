<?php

class DeptOrders extends Orders {
  
    /**
     * Get all order items for viewing (Admin view)
     */
    public function getCancelledOrder() {
        try {
            $sql = "SELECT
            o.order_id,
            o.user_id,
            o.email,
            o.req_id,
            o.item_id,
            o.item_name,
            o.department,
            o.total_qty,
            o.item_type,
            o.order_date,
            o.status,
            a.item_image,
            COALESCE(a.quantity, 0) AS available_quantity
        FROM orders o
        LEFT JOIN add_item a ON o.item_id = a.item_id
        WHERE o.status = 'Cancelled'
        ORDER BY o.order_date DESC";

            $stmt = $this->connect()->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Get all orders error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get get canclled order for dean 
     */
    public function getCancelledDean($department) {
        try {
            $sql = "SELECT
            o.order_id,
            o.user_id,
            o.item_id,
            o.item_name,
            o.item_type,
            o.email,
            o.total_qty,
            a.item_image,
            o.status,
            o.order_date,
            p.first_name,
            p.last_name,
            p.program,
            COALESCE(a.quantity, 0) AS available_quantity
        FROM orders o
        LEFT JOIN add_item a ON o.item_id = a.item_id
        LEFT JOIN professor p ON o.user_id = p.user_id
        WHERE o.status = 'Cancelled'
        ORDER BY o.order_date ASC";

            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$department]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Get orders by department error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get pending orders only
     */
    public function getCancelledAdmin() {
        try {
            $sql = "SELECT
            o.order_id,
            o.user_id,
            o.item_id,
            o.item_name,
            o.item_type,
            o.email,
            o.total_qty,
            a.item_image,
            o.status,
            o.order_date,
            p.first_name,
            p.last_name,
            p.program,
            COALESCE(a.quantity, 0) AS available_quantity
        FROM orders o
        LEFT JOIN add_item a ON o.item_id = a.item_id
        LEFT JOIN professor p ON o.user_id = p.user_id
        WHERE o.status = 'Cancelled'
        ORDER BY o.order_date ASC";

            $stmt = $this->connect()->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Get pending orders error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Delete an order
     */
    public function deleteOrder($order_id) {
        try {
            $sql = "DELETE FROM orders WHERE order_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$order_id]);

            if ($stmt->rowCount() > 0) {
                return ['success' => true, 'message' => 'Order deleted'];
            } else {
                return ['success' => false, 'message' => 'Order not found'];
            }
        } catch (Exception $e) {
            error_log("Delete order error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to delete order: ' . $e->getMessage()];
        }
    }



}