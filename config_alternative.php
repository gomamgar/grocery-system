<?php
// Alternative configuration with error handling

$db_host = "localhost";
$db_port = "3306"; // Change to 3307 if needed
$db_name = "shop_db";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$db_host;port=$db_port;dbname=$db_name", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage() . "<br>
    <strong>Solutions:</strong><br>
    1. Start MySQL in XAMPP Control Panel<br>
    2. Check if port 3306 is available<br>
    3. Verify database 'shop_db' exists<br>
    4. Run XAMPP as Administrator");
}
?>