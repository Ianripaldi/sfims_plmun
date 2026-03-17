<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['acc_type'] !== 'Admin') {
  echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
  exit();
}


spl_autoload_register('autoloader');

function autoloader($classname){

    $path = "classes/";
    $extension = ".acc-class.php";
    $fullPath = $path . $classname . $extension;

    if (file_exists($fullPath)) {
        require_once $fullPath;
    }
}
// Include files
require_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/db-handlers/dbh-account.php';
// require_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/classes/acc-class.php';

$accountManager = new AccountManager();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        
        case 'update_status':
            $user_id = intval($_POST['user_id'] ?? 0);
            $status = $_POST['status'] ?? '';
            $result = $accountManager->updateProfessorStatus($user_id, $status);
            echo json_encode($result);
            break;
        
        case 'delete_account':
            $user_id = intval($_POST['user_id'] ?? 0);
            $result = $accountManager->deleteProfessor($user_id);
            echo json_encode($result);
            break;
        
        case 'reset_password':
            $user_id = intval($_POST['user_id'] ?? 0);
            $new_password = $_POST['new_password'] ?? '';
            $result = $accountManager->resetPassword($user_id, $new_password);
            echo json_encode($result);
            break;
        
        case 'get_stats':
            $stats = $accountManager->getAccountStats();
            echo json_encode(['success' => true, 'stats' => $stats]);
            break;
        
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
    
} catch (Exception $e) {
    error_log("Account API Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
}
