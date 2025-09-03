<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>
    <h2>Edit User</h2>

    <?php
    $id = (int) $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    ?>

    <form method="POST">
        Name: <input type="text" name="name" value="<?= htmlspecialchars($user['name'], ENT_QUOTES); ?>" required><br><br>
        Email: <input type="email" name="email" value="<?= htmlspecialchars($user['email'], ENT_QUOTES); ?>" required><br><br>
        <button type="submit" name="update">Update</button>
    </form>

    <?php
    if (isset($_POST['update'])) {
        $stmt = $conn->prepare("UPDATE users SET name=:name, email=:email WHERE id=:id");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':id', $id);

        $name = $_POST['name'];
        $email = $_POST['email'];
        $stmt->execute();

        echo "User updated successfully! <a href='index.php'>Back to List</a>";
    }
    ?>
</body>
</html>
