<?php include 'db.php'; ?>

<?php
$id = (int) $_GET['id'];

$stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
$stmt->bindParam(':id', $id);
$stmt->execute();

header("Location: index.php");
exit;
?>
