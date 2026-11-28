<?php

require __DIR__ . "/../Process/helpers.php";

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

check("plain text is unchanged", h("Laptop 15 inch") === "Laptop 15 inch");
check("angle brackets are escaped", h("<script>alert(1)</script>") === "&lt;script&gt;alert(1)&lt;/script&gt;");
check("double quotes are escaped", h('" onmouseover="x') === "&quot; onmouseover=&quot;x");
check("single quotes are escaped", h("' onmouseover='x") === "&#039; onmouseover=&#039;x");
check("ampersands are escaped once", h("Tom & Jerry") === "Tom &amp; Jerry");
check("numbers become text", h(42) === "42");
check("null becomes an empty string", h(null) === "");
check("invalid UTF-8 does not wipe the value", h("ab\xFFcd") !== "");

exit($failed === 0 ? 0 : 1);
