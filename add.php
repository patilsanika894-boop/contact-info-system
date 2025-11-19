<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);

    if ($name === '') {
        header("Location: index.php?msg=" . urlencode("Name is required."));
        exit;
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO contact (name, phone, email, address) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $name, $phone, $email, $address);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: index.php?msg=" . urlencode("Contact added successfully."));
    exit;
}
?>
