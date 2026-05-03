<?php
require page("includes/header");
?>
<div class="container my-4 text-center">
    <div class="card shadow-sm mx-auto" style="max-width: 500px;">
        <div class="card-body py-5">
            <i class="bi bi-check-circle-fill text-success display-1"></i>
            <h1 class="mt-3 mb-2">Order Placed!</h1>
            <p class="text-muted mb-4">Thank you for your purchase. You will receive an order confirmation shortly.</p>
            <a href="<?=ROOT?>/home" class="btn btn-primary">Continue Shopping</a>
        </div>
    </div>
</div>
<?php require page("includes/footer"); ?>