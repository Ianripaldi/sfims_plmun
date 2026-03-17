<?php

class DeptOrders extends Orders {
  
    /**
     * Get all order items for viewing (Admin view)
     */
    public function getShipOrder() {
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
          p.first_name,
          p.last_name,
          p.program,
          COALESCE(a.quantity, 0) AS available_quantity
      FROM orders o
      LEFT JOIN add_item a ON o.item_id = a.item_id
      LEFT JOIN professor p ON o.user_id = p.user_id
      WHERE o.status = 'To Ship'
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
     * Get order items by department
     */
    public function getOrderItemsByDepartment($department) {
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
          p.first_name,
          p.last_name,
          p.program,
          COALESCE(a.quantity, 0) AS available_quantity
      FROM orders o
      LEFT JOIN add_item a ON o.item_id = a.item_id
      LEFT JOIN professor p ON o.user_id = p.user_id
      WHERE o.status = 'To Ship'
      ORDER BY o.order_date DESC";
  
    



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
    public function getPendingOrder() {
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
          p.first_name,
          p.last_name,
          p.program,
          COALESCE(a.quantity, 0) AS available_quantity
      FROM orders o
      LEFT JOIN add_item a ON o.item_id = a.item_id
      LEFT JOIN professor p ON o.user_id = p.user_id
      WHERE o.status = 'To Ship'
      ORDER BY o.order_date DESC";
  



            $stmt = $this->connect()->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Get pending orders error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get approved orders
     */
    public function getApprovedOrders() {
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
          p.first_name,
          p.last_name,
          p.program,
          COALESCE(a.quantity, 0) AS available_quantity
      FROM orders o
      LEFT JOIN add_item a ON o.item_id = a.item_id
      LEFT JOIN professor p ON o.user_id = p.user_id
      WHERE o.status = 'To Ship'
      ORDER BY o.order_date DESC";
  


            $stmt = $this->connect()->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Get approved orders error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Approve a single order
     */
    public function markShipped($order_id) {
      try {
          $sql = "UPDATE orders 
                  SET status = 'Shipped' 
                  WHERE order_id = ? 
                  AND status = 'To Ship'";
  
          $stmt = $this->connect()->prepare($sql);
          $stmt->execute([$order_id]);
  
          if ($stmt->rowCount() > 0) {
              return [
                  'success' => true,
                  'message' => 'Order marked as shipped successfully!'
              ];
          } else {
              return [
                  'success' => false,
                  'message' => 'Order not found or not ready for shipment.'
              ];
          }
  
      } catch (Exception $e) {
          error_log("Order received error: " . $e->getMessage());
          return [
              'success' => false,
              'message' => 'Failed to update order status.'
          ];
      }
  }
  

    /**
     * Mark all order as shipped
     */
    public function shipAllOrders() {
      try {
          $sql = "UPDATE orders 
                  SET status = 'Shipped' 
                  WHERE status = 'To Ship'";
  
          $stmt = $this->connect()->prepare($sql);
          $stmt->execute();
  
          $count = $stmt->rowCount();
  
          if ($count > 0) {
              return [
                  'success' => true,
                  'message' => "$count order(s) marked as Shipped successfully!"
              ];
          } else {
              return [
                  'success' => false,
                  'message' => 'No orders are ready to be shipped.'
              ];
          }
  
      } catch (Exception $e) {
          error_log("Mark all shipped error: " . $e->getMessage());
          return [
              'success' => false,
              'message' => 'Failed to mark orders as shipped.'
          ];
      }
  }
  
  

  public function cancelShipment($order_id) {
    try {
        $sql = "UPDATE orders 
                SET status = 'Cancelled' 
                WHERE order_id = ? 
                AND status = 'To Ship'";

        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$order_id]);

        if ($stmt->rowCount() > 0) {
            return [
                'success' => true,
                'message' => 'Shipment has been Cancel!'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Shipment is not yet cancel.'
            ];
        }

    } catch (Exception $e) {
        error_log("cancel error: " . $e->getMessage());
        return [
            'success' => false,
            'message' => 'Failed to cancel shipment'
        ];
    }
}

    /**
     * Approve all pending orders
     */
    public function approveAllOrders() {
        try {
            $sql = "UPDATE orders SET status = 'Approved' WHERE status = 'Pending'";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute();

            $count = $stmt->rowCount();
            
            if ($count > 0) {
                return ['success' => true, 'message' => "$count order(s) approved"];
            } else {
                return ['success' => false, 'message' => 'No pending orders to approve'];
            }
        } catch (Exception $e) {
            error_log("Approve all orders error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to approve orders: ' . $e->getMessage()];
        }
    }



    public function getOrderCount($status = 'Pending') {
        try {
            $sql = "SELECT COUNT(*) as count FROM orders WHERE status = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$status]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'] ?? 0;
        } catch (Exception $e) {
            error_log("Get orders count error: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get order statistics
     */
    public function getOrderStats() {
        try {
            $sql = "SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending,
                        SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END) as approved,
                        SUM(CASE WHEN status = 'Rejected' THEN 1 ELSE 0 END) as rejected,
                        SUM(CASE WHEN status = 'Delivered' THEN 1 ELSE 0 END) as delivered
                    FROM orders";
            
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Get order stats error: " . $e->getMessage());
            return [
                'total' => 0,
                'pending' => 0,
                'approved' => 0,
                'rejected' => 0,
                'delivered' => 0
            ];
        }
    }

    /**
     * Get order by ID
     */
    public function getOrderById($order_id) {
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
                        COALESCE(a.quantity, 0) AS available_quantity,
                        a.description,
                        a.item_image
                    FROM orders o
                    LEFT JOIN add_item a ON o.item_id = a.item_id
                    WHERE o.order_id = ?";

            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$order_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Get order by ID error: " . $e->getMessage());
            return null;
        }
    }

    /**
 * Mark all approved orders as delivered
 */
public function deliverAllOrders() {
    try {
        $sql = "UPDATE orders SET status = 'To Ship' WHERE status = 'Approved'";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute();

        $count = $stmt->rowCount();
        
        if ($count > 0) {
            return ['success' => true, 'message' => "$count order(s) marked as delivered"];
        } else {
            return ['success' => false, 'message' => 'No approved orders to deliver'];
        }
    } catch (Exception $e) {
        error_log("Deliver all orders error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to deliver orders: ' . $e->getMessage()];
    }
}

}