// ==========================================
// test-login-flow.php
// Place this in /SFIMS/phpfile/
// ==========================================
<?php

// Start session at the very top
session_start();

echo "<h2>🔍 Login Flow Debugger</h2>";
echo "<hr>";

// Grab data
if(isset($_POST["submit"])){
    echo "<h3>Step 1: Form Data Received ✅</h3>";
    
    $email = $_POST["email"];
    $IDnumber = $_POST["IDnumber"];
    $accType = trim($_POST['accType']);
    $password = $_POST["password"];
    
    echo "Email: <code>" . htmlspecialchars($email) . "</code><br>";
    echo "ID Number: <code>" . htmlspecialchars($IDnumber) . "</code><br>";
    echo "Account Type: <code>" . htmlspecialchars($accType) . "</code><br>";
    echo "Password: <code>" . str_repeat("*", strlen($password)) . "</code> (" . strlen($password) . " chars)<br>";
    echo "<hr>";
    
    // Instantiate
    echo "<h3>Step 2: Loading Classes...</h3>";
    include "../classes/dbh.classes.php";
    include "../classes/login.class.php";
    include "../classes/login.cont.class.php";
    echo "Classes loaded ✅<br><hr>";
    
    echo "<h3>Step 3: Creating Login Controller...</h3>";
    $login = new loginContr($email, $IDnumber, $accType, $password);
    echo "Controller created ✅<br><hr>";
    
    echo "<h3>Step 4: Running Validations...</h3>";
    
    // We'll manually run each validation to see which one fails
    try {
        echo "Calling loginAccount()...<br>";
        $login->loginAccount();
        echo "✅ loginAccount() completed!<br><hr>";
        
        // Check if session was set
        echo "<h3>Step 5: Checking Session Variables...</h3>";
        
        if(isset($_SESSION['user_id'])) {
            echo "✅ user_id: " . $_SESSION['user_id'] . "<br>";
        } else {
            echo "❌ user_id NOT SET!<br>";
        }
        
        if(isset($_SESSION['fname'])) {
            echo "✅ fname: " . $_SESSION['fname'] . "<br>";
        } else {
            echo "❌ fname NOT SET!<br>";
        }
        
        if(isset($_SESSION['role'])) {
            echo "✅ role: " . $_SESSION['role'] . "<br>";
        } else {
            echo "❌ role NOT SET!<br>";
        }
        
        echo "<hr>";
        
        // Try the switch statement
        echo "<h3>Step 6: Testing Role Redirect...</h3>";
        
        if(isset($_SESSION['role'])) {
            echo "Session role is: <code>" . $_SESSION['role'] . "</code><br><br>";
            
            switch ($_SESSION['role']) {
                case 'Admin':
                    echo "✅ Would redirect to: /SFIMS/admin/admin.php<br>";
                    echo "<a href='/SFIMS/admin/admin.php' style='padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px;'>Go to Admin Dashboard</a>";
                    break;

                case 'Employee':
                    echo "✅ Would redirect to: /SFIMS/employee/employee.php<br>";
                    echo "<a href='/SFIMS/employee/employee.php' style='padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px;'>Go to Employee Dashboard</a>";
                    break;

                case 'Dean':
                    echo "✅ Would redirect to: /SFIMS/dean/dean.php<br>";
                    echo "<a href='/SFIMS/dean/dean.php' style='padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px;'>Go to Dean Dashboard</a>";
                    break;

                default:
                    echo "❌ Role '" . $_SESSION['role'] . "' doesn't match any case!<br>";
                    echo "Valid roles are: Admin, Employee, Dean<br>";
                    break;
            }
        } else {
            echo "❌ Session role is NOT set! Cannot redirect.<br>";
        }
        
        echo "<hr>";
        echo "<h3>✅ Login Process Complete!</h3>";
        echo "<p>If you see all green checkmarks above, the login is working correctly.</p>";
        echo "<p><strong>The problem might be:</strong></p>";
        echo "<ul>";
        echo "<li>Your actual login.includes.php has headers being sent after output</li>";
        echo "<li>There's a redirect loop</li>";
        echo "<li>The dashboard pages don't exist at those paths</li>";
        echo "</ul>";
        
    } catch(Exception $e) {
        echo "<div style='background: #f8d7da; padding: 20px; border-radius: 5px;'>";
        echo "<h3 style='color: #721c24;'>❌ Error Occurred!</h3>";
        echo "<p>" . $e->getMessage() . "</p>";
        echo "</div>";
    }
    
} else {
    // Show test form
    echo "<h3>Test Login Form</h3>";
    echo "<form method='POST' style='background: #f0f0f0; padding: 20px; border-radius: 5px;'>";
    echo "<label>Email:</label><br>";
    echo "<input type='text' name='email' value='gonow@gmail.com' style='width: 300px; padding: 8px; margin: 5px 0;'><br><br>";
    
    echo "<label>ID Number:</label><br>";
    echo "<input type='text' name='IDnumber' value='95135746' style='width: 300px; padding: 8px; margin: 5px 0;'><br><br>";
    
    echo "<label>Account Type:</label><br>";
    echo "<select name='accType' style='width: 315px; padding: 8px; margin: 5px 0;'>";
    echo "<option value='Employee' selected>Employee</option>";
    echo "<option value='Admin'>Admin</option>";
    echo "<option value='Dean'>Dean</option>";
    echo "</select><br><br>";
    
    echo "<label>Password:</label><br>";
    echo "<input type='password' name='password' placeholder='Enter password' style='width: 300px; padding: 8px; margin: 5px 0;'><br><br>";
    
    echo "<button type='submit' name='submit' style='padding: 10px 30px; background: #667eea; color: white; border: none; cursor: pointer; border-radius: 5px; font-size: 16px;'>Test Login</button>";
    echo "</form>";
}

?>

<style>
    body { 
        font-family: Arial, sans-serif; 
        padding: 20px; 
        max-width: 900px; 
        margin: 0 auto;
        background: #f5f5f5;
    }
    code { 
        background: #fff; 
        padding: 3px 8px; 
        border-radius: 3px;
        border: 1px solid #ddd;
        font-family: monospace;
    }
    h2, h3 {
        color: #333;
    }
    hr {
        margin: 20px 0;
        border: none;
        border-top: 2px solid #ddd;
    }
</style>