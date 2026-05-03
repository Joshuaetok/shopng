<?php
if ($_SERVER['SERVER_NAME'] == "localhost") {
    define("ROOT", "http://localhost/shopng/public");
    define("DBDRIVER", "mysql");
    define("DBHOST", "localhost");
    define("DBUSER", "root");
    define("DBPASS", "");
    define("DBNAME", "shopltd_db");
} else {
    define("ROOT", "https://www.yourdomain.com");
    define("DBDRIVER", "mysql");
    define("DBHOST", "localhost");
    define("DBUSER", "your_user");
    define("DBPASS", "your_password");
    define("DBNAME", "shopng_db");
}