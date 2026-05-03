<?php
$id = $URL[1] ?? 0;
$product = db_query_one("SELECT p.*, c.name AS cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = :id",['id'=>$id]);
if(!$product) {
    require page("404");
    exit;
}
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    $qty = max(1, (int)$_POST['qty']);
    add_to_cart($product['id'], $product['name'], $product['price'], $qty, $product['image'] ?? '');
    message("Product added to cart.");
    redirect("cart");
}
require page("includes/header");
?>
<div class="container my-4">
  <div class="row g-4">
    <!-- Image column – full width on mobile, half on desktop -->
    <div class="col-12 col-md-6">
      <img src="<?=!empty($product['image'])?ROOT.'/uploads/'.$product['image']:ROOT.'/assets/images/no-image.png'?>" 
           class="img-fluid product-detail-img" 
           alt="<?=esc($product['name'])?>">
    </div>
    <!-- Details column -->
    <div class="col-12 col-md-6">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?=ROOT?>/home">Home</a></li>
          <li class="breadcrumb-item"><a href="<?=ROOT?>/category/<?=$product['category_id']?>"><?=esc($product['cat_name']??'')?></a></li>
          <li class="breadcrumb-item active"><?=esc($product['name'])?></li>
        </ol>
      </nav>
      <h1 class="fw-bold"><?=esc($product['name'])?></h1>
      <p class="text-muted">Category: <?=esc($product['cat_name']??'Uncategorized')?></p>
      <h2 class="text-primary fw-bold">$<?=number_format($product['price'],2)?></h2>
      <p class="mt-3"><?=nl2br(esc($product['description']))?></p>
      <form method="post" class="mt-4">
        <div class="input-group" style="max-width: 250px;">
          <span class="input-group-text">Qty</span>
          <input type="number" name="qty" class="form-control" value="1" min="1">
          <button type="submit" name="add_to_cart" class="btn btn-primary btn-lg"><i class="bi bi-cart-plus"></i> Add to Cart</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Related Products (unchanged, already uses product-img) -->
  <?php
    $related = db_query("SELECT * FROM products WHERE category_id = :cat AND id != :pid ORDER BY RAND() LIMIT 4", ['cat'=>$product['category_id'], 'pid'=>$product['id']]);
    if($related):
  ?>
  <section class="mt-5">
    <h3 class="border-start border-4 border-primary ps-3">Related Products</h3>
    <div class="row mt-3">
      <?php foreach($related as $rel): 
        $rimg = !empty($rel['image']) ? ROOT."/uploads/".$rel['image'] : ROOT."/assets/images/no-image.png";
      ?>
      <div class="col-6 col-md-3 mb-4">
        <div class="card product-card h-100">
          <img src="<?=$rimg?>" class="product-img" alt="<?=esc($rel['name'])?>">
          <div class="card-body text-center">
            <h5 class="product-title"><?=esc($rel['name'])?></h5>
            <p class="price">$<?=number_format($rel['price'],2)?></p>
            <a href="<?=ROOT?>/product/<?=$rel['id']?>" class="btn btn-outline-primary btn-sm">View</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>
</div>
<?php require page("includes/footer"); ?>