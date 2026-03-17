<?php

class AccountManager extends Accounts {
    
    /**
     * Get all professors/accounts
     */
    public function getAllProfessors() {
        try {
            $sql = "SELECT 
                        user_id,
                        first_name,
                        last_name,
                        email,
                        id_number,
                        department,
                        program,
                        major,
                        acc_type,
                        status,
                        profile_pic,
                        created_at
                    FROM professor
                    ORDER BY last_name ASC, first_name ASC";
            
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Get all professors error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get professors by department
     */
    public function getProfessorsByDepartment($department) {
        try {
            $sql = "SELECT 
                        user_id,
                        first_name,
                        last_name,
                        email,
                        id_number,
                        department,
                        program,
                        major,
                        acc_type,
                        status,
                        profile_pic,
                        created_at
                    FROM professor
                    WHERE department = ?
                    ORDER BY last_name ASC, first_name ASC";
            
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$department]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Get professors by department error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get single professor by ID
     */
    public function getProfessorById($user_id) {
        try {
            $sql = "SELECT * FROM professor WHERE user_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$user_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Get professor by ID error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Update professor status
     */
    public function updateProfessorStatus($user_id, $status) {
        try {
            $validStatuses = ['Active', 'Inactive', 'Suspended'];
            
            if (!in_array($status, $validStatuses)) {
                return ['success' => false, 'message' => 'Invalid status'];
            }
            
            $sql = "UPDATE professor SET status = ? WHERE user_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$status, $user_id]);
            
            return ['success' => true, 'message' => 'Account status updated to ' . $status];
        } catch (Exception $e) {
            error_log("Update status error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to update status'];
        }
    }
    
    /**
     * Update professor details
     */
    public function updateProfessor($user_id, $data) {
        try {
            $sql = "UPDATE professor 
                    SET first_name = ?, 
                        last_name = ?, 
                        email = ?, 
                        department = ?, 
                        acc_type = ?
                    WHERE user_id = ?";
            
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([
                $data['first_name'],
                $data['last_name'],
                $data['email'],
                $data['department'],
                $data['acc_type'],
                $user_id
            ]);
            
            return ['success' => true, 'message' => 'Account updated successfully'];
        } catch (Exception $e) {
            error_log("Update professor error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to update account'];
        }
    }
    
    /**
     * Delete professor account
     */
    public function deleteProfessor($user_id) {
        try {
            $sql = "DELETE FROM professor WHERE user_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$user_id]);
            
            return ['success' => true, 'message' => 'Account deleted successfully'];
        } catch (Exception $e) {
            error_log("Delete professor error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to delete account'];
        }
    }
    
    /**
     * Get account statistics
     */
    public function getAccountStats() {
        try {
            $sql = "SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN status = 'Active' THEN 1 ELSE 0 END) as active,
                        SUM(CASE WHEN status = 'Inactive' THEN 1 ELSE 0 END) as inactive,
                        SUM(CASE WHEN status = 'Suspended' THEN 1 ELSE 0 END) as suspended
                    FROM professor";
            
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Get account stats error: " . $e->getMessage());
            return [
                'total' => 0,
                'active' => 0,
                'inactive' => 0,
                'suspended' => 0
            ];
        }
    }
    
    /**
     * Reset password
     */
    public function resetPassword($user_id, $new_password) {
        try {
            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
            
            $sql = "UPDATE professor SET password = ? WHERE user_id = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$hashedPassword, $user_id]);
            
            return ['success' => true, 'message' => 'Password reset successfully'];
        } catch (Exception $e) {
            error_log("Reset password error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to reset password'];
        }
    }
}