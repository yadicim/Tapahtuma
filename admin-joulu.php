<?php
require_once('config.php');

// Yhdistetään tietokantaan (mysqli)
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE);
if ($conn->connect_error) {
    die("Yhteys epäonnistui: " . $conn->connect_error);
}

// Poisto
if (isset($_POST['delete_id'])) {
    $stmt = $conn->prepare("DELETE FROM joulu WHERE id = ?");
    $stmt->bind_param("i", $_POST['delete_id']);
    $stmt->execute();
    echo "<script>
            alert('Käyttäjä poistettu onnistuneesti.');
            window.location.href = 'admin-joulu.php';
        </script>";
}



// Päivitys
if (isset($_POST['update_id'])) {
    $stmt = $conn->prepare("UPDATE joulu SET name=?, email=?, tel=?, hloomaara=? WHERE id=?");
    $stmt->bind_param("sssii", $_POST['name'], $_POST['email'], $_POST['tel'], $_POST['hloomaara'], $_POST['update_id']);
    $stmt->execute();
    echo "<script>
            alert('Tiedot päivitetty onnistuneesti.');
            window.location.href = 'admin-joulu.php';
        </script>";
}

// Haetaan kaikki käyttäjät
$result = $conn->query("SELECT id, name, email, tel, hloomaara FROM joulu ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="fi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php include 'includes.php';?>
<?php include_css(); ?>
<title>Joulu Hallintapaneeli</title>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="joulu-admin-page">
<h2>Joulu Admin Hallinta</h2>

<?php if(!empty($messages)) echo implode('', $messages); ?>
<div class="table-wrapper" style="overflow-x:auto;">
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nimi</th>
            <th>Sähköposti</th>
            <th>Puhelin</th>
            <th>Henkilö Määrä</th>
            <th>Muokkaa</th>
            <th>Poista</th>

        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td>
                <input type="text" form="form-<?php echo $row['id']; ?>" name="name" value="<?php echo htmlspecialchars($row['name']); ?>">
            </td>
            <td>
                <input type="email" form="form-<?php echo $row['id']; ?>" name="email" value="<?php echo htmlspecialchars($row['email']); ?>">
            </td>
            <td>
                <input type="text" form="form-<?php echo $row['id']; ?>" name="tel" value="<?php echo htmlspecialchars($row['tel']); ?>">
            </td>
            <td>
                <input type="number" form="form-<?php echo $row['id']; ?>" name="hloomaara" value="<?php echo htmlspecialchars($row['hloomaara']); ?>">
            </td>
            <td>
                <!-- Päivitys form -->
                <form method="post" id="form-<?php echo $row['id']; ?>">
                    <input type="hidden" name="update_id" value="<?php echo $row['id']; ?>">
                    <input type="submit" value="Tallenna">
                </form>
	    </td>
	    <td>
                <!-- Poisto form -->
                <form method="post" onsubmit="return confirm('Haluatko varmasti poistaa käyttäjän?');">
                    <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                    <input type="submit" value="Poista">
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

</div>

<?php include_js(); ?>
<?php include 'footer.php'; ?>

</body>
</html>

<?php
$conn->close();
?>
