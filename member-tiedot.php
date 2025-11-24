<?php
// member-tiedot.php
session_start();
require_once('config.php');

if (!isset($_SESSION['SESS_LOGIN_NAME']) || empty($_SESSION['SESS_LOGIN_NAME'])) {
    header("Location: login-form.php");
    exit;
}

$link = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE);
if (!$link) {
    die("Yhteys epäonnistui: " . mysqli_connect_error());
}

$loginname = $_SESSION['SESS_LOGIN_NAME'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']); 

    //  update
    if ($password !== "") {
        $stmt = mysqli_prepare($link, "UPDATE tapahtuma SET firstname=?, lastname=?, email=?, passwd=MD5(?) WHERE login=?");
        mysqli_stmt_bind_param($stmt, "sssss", $firstname, $lastname, $email, $password, $loginname);
    } else {
        $stmt = mysqli_prepare($link, "UPDATE tapahtuma SET firstname=?, lastname=?, email=? WHERE login=?");
        mysqli_stmt_bind_param($stmt, "ssss", $firstname, $lastname, $email, $loginname);
    }

    if (mysqli_stmt_execute($stmt)) {
        $message = "Tiedot päivitetty onnistuneesti!";
    } else {
        $message = "Virhe päivityksessä: " . mysqli_error($link);
    }
    mysqli_stmt_close($stmt);
}


$stmt = mysqli_prepare($link, "SELECT firstname, lastname, login, email FROM tapahtuma WHERE login=?");
mysqli_stmt_bind_param($stmt, "s", $loginname);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

?>
<!DOCTYPE html>
<html lang="fi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Omat tiedot</title>
<?php include 'includes.php';?>
<?php include_css(); ?> <!-- CSS -->

</head>
<body class="member-tiedot">
<?php include 'navbar.php'; ?>
<div class="form-container">
<h2>Omat tiedot</h2>

<?php if ($message): ?>
    <p class="message"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="post">
    <label>Etunimi</label>
    <input type="text" name="firstname" value="<?= htmlspecialchars($user['firstname']) ?>" required>

    <label>Sukunimi</label>
    <input type="text" name="lastname" value="<?= htmlspecialchars($user['lastname']) ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

    <label>Salasana <span style="font-weight:normal"></label>
    <input type="password" name="password">

    <button type="submit">Päivitä tiedot</button>
</form>
</div>
<div class="links">
        <a href="member-index.php" class="btn">Back</a>
        
       
    </div>

 <?php include 'footer.php'; ?>

 <?php include_js(); ?> <!-- JS  -->


</body>
</html>
