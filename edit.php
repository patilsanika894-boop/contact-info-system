<?php
require_once 'db.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Fetch current data
$result = mysqli_query($conn, "SELECT * FROM contact WHERE id = $id");
$contact = mysqli_fetch_assoc($result);
if (!$contact) {
    header("Location: index.php?msg=" . urlencode("Contact not found."));
    exit;
}

// Update record
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);

    $stmt = mysqli_prepare($conn, "UPDATE contact SET name=?, phone=?, email=?, address=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssssi", $name, $phone, $email, $address, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: index.php?msg=" . urlencode("Contact updated successfully."));
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Contact</title>
  <style>
    body { font-family: Arial; margin: 20px; background: #f7f7f7; }
    form { background: #fff; padding: 15px; border-radius: 10px; width: 400px; }
    input, textarea { width: 100%; padding: 8px; margin: 5px 0; }
    button { padding: 8px 12px; background: #007bff; color: #fff; border: none; border-radius: 5px; }
    button:hover { background: #0056b3; cursor: pointer; }
  </style>
</head>
<body>
  <h2>Edit Contact</h2>
  <form method="POST">
    <label>Name:</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($contact['name']); ?>" required>
    <label>Phone:</label>
    <input type="text" name="phone" value="<?php echo htmlspecialchars($contact['phone']); ?>">
    <label>Email:</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($contact['email']); ?>">
    <label>Address:</label>
    <textarea name="address"><?php echo htmlspecialchars($contact['address']); ?></textarea>
    <button type="submit">Update</button>
  </form>
  <br>
  <a href="index.php">← Back</a>
</body>
</html>
