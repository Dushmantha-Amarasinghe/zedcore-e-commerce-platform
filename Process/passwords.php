<?php

function pw_hash($plain) {
    return password_hash($plain, PASSWORD_DEFAULT);
}

function pw_check($plain, $stored, &$needsRehash = false) {
    $needsRehash = false;
    $stored = (string) $stored;
    $info = password_get_info($stored);

    if (!empty($info["algo"])) {
        if (!password_verify($plain, $stored)) {
            return false;
        }
        $needsRehash = password_needs_rehash($stored, PASSWORD_DEFAULT);
        return true;
    }

    if (hash_equals($stored, (string) $plain)) {
        $needsRehash = true;
        return true;
    }
    return false;
}
