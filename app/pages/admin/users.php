<?php
require page("includes/admin-header");
$users = db_query("SELECT * FROM users ORDER BY id DESC");
$i = 1;
?>
<h1>Users</h1>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>S/N</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= esc($u['username']) ?></td>
                    <td><?= esc($u['email']) ?></td>
                    <td><?= $u['role'] ?></td>
                    <td><?= get_date($u['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require page("includes/admin-footer"); ?>