<?php


session_start();

include "connection.php";

if (isset($_SESSION["u"])) {
    $sender = $_SESSION["u"]["email"];

    if (!empty($sender)) {
        $admin_rs = Database::searchP("SELECT * FROM `admin` WHERE `admin_email` = ?", "s", [Database::config()["support_email"]]);
        $admin = $admin_rs->fetch_assoc();
        $msg_rs = Database::searchP("SELECT * FROM `msgadmin` WHERE `sender` = ? AND `receiver` = ? OR `sender` = ? AND `receiver` = ? ORDER BY `date` ASC", "ssss", [$sender, $admin["admin_email"], $admin["admin_email"], $sender]);

        if ($msg_rs->num_rows > 0) {
            for ($x = 0; $msg_rs->num_rows > $x; $x++) {
                $msg = $msg_rs->fetch_assoc();
                if ($msg["sender"] == $sender) {
?>
                    <div class="sendMsgBox">
                        <div class="sendMsg">
                            <?php echo h($msg["content"]) ?>
                        </div>
                    </div>
                <?php
                } else {
                ?>
                    <div class="recMsgBox">
                        <div class="recMsg">
                            <?php echo h($msg["content"]) ?>
                        </div>
                    </div>
            <?php
                }
            }
        }
    }
} else if (isset($_SESSION["admin"])) {
    $admin = $_SESSION["admin"];


    if (!empty($admin)) {
        if (isset($_GET["cid"])) {
            $cid = $_GET["cid"];

            $user_details_rs = Database::searchP("SELECT * FROM `user` WHERE `id` = ?", "s", [$cid]);
            $user = $user_details_rs->fetch_assoc();
        }
        $msg_rs = Database::searchP("SELECT * FROM `msgadmin` WHERE `sender` = ? AND `receiver` = ? OR `sender` = ? AND `receiver` = ? ORDER BY `date` ASC", "ssss", [$user["email"], $admin["admin_email"], $admin["admin_email"], $user["email"]]);

        if (empty($user["img"])) {
            if ($user["gender_gender_id"] == 1) {
                $img = "profilepic/default/male.png";
            } else {
                $img = "profilepic/default/female.png";
            }
        } else {
            $img = $user["img"];
        }
        if ($msg_rs->num_rows > 0) {
            ?>
            <div class="chathead">
                <div class="arrow" onclick="closeChatAdmin();">
                    <i class='bx bx-left-arrow-alt'></i>
                </div>
                <div style="position: absolute; display: flex; align-items: center; right: 0;">
                    <div class="ChatName">
                        <?php echo h($user["fname"]) ?>
                       <h5><?php echo h($user["email"]) ?></h5>
                    </div>
                    <div class="chatImg">
                        <img src="<?php echo h($img) ?>" alt="">
                    </div>
                </div>
            </div>

            <div class="scrollBox" id="scrollBoxchat">
                <!-- msg loads here -->

                <?php
                for ($x = 0; $msg_rs->num_rows > $x; $x++) {
                    $msg = $msg_rs->fetch_assoc();
                    if ($msg["sender"] == $admin["admin_email"]) {
                ?>
                        <div class="sendMsgBox">
                            <div class="sendMsg">
                                <?php echo h($msg["content"]) ?>
                            </div>
                        </div>

                    <?php
                    } else {
                    ?>
                        <div class="recMsgBox">
                            <div class="recMsg">
                                <?php echo h($msg["content"]) ?>

                            </div>
                        </div>
                <?php
                    }
                }
                ?>
            </div>


            <div class="inputArea">
                <input type="text fred" placeholder="Type Here" name="" id="typedTxt">
                <button class="sendBtn" onclick="SendMsg(<?php echo h($user['id']) ?>);">
                    <i class='bx bxs-send'></i>
                </button>
            </div>


<?php
        }
    }
}
