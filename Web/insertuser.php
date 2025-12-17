<?php
require_once "db.php";

$name  = $_POST['name']  ?? null;
$email = $_POST['email'] ?? null;

if (!$name || !$email) {
    die("Thiếu dữ liệu");
}

$sql = "INSERT INTO users (name, email, date_created) VALUES (?, ?, NOW())";

$db = new DbHelper();
$db->insert($sql, [$name, $email]);

header("Location: listofusers.php");
exit;
?>