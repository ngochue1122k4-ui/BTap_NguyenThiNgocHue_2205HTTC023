<?php
require_once "db.php";

$id    = $_POST['id'] ?? null;
$email = $_POST['email'] ?? null;

if (!$id || !$email) {
    die("Thiếu dữ liệu cập nhật");
}

$sql = "UPDATE users SET email = ? WHERE id = ?";

$db = new DbHelper();
$db->update($sql, [$email, $id]);

header("Location: listofusers.php");
exit;
