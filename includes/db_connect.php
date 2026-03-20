<?php
$servername = "eventdb.cvygmuegewfq.eu-west-2.rds.amazonaws.com";
$username = "admin";
$password = "ABCabc123";
$dbname = "eventhub_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>