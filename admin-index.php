<?php
session_start();
include('config.php'); 

$query = "SELECT * FROM tapahtuma";
$result = mysqli_query($conn, $query);


if (!$result) {
    die("Connection error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>Admin</title>
<?php include 'includes.php';?>
    <?php include_css(); ?> <!-- CSS -->

  </head>
<body >

    
   <?php include 'navbar.php'; ?>
<div class="admin-page">
	<h1>Admin Panel</h1>
<div class="table-wrapper" style="overflow-x:auto;">
    <table>
        <tr>
            <th>member_id</th>
            <th>firstname</th>
	    <th>lastname</th>
            <th>email</th>
            <th>login</th>
	    <th>password</>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['member_id']); ?></td>
                <td><?php echo htmlspecialchars($row['firstname']); ?></td>
		<td><?php echo htmlspecialchars($row['lastname']); ?></td>

                <td><?php echo htmlspecialchars(!empty($row['email']) ? $row['email'] : 'null'); ?></td>
		<td><?php echo htmlspecialchars($row['login']); ?></td>
		<td><?php echo htmlspecialchars($row['passwd']); ?></td>

                
            </tr>
        <?php } ?>
    </table>
</div>
  <div class="links">
                <a href="admin.php" class="btn">Back</a>
            </div>

</div>
	    
</div>

<?php include 'footer.php'; ?>

    <?php include_js(); ?> <!-- JS  -->

</body>
</html>

