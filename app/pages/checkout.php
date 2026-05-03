<?php
// Redirects first
if (!logged_in()) {
    redirect("login");
}
if (empty(get_cart())) {
    redirect("cart");
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name    = trim($_POST['shipping_name'] ?? '');
    $address = trim($_POST['shipping_address'] ?? '');
    $city    = trim($_POST['shipping_city'] ?? '');
    $zip     = trim($_POST['shipping_zip'] ?? '');

    if (empty($name) || empty($address) || empty($city) || empty($zip)) {
        $errors[] = "All shipping fields are required.";
    }

    if (empty($errors)) {
        $total   = get_cart_total();
        $user_id = $_SESSION['USER']['id'];

        // ---- FIX: use direct PDO to avoid "RETURNING id" error ----
        $con = db_connect();
        $stm = $con->prepare("INSERT INTO orders 
            (user_id, total_amount, status, shipping_name, shipping_address, shipping_city, shipping_zip)
            VALUES (:uid, :total, 'pending', :name, :addr, :city, :zip)");
        $stm->execute([
            'uid'   => $user_id,
            'total' => $total,
            'name'  => $name,
            'addr'  => $address,
            'city'  => $city,
            'zip'   => $zip
        ]);

        // Get the auto‑generated order ID (MySQL/MariaDB)
        $order_id = $con->lastInsertId();
        // ---------------------------------------------------------

        if ($order_id) {
            foreach (get_cart() as $item) {
                db_query(
                    "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (:oid, :pid, :qty, :price)",
                    [
                        'oid'   => $order_id,
                        'pid'   => $item['id'],
                        'qty'   => $item['qty'],
                        'price' => $item['price']
                    ]
                );
            }
            clear_cart();
            redirect("success");
        } else {
            $errors[] = "Failed to create order. Please try again.";
        }
    }
}

require page("includes/header");
?>
<div class="container my-4">
    <h1 class="mb-4">Checkout</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $e): ?>
                    <li><?= esc($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8">
            <form method="post">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Shipping Information</h5>
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="shipping_name" class="form-control" value="<?= set_value('shipping_name') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="shipping_address" class="form-control" rows="3" required><?= set_value('shipping_address') ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" name="shipping_city" class="form-control" value="<?= set_value('shipping_city') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Zip Code</label>
                                <input type="text" name="shipping_zip" class="form-control" value="<?= set_value('shipping_zip') ?>" required>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg mt-4 w-100 w-md-auto">Place Order</button>
            </form>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Order Summary</h5>
                    <ul class="list-group list-group-flush">
                        <?php foreach (get_cart() as $item): ?>
                            <li class="list-group-item d-flex justify-content-between">
                                <span><?= esc($item['name']) ?> x <?= $item['qty'] ?></span>
                                <span>$<?= number_format($item['price'] * $item['qty'], 2) ?></span>
                            </li>
                        <?php endforeach; ?>
                        <li class="list-group-item d-flex justify-content-between fw-bold">
                            <span>Total</span>
                            <span>$<?= get_cart_total() ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require page("includes/footer"); ?>