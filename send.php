<?php
session_start();

// Include config
require_once('config.php');

// Connect to MySQL
$link = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE);
if (!$link) {
    die('Failed to connect to server: ' . mysqli_connect_error());
}

// Sanitize function
function clean($link, $str) {
    return mysqli_real_escape_string($link, trim($str));
}

// Get form data
$name       = clean($link, $_POST['name'] ?? '');
$email      = clean($link, $_POST['email'] ?? '');
$tel        = clean($link, $_POST['tel'] ?? '');
$eventType  = clean($link, $_POST['eventType'] ?? '');
$message    = clean($link, $_POST['message'] ?? '');

// Basic validation
if (empty($name) || empty($email) || empty($tel) || empty($message)) {
    die("Täytä kaikki pakolliset kentät.");
}

// Prepared statement (turvallinen)
$stmt = mysqli_prepare(
    $link,
    "INSERT INTO contact (name, email, tel, event_type, message)
     VALUES (?, ?, ?, ?, ?)"
);

mysqli_stmt_bind_param($stmt, "sssss",
    $name,
    $email,
    $tel,
    $eventType,
    $message
);

if (mysqli_stmt_execute($stmt)) {
    echo "
        <script>
            alert('Kiitos! Viestisi on lähetetty onnistuneesti.');
            window.location.href = 'contact.php';
        </script>
    ";
} else {
    echo "Virhe: " . mysqli_error($link);
}

mysqli_stmt_close($stmt);
mysqli_close($link);
?>
