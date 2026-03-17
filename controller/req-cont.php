<?php

class AddRequestContr extends AddRequest {

    private $item_name;
    private $email;
    private $quantity;
    private $department;
    private $item_image;
    private $item_type;
    private $req_date;
   


    public function __construct($item_name, $email, $quantity, $department,  $item_image, $item_type, $req_date) {
        $this->item_name = $item_name;
        $this->email = $email;
        $this->quantity = $quantity;
        $this->department = $department;
        $this->item_image = $item_image;
        $this->item_type = $item_type;
        $this->req_date = $req_date; 
    }

    public function addRequest() {
        

        if ($this->emptyInput()) {
            header("location: /SFIMS/admin/supply.php?error=emptyinput");
            exit();
        }

        $this->setRequest(
            $this->item_name,
            $this->email,
            $this->quantity,
            $this->department,
            $this->item_image,
            $this->item_type, 
            $this->$req_date
        );
    }

    private function emptyInput() {
      return  empty($this->item_name) ||
              empty($this->email) ||
              empty($this->quantity) ||
              empty($this->department) ||
              empty($this->item_image) ||
              empty($this->item_type) ||
              empty($this->req_date);
    }
}
