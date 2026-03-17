<?php

class loginContr extends login {

  private $email;
  private $IDnumber;
  private $accType;
  private $password;

  

  public function __construct($email, $IDnumber, $accType, $password){

  
      $this->email = $email;
      $this->IDnumber = $IDnumber;
      $this->accType = $accType;
      $this->password = $password;



    }

    public function loginAccount() {
      if($this->emptyinput() == false){
        //echo "Empty Input";
        header("location: /SFIMS/phpfile/login.php?error=emptyinput");
        exit();
      }
      if($this->InvalidEmail() == false){
        //echo "Use your Institutional Email";
        header("location: /SFIMS/phpfile/login.php?error=InsEmail");
        exit();
      }
      if($this->invalidIDnumber() == false){
        //echo "Use your ID number";
        header("location: /SFIMS/phpfile/login.php?error=IDnumber");
        exit();
      }

    if (!$this->validIDlength()) {
       //echo "Your ID number must be countaining 8 numbers";
      header("Location: /SFIMS/phpfile/login.php?error=invalidIDnumber");
      exit();
  }
  
  
  $this->getUser($this->email, $this->IDnumber, $this->accType, $this->password );

    }




    // empty field

      protected function emptyinput(){
        $result;
        if(
            empty($this->email) ||  
            empty($this->IDnumber) || 
            empty($this->accType) || 
            empty($this->password)){
              $result = false;
        }
        else {
          $result = true;
        }
        return $result;
      }

          //invalid Email 

          public function InvalidEmail(){
              $result;
              if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)){
                $result = false;
              }
              else {
                $result = true;
              }
              return $result;
            }

            //ID Number
            public function invalidIDnumber(){
              $result;
              if (!preg_match("/^[0-9]+$/", $this->IDnumber)){
                $result = false;
              }
              else {
                $result = true;
              }
              return $result;
            }



            //shortIDnumber

            public function validIDlength(){
              $result;
              if (!preg_match("/^\d{8}$/", $this->IDnumber)){
                $result = false;
              }
              else {
                $result = true;
              }
              return $result;
            }

            private function validIDnumber() {
              $sanitizedID = filter_var($this->IDnumber, FILTER_SANITIZE_NUMBER_INT);
              return is_numeric($sanitizedID) && strlen($sanitizedID) === 8;
          }


}
    

