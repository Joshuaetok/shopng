<?php require page("includes/header"); ?>

<!-- ========== HERO SLIDER (full width) ========== -->
<div id="heroSlider" class="carousel slide hero-carousel" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="2"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active" style="background-image: url('https://images.unsplash.com/photo-1607082349566-187342175e2f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');">
      <div class="carousel-caption text-start">
        <h1>New Summer Collection</h1>
        <p class="lead d-none d-md-block">Discover fresh styles with up to 40% off.</p>
        <a href="#products" class="btn btn-light btn-lg mt-3 px-4">Shop Now</a>
      </div>
    </div>
    <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1483985988355-763728e1935b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');">
      <div class="carousel-caption text-center">
        <h1>Electronics Sale</h1>
        <p class="lead d-none d-md-block">Grab the latest gadgets at unbeatable prices.</p>
        <a href="#products" class="btn btn-light btn-lg mt-3 px-4">Explore</a>
      </div>
    </div>
    <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');">
      <div class="carousel-caption text-end">
        <h1>Home & Living</h1>
        <p class="lead d-none d-md-block">Transform your space with our curated selection.</p>
        <a href="#products" class="btn btn-light btn-lg mt-3 px-4">Discover</a>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- ========== MAIN CONTENT (container) ========== -->
<div class="container my-4">

  <!-- Featured Products -->
  <?php $featured = db_query("SELECT * FROM products ORDER BY id DESC LIMIT 4"); ?>
  <?php if($featured): ?>
  <section class="my-5">
    <h2 class="border-start border-4 border-primary ps-3 mb-4">Featured Products</h2>
    <div class="row">
      <?php foreach($featured as $prod): 
        $img = !empty($prod['image']) ? ROOT."/uploads/".$prod['image'] : ROOT."/assets/images/no-image.png";
      ?>
      <div class="col-6 col-md-3 mb-4">
        <div class="card product-card h-100">
          <img src="<?=$img?>" class="product-img" alt="<?=esc($prod['name'])?>">
          <div class="card-body text-center">
            <h5 class="product-title"><?=esc($prod['name'])?></h5>
            <p class="price">$<?=number_format($prod['price'],2)?></p>
            <a href="<?=ROOT?>/product/<?=$prod['id']?>" class="btn btn-outline-primary btn-sm">View Details</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- All Products -->
  <div id="products">
    <h2 class="border-start border-4 border-primary ps-3 mb-4">All Products</h2>
    <div class="row">
      <?php
      $limit = 8;
      $offset = ($page - 1) * $limit;
      $products = db_query("SELECT p.*, c.name AS cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC LIMIT $limit OFFSET $offset");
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
              <a href="<?=ROOT?>/product/<?=$prod['id']?>" class="btn btn-outline-primary btn-sm">View Details</a>
            </div>
          </div>
        </div>
      <?php endforeach; else: ?>
        <p>No products found.</p>
      <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php
      $total = db_query_one("SELECT count(*) as total FROM products")['total'];
      $total_pages = ceil($total / $limit);
    ?>
    <?php if($total_pages > 1): ?>
    <nav>
      <ul class="pagination justify-content-center">
        <li class="page-item <?=$page<=1?'disabled':''?>"><a class="page-link" href="<?=ROOT?>/home?page=<?=$prev_page?>">Previous</a></li>
        <?php for($i=1;$i<=$total_pages;$i++): ?>
        <li class="page-item <?=$i==$page?'active':''?>"><a class="page-link" href="<?=ROOT?>/home?page=<?=$i?>"><?=$i?></a></li>
        <?php endfor; ?>
        <li class="page-item <?=$page>=$total_pages?'disabled':''?>"><a class="page-link" href="<?=ROOT?>/home?page=<?=$next_page?>">Next</a></li>
      </ul>
    </nav>
    <?php endif; ?>
  </div>

</div> <!-- /container -->

<?php require page("includes/footer"); ?>