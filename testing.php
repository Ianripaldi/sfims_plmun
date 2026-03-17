<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/serious-no-cheat.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/mess-class.php';


?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple Chat</title>
</head>
<body>

<?php
$object = new User();
//  $object->sendMessage(); // <-- needed for AJAX
$messages = $object->getUsers();

?>


<p>
<?php 
if(!empty($messages)) {
foreach ($messages as $row) {
    echo htmlspecialchars($row['message']) . "<br>";
    }
}else {
    echo "No messages found";
}
?>
</p>

<?php
$object = new User();
//  $object->sendMessage(); // <-- needed for AJAX
$receiver_id = $object->getUserId("1", "2");
?>

<!-- <p>
<?php 
if(!empty($receiver)) {
    foreach ($receiver as $rec) {
        echo htmlspecialchars($rec['sender_id']) . "<br>";
    }
}else {
    echo "No receiver found";
}
?>
</p> --> 


<h2>Simple Chat Input</h2>

<input type="number" id="receiver_id" placeholder="Receiver ID">
<br><br>

<input type="text" id="message" placeholder="Type your message">
<button onclick="sendMessage()">Send</button>

<p id="getConvo">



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