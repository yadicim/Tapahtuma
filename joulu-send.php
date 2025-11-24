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
$hloomaara  = clean($link, $_POST['hloomaara'] ?? '');
$message    = clean($link, $_POST['message'] ?? '');

//  validation
if (empty($name) || empty($email) || empty($tel) || empty($message)) {
    die("Täytä kaikki pakolliset kentät.");
}

// Prepared statement 
$stmt = mysqli_prepare(
    $link,
    "INSERT INTO joulu (name, email, tel, hloomaara, message)
     VALUES (?, ?, ?, ?, ?)"
);

mysqli_stmt_bind_param($stmt, "sssss",
    $name,
    $email,
    $tel,
    $hloomaara,
    $message
);

if (mysqli_stmt_execute($stmt)) {
    echo "
        <script>
            alert('Kiitos! Ilmoitus on lähetetty onnistuneesti.');
            window.location.href = 'joulu.php';
        </script>
    ";
} else {
    echo "Virhe: " . mysqli_error($link);
}

mysqli_stmt_close($stmt);
mysqli_close($link);
?>
