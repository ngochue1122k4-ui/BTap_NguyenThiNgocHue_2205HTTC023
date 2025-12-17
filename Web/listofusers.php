<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách users</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

<?php
require_once "db.php";
$db = new DbHelper();
$users = $db->select("SELECT * FROM users");
?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header text-center text-primary">
            <h3>Danh sách users</h3>
        </div>

        <div class="card-body">
            <table class="table table-bordered table-striped">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Date created</th>
                    <th>Action</th>
                </tr>

                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= $u->id ?></td>
                    <td><?= htmlspecialchars($u->name) ?></td>
                    <td><?= htmlspecialchars($u->email) ?></td>
                    <td><?= $u->date_created ?></td>
                    <td>
                        <a href="edit_user.php?id=<?= $u->id ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete_user.php?id=<?= $u->id ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Xóa user này?')">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>

            </table>
        </div>

        <div class="card-footer text-center">
            <a href="newuserinput.php" class="btn btn-primary">New user</a>
        </div>
    </div>
</div>

<script src="js/bootstrap.min.js"></script>
</body>
</html>
