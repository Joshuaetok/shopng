<?php
// Save / update product
if (isset($_POST['save_product'])) {
    $id      = $_POST['id'] ?? null;
    $name    = $_POST['name'];
    $desc    = $_POST['description'];
    $price   = $_POST['price'];
    $cat_id  = $_POST['category_id'];
    $image   = $_POST['old_image'] ?? '';

    if (!empty($_FILES['image']['name'])) {
        $target = "../public/uploads/";
        $image  = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $target . $image);
    }

    if ($id) {
        db_query("UPDATE products SET name=:name, description=:desc, price=:price, image=:img, category_id=:cid WHERE id=:id",
            ['name' => $name, 'desc' => $desc, 'price' => $price, 'img' => $image, 'cid' => $cat_id, 'id' => $id]);
        message("Product updated.");
    } else {
        db_query("INSERT INTO products (name, description, price, image, category_id) VALUES (:name,:desc,:price,:img,:cid)",
            ['name' => $name, 'desc' => $desc, 'price' => $price, 'img' => $image, 'cid' => $cat_id]);
        message("Product added.");
    }
    redirect("admin/products");
}

// Delete product
if (isset($_GET['delete'])) {
    db_query("DELETE FROM products WHERE id = :id", ['id' => $_GET['delete']]);
    message("Product deleted.");
    redirect("admin/products");
}

require page("includes/admin-header");

$products   = db_query("SELECT p.*, c.name AS cat FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
$categories = db_query("SELECT * FROM categories ORDER BY name");
$edit       = null;
if (isset($_GET['edit'])) {
    $edit = db_query_one("SELECT * FROM products WHERE id = :id", ['id' => $_GET['edit']]);
}
$i = 1;
?>
<h1>Product Management</h1>

<form method="post" enctype="multipart/form-data" class="card p-3 mb-4">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
    <input type="hidden" name="old_image" value="<?= $edit['image'] ?? '' ?>">
    <div class="row">
        <div class="mb-3 col-md-6">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="<?= $edit['name'] ?? '' ?>" required>
        </div>
        <div class="mb-3 col-md-6">
            <label>Price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?= $edit['price'] ?? '' ?>" required>
        </div>
        <div class="mb-3 col-md-6">
            <label>Category</label>
            <select name="category_id" class="form-select">
                <option value="">-- None --</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($edit['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                        <?= esc($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3 col-md-6">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
        </div>
        <div class="mb-3 col-12">
            <label>Description</label>
            <textarea name="description" class="form-control"><?= $edit['description'] ?? '' ?></textarea>
        </div>
    </div>
    <button type="submit" name="save_product" class="btn btn-primary">Save Product</button>
    <?php if ($edit): ?>
        <a href="<?= ROOT ?>/admin/products" class="btn btn-secondary">Cancel</a>
    <?php endif; ?>
</form>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>S/N</th>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><img src="<?= ROOT ?>/uploads/<?= $p['image'] ?>" width="50"></td>
                    <td><?= esc($p['name']) ?></td>
                    <td>$<?= number_format($p['price'], 2) ?></td>
                    <td><?= esc($p['cat'] ?? '') ?></td>
                    <td>
                        <a href="?edit=<?= $p['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="?delete=<?= $p['id'] ?>" onclick="return confirm('Delete?')" class="btn btn-sm btn-danger">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require page("includes/admin-footer"); ?>