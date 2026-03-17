<?php

class SignUpContr extends SignUp {

    private $profile;
    private $fname;
    private $lname;
    private $email;
    private $IDnumber;
    private $acc_type;
    private $department;
    private $program;
    private $major;
    private $password;
    private $passRepeat;

    // Departments/programs that require a major
    private $departmentsWithMajors = [
        'CBA' => ['BS in Business Administration'],
        'CTE' => ['Elementary Education', 'Secondary Education']
    ];

    public function __construct($profile, $fname, $lname, $email, $IDnumber, $acc_type, $department, $program, $major, $password, $passRepeat) {
        $this->profile = $profile;
        $this->fname = $fname;
        $this->lname = $lname;
        $this->email = $email;
        $this->IDnumber = $IDnumber;
        $this->acc_type = $acc_type;
        $this->department = $department;
        $this->program = $program;
        $this->major = $major;
        $this->password = $password;
        $this->passRepeat = $passRepeat;
    }

    public function signupAccount() {

        if (!$this->emptyinput()) {
            header("location: /SFIMS/phpfile/signup.php?error=emptyinput");
            exit();
        }

        // Optional profile upload
        $profileFileName = null;
        if ($this->profile && isset($this->profile['name']) && !empty($this->profile['name'])) {
            $profileFileName = $this->uploadProfile();
            if (!$profileFileName) {
                header("location: /SFIMS/phpfile/signup.php?error=profileupload");
                exit();
            }
        }

        if (!$this->Invalidfname()) {
            header("location: /SFIMS/phpfile/signup.php?error=firstname");
            exit();
        }

        if (!$this->Invalidlname()) {
            header("location: /SFIMS/phpfile/signup.php?error=lastname");
            exit();
        }

        if (!$this->InvalidEmail()) {
            header("location: /SFIMS/phpfile/signup.php?error=InsEmail");
            exit();
        }

        if (!$this->InvalidIDnumber()) {
            header("location: /SFIMS/phpfile/signup.php?error=IDnumber");
            exit();
        }

        if (!$this->passwordMatch()) {
            header("location: /SFIMS/phpfile/signup.php?error=passmatch");
            exit();
        }

        if (!$this->accountTaken()) {
            header("location: /SFIMS/phpfile/signup.php?error=accounttaken");
            exit();
        }

        if (!$this->validIDnumber()) {
            header("Location: /SFIMS/signup.php?error=invalidIDnumber");
            exit();
        }

        // If major is empty but not required, set it to NULL
        $majorToInsert = $this->major;
        if (empty($majorToInsert)) {
            $majorToInsert = null;
        }

        $this->setUser(
            $profileFileName,  // uploaded profile or null
            $this->fname,
            $this->lname,
            $this->email,
            $this->IDnumber,
            $this->acc_type,
            $this->department,
            $this->program,
            $majorToInsert,
            $this->password
        );
    }

    private function uploadProfile() {
        $file = $this->profile;

        $fileName = $file["name"];
        $fileTmp = $file["tmp_name"];
        $fileSize = $file["size"];
        $fileError = $file["error"];

        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowed = ["jpg","jpeg","png","gif","webp"];

        if(!in_array($fileExt,$allowed) || $fileError !== 0 || $fileSize > 5000000){
            return false;
        }

        $newFileName = uniqid("profile_", true) . "." . $fileExt;
        $uploadPath = $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/uploads/profiles/" . $newFileName;
        move_uploaded_file($fileTmp, $uploadPath);

        return $newFileName;
    }

    protected function emptyinput() {
        $requiredFields = [
            $this->fname,
            $this->lname,
            $this->email,
            $this->IDnumber,
            $this->acc_type,
            $this->department,
            $this->program,
            $this->password,
            $this->passRepeat
        ];

        foreach ($requiredFields as $field) {
            if (empty($field)) return false;
        }

        // Major only required for certain programs
        if (isset($this->departmentsWithMajors[$this->department])) {
            if (in_array($this->program, $this->departmentsWithMajors[$this->department]) && empty($this->major)) {
                return false;
            }
        }

        return true;
    }

    public function Invalidfname() {
        return preg_match("/^[a-zA-Z ]+$/", $this->fname);
    }

    public function Invalidlname() {
        return preg_match("/^[a-zA-Z ]+$/", $this->lname);
    }

    public function InvalidEmail() {
        return filter_var($this->email, FILTER_VALIDATE_EMAIL)
            && preg_match("/@plmun\.edu\.ph$/", $this->email);
    }

    public function InvalidIDnumber() {
        return preg_match("/^[0-9]+$/", $this->IDnumber);
    }

    public function passwordMatch() {
        return $this->password === $this->passRepeat;
    }

    public function accountTaken() {
        return !$this->checkUser($this->email, $this->IDnumber);
    }

    private function validIDnumber() {
        $sanitizedID = filter_var($this->IDnumber, FILTER_SANITIZE_NUMBER_INT);
        return is_numeric($sanitizedID) && strlen($sanitizedID) === 8;
    }
}