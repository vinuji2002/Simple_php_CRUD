<?php
$message = isset($_GET['message']) ? $_GET['message'] : "Action completed successfully!";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="success-container" >
        <p class="success-message"> <?php echo htmlspecialchars($message); ?></p> <br>
        <a href="view.php" class="success-btn"> Go to Users List</a>
    </div>
</body>
</html>
