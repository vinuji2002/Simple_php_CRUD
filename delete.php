<?php
include 'db_connect.php';

$id = $_GET["id"];
$sql = "DELETE FROM users WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: success.php?message=Record deleted successfully!");
    exit();
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>


