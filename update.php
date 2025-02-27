<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $name = $_POST["name"];
    $dob = $_POST["dob"];
    $address = $_POST["address"];
    $telephone = $_POST["telephone"];

    $sql = "UPDATE users SET name='$name', dob='$dob', address='$address', telephone='$telephone' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: success.php?message=Record updated successfully!");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>

