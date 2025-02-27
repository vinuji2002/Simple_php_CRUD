<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $dob = $_POST["dob"];
    $address = $_POST["address"];
    $telephone = $_POST["telephone"];

    $sql = "INSERT INTO users (name, dob, address, telephone) VALUES ('$name', '$dob', '$address', '$telephone')";

    if ($conn->query($sql) === TRUE) {
        header("Location: success.php?message=New record added successfully!");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>



