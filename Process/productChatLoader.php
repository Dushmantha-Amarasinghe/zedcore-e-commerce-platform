<?php


session_start();

include "connection.php";

if (isset($_SESSION["u"])) {
    $email = $_SESSION["u"]["email"];

    if ($_SESSION["u"]["sell_approve"] == 1) {




        if (!empty($_GET["cid"])) {
            $cid = $_GET["cid"];

            Database::iudP("UPDATE `question` SET `msg_status`='1' WHERE `pid` = ?", "s", [$cid]);
            $loadquest_rs = Database::searchP("SELECT * FROM `question` WHERE `pid` = ?", "s", [$cid]);

            $product_detail_rs = Database::searchP("SELECT * FROM `product` WHERE `id` = ?", "s", [$cid]);
            $product_detail = $product_detail_rs->fetch_assoc();

            $product_img_rs = Database::searchP("SELECT * FROM `product_img` WHERE `product_id` = ?", "s", [$cid]);
            $product_img = $product_img_rs->fetch_assoc();

            if ($loadquest_rs->num_rows > 0) {
?>
                <div class="chathead">
                    <div class="arrow" onclick="closeChatAdmin();">
                        <i class='bx bx-left-arrow-alt'></i>
                    </div>
                    <div style="position: absolute; display: flex; align-items: center; right: 0;">
                        <div class="ChatName">
                            <?php echo h($product_detail["title"]) ?>
                        </div>
                        <div class="chatImg">
                            <img src="<?php echo h($product_img["img_path"]) ?>" alt="">
                        </div>
                    </div>
                </div>

                <div class="scrollBox" id="scrollBoxchat">
                    <!-- msg loads here -->

                    <?php
                    for ($x = 0; $loadquest_rs->num_rows > $x; $x++) {
                        $loadQuest = $loadquest_rs->fetch_assoc();
                        if (!empty($loadQuest["answer"])) {
                    ?>
                            <div class="duoBox">
                                <div class="recMsgBox">
                                    <div class="recMsg">
                                        <?php echo h($loadQuest["question"]) ?>
                                    </div>
                                </div>
                                <div class="sendMsgBox">
                                    <div class="sendMsg">
                                        <?php echo h($loadQuest["answer"]) ?>
                                    </div>
                                </div>
                            </div>

                        <?php
                        } else {
                        ?>
                            <div class="duoBox">
                                <div class="recMsgBox">
                                    <div class="recMsg">
                                        <?php echo h($loadQuest["question"]) ?>
                                    </div>
                                </div>
                                <div class="sendMsgBox" id="sendMsgBox">
                                    <div class="inputMsg">
                                        <form action="#" class="inputMsg" style="padding: 0;">
                                            <input type="text" placeholder="Answer" id="typedTxt<?php echo h($loadQuest['id']) ?>" onclick="stopLoop();">
                                            <button class="portsend" type="submit" onclick="UpAnswer(<?php echo h($loadQuest['id']) ?>);">
                                                <i class='bx bxs-send'></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>
                </div>

<?php
            }
        }
    }
}
