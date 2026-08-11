<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../includes/db.php";

// Fetch bookings with event details
$query = "
    SELECT eb.*, e.title AS event_name, e.price 
    FROM event_bookings eb
    LEFT JOIN events e ON eb.event_id = e.id
    ORDER BY eb.booked_at DESC
";

$result = $conn->query($query);

if (!$result) {
    die("SQL Error: " . $conn->error);
} ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Event Bookings</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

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
    color: #0f172a;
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
    display: block;
    width: 90%;
    padding: 12px 10px;
    margin: 6px 0;
    border-radius: 12px;
    color: #0f172a;
    font-weight: 600;
    text-align: center;
    text-decoration: none;
    transition: all 0.3s ease;
}

.sidebar a:hover {
    background: #0ea5e9;
    color: #fff;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

/* ===== MAIN CONTENT ===== */
.main-content {
    margin-left: 240px;
    margin-top: 80px;
    padding: 20px;
}

/* ===== PAGE TITLE ===== */
h2 {
    text-align: center;
    margin: 20px 0 30px;
}

/* ===== TABLE ===== */
.table-wrapper {
    max-width: 1200px;
    margin: auto;
    overflow-x: auto;
}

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
    font-size: 14px;
}

th {
    background: #bae6fd; /* baby blue header */
    color: #0f172a;
    font-weight: 600;
}

tr:nth-child(even) {
    background: #f1f5f9;
}

tr:hover {
    background: #e0f2fe;
}

/* ===== STATUS ===== */
.status-paid { color: #16a34a; font-weight: 600; }
.status-pending { color: #f59e0b; font-weight: 600; }
.status-cancelled { color: #dc2626; font-weight: 600; }

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .main-content {
        margin-left: 0;
        margin-top: 140px;
    }
    th, td {
        font-size: 12px;
        padding: 10px;
    }
}

@media (max-width: 480px) {
    table, thead, tbody, th, td, tr { display: block; }
    thead { display: none; }
    tr { margin-bottom: 16px; border-radius: 12px; background: #fff; padding: 10px; box-shadow: 0 6px 20px rgba(0,0,0,0.08); }
    td { display: flex; justify-content: space-between; padding: 6px 8px; border-bottom: 1px solid #eee; }
    td::before { content: attr(data-label); font-weight: 600; color: #334155; }
}
</style>
</head>
<body>

<!-- TOP NAVBAR -->
<div class="navbar">
    <h1>Jellybox Tech Incubator - Event Bookings & payments</h1>
</div>

<!-- SIDEBAR -->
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

<!-- MAIN CONTENT -->
<div class="main-content">

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Event</th>
                    <th>Amount (KES)</th>
                    <th>Payment Method</th>
                    <th>Status</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Booked At</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php $i = 1; while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td data-label="#"><?= $i++; ?></td>
                    <td data-label="Event"><?= htmlspecialchars($row['event_name'] ?? 'N/A') ?></td>
                    <td data-label="Amount"><?= isset($row['price']) ? number_format($row['price'],2) : '0.00' ?></td>
                    <td data-label="Payment Method"><?= htmlspecialchars($row['payment_method'] ?? 'N/A') ?></td>
                    <td data-label="Status">
                        <span class="status-<?= strtolower($row['status'] ?? 'pending') ?>">
                            <?= ucfirst($row['status'] ?? 'Pending') ?>
                        </span>
                    </td>
                    <td data-label="Full Name"><?= htmlspecialchars($row['full_name'] ?? '') ?></td>
                    <td data-label="Email"><?= htmlspecialchars($row['email'] ?? '') ?></td>
                    <td data-label="Phone"><?= htmlspecialchars($row['phone'] ?? '') ?></td>
                    <td data-label="Booked At"><?= $row['booked_at'] ?? '' ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" style="text-align:center; padding:20px;">No event bookings found.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
