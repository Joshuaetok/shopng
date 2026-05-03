<?php
// ALL actions first
if (isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        update_cart_qty($id, (int)$qty);
    }
    message("Cart updated.");
    redirect("cart");
}
if (isset($_GET['remove'])) {
    remove_from_cart($_GET['remove']);
    message("Item removed.");
    redirect("cart");
}

require page("includes/header");
?>
<div class="container my-4">
    <h1 class="mb-4">Shopping Cart</h1>

    <?php $cart = get_cart(); ?>
    <?php if (empty($cart)): ?>
        <div class="alert alert-info">Your cart is empty.</div>
        <a href="<?=ROOT?>/home" class="btn btn-outline-primary">Continue Shopping</a>
    <?php else: ?>
    <form method="post">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $item):
                        $sub = $item['price'] * $item['qty'];
                    ?>
                    <tr>
                        <td><?= esc($item['name']) ?></td>
                        <td>$<?= number_format($item['price'], 2) ?></td>
                        <td style="width: 100px;">
                            <input type="number" name="qty[<?= $item['id'] ?>]" value="<?= $item['qty'] ?>" min="0"
                                   class="form-control form-control-sm" style="width: 70px;">
                        </td>
                        <td>$<?= number_format($sub, 2) ?></td>
                        <td>
                            <a href="<?= ROOT ?>/cart?remove=<?= $item['id'] ?>"
                               class="btn btn-sm btn-outline-danger">Remove</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="3" class="text-end fw-bold">Total:</td>
                        <td class="fw-bold">$<?= get_cart_total() ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex justify-content-between mt-3">
            <button type="submit" name="update_cart" class="btn btn-secondary">Update Cart</button>
            <a href="<?= ROOT ?>/checkout" class="btn btn-primary">Proceed to Checkout</a>
        </div>
    </form>
    <?php endif; ?>
</div>
<?php require page("includes/footer"); ?>