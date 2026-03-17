<?php

class AddItem extends Item {

    /**
     * Insert new item into database
     */
    protected function setItem($item_name, $description, $quantity, $department, $category, $item_type, $item_image) {
        
        try {
            // Since table has item_name now, use both
            $sql = 'INSERT INTO add_item 
                    (item_name, description, quantity, category, department, item_type, item_image, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())';
            
            $statement = $this->connect()->prepare($sql);
            
            $result = $statement->execute([
                $item_name,      // Item name
                $description,    // Description
                (int)$quantity,  // Quantity (ensure integer)
                $category,       // Category (ENUM)
                $department,     // Department (ENUM)
                $item_type,      // Item type (ENUM)
                $item_image      // Image filename (VARCHAR now)
            ]);
            
            if (!$result) {
                $errorInfo = $statement->errorInfo();
                error_log("SQL Error: " . print_r($errorInfo, true));
                throw new Exception("Insert failed: " . $errorInfo[2]);
            }
            
            error_log("Insert successful! ID: " . $this->connect()->lastInsertId());
            return true;
            
        } catch (Exception $e) {
            error_log("Insert Error: " . $e->getMessage());
            header("location: /SFIMS/admin/supply.php?error=statementfailed");
            exit();
        }
    }

    /**
     * Get all items from database
     */
    public function getAllItems() {
        try {
            $sql = 'SELECT * FROM add_item ORDER BY created_at DESC';
            $statement = $this->connect()->prepare($sql);
            $statement->execute();
            return $statement->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Fetch All Error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get items by category
     */
    public function getItemsByCategory($category) {
        try {
            $sql = 'SELECT * FROM add_item WHERE category = ? ORDER BY created_at DESC';
            $statement = $this->connect()->prepare($sql);
            $statement->execute([$category]);
            return $statement->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Fetch Category Error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get items by department
     */
    public function getItemsByDepartment($department) {
        try {
            $sql = 'SELECT * FROM add_item WHERE department = ? ORDER BY created_at DESC';
            $statement = $this->connect()->prepare($sql);
            $statement->execute([$department]);
            return $statement->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Fetch Department Error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get single item by ID
     */
    public function getItemById($item_id) {
        try {
            $sql = 'SELECT * FROM add_item WHERE item_id = ?';
            $statement = $this->connect()->prepare($sql);
            $statement->execute([$item_id]);
            return $statement->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Fetch Item Error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Update item quantity
     */
    public function updateQuantity($item_id, $new_quantity) {
        try {
            $sql = 'UPDATE add_item SET quantity = ? WHERE item_id = ?';
            $statement = $this->connect()->prepare($sql);
            
            if (!$statement->execute([(int)$new_quantity, (int)$item_id])) {
                throw new Exception("Update failed");
            }
            
            return true;
            
        } catch (Exception $e) {
            error_log("Update Quantity Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete item by ID
     */
    public function deleteItem($item_id) {
        try {
            // First get the image filename to delete the file
            $item = $this->getItemById($item_id);
            
            $sql = 'DELETE FROM add_item WHERE item_id = ?';
            $statement = $this->connect()->prepare($sql);
            
            if (!$statement->execute([(int)$item_id])) {
                throw new Exception("Delete failed");
            }
            
            // Delete the image file if it exists
            if ($item && !empty($item['item_image'])) {
                $image_path = $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/uploads/items/' . $item['item_image'];
                if (file_exists($image_path)) {
                    unlink($image_path);
                }
            }
            
            return true;
            
        } catch (Exception $e) {
            error_log("Delete Error: " . $e->getMessage());
            return false;
        }
    }
}
