<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include __DIR__ . "/includes/db.php";
include __DIR__ . "/includes/header.php";

$result = $conn->query("SELECT * FROM startups WHERE status='approved'");
if (!$result) {
    die("Database query failed: " . $conn->error);
}
?>

<style>
/* ===== PAGE TITLE ===== */
.page-title {
    text-align: center;
    font-size: 28px;
    margin: 40px 0 20px;
}

/* ===== STARTUPS CONTAINER ===== */
.startups-container {
    display: flex;
    flex-direction: column;
    gap: 20px;
    max-width: 800px;
    margin: auto;
    padding: 16px;
}

/* ===== STARTUP CARD ===== */
.startup-card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 12px 30px rgba(0,0,0,.15);
    padding: 20px;
    display: flex;
    flex-direction: column;
    transition: transform 0.3s ease;
}

.startup-card:hover {
    transform: translateY(-4px);
}

.startup-card h3 {
    font-size: 20px;
    margin-bottom: 10px;
    color: #0f172a;
}

.startup-card p {
    font-size: 14px;
    color: #334155;
    margin-bottom: 8px;
}

.view-profile-btn {
    margin-top: auto;
    text-align: center;
    padding: 10px 16px;
    border-radius: 22px;
    background: linear-gradient(135deg, #3b82f6, #0f172a);
    color: #fff;
    text-decoration: none;
    font-weight: 600;
    display: block;
}

.view-profile-btn:hover {
    opacity: 0.9;
}

/* ===== MOBILE ===== */
@media (max-width: 480px) {
    .page-title {
        font-size: 24px;
        margin: 30px 0 16px;
    }

    .startup-card {
        padding: 16px;
    }
}
</style>

<h2 class="page-title">Our Startups</h2>

<div class="startups-container">
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="startup-card">
            <h3><?= htmlspecialchars($row['name']) ?></h3>
            <p><strong>Stage:</strong> <?= htmlspecialchars($row['stage']) ?></p>
            <p><strong>Industry:</strong> <?= htmlspecialchars($row['industry']) ?></p>
            <p><strong>Solution:</strong> <?= htmlspecialchars($row['solution']) ?></p>
            <a href="startup-details.php?id=<?= $row['id'] ?>" class="view-profile-btn">View Profile</a>
        </div>
    <?php endwhile; ?>
</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
