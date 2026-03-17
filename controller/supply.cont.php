<?php

class AddItemContr extends AddItem {

    private $item_name;
    private $description;
    private $quantity;
    private $department;
    private $category;
    private $item_type;
    private $item_image;

    public function __construct($item_name, $description, $quantity, $department, $category, $item_type, $item_image) {
        $this->item_name = $item_name;
        $this->description = $description;
        $this->quantity = $quantity;
        $this->department = $department;
        $this->category = $category;
        $this->item_type = $item_type;
        $this->item_image = $item_image; // This is just the filename, not the $_FILES array
    }

    public function addItem() {
        
        // Validate empty fields
        if ($this->emptyInput()) {
            header("location: /SFIMS/admin/supply.php?error=emptyinput");
            exit();
        }

        // Insert item into database (image already uploaded in supply.inc.php)
        $this->setItem(
            $this->item_name,
            $this->description,
            $this->quantity,
            $this->department,
            $this->category,
            $this->item_type,
            $this->item_image // This is the filename saved from supply.inc.php
        );
    }

    private function emptyInput() {
        return empty($this->item_name) ||
               empty($this->description) ||
               empty($this->quantity) ||
               empty($this->department) ||
               empty($this->category) ||
               empty($this->item_type) ||
               empty($this->item_image);
        // Note: item_image can be optional/nullable
    }
}
?>