<?php
// Handle status update
if (isset($_POST['update_status'])) {
    $oid    = $_POST['order_id'];
    $status = $_POST['status'];
    db_query("UPDATE orders SET status = :status WHERE id = :id", ['status' => $status, 'id' => $oid]);
    message("Order updated.");
    redirect("admin/orders");
}

require page("includes/admin-header");

$orders = db_query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.id DESC");
$i = 1;
?>
<h1>Orders</h1>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>S/N</th>
                <th>User</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= esc($o['username']) ?></td>
                    <td>$<?= number_format($o['total_amount'], 2) ?></td>
                    <td>
                        <form method="post" class="d-flex">
                            <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                            <select name="status" class="form-select form-select-sm">
                                <option <?= $o['status'] == 'pending'    ? 'selected' : '' ?>>pending</option>
                                <option <?= $o['status'] == 'processing' ? 'selected' : '' ?>>processing</option>
                                <option <?= $o['status'] == 'shipped'    ? 'selected' : '' ?>>shipped</option>
                                <option <?= $o['status'] == 'delivered'  ? 'selected' : '' ?>>delivered</option>
                                <option <?= $o['status'] == 'cancelled'  ? 'selected' : '' ?>>cancelled</option>
                            </select>
                            <button type="submit" name="update_status" class="btn btn-sm btn-primary ms-2">Update</button>
                        </form>
                    </td>
                    <td><?= get_date($o['created_at']) ?></td>
                    <td>
                        <a href="<?= ROOT ?>/admin/order_details?id=<?= $o['id'] ?>" class="btn btn-sm btn-info">View Items</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require page("includes/admin-footer"); ?>