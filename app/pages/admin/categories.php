<?php
// Save / update category
if (isset($_POST['save_cat'])) {
    $id   = $_POST['id'] ?? null;
    $name = $_POST['name'];
    $desc = $_POST['description'];
    if ($id) {
        db_query("UPDATE categories SET name=:name, description=:desc WHERE id=:id", ['name' => $name, 'desc' => $desc, 'id' => $id]);
    } else {
        db_query("INSERT INTO categories (name, description) VALUES (:name, :desc)", ['name' => $name, 'desc' => $desc]);
    }
    message("Category saved.");
    redirect("admin/categories");
}

// Delete category
if (isset($_GET['delete'])) {
    db_query("DELETE FROM categories WHERE id = :id", ['id' => $_GET['delete']]);
    message("Category deleted.");
    redirect("admin/categories");
}

require page("includes/admin-header");

$categories = db_query("SELECT * FROM categories ORDER BY id DESC");
$edit       = null;
if (isset($_GET['edit'])) {
    $edit = db_query_one("SELECT * FROM categories WHERE id = :id", ['id' => $_GET['edit']]);
}
$i = 1;
?>
<h1>Categories</h1>

<form method="post" class="card p-3 mb-4">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="<?= $edit['name'] ?? '' ?>" required>
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control"><?= $edit['description'] ?? '' ?></textarea>
    </div>
    <button type="submit" name="save_cat" class="btn btn-primary">Save Category</button>
    <?php if ($edit): ?>
        <a href="<?= ROOT ?>/admin/categories" class="btn btn-secondary">Cancel</a>
    <?php endif; ?>
</form>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>S/N</th>
                <th>Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $c): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= esc($c['name']) ?></td>
                    <td><?= esc($c['description']) ?></td>
                    <td>
                        <a href="?edit=<?= $c['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="?delete=<?= $c['id'] ?>" onclick="return confirm('Delete?')" class="btn btn-sm btn-danger">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require page("includes/admin-footer"); ?>