<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopNG - Your Favourite Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="<?=ROOT?>/home">
        <i class="bi bi-bag-heart-fill me-2 fs-4"></i> ShopNG
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="<?=ROOT?>/home">Home</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Categories</a>
          <ul class="dropdown-menu">
            <?php
              $cats = db_query("SELECT id, name FROM categories ORDER BY name LIMIT 5");
              if($cats):
                foreach($cats as $cat):
            ?>
            <li><a class="dropdown-item" href="<?=ROOT?>/category/<?=$cat['id']?>"><?=esc($cat['name'])?></a></li>
            <?php endforeach; endif; ?>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="<?=ROOT?>/home">All Products</a></li>
          </ul>
        </li>
      </ul>
      <form class="d-flex me-3" role="search" action="<?=ROOT?>/home" method="get">
        <input class="form-control me-2" type="search" name="search" placeholder="Search products..." aria-label="Search">
        <button class="btn btn-outline-light" type="submit"><i class="bi bi-search"></i></button>
      </form>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?=ROOT?>/cart"><i class="bi bi-cart3"></i> Cart <span class="badge bg-light text-dark ms-1"><?=get_cart_count()?></span></a></li>
        <?php if(logged_in()): ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle"></i> <?=user('username')?>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <?php if(is_admin()): ?>
                  <li><a class="dropdown-item" href="<?=ROOT?>/admin">Admin Panel</a></li>
                  <li><hr class="dropdown-divider"></li>
                <?php endif; ?>
                <li><a class="dropdown-item" href="<?=ROOT?>/logout">Logout</a></li>
              </ul>
            </li>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="<?=ROOT?>/login"><i class="bi bi-box-arrow-in-right"></i> Login</a></li>
            <li class="nav-item"><a class="nav-link" href="<?=ROOT?>/register"><i class="bi bi-pencil-square"></i> Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<!-- NO container here – pages will add their own when needed -->