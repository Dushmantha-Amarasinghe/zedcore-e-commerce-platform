<?php

require __DIR__ . "/../Process/passwords.php";

$failed = 0;
function check($name, $condition) {
    global $failed;
    if ($condition) {
        echo "ok    $name\n";
    } else {
        echo "FAIL  $name\n";
        $failed++;
    }
}

$hash = pw_hash("secret#1");
check("hash is not the plain text", $hash !== "secret#1");
check("hash fits the 255 column and is longer than the old column", strlen($hash) >= 60 && strlen($hash) <= 255);
check("correct password matches its hash", pw_check("secret#1", $hash, $r1) === true);
check("a fresh hash needs no rehash", $r1 === false);
check("wrong password does not match its hash", pw_check("secret#2", $hash) === false);
check("empty password does not match a hash", pw_check("", $hash) === false);

check("old plain-text value matches once", pw_check("oldpass", "oldpass", $r2) === true);
check("old plain-text value asks for a rehash", $r2 === true);
check("wrong password does not match an old plain-text value", pw_check("other", "oldpass") === false);
check("a hash is not accepted as the password itself", pw_check($hash, $hash) === false);
check("two hashes of the same password differ", pw_hash("secret#1") !== $hash);

exit($failed === 0 ? 0 : 1);
