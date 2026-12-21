<?php

require_once "config/db.php";

$message = "";

if ($_SERVER ["REQUEST_METHOD"] === "POST"){
    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    
    if(empty($full_name) || empty($email) || empty($password)){
        $message = "All fields are required.";
    }else {
        $hashed_password = password_hash($password , PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (full_name , email , password ) VALUES (:full_name , :email,:password)";

        $stmt = $pdo->prepare($sql);

        try {
            $stmt-> execute ([
                ":full_name" => $full_name,
                ":email" => $email ,
                ":password" => $hashed_password
            ]);
            $message = "Account created successfully!";
        }catch (PDOException $e){
            $message = "this email may already be registered.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SMART Wallet</title>
</head>
<body>
    <h1> Create Account </h1>
    <p><?= htmlspecialchars($message) ?></p>
    <form method="POST">
       <label>Full Name</label>
       <input type="text" name="full_name" required>

       <label>Email</label>
       <input type="email" name="email" required>


       <label>Password</label>
       <input type="password" name="password" required>

       <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href ="login.php" >Login</a></p>
</body>
</html>