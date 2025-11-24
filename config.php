
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('DB_HOST', 'localhost');

define('DB_USER', 'arsyad');
define('DB_PASSWORD', 'KemalKerem2017.');
define('DB_DATABASE', 'arsyad');
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE);


if ($conn->connect_error) {
    die("Veritabanı Connection error: " . $conn->connect_error);
}

?>
