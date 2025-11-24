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
<title>Adminx</title>
<link href="loginmodule.css" rel="stylesheet" type="text/css" />
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="admin-container">


<div class="outer-frame">
    <h1>Welcome <?php echo $_SESSION['SESS_FIRST_NAME'];?></h1>

    <div class="links">
        <a href="admin-index.php" class="btn">Admin Panel</a>
        <a href="admin-panel.php" class="btn">Admin Hallinta Panel</a>
        <a href="admin-joulu.php" class="btn">Tapahtuma Liittyvät</a>
	
    </div>
</div>
   
</div> <?php include 'footer.php'; ?>

 <?php include_js(); ?> <!-- JS  -->

</body>
</html>
