<?php
require_once "db.php";

$id = $_GET['id'] ?? null;
if (!$id) die("Thiếu ID");

$db = new DbHelper();
$db->delete("DELETE FROM users WHERE id = ?", [$id]);

header("Location: listofusers.php");
exit;
