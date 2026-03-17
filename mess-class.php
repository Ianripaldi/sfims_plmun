<?php
class User extends Messagerdb {

 public function getUsers(){
    $sql = "SELECT * FROM messenger";
    $stmt = $this->connect()->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


        public function getUserId($receiver_id, $sender_id){
        $sql = "SELECT receiver_id, sender_id FROM  messenger WHERE receiver_id = ? AND 
        sender_id = ?";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$receiver_id, $sender_id]);
        $receiver = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($receiver as $rec) {
            return $rec['receiver_id'] . '<br>';
        }
    } 
}