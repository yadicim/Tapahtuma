<?php
// Start session
session_start();

require_once('config.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);


// Array to store validation errors
$errmsg_arr = array();
$errflag = false;

// Connect to MySQL server
$link = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD);
if (!$link) {
    die('Failed to connect to server: ' . mysqli_connect_error());
}

// Select database
$db = mysqli_select_db($link, DB_DATABASE);
if (!$db) {
    die("Unable to select database");
}

// Function to sanitize values received from the form
function clean($link, $str) {
    $str = trim($str);
    return mysqli_real_escape_string($link, $str);
}

// Sanitize the POST values
$login = clean($link, $_POST['login']);
$password = clean($link, $_POST['password']);

// Input Validations
if ($login == '') {
    $errmsg_arr[] = 'Login ID missing';
    $errflag = true;
}
if ($password == '') {
    $errmsg_arr[] = 'Password missing';
    $errflag = true;
}

// If there are input validations, redirect back to the login form
if ($errflag) {
    $_SESSION['ERRMSG_ARR'] = $errmsg_arr;
    session_write_close();
    header("location: login-form.php");
    exit();
}

// Create query
$qry = "SELECT * FROM tapahtuma WHERE login='$login' AND passwd='" . md5($password) . "'";
echo $qry;
$result = mysqli_query($link, $qry);


// Check whether the query was successful or not
if ($result) {
    if (mysqli_num_rows($result) == 1) {
        // Login Successful
        session_regenerate_id();
        $member = mysqli_fetch_assoc($result);
        $_SESSION['SESS_MEMBER_ID'] = $member['member_id'];
	$_SESSION['SESS_FIRST_NAME'] = $member['firstname'];
	$_SESSION['SESS_LAST_NAME'] = $member['lastname'];
	$_SESSION['SESS_EMAIL'] = $member['email'];
	$_SESSION['SESS_LOGIN_NAME'] = $member['login'];
        session_write_close();

        $loginname = $_SESSION['SESS_LOGIN_NAME'];

        // Tarkista, onko käyttäjä admin
        if ($loginname == 'admin') {
            header("location: admin.php");
        } else {
            header("location: member-index.php");
        }
        exit();
    } else {
        // Login failed
        header("location: login-failed.php");
        exit();
    }
} else {
    die("Query failed: " . mysqli_error($link));
}
?>
