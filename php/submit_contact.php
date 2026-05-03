<?php
include_once 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $stmt = $conn->prepare("INSERT INTO contact_submissions (full_name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $full_name, $email, $subject, $message);

    if ($stmt->execute()) {
        header("Location: ../contacts.php?success=1");
    } else {
        header("Location: ../contacts.php?error=1");
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../contacts.php");
}
?>
