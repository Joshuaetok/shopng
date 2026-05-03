<?php
$errors = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($username) || empty($email) || empty($password)) {
        $errors[] = "All fields are required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }
    $existing = db_query_one("SELECT id FROM users WHERE email = :email LIMIT 1", ['email' => $email]);
    if ($existing) {
        $errors[] = "Email already registered.";
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        db_query("INSERT INTO users (username, email, password, role) VALUES (:uname, :email, :pass, 'user')", [
            'uname' => $username,
            'email' => $email,
            'pass'  => $hash
        ]);
        message("Registration successful. Please login.");
        redirect("login");
    }
}
require page("includes/header");
?>
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <h1 class="mb-4">Register</h1>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger"><?= implode('<br>', $errors) ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" value="<?= set_value('username') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= set_value('email') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Register</button>
            </form>
        </div>
    </div>
</div>
<?php require page("includes/footer"); ?>