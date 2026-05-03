<?php
require page("includes/admin-header");
$total_orders   = db_query_one("SELECT count(*) AS total FROM orders")['total'];
$total_users    = db_query_one("SELECT count(*) AS total FROM users")['total'];
$total_products = db_query_one("SELECT count(*) AS total FROM products")['total'];

$recent_orders  = db_query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.id DESC LIMIT 5");
?>
<h1 class="mb-4">Dashboard</h1>

<!-- Stat Cards -->
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card admin-stat-card orders">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-receipt"></i> Total Orders</h5>
                <h2 class="card-text"><?=$total_orders?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card admin-stat-card users">
            <div class="card-body">
                <h5><i class="bi bi-people"></i> Registered Users</h5>
                <h2><?=$total_users?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card admin-stat-card products">
            <div class="card-body">
                <h5><i class="bi bi-box-seam"></i> Products</h5>
                <h2><?=$total_products?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">Recent Orders</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr><th>S/N</th><th>User</th><th>Total</th><th>Status</th><th>Date</th></tr>
                </thead>
                <tbody>
                    <?php $i=1; foreach($recent_orders as $ro): ?>
                    <tr>
                        <td><?=$i++?></td>
                        <td><?=esc($ro['username'])?></td>
                        <td>$<?=number_format($ro['total_amount'],2)?></td>
                        <td><span class="badge bg-<?= $ro['status']=='pending'?'warning':($ro['status']=='processing'?'info':($ro['status']=='shipped'?'primary':($ro['status']=='delivered'?'success':'secondary'))) ?>"><?=$ro['status']?></span></td>
                        <td><?=get_date($ro['created_at'])?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require page("includes/admin-footer"); ?>