<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<?php include 'includes.php';?>
    <?php include_css(); ?> <!-- CSS -->

<title>New Password</title>
<link href="loginmodule.css" rel="stylesheet" type="text/css" />
</head>
<body>
<?php include 'navbar.php'; ?>


<div class="new-password-container">
    <form id="newpassword" name="newpassword" method="post" action="send-password.php">
        <table width="300" border="0" align="center" cellpadding="5" cellspacing="0">
	    <tr>
		<td><h3>Tilaa uusi salasana</h3></td>
            <tr>
                <td><b>Sähköposti</b></td>
                <td><input name="email" type="email" class="textfield" id="email" required /></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td><input type="submit" name="Submit" value="Tilaa uusi salasana" class="btn" /></td>
            </tr>
        </table>
    </form>
</div> <?php include 'footer.php'; ?>

    <?php include_js(); ?> <!-- JS  -->


</body>
</html>
