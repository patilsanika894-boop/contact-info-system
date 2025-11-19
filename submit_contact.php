<?php
include 'db.php'; // connect to database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $phone = $_POST['phone'];
  $email = $_POST['email'];
  $address = $_POST['address'];

  $sql = "INSERT INTO contact (name, phone, email, address)
          VALUES ('$name', '$phone', '$email', '$address')";

  if ($conn->query($sql) === TRUE) {
    echo "Contact saved successfully!";
  } else {
    echo "Error: " . $sql . "<br>" . $conn->error;
  }

  $conn->close();
}
?>
