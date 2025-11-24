<?php
require_once('config.php');

// Yhdistetään tietokantaan (mysqli)
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE);
if ($conn->connect_error) {
    die("Yhteys epäonnistui: " . $conn->connect_error);
}

// Poisto
if (isset($_POST['delete_id'])) {
    $stmt = $conn->prepare("DELETE FROM tapahtuma WHERE member_id = ?");
    $stmt->bind_param("i", $_POST['delete_id']);
    $stmt->execute();
    echo "<script>
            alert('Käyttäjä poistettu onnistuneesti.');
            window.location.href = 'admin-panel.php';
        </script>";
}

// Päivitys
if (isset($_POST['update_id'])) {
    $stmt = $conn->prepare("UPDATE tapahtuma SET firstname=?, lastname=?, email=? WHERE member_id=?");
    $stmt->bind_param("sssi", $_POST['firstname'], $_POST['lastname'], $_POST['email'], $_POST['update_id']);
    $stmt->execute();
    echo "<script>
            alert('Tiedot päivitetty onnistuneesti.');
            window.location.href = 'admin-panel.php';
        </script>";

}

// Haetaan kaikki käyttäjät
$result = $conn->query("SELECT member_id, firstname, lastname, email FROM tapahtuma ORDER BY member_id ASC");
?>

<!DOCTYPE html>
<html lang="fi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<?php include 'includes.php';?>
    <?php include_css(); ?> <!-- CSS -->

<title>Hallintapaneeli</title>
</head>
<body >


<?php include 'navbar.php'; ?>
<div class="admin-page">


<h2>Käyttäjien hallinta</h2>
<div class="table-wrapper" style="overflow-x:auto;">
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Etunimi</th>
            <th>Sukunimi</th>
            <th>Sähköposti</th>
            <th>Muokkaa</th>
            <th>Poista</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <form method="post">
                <td><?php echo $row['member_id']; ?></td>
                <td><input type="text" name="firstname" value="<?php echo htmlspecialchars($row['firstname']); ?>"></td>
                <td><input type="text" name="lastname" value="<?php echo htmlspecialchars($row['lastname']); ?>"></td>
                <td><input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>"></td>
	                <td>
                    <input type="hidden" name="update_id" value="<?php echo $row['member_id']; ?>">
                    <input type="submit" value="Tallenna">
                </td>
            </form>
            <td>
                <form method="post">
                    <input type="hidden" name="delete_id" value="<?php echo $row['member_id']; ?>">
                    <input type="submit" value="Poista" onclick="return confirm('Haluatko varmasti poistaa käyttäjän?');">
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</div>
  <div class="links">
                <a href="admin.php" class="btn">Back</a>
            </div>

</div>
    <?php include_js(); ?> <!-- JS  -->
<?php include 'footer.php'; ?>

</body>
</html>
<?php
$conn->close();
?>
