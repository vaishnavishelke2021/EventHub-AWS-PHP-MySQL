<?php
include('../includes/db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $event_name = $_POST['event_name'];
    $ticket_type = $_POST['ticket_type'];

    $stmt = $conn->prepare("INSERT INTO registrations (full_name, email, phone, event_name, ticket_type) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $full_name, $email, $phone, $event_name, $ticket_type);

    if ($stmt->execute()) {
        header("Location: index.php?status=success");
        exit();
    } else {
        header("Location: register.php?status=error");
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>