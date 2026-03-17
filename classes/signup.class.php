<?php

class SignUp extends Accounts {

    protected function setUser($profile, $fname, $lname, $email, $IDnumber, $accType, $department, $program, $major, $password){

    
    $majorValue = empty($major) ? null : $major;

        $statement = $this->connect()->prepare("INSERT INTO professor 
                (profile, first_name, last_name, email, id_number, acc_type, department, program, major, passWord)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );

        $hashedPwd = password_hash($password, PASSWORD_DEFAULT);
        
        
        if(!$statement->execute(array($profile, $fname, $lname, $email, $IDnumber, $accType, $department, $program, $majorValue, $hashedPwd ))){
            $statement = null;
            header("location: /SFIMS/phpfile/signup.php?error=statementfailed");
            exit();
        }
    $statement = null;
    }


protected function checkUser($email, $IDnumber){

    $stmt = $this->connect()->prepare(
        "SELECT email FROM professor WHERE email = ? OR id_number = ?"
    );

    if(!$stmt->execute([$email, $IDnumber])){
        $stmt = null;
        header("location: /SFIMS/phpfile/signup.php?error=stmtfailed");
        exit();
    }

    if($stmt->rowCount() > 0){
        return true; // account exists
    }

    return false; // account does not exist
}

    private function uploadProfileImage($profile) {
        if (empty($profile)) {
            return null;
        }
        
        // Handle file upload logic here
        $targetDir = $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/uploads/profiles/";
        $fileName = uniqid() . "_" . basename($profile);
        $targetFile = $targetDir . $fileName;
        
        // Move uploaded file
        if (move_uploaded_file($_FILES["profilePic"]["tmp_name"], $targetFile)) {
            return $fileName;
        }
        
        return null;
    }
}



