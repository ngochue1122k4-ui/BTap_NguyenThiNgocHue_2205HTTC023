<?php
require_once "db.php";

$id = $_GET['id'] ?? null;
if (!$id) die("Thiếu ID");

$db = new DbHelper();
$user = $db->select("SELECT * FROM users WHERE id = ?", [$id], false);
if (!$user) die("User không tồn tại");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Edit user</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <h3>Edit user</h3>

    <form method="post" action="update_user.php">
        <input type="hidden" name="id" value="<?= $user->id ?>">

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email"
                   value="<?= htmlspecialchars($user->email) ?>"
                   class="form-control" required>
        </div>

        <button class="btn btn-warning">Update</button>
        <a href="listofusers.php" class="btn btn-secondary">Back</a>
    </form>
</div>

</body>
</html>
