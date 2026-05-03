<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function show($stuff)
{
    echo "<pre>";
    print_r($stuff);
    echo "</pre>";
}

function page($file)
{
    return "../app/pages/" . $file . ".php";
}

function db_connect()
{
    try {
        $string = DBDRIVER . ":host=" . DBHOST . ";dbname=" . DBNAME;
        $con = new PDO($string, DBUSER, DBPASS);
        $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $con;
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}

function db_query($query, $data = [])
{
    $con = db_connect();
    $stm = $con->prepare($query);
    if ($stm) {
        $check = $stm->execute($data);
        if ($check) {
            $result = $stm->fetchAll(PDO::FETCH_ASSOC);
            // Return the result even if empty – no more false
            if (is_array($result)) {
                return $result;
            }
        }
    }
    return false; // only if query truly fails
}

function db_query_one($query, $data = [])
{
    $con = db_connect();
    $stm = $con->prepare($query);
    if ($stm) {
        $check = $stm->execute($data);
        if ($check) {
            $result = $stm->fetchAll(PDO::FETCH_ASSOC);
            if (is_array($result) && count($result) > 0) {
                return $result[0];
            } else {
                return []; // empty array instead of false
            }
        }
    }
    return false; // true failure
}

function message($message = '', $clear = false)
{
    if (!empty($message)) {
        $_SESSION['message'] = $message;
    } else {
        if (!empty($_SESSION['message'])) {
            $msg = $_SESSION['message'];
            if ($clear) unset($_SESSION['message']);
            return $msg;
        }
    }
    return false;
}

function redirect($page)
{
    header("Location: " . ROOT . "/" . $page);
    die;
}

function set_value($key, $default = '')
{
    return !empty($_POST[$key]) ? $_POST[$key] : $default;
}

function set_select($key, $value, $default = '')
{
    if (!empty($_POST[$key])) {
        return $_POST[$key] == $value ? ' selected ' : '';
    }
    return $default == $value ? ' selected ' : '';
}

function get_date($date)
{
    return date("jS M, Y", strtotime($date));
}

function logged_in()
{
    return !empty($_SESSION['USER']) && is_array($_SESSION['USER']);
}

function is_admin()
{
    return !empty($_SESSION['USER']['role']) && $_SESSION['USER']['role'] == 'admin';
}

function user($column)
{
    return !empty($_SESSION['USER'][$column]) ? $_SESSION['USER'][$column] : "Unknown";
}

function authenticate($row)
{
    $_SESSION['USER'] = $row;
}

function str_to_url($url)
{
    $url = str_replace("'", "", $url);
    $url = preg_replace('~[^\\pL0-9_]+~u', '-', $url);
    $url = trim($url, "-");
    $url = iconv("utf-8", "us-ascii//TRANSLIT", $url);
    $url = strtolower($url);
    $url = preg_replace('~[^-a-z0-9_]+~', '', $url);
    return $url;
}

function get_category($id)
{
    $row = db_query_one("SELECT name FROM categories WHERE id = :id LIMIT 1", ['id' => $id]);
    return !empty($row['name']) ? $row['name'] : "Unknown";
}

function esc($str)
{
    return nl2br(htmlspecialchars($str));
}

// Cart functions
function get_cart()
{
    return $_SESSION['CART'] ?? [];
}

function add_to_cart($id, $name, $price, $qty, $image)
{
    $cart = get_cart();
    if (isset($cart[$id])) {
        $cart[$id]['qty'] += $qty;
    } else {
        $cart[$id] = [
            'id'    => $id,
            'name'  => $name,
            'price' => $price,
            'qty'   => $qty,
            'image' => $image
        ];
    }
    $_SESSION['CART'] = $cart;
}

function remove_from_cart($id)
{
    unset($_SESSION['CART'][$id]);
}

function update_cart_qty($id, $qty)
{
    if ($qty <= 0) {
        remove_from_cart($id);
    } else {
        $_SESSION['CART'][$id]['qty'] = (int)$qty;
    }
}

function clear_cart()
{
    unset($_SESSION['CART']);
}

function get_cart_total()
{
    $total = 0;
    foreach (get_cart() as $item) {
        $total += $item['price'] * $item['qty'];
    }
    return number_format($total, 2);
}

function get_cart_count()
{
    $count = 0;
    foreach (get_cart() as $item) {
        $count += $item['qty'];
    }
    return $count;
}