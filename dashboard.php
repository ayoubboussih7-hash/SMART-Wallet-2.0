<?php
session_start();

echo "Welcome " . $_SESSION["user_name"];
echo "<br>";
echo "Your ID : " . $_SESSION["user_id"];

?>
