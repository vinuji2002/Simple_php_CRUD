<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2> Users List</h2>
    <a href="index.php" class="btn"> Add New User</a>
    <br><br>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Date of Birth</th>
            <th>Address</th>
            <th>Telephone</th>
            <th>Actions</th>
        </tr>
        <?php
        $sql = "SELECT * FROM users";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo $row["name"]; ?></td>
                <td><?php echo $row["dob"]; ?></td>
                <td><?php echo $row["address"]; ?></td>
                <td><?php echo $row["telephone"]; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="action-btn edit-btn"> Edit</a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="action-btn delete-btn"> Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
