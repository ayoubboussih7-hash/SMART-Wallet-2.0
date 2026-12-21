
<?php

$host = "mysql";
$dbname = "money_tracker";
$username = "root";
$password = "123456";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Database connected successfully";

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
