<?php

include "connection.php";
session_start();

if (isset($_SESSION["admin"])) {
    $chat_rs = Database::searchP("SELECT sender FROM msgadmin GROUP BY sender HAVING `sender` <> ?", "s", [Database::config()["support_email"]]);

    if ($chat_rs->num_rows > 0) {
        for ($x = 0; $x < $chat_rs->num_rows; $x++) {
            $chat = $chat_rs->fetch_assoc();
            $chat_details_Rs = Database::searchP("SELECT * FROM `msgadmin` WHERE `sender` = ? ORDER BY `date` DESC", "s", [$chat["sender"]]);
            $chat_details = $chat_details_Rs->fetch_assoc();
            $user_rs = Database::searchP("SELECT * FROM `user` WHERE `email` = ?", "s", [$chat["sender"]]);
            $user = $user_rs->fetch_assoc();

            if (empty($user["img"])) {
                if ($user["gender_gender_id"] == 1) {
                    $img = "profilepic/default/male.png";
                } else {
                    $img = "profilepic/default/female.png";
                }
            } else {
                $img = $user["img"];
            }

?>
            <div class="cusCard" onclick="openChatAdmin(<?php echo h($user['id']) ?>);">
                <div class="cusImage">
                    <img src="<?php echo h($img) ?>" alt="">
                </div>
                <div class="cusDetails">
                    <span style="font-size: 16px; font-weight: 500;"><?php echo h($user["fname"]) ?> <?php echo h($user["lname"]) ?></span>
                    <span><?php echo h($chat_details["content"]) ?></span>
                </div>
            </div>
        <?php
        }
    } else {
        ?>
        <div class="noquest">
            No Chats
        </div>
<?php
    }
}


?>