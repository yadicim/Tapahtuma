<?php
	require_once('auth.php');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<?php include 'includes.php';?>
<?php include_css(); ?> <!-- CSS -->
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Member Index</title>
<link href="loginmodule.css" rel="stylesheet" type="text/css" />
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="outer-frame">
<div class="member-container">

    <h1>Welcome <?php echo $_SESSION['SESS_FIRST_NAME'];?>!</h1>

    <div class="links">
        <a href="member-profile.php" class="btn">Omat tapahtumat</a>
        
        <a href="member-tiedot.php" class="btn">Omat Tiedot</a>
    </div>

    <div class="info-box">
        <h2>Käyttäjätiedot</h2>
        <p>Etunimi: <?php echo $_SESSION['SESS_FIRST_NAME'];?></p>
        <p>Sukunimi: <?php echo $_SESSION['SESS_LAST_NAME'];?></p>
        <p>Sähköposti: <?php echo $_SESSION['SESS_EMAIL'];?></p>
    </div>
</div>
    
</div> <?php include 'footer.php'; ?>

 <?php include_js(); ?> <!-- JS  -->

</body>
</html>
