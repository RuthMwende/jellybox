<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Adjust the path based on your folder structure
include __DIR__ . "/../includes/db.php";  // <- include database
include __DIR__ . "/../includes/header.php"; // optional header include

$res = $conn->query("SELECT * FROM investor_interests ORDER BY created_at DESC");
if ($res && $res->num_rows > 0):
    $i = 1;
    while ($row = $res->fetch_assoc()):
        // display rows
    endwhile;
endif;


?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Investor Interests</title>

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


/* ===== SIDEBAR LINKS ===== */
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
    margin-top: 10px;
    padding: 20px;
}

/* ===== TABLE ===== */
table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

th, td {
    padding: 12px 15px;
    text-align: left;
}

th {
    background: #0ea5e9;
    color: #fff;
}

tr:nth-child(even) {
    background: #f1f5f9;
}

tr:hover {
    background: #e0f2fe;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: space-around;
    }

    .main-content {
        margin-left: 0;
        margin-top: 120px;
    }
}
</style>
</head>
<body>

<!-- TOP NAVBAR -->
<div class="navbar">
    <h1>Jellybox Tech Incubator - Investors Interested</h1>
</div>

<!-- LEFT SIDEBAR -->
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
    <a href="logout.php" class="logout-link">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Investor Name</th>
                <th>Email</th>
                <th>Country</th>
                <th>Startup</th>
                <th>Industry</th>
                <th>Investment Type</th>
                <th>Submitted At</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = $conn->query("SELECT * FROM investor_interests ORDER BY created_at DESC");
            if ($res && $res->num_rows > 0):
                $i = 1;
                while ($row = $res->fetch_assoc()):
            ?>
            <tr>
                <td><?= $i++; ?></td>
                <td><?= htmlspecialchars($row['investor_name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['country']) ?></td>
                <td><?= htmlspecialchars($row['startup_name']) ?></td>
                <td><?= htmlspecialchars($row['industry']) ?></td>
                <td><?= htmlspecialchars($row['investment_type']) ?></td>
                <td><?= $row['created_at'] ?></td>
            </tr>
            <?php
                endwhile;
            else:
            ?>
            <tr>
                <td colspan="8" style="text-align:center;">No investor interests found.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
