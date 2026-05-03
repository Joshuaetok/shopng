<!-- /main content area – the calling page must close its own container -->

<footer class="footer">
  <div class="container">
    <div class="row">
      <div class="col-lg-4 mb-4">
        <h5><i class="bi bi-bag-heart-fill me-2"></i> ShopNG</h5>
        <p>Your one-stop shop for quality products. We deliver happiness straight to your door. Fast shipping, easy returns, and 24/7 support.</p>
        <div class="mt-3">
          <a href="#" class="me-2"><i class="bi bi-facebook fs-5"></i></a>
          <a href="#" class="me-2"><i class="bi bi-instagram fs-5"></i></a>
          <a href="#" class="me-2"><i class="bi bi-twitter-x fs-5"></i></a>
          <a href="#"><i class="bi bi-whatsapp fs-5"></i></a>
        </div>
      </div>
      <div class="col-lg-2 col-md-3 mb-4">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="<?=ROOT?>/home">Home</a></li>
          <li><a href="<?=ROOT?>/cart">Cart</a></li>
          <li><a href="#">About Us</a></li>
          <li><a href="#">Contact</a></li>
        </ul>
      </div>
      <div class="col-lg-2 col-md-3 mb-4">
        <h5>Categories</h5>
        <ul class="list-unstyled">
          <?php
            $footer_cats = db_query("SELECT id, name FROM categories ORDER BY name LIMIT 4");
            if($footer_cats):
              foreach($footer_cats as $fc):
          ?>
            <li><a href="<?=ROOT?>/category/<?=$fc['id']?>"><?=esc($fc['name'])?></a></li>
          <?php endforeach; endif; ?>
        </ul>
      </div>
      <div class="col-lg-4 col-md-6 mb-4">
        <h5>Newsletter</h5>
        <p>Subscribe for exclusive deals and updates.</p>
        <form class="d-flex">
          <input type="email" class="form-control me-2" placeholder="Your email">
          <button class="btn btn-primary" type="submit">Subscribe</button>
        </form>
      </div>
    </div>
    <hr class="border-secondary">
    <div class="text-center">
      <p class="mb-0">&copy; <?=date('Y')?> ShopNG. All rights reserved.</p>
    </div>
  </div>
</footer>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?=ROOT?>/assets/js/scripts.js"></script>
</body>
</html>