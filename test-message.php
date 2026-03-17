<?php
session_start();


if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1; // sender
}

$current_user_id = $_SESSION['user_id'];


class Database {
    private $host = "localhost";
    private $port = "3307";
    private $dbname = "supply_db";
    private $username = "root";
    private $password = "";
    
    private $pdo;

    public function __construct() {
        $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbname};charset=utf8mb4";
        $this->pdo = new PDO($dsn, $this->username, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
    }

    public function getConnection() {
        return $this->pdo;
    }
}

// ==============================
// SEND MESSAGE ONLY
// ==============================
if (isset($_POST['action']) && $_POST['action'] === 'send_message') {

    header('Content-Type: application/json');

    $receiver_id = intval($_POST['receiver_id'] ?? 0);
    $message = trim($_POST['message'] ?? '');

    if (!$receiver_id || empty($message)) {
        echo json_encode(['success' => false, 'message' => 'Missing data']);
        exit;
    }

    try {
        $db = new Database();
        $sql = "INSERT INTO messenger (sender_id, receiver_id, message, send_date, seen)
                VALUES (?, ?, ?, NOW(), 0)";
        $stmt = $db->getConnection()->prepare($sql);
        $stmt->execute([$current_user_id, $receiver_id, $message]);

        echo json_encode(['success' => true, 'message' => 'Message sent']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
  try {
      $db = new Database();
      $sql = "SELECT * FROM messenger";
      $stmt = $db->getConnection()->prepare($sql);
      echo json_encode(['success' => true, 'message' => 'no mess']);
  }catch (Exception $e){
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
  }
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple Chat</title>
</head>
<body>

<h2>Simple Chat Input</h2>

<input type="number" id="receiver_id" placeholder="Receiver ID">
<br><br>

<input type="text" id="message" placeholder="Type your message">
<button onclick="sendMessage()">Send</button>

<p id="getConvo">
<?php 
foreach ($messages as $msg){
echo "<p>" . htmlspecialchars($convo['message']) . "</p>";
}
?>
</p>

<p id="response"></p>

<script>
function sendMessage() {
    const receiverId = document.getElementById('receiver_id').value;
    const message = document.getElementById('message').value;

    const formData = new FormData();
    formData.append('action', 'send_message');
    formData.append('receiver_id', receiverId);
    formData.append('message', message);

    fetch('', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('response').innerText = data.message;
        if (data.success) {
            document.getElementById('message').value = '';
        }
    })
    .catch(err => console.error(err));
}


</script>

</body>
</html>