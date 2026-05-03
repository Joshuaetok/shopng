<?php
session_start();
require "../app/core/init.php";

$URL = $_GET['url'] ?? "home";
$URL = explode("/", filter_var($URL, FILTER_SANITIZE_URL));

// Page number for pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max($page, 1);
$prev_page = $page - 1;
$next_page = $page + 1;

// Admin sub‑routing
if ($URL[0] == "admin") {
    if (!is_admin()) {
        redirect("login");
    }
    $sub = strtolower($URL[1] ?? "dashboard");
    $admin_file = page("admin/" . $sub);
    if (file_exists($admin_file)) {
        require $admin_file;
    } else {
        require page("admin/404");
    }
    exit;
}

$file = page(strtolower($URL[0]));
if (file_exists($file)) {
    require $file;
} else {
    require page("404");
}