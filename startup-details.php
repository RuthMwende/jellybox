<?php
include "includes/db.php";
include "includes/header.php";

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM startups WHERE id=$id")->fetch_assoc();
?>

<h2><?php echo $data['name']; ?></h2>
<p><strong>Stage:</strong> <?php echo $data['stage']; ?></p>
<p><strong>Industry:</strong> <?php echo $data['industry']; ?></p>
<p><?php echo $data['solution']; ?></p>
<p><strong>Funding:</strong> <?php echo $data['funding_round']; ?></p>

<a href="investors.php" class="btn">Connect with Investors</a>

<?php include "includes/footer.php"; ?>
