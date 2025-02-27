<?php
include 'db_connect.php';
$id = $_GET['id'];
$sql = "SELECT * FROM users WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Edit User</h2>
        <form action="update.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <label>Name:</label> <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
            <label>Date of Birth:</label> <input type="date" name="dob" value="<?php echo $row['dob']; ?>" required>
            <label>Address:</label> <textarea name="address" required><?php echo $row['address']; ?></textarea>
            <label>Telephone:</label> <input type="text" name="telephone" value="<?php echo $row['telephone']; ?>" required>
            <button type="submit">Update</button>
        </form>
        <br>
        <a href="view.php" class="btn view-btn">View Users</a>
    </div>
</body>
</html>
