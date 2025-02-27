<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function validateForm() {
            // Get form values
            var name = document.forms["userForm"]["name"].value;
            var dob = document.forms["userForm"]["dob"].value;
            var address = document.forms["userForm"]["address"].value;
            var telephone = document.forms["userForm"]["telephone"].value;
            
            // Name validation (only letters and spaces)
            var namePattern = /^[A-Za-z\s]+$/;
            if (name == "") {
                alert("Name must be filled out");
                return false;
            } else if (!name.match(namePattern)) {
                alert("Name must only contain letters and spaces");
                return false;
            }

            // Date of birth validation
            if (dob == "") {
                alert("Date of birth must be selected");
                return false;
            }

            // Address validation
            if (address == "") {
                alert("Address must be filled out");
                return false;
            }

            // Telephone validation (check if it contains only numbers and has a length of 10)
            var phonePattern = /^[0-9]{10}$/;
            if (!telephone.match(phonePattern)) {
                alert("Telephone number must be 10 digits long");
                return false;
            }

            // If all fields are valid
            return true;
        }
    </script>
</head>
<body>
    <div class="container">
        <h2> Add New User </h2>
        <form name="userForm" action="insert.php" method="POST" onsubmit="return validateForm()">
            <label>Name:</label> <input type="text" name="name" required>
            <label>Date of Birth:</label> <input type="date" name="dob" required>
            <label>Address:</label> <textarea name="address" required></textarea>
            <label>Telephone:</label> <input type="text" name="telephone" required>
            <button type="submit" class="add-btn"> Add User</button>
        </form>
        <br>
        <a href="view.php" class="btn view-btn"> View Users</a>
    </div>
</body>
</html>




