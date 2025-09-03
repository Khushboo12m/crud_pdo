<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
</head>
<body>
    <h2>Add New User</h2>

    <form method="POST">
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        <button type="submit" name="submit">Save</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (:name, :email)");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);

        $name = $_POST['name'];
        $email = $_POST['email'];
        $stmt->execute();

        echo "User added successfully! <a href='index.php'>Back to List</a>";
    }
    ?>
</body>
</html>
