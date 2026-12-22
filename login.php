<?php
session_start();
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

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"]= $user["full_name"];

        header('Location: dashboard.php');
        exit;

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
    <title>Login - SMART WALLET</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-[url('./docs/sky2.jpg')] bg-cover bg-center bg-no-repeat min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white/15 backdrop-blur-xl border border-white/30 rounded-2xl p-8 shadow-2xl">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">Welcome Back</h1>
            <p class="text-white/80">Login to your SMART Wallet account</p>
        </div>
        <p class="text-center text-red-300 mb-4">
            <?= htmlspecialchars($message) ?>
        </p>
        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-white font-medium mb-2">Email</label>
                <input
                    type="email"
                    name="email"
                    placeholder="Enter your email"
                    class="w-full p-3 rounded-lg bg-white/90 outline-none focus:ring-2 focus:ring-blue-400"
                    required
                >
            </div>
            <div>
                <label class="block text-white font-medium mb-2">Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    class="w-full p-3 rounded-lg bg-white/90 outline-none focus:ring-2 focus:ring-blue-400"
                    required
                >
            </div>
            <button
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold p-3 rounded-lg transition duration-300">
                Login
            </button>
        </form>
        <p class="text-center text-white mt-6">
            Don't have an account?
            <a href="register.php" class="text-blue-400 font-semibold hover:text-white">
                Register
            </a>
        </p>
    </div>
</body>
</html>
