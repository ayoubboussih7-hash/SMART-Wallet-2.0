<?php
require_once "./includes/auth.php";
require_once "config/db.php"

$user_id = $_SESSION["user_id"];

$sql = "SELECT COALESCE (SUM(amount) ,0) FROM transactions WHERE user_id = :user_id AND type = 'income' "

$stmt = $pdo->prepare($sql);

$stmt->execute(["user_id" => $user_id]);
$totalIcone = $stmt->fetchColumn();

$sql = "SELECT COALESCE (SUM(amount) ,0) FROM transactions WHERE user_id = :user_id AND type = 'expense' "