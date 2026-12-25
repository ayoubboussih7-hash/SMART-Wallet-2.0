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
                ":email" => $email,
                ":password" => $hashed_password
            ]);
            $categori = [
                ["Salary", "income"],
                ["Freelance", "income"],
                ["Food", "expense"],
                ["Transport", "expense"],
                ["Health", "expense"],
                ["Shopping", "expense"]
            ];
            $categorisql = "INSERT INTO categorie (user_id, name, type)
                    VALUES (:user_id, :name, :type)";
            $categorystmt = $pdo->prepare($categorisql);

            foreach ($categori as $categorie){
                $categorystmt->execute([
                    ":user_id" => $user_id,
                    ":name" => $category[0],
                    ":type" => $category[1]
                ]);
            };
            header("location: dashboard.php");
            exit;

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
    <title>Register - SMART WALLET</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-[url('./docs/sky2.jpg')] bg-cover bg-center bg-no-repeat min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white/15 backdrop-blur-xl border border-white/30 rounded-2xl p-8 shadow-2xl">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">Create Account</h1>
            <p class="text-white/80">Start managing your money smarter</p>
        </div>
        <p class="text-center text-red-300 mb-4">
            <?= htmlspecialchars($message) ?>
        </p>
        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-white font-medium mb-2">Full Name</label>
                <input
                    type="text"
                    name="full_name"
                    placeholder="Enter your full name"
                    class="w-full p-3 rounded-lg bg-white/90 outline-none focus:ring-2 focus:ring-blue-400"
                    required >
            </div>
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
                    placeholder="Create a password"
                    class="w-full p-3 rounded-lg bg-white/90 outline-none focus:ring-2 focus:ring-blue-400"
                    required
                >
            </div>
            <button
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold p-3 rounded-lg transition duration-300"
            >
                Create Account
            </button>
        </form>
        <p class="text-center text-white mt-6">
            Already have an account?
            <a href="login.php" class="text-blue-400 font-semibold hover:text-white">
                Login
            </a>
        </p>
    </div>
</body>
</html>