<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please log in first!']);
    exit();
}

$user_id = $_SESSION['user_id'];

require_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/db-handlers/db-messenger.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/classes/messenger-class.php';

// Initialize with user ID
$sendMessage = new SendMessage($user_id);
$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        
        // Get all messages
        case 'get_all_messages':
            $messages = $sendMessage->getMessages();
            echo json_encode(['success' => true, 'messages' => $messages]);
            break;
        
        // Get conversation with specific user
        case 'get_conversation':
            $other_user_id = intval($_GET['user_id'] ?? 0);
            $conversation = $sendMessage->getConversation($other_user_id);
            echo json_encode(['success' => true, 'messages' => $conversation]);
            break;
        
        // Get unread messages
        case 'get_unread_messages':
            $unread = $sendMessage->getUnreadMessages();
            echo json_encode(['success' => true, 'messages' => $unread]);
            break;
        
        // Get unread count
        case 'get_unread_count':
            $count = $sendMessage->getUnreadCount();
            echo json_encode(['success' => true, 'count' => $count]);
            break;
        
        // Get conversation list
        case 'get_conversation_list':
            $conversations = $sendMessage->getConversationList();
            echo json_encode(['success' => true, 'conversations' => $conversations]);
            break;
        
        // Send message
        case 'send_message':
            $receiver_id = intval($_POST['receiver_id'] ?? 0);
            $message = trim($_POST['message'] ?? '');
            $media = $_POST['media'] ?? null;
            $department = $_POST['department'] ?? null;
            
            if (!$receiver_id) {
                echo json_encode(['success' => false, 'message' => 'Receiver ID required']);
                break;
            }
            
            if (empty($message) && empty($media)) {
                echo json_encode(['success' => false, 'message' => 'Message or media required']);
                break;
            }
            
            $result = $sendMessage->sendMessageTo($receiver_id, $message, $media, $department);
            echo json_encode($result);
            break;
        
        // Mark messages as read
        case 'mark_as_read':
            $message_ids = $_POST['message_ids'] ?? [];
            if (!is_array($message_ids)) {
                $message_ids = [$message_ids];
            }
            $result = $sendMessage->markAsRead($message_ids);
            echo json_encode($result);
            break;
        
        // Mark conversation as read
        case 'mark_conversation_read':
            $sender_id = intval($_POST['sender_id'] ?? 0);
            $result = $sendMessage->markConversationAsRead($sender_id);
            echo json_encode($result);
            break;
        
        // Delete message
        case 'delete_message':
            $message_id = intval($_POST['message_id'] ?? 0);
            $result = $sendMessage->deleteMessage($message_id);
            echo json_encode($result);
            break;
        
        // Search messages
        case 'search_messages':
            $keyword = trim($_GET['keyword'] ?? '');
            $results = $sendMessage->searchMessages($keyword);
            echo json_encode(['success' => true, 'messages' => $results]);
            break;
        
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
    
} catch (Exception $e) {
    error_log("Messenger API Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
}
?>