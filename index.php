<?php
require_once 'db.php';

// Handle messages
$msg = '';
if (isset($_GET['msg'])) {
    $msg = '<p style="color: green;">' . htmlspecialchars($_GET['msg']) . '</p>';
}

// Fetch all contacts
$sql = "SELECT * FROM contact ORDER BY id DESC";
$res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Contact Book</title>
  <style>
    body { font-family: Arial; margin: 20px; background: #f7f7f7; }
    h1 { color: #333; }
    form { background: #fff; padding: 15px; border-radius: 10px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    th { background: #eee; }
    a { text-decoration: none; color: #007bff; }
    a:hover { text-decoration: underline; }
    input, textarea { padding: 8px; margin: 5px 0; width: 100%; }
    button { padding: 8px 12px; background: #28a745; color: #fff; border: none; border-radius: 5px; }
    button:hover { background: #218838; cursor: pointer; }
  </style>
</head>
<body>

  <h1>📘 Contact Book</h1>
  <?php echo $msg; ?>

  <!-- Add Contact Form -->
  <h2>Add New Contact</h2>
  <form method="POST" action="add.php">
    <label>Name:</label>
    <input type="text" name="name" required>
    <label>Phone:</label>
    <input type="text" name="phone">
    <label>Email:</label>
    <input type="email" name="email">
    <label>Address:</label>
    <textarea name="address"></textarea>
    <button type="submit">Add Contact</button>
  </form>

  <!-- Contact Table -->
  <h2>All Contacts</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Phone</th>
      <th>Email</th>
      <th>Address</th>
      <th>Actions</th>
    </tr>

    <?php if (mysqli_num_rows($res) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($res)): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo htmlspecialchars($row['name']); ?></td>
          <td><?php echo htmlspecialchars($row['phone']); ?></td>
          <td><?php echo htmlspecialchars($row['email']); ?></td>
          <td><?php echo htmlspecialchars($row['address']); ?></td>
          <td>
            <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
            <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this contact?');">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="6">No contacts found.</td></tr>
    <?php endif; ?>
  </table>

</body>
</html>
