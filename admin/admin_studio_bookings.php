<?php
session_start();

/* ===== AUTH ===== */
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

/* ===== INCLUDES (DO NOT CHANGE PATHS) ===== */
require_once __DIR__ . "/../includes/db.php";
include __DIR__ . "/../includes/adminheader.php";

/* ===== FETCH BOOKINGS ===== */
$sql = "
SELECT 
    id,
    booking_type,
    amount,
    full_name,
    email,
    phone,
    shoot_date,
    shoot_time,
    status,
    created_at
FROM studio_pricing_bookings
ORDER BY shoot_date DESC, shoot_time DESC
";

$result = $conn->query($sql);
?>

<div class="page-content">

    <h2 style="margin-bottom:20px;">📸 Studio Pricing Bookings</h2>

    <!-- FILTER -->
    <div style="margin-bottom:15px;">
        <input type="text" id="searchInput" placeholder="Search name or phone..."
               style="padding:8px 12px;border-radius:8px;border:1px solid #0f172a;background:#020617;color:#fff;">
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Type</th>
                    <th>Client</th>
                    <th>Phone</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Amount (KES)</th>
                    <th>Status</th>
                    <th>Booked At</th>
                </tr>
            </thead>
            <tbody id="bookingTable">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['booking_type']) ?></td>
                    <td><?= htmlspecialchars($row['full_name']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                    <td><?= date("d M Y", strtotime($row['shoot_date'])) ?></td>
                    <td><?= date("H:i", strtotime($row['shoot_time'])) ?></td>
                    <td><?= number_format($row['amount']) ?></td>
                    <td>
                        <span class="badge <?= $row['status'] ?>">
                            <?= ucfirst($row['status']) ?>
                        </span>
                    </td>
                    <td><?= date("d M Y H:i", strtotime($row['created_at'])) ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" style="text-align:center;">No bookings found</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<style>
/* ===== ADMIN TABLE (MATCH EVENT UI) ===== */
.admin-table {
    width: 100%;
    border-collapse: collapse;
    background: #020617;
}

.admin-table th,
.admin-table td {
    padding: 12px;
    border-bottom: 1px solid #0f172a;
    font-size: 14px;
}

.admin-table th {
    text-align: left;
    color: #94a3b8;
}

/* ===== BADGES ===== */
.badge {
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
}

.badge.pending { background:#facc15; color:#000; }
.badge.confirmed { background:#22c55e; color:#000; }
.badge.completed { background:#0ea5e9; }
.badge.cancelled { background:#ef4444; }

/* ===== RESPONSIVE ===== */
.table-responsive {
    overflow-x: auto;
}
</style>

<script>
/* ===== CLIENT-SIDE FILTER ===== */
document.getElementById("searchInput").addEventListener("keyup", function () {
    const value = this.value.toLowerCase();
    const rows = document.querySelectorAll("#bookingTable tr");

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(value)
            ? ""
            : "none";
    });
});
</script>

<?php include __DIR__ . "/../includes/adminfooter.php"; ?>
