
<?php

class AddReportContr extends AddReport {


  private $item_name;
  private $description;
  private $quantity;
  private $department;
  private $category;
  private $item_type;
  private $reason;
  private $report_image;

  public function __construct(  $item_name, 
                                $description, 
                                $quantity, 
                                $department, 
                                $category, 
                                $item_type, 
                                $reason, $report_image) 
                                {
            $this->item_name = $item_name;
            $this->description = $description;
            $this->quantity = $quantity;
            $this->department = $department;
            $this->category = $category;
            $this->item_type = $item_type;
            $this->report_image = $report_image;
            $this->reason = $reason;
      // This is just the filename, not the $_FILES array
  }

  public function addReport() {
      
      // Validate empty fields
      if ($this->emptyInput()) {
          header("location: /SFIMS/reports/reports-emp.php?error=emptyinput");
          exit();
      }

      // Insert item into database (image already uploaded in supply.inc.php)
      $this->setReport(
        $this->item_name,      
        $this->description,    
        $this->quantity,      
        $this->department,     
        $this->category,   
        $this->item_type,  
        $this->reason,       
        $this->report_image   
      );
  }

  private function emptyInput() {
      return empty($this->item_name) ||
             empty($this->description) ||
             empty($this->quantity) ||
             empty($this->department) ||
             empty($this->category) ||
             empty($this->item_type) ||
             empty($this->reason) ||
             empty($this->report_image);
      // Note: item_image can be optional/nullable
  }
}

