<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit();
}

$user_id = $_SESSION['user_id'];

// Include files
require_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/db-handlers/db-request.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/classes/req-class.php';

$deptRequest = new DeptRequest();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        
        // Get all requests
        case 'get_all_requests':
            $requests = $deptRequest->getAllRequestItems();
            echo json_encode(['success' => true, 'requests' => $requests]);
            break;
        
        // Get pending requests
        case 'get_pending_requests':
            $requests = $deptRequest->getPendingRequests();
            echo json_encode(['success' => true, 'requests' => $requests]);
            break;
        
        // Approve single request (FIXED - only needs req_id)
        case 'approve_request':
            $req_id = intval($_POST['req_id'] ?? 0);
            $result = $deptRequest->approveSingleRequest($req_id);
            echo json_encode($result);
            break;
        
        // Deny/Reject request
        case 'deny_request':
            $req_id = intval($_POST['req_id'] ?? 0);
            $result = $deptRequest->denyRequest($req_id);
            echo json_encode($result);
            break;
        
        // Approve all requests
        case 'approve_all':
            $result = $deptRequest->approveAllRequests();
            echo json_encode($result);
            break;
        
        // Delete request
        case 'delete_request':
            $req_id = intval($_POST['req_id'] ?? 0);
            $result = $deptRequest->deleteRequest($req_id);
            echo json_encode($result);
            break;
        
        // Get request count
        case 'get_request_count':
            $count = $deptRequest->getRequestCount();
            echo json_encode(['success' => true, 'count' => $count]);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
} catch (Exception $e) {
    error_log("Request API Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
}
?>