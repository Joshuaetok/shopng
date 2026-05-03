<?php
$cat_id = $URL[1] ?? 0;
$category = db_query_one("SELECT * FROM categories WHERE id = :id", ['id'=>$cat_id]);
if(!$category) { require page("404"); exit; }
require page("includes/header");
?>
<div class="container my-4">
  <h1><?=esc($category['name'])?></h1>
  <p class="lead"><?=esc($category['description'])?></p>
  <div class="row">
      <?php
      $products = db_query("SELECT * FROM products WHERE category_id = :cid ORDER BY id DESC", ['cid'=>$cat_id]);
      if($products):
          foreach($products as $prod):
              $img = !empty($prod['image']) ? ROOT."/uploads/".$prod['image'] : ROOT."/assets/images/no-image.png";
      ?>
      <div class="col-6 col-md-3 mb-4">
          <div class="card product-card h-100">
              <img src="<?=$img?>" class="product-img" alt="<?=esc($prod['name'])?>">
              <div class="card-body text-center">
                  <h5 class="product-title"><?=esc($prod['name'])?></h5>
                  <p class="price">$<?=number_format($prod['price'],2)?></p>
                  <a href="<?=ROOT?>/product/<?=$prod['id']?>" class="btn btn-outline-primary btn-sm">View</a>
              </div>
          </div>
      </div>
      <?php endforeach; else: ?>
      <p>No products in this category.</p>
      <?php endif; ?>
  </div>
</div>
<?php require page("includes/footer"); ?>