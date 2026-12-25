<?php
require_once "includes/auth.php";
require_once "config/db.php";

$sql = "SELECT * FROM categorie WHERE user_id = :user_id";
$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":user_id" => $_SESSION["user_id"]
]);
$categori = $stmt->fetchAll(PDO::FETCH_ASSOC);

if($_SERVER["REQUEST_METHOD"] === "POST"){
     $amount = $_POST["amount"];
     if ($amount <= 0) {
        echo "Amount must be greater than zero!";
        exit;
    }
    $description = trim($_POST["description"]);
    $type = $_POST["type"];
    $category_id = $_POST["category_id"];
    $transaction_date = $_POST["transaction_date"];

    $user_id = $_SESSION["user_id"];
    $checkSql = "SELECT id FROM categorie
             WHERE id = :category_id
             AND user_id = :user_id
             AND type = :type";

    $checkStmt = $pdo->prepare($checkSql);

    $checkStmt->execute([
        ":category_id" => $category_id,
        ":user_id" => $user_id,
        ":type" => $type
    ]);

    $categoryExists = $checkStmt->fetch(PDO::FETCH_ASSOC);


    if ($categoryExists) {
    $sql = "INSERT INTO transactions (user_id, category_id , amount , description , type , transaction_date)
           VALUES
           (:user_id , :category_id , :amount , :description , :type , :transaction_date)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":user_id" => $user_id,
        ":category_id" => $category_id,
        ":amount" => $amount,
        ":description" => $description,
        ":type" => $type,
        ":transaction_date" => $transaction_date
    ]);
    }else {
        echo "Invalid category!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Transaction</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-slate-100">
    <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-xl">
        <h1 class="text-2xl font-bold text-center">
            Add Transaction
        </h1>
        <form method="POST" class="space-y-4">
          <input class="w-full p-3 border rounded-lg" type="number" name="amount" placeholder="Amount" step="0.01" min="0.01" required>

          <input class="w-full p-3 border rounded-lg" type="text" name="description" placeholder="Description" required>

          <select name="type" class="w-full p-3 border rounded-lg" required>
            <option value="">Choose type</option>
            <option value="income">Income</option>
            <option value="expense">Expense</option>
          </select>

          <select name="category_id" class="w-full p-3 border rounded-lg" required>
            <option value="">Choose Category</option>
            <?php foreach($categori as $category): ?>
                <option value="<?= $category["id"]?>">
                    <?= htmlspecialchars($category["name"])?>
                </option>
            <?php endforeach;?>
          </select>

          <input class="w-full p-3 border rounded-lg" type="date" name="transaction_date" required>

          <button type="submit" class="w-full bg-blue-600 text-white p-3 rounded-lg hover:bg-blue-700">
            Save Transaction
          </button>
        </form>
    </div>
</body>
</html>