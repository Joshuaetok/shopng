<?php
// No manual require needed – init.php already loaded by index.php

$order_id = $_GET['id'] ?? 0;
$order = db_query_one("SELECT * FROM orders WHERE id = :id", ['id' => $order_id]);
if (!$order) {
    message("Order not found.");
    redirect("admin/orders");
}

$items = db_query("SELECT oi.*, p.name as product_name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = :oid", ['oid' => $order_id]);

require page("includes/admin-header");
$i = 1;
?>
<h1>Order #<?= $order['id'] ?> Details</h1>
<p>
    <strong>Customer:</strong> <?= esc(db_query_one("SELECT username FROM users WHERE id = :id", ['id' => $order['user_id']])['username']) ?><br>
    <strong>Total:</strong> $<?= number_format($order['total_amount'], 2) ?><br>
    <strong>Status:</strong> <?= $order['status'] ?><br>
    <strong>Date:</strong> <?= get_date($order['created_at']) ?>
</p>
<a href="<?= ROOT ?>/admin/orders" class="btn btn-secondary mb-3">&larr; Back to Orders</a>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>S/N</th>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($items): ?>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= esc($item['product_name']) ?></td>
                        <td>$<?= number_format($item['price'], 2) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td>$<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5">No items found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require page("includes/admin-footer"); ?>