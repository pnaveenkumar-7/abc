<?php
$session_cookie = $_POST['sessionid'];
$decoded_cookie = base64_decode($session_cookie);
$cookie_file = '/path/to/save/cookie.txt';
file_put_contents($cookie_file, $decoded_cookie);
?>