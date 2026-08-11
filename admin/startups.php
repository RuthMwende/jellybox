<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include __DIR__ . "/../includes/db.php";

/* ===== DELETE STARTUP ===== */
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM startups WHERE id=$id");
    header("Location: startups.php");
    exit;
}

/* ===== APPROVE STARTUP ===== */
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $conn->query("UPDATE startups SET status='approved' WHERE id=$id");
    header("Location: startups.php");
    exit;
}

/* ===== ADD STARTUP ===== */
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $stmt = $conn->prepare(
        "INSERT INTO startups (name, stage, industry, solution, funding_round, status)
         VALUES (?, ?, ?, ?, ?, 'approved')"
    );
    $stmt->bind_param(
        "sssss",
        $_POST['name'],
        $_POST['stage'],
        $_POST['industry'],
        $_POST['solution'],
        $_POST['funding']
    );
    $stmt->execute();
}

$startups = $conn->query("SELECT * FROM startups ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Manage Startups</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* ===== GENERAL ===== */
body {
    margin: 0;
    font-family: Inter, system-ui, sans-serif;
    background: #f1f5f9;
    color: #0f172a;
}

/* ===== TOP NAVBAR ===== */
.navbar {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 60px;
    background: linear-gradient(90deg, #bae6fd, #0ea5e9);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    z-index: 1000;
}

.navbar h1 {
    margin: 0;
    font-size: 20px;
}

/* ===== SIDEBAR ===== */
.sidebar {
    position: fixed;
    top: 60px;
    left: 0;
    width: 220px;
    height: calc(100% - 60px);
    background: linear-gradient(180deg, #93c5fd, #e0f2fe);
    display: flex;
    flex-direction: column;
    align-items: center;
    padding-top: 20px;
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
    z-index: 999;
}

.profile {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-bottom: 20px;
}

.profile i {
    font-size: 100px;
    color: #444;
}

.profile span {
    font-weight: 600;
    color: #0f172a;
}

.sidebar a {
    width: 90%;
    padding: 12px;
    margin: 6px 0;
    border-radius: 12px;
    text-align: center;
    font-weight: 600;
    color: #0f172a;
    text-decoration: none;
    transition: 0.3s ease;
}

.sidebar a:hover {
    background: #0ea5e9;
    color: #fff;
}

/* ===== MAIN CONTENT ===== */
.main-content {
    margin-left: 240px;
    margin-top: 80px;
    padding: 20px;
}

.add-btn {
    padding: 12px 22px;
    border-radius: 30px;
    background: linear-gradient(135deg, #3b82f6, #1e3a8a);
    color: #fff;
    font-weight: 600;
    border: none;
    cursor: pointer;
    margin-bottom: 18px;
    box-shadow: 0 12px 30px rgba(59,130,246,.4);
}

/* ===== FORM ===== */
.form-container {
    overflow: hidden;
    max-height: 0;
    opacity: 0;
    transition: max-height .5s ease, opacity .4s ease;
}

.form-container.open {
    max-height: 900px;
    opacity: 1;
}

.admin-form {
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    border-radius: 18px;
    padding: 24px;
    box-shadow: 0 18px 40px rgba(0,0,0,.25);
    display: grid;
    gap: 14px;
    margin-bottom: 30px;
}

.admin-form h3 {
    color: #fff;
}

.admin-form input,
.admin-form textarea {
    padding: 12px;
    border-radius: 12px;
    border: none;
}

.admin-form button {
    padding: 12px;
    border-radius: 26px;
    border: none;
    background: linear-gradient(135deg, #ff512f, #dd2476);
    color: #fff;
    font-weight: 600;
    cursor: pointer;
}

/* ===== TABLE ===== */
table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 12px 30px rgba(0,0,0,.12);
}

th, td {
    padding: 14px;
    font-size: 14px;
}

th {
    background: #0ea5e9;
    color: #fff;
}

tr:nth-child(even) {
    background: #f8fafc;
}

.status-approved { color: #16a34a; font-weight: 600; }
.status-pending { color: #f59e0b; font-weight: 600; }

.approve-btn {
    padding: 6px 14px;
    border-radius: 18px;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: #fff;
    text-decoration: none;
    font-size: 13px;
}

.delete-btn {
    padding: 6px 14px;
    border-radius: 18px;
    background: linear-gradient(135deg, #ef4444, #b91c1c);
    color: #fff;
    text-decoration: none;
    font-size: 13px;
    margin-left: 6px;
}
</style>
</head>

<body>

<div class="navbar">
    <h1>Jellybox Tech Incubator- Start-ups</h1>
</div>

<div class="sidebar">
    <div class="profile">
        <i class="fa fa-user"></i>
        <span>Admin Dashboard</span>
    </div>

    <a href="events.php">Events Manager</a>
    <a href="startups.php">Startups Manager</a>
    <a href="admin_investors.php">Interested Investors</a>
    <a href="admin_bookings.php">Co-Working Bookings</a>
    <a href="admin_event_bookings.php">Events Bookings</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main-content">

    <button class="add-btn" onclick="toggleForm()">Add New Startup</button>

    <div id="formBox" class="form-container">
        <form method="post" class="admin-form">
            <h3>Add Startup</h3>
            <input type="text" name="name" placeholder="Startup Name" required>
            <input type="text" name="stage" placeholder="Stage (MVP, Growth)">
            <input type="text" name="industry" placeholder="Industry">
            <textarea name="solution" placeholder="Solution"></textarea>
            <input type="text" name="funding" placeholder="Funding Round">
            <button type="submit">Save Startup</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Stage</th>
                <th>Industry</th>
                <th>Status</th>
                <th>Solution</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($s = $startups->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($s['name']) ?></td>
                <td><?= htmlspecialchars($s['stage']) ?></td>
                <td><?= htmlspecialchars($s['industry']) ?></td>
                <td><span class="status-<?= $s['status'] ?>"><?= ucfirst($s['status']) ?></span></td>
                <td><?= htmlspecialchars($s['solution']) ?></td>
                <td>
                    <?php if ($s['status'] !== 'approved'): ?>
                        <a class="approve-btn" href="?approve=<?= $s['id'] ?>">Approve</a>
                    <?php endif; ?>
                    <a class="delete-btn"
                       href="?delete=<?= $s['id'] ?>"
                       onclick="return confirm('Delete this startup permanently?')">
                       Delete
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>

<script>
function toggleForm() {
    document.getElementById('formBox').classList.toggle('open');
}
</script>

</body>
</html>
