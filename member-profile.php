<?php
require_once('auth.php'); 
require_once('config.php');   

$user_email = $_SESSION['SESS_EMAIL'];


$stmt = $conn->prepare("SELECT * FROM joulu WHERE email = ?");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="fi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Member Profile</title>
<?php include 'includes.php'; ?>
<?php include_css(); ?>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="member-container">
    <div class="outer-frame">
       <?php if ($result->num_rows > 0): ?>
            <div class="event-info">
                <h1>Tervetuloa, <?php echo htmlspecialchars($_SESSION['SESS_FIRST_NAME']); ?>!</h1>
                
            <?php while ($registration = $result->fetch_assoc()): ?>
            <div class="single-registration">
		<h2>Tervetuloa Joulu Juhlaan!</h2>
                <p><strong>Paikka:</strong> OSAO</p>
                <p><strong>Aika:</strong> 17.12.2025 klo 17:00 – 00:30</p>
                <p><strong>Henkilöiden määrä:</strong> 
                    <?php echo htmlspecialchars($registration['hloomaara']); ?>
                </p>
            </div>
            <hr>
        <?php endwhile; ?>
    </div>	
        <?php else: ?>
            <p>Et ole vielä ilmoittautunut Joulu Juhlaan.</p>
            <a href="joulu.php" class="tapahtumat-btn">Ilmoita Tästä</a>
        <?php endif; ?>
    </div> <!-- outer-frame -->
</div> <!-- member-container -->
<div class="links">
        <a href="member-index.php" class="btn">Back</a>
        
       
    </div>


<?php include 'footer.php'; ?>
<?php include_js(); ?>
</body>
</html>
