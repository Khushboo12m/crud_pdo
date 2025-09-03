<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>User Management PDO</title>
</head>
<body>
    <h2>User List</h2>
    <a href="add.php">➕ Add User</a><br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Actions</th>
        </tr>

        <?php
        $stmt = $conn->query("SELECT * FROM users");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach($users as $user) {
            $id = $user['id'];
            $name = htmlspecialchars($user['name'], ENT_QUOTES);
            $email = htmlspecialchars($user['email'], ENT_QUOTES);

            echo "<tr>
                    <td>$id</td>
                    <td>$name</td>
                    <td>$email</td>
                    <td>
                        <a href='edit.php?id=$id'>Edit</a> | 
                        <a href='delete.php?id=$id'>Delete</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>
