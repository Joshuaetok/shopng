<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="<?=ROOT?>/admin">Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav" aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="adminNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?=ROOT?>/admin/dashboard">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="<?=ROOT?>/admin/orders">Orders</a></li>
        <li class="nav-item"><a class="nav-link" href="<?=ROOT?>/admin/products">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="<?=ROOT?>/admin/categories">Categories</a></li>
        <li class="nav-item"><a class="nav-link" href="<?=ROOT?>/admin/users">Users</a></li>
        <li class="nav-item"><a class="nav-link" href="<?=ROOT?>/logout">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-4">