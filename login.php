<?php
require_once "config/db.php";

$message = "";

if($_SERVER ["REQUEST_METHOD"] === "POST"){
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM  users WHERE email = :email";

    $stmt =  $pdo->prepare($sql);

    $stmt->execute([
        ":email" => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password , $user["password"])){
        $message = "Login successful !";
    }else {
        $message = "Email or password is incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SMART WALLET </title>
</head>
<body>
    <h1>Login</h1>
    <p><?= htmlspecialchars($message) ?></p>
    <form method="POST">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>
        
        <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="register.php">Register</a></p>
</body>
</html>