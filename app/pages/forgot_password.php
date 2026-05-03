<?php
$msg = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $user = db_query_one("SELECT id FROM users WHERE email = :email", ['email'=>$email]);
    if($user) {
        // In production, send reset link. For demo, just show message.
        $msg = "If that email exists, a reset link has been sent.";
    } else {
        $msg = "If that email exists, a reset link has been sent.";
    }
}
require page("includes/header");
?>
<h1>Forgot Password</h1>
<?php if($msg): ?><div class="alert alert-info"><?=$msg?></div><?php endif; ?>
<form method="post">
    <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
    <button type="submit" class="btn btn-primary">Reset Password</button>
</form>
<?php require page("includes/footer"); ?>