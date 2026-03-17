<?php

class AddReport extends Report
{
    protected function setReport(
        $item_name,        // ✅ Fixed order
        $description,
        $quantity,
        $department,
        $category,
        $item_type,       // ✅ Fixed name
        $reason,
        $report_image
    ) {
        try {
            $sql = " INSERT INTO reports
                (item_name, quantity, department, description, reason, category, item_type, report_image, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ";
    
            $statement = $this->connect()->prepare($sql);
    
            $result = $statement->execute([
                $item_name,
                (int)$quantity,
                $department,
                $description,
                $reason,
                $category,
                $item_type,      // ✅ Fixed
                $report_image
            ]);
    
            if (!$result) {
                throw new Exception($statement->errorInfo()[2]);
            }
    
            return true;
    
        } catch (Exception $e) {
            error_log("Report Insert Error: " . $e->getMessage());
            header("Location: /SFIMS/reports/reports-emp.php?error=statementfailed");
            exit();
        }
    }

    public function getAllReport()
    {
        try {
            $sql = "SELECT * FROM reports ORDER BY created_at DESC";
            $statement = $this->connect()->prepare($sql);
            $statement->execute();
            return $statement->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Fetch All Error: " . $e->getMessage());
            return [];
        }
    }

    public function getReportByCategory($category)
    {
        try {
            $sql = "SELECT * FROM reports WHERE category = ? ORDER BY created_at DESC";
            $statement = $this->connect()->prepare($sql);
            $statement->execute([$category]);
            return $statement->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Fetch Category Error: " . $e->getMessage());
            return [];
        }
    }

    public function getReportByDepartment($department)
    {
        try {
            $sql = "SELECT * FROM reports WHERE department = ? ORDER BY created_at DESC";
            $statement = $this->connect()->prepare($sql);
            $statement->execute([$department]);
            return $statement->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Fetch Department Error: " . $e->getMessage());
            return [];
        }
    }

    public function getReportById($report_id)
    {
        try {
            $sql = "SELECT * FROM reports WHERE report_id = ?";
            $statement = $this->connect()->prepare($sql);
            $statement->execute([(int)$report_id]);
            return $statement->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Fetch Report Error: " . $e->getMessage());
            return null;
        }
    }

    public function updateReport($report_id, $new_quantity)
    {
        try {
            $sql = "UPDATE reports SET quantity = ? WHERE report_id = ?";
            $statement = $this->connect()->prepare($sql);
            return $statement->execute([(int)$new_quantity, (int)$report_id]);
        } catch (Exception $e) {
            error_log("Update Error: " . $e->getMessage());
            return false;
        }
    }

    public function deleteItem($report_id)
    {
        try {
            $item = $this->getReportById($report_id);

            $sql = "DELETE FROM reports WHERE report_id = ?";
            $statement = $this->connect()->prepare($sql);
            $statement->execute([(int)$report_id]);

            if ($item && !empty($item['report_image'])) {
                $path = $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/uploads/items/" . $item['report_image'];
                if (file_exists($path)) {
                    unlink($path);
                }
            }

            return true;

        } catch (Exception $e) {
            error_log("Delete Error: " . $e->getMessage());
            return false;
        }
    }
}
