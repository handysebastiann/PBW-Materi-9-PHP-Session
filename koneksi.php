<?php
date_default_timezone_set('Asia/Jakarta');

$host = "db";
$username = "root";
$password = "root";
$db = "webdailyjournal";

$conn = new mysqli($host, $username, $password, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

//echo "Connected successfully<hr>";
?>