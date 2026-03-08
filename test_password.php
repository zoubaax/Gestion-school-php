<?php
$hash_from_db = '?y??.B4Q4BJY7JjHT2h1KZ2O6QOtayHKI8I23i3Rs4PGQ1JKBw/ONXK';
$password = 'admin123';
if (password_verify($password, $hash_from_db)) {
    echo "OK";
} else {
    echo "FAIL";
}
?>