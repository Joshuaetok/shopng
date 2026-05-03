<?php
$errors = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $row = db_query_one("SELECT * FROM users WHERE email = :email LIMIT 1", ['email' => $email]);
    if ($row) {
        if (password_verify($password, $row['password'])) {
            authenticate($row);
            redirect("home");
        }
    }
    $errors[] = "Invalid email or password.";
}
require page("includes/header");
?>
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <h1 class="mb-4">Login</h1>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger"><?= implode('<br>', $errors) ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= set_value('email') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
                <div class="mt-3 text-center">
                    <a href="<?=ROOT?>/forgot_password">Forgot Password?</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require page("includes/footer"); ?>