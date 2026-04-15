<?php
// Quick DB connection test using the InfinityFree credentials you provided.
$host = 'sql100.infinityfree.com';
$user = 'if0_40905933';
$pass = '0976417112joe';
$db   = 'if0_40905933_mininotes_db';

$conn = @new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo "Connection failed: " . $conn->connect_error;
} else {
    echo "Connection successful. MySQL server version: " . $conn->server_info;
    $conn->close();
}

?>
