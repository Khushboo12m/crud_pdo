<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "crud_demo";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully using PDO!";
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
