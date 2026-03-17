<?php
class sendMessage extends Messenger {

public function getMessages() {
    try{
          $messSql = "SELECT
                m.mess_id,
                m.sender_id,
                m.receiver_id,
                m.message,
                m.seen,
                m.send_date,
                m.media,
                m.department,

                sender.first_name AS sender_name,
                sender.prof_pic AS sender_pic,

                receiver.first_name AS receiver_name,
                receiver.prof_pic AS receiver_pic

            FROM messenger m

            LEFT JOIN professor sender 
                ON m.sender_id = sender.user_id

            LEFT JOIN professor receiver 
                ON m.receiver_id = receiver.user_id

            ORDER BY m.send_date DESC";

        $statement = $this->connect()->prepare($messSql);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }catch (Exception $e) {
        error_log("Can't get the messages: " . $e->getMessage());
            return [];
    }
}

public function sendMessageTo($mess_id, $receiver_id, $message, $media) {
    try{
            

        $sendMessSql = "INSERT INTO messenger 
                    (sender_id, receiver_id, message, media, send_date)
                    VALUES (?, ?, ?, ?, NOW())";

        $statement = $this->connect()->prepare($sendMessSql);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }catch (Exception $e) {
        error_log("Can't send the messages: " . $e->getMessage());
            return [];
    }
}

public function getConversation() {
    try{
            

        $convoSql = "SELECT
                m.mess_id,
                m.sender_id,
                m.receiver_id,
                m.message,
                m.seen,
                m.send_date,
                m.media,
                m.department,

                sender.first_name AS sender_name,
                sender.prof_pic AS sender_pic,

                receiver.first_name AS receiver_name,
                receiver.prof_pic AS receiver_pic

            FROM messenger m

            LEFT JOIN professor sender 
                ON m.sender_id = sender.user_id

            LEFT JOIN professor receiver 
                ON m.receiver_id = receiver.user_id

            ORDER BY m.send_date DESC";

        $statement = $this->connect()->prepare($convoSql);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }catch (Exception $e) {
        error_log("Can't send the messages: " . $e->getMessage());
            return [];
    }
}

}
