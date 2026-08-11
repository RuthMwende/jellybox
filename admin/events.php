<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../includes/db.php";

/* =========================
   DELETE EVENT (STOP EXECUTION)
========================= */
if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['delete_event_id'])) {

    $id = (int) $_POST['delete_event_id'];

    // delete image
    $img = $conn->query("SELECT image FROM events WHERE id=$id")->fetch_assoc();
    if (!empty($img['image']) && file_exists("../".$img['image'])) {
        unlink("../".$img['image']);
    }

    // delete event
    $conn->query("DELETE FROM events WHERE id=$id");

    // 🚨 STOP HERE — DO NOT CONTINUE TO ADD EVENT
    header("Location: events.php");
    exit;
}

/* =========================
   ADD EVENT
========================= */
if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $imagePath = null;
    $slots = isset($_POST['slots_available']) ? (int)$_POST['slots_available'] : 0;

    $dir = "../uploads/events/";
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    if (!empty($_FILES['image']['name'])) {
        $file = time()."_".$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $dir.$file);
        $imagePath = "uploads/events/".$file;
    }

    $stmt = $conn->prepare("
        INSERT INTO events
        (title, description, image, event_date, event_time, location, price, slots_available, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active')
    ");

    $stmt->bind_param(
        "ssssssid",
        $_POST['title'],
        $_POST['description'],
        $imagePath,
        $_POST['date'],
        $_POST['time'],
        $_POST['location'],
        $_POST['price'],
        $slots
    );

    $stmt->execute();
}

$events = $conn->query("SELECT * FROM events ORDER BY event_date DESC");
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Events</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* ===== GLOBAL ===== */
body {
    margin: 0;
    font-family: 'Inter', system-ui, sans-serif;
    background: #f1f5f9;
    color: #0f172a;
}

h2 {
    text-align: center;
    margin: 30px 0;
    font-size: 28px;
}

/* ===== WRAPPER ===== */
.wrapper {
    max-width: 1200px;
    margin: auto;
    padding: 80px 16px 40px 260px; /* top + left offset for navbar/sidebar */
}

/* ===== ADD BUTTON ===== */
.add-btn {
    display: inline-block;
    margin-bottom: 18px;
    padding: 12px 26px;
    border-radius: 28px;
    border: none;
    cursor: pointer;
    font-weight: 600;
    color: #fff;
    background: #0ea5e9;
    box-shadow: 0 10px 25px rgba(14,165,233,.4);
}

.add-btn:hover {
    opacity: .9;
}

/* ===== FORM CARD ===== */
.admin-form {
    display: none;
    background: #fff;
    padding: 26px;
    border-radius: 18px;
    box-shadow: 0 18px 40px rgba(0,0,0,.12);
    gap: 14px;
    margin-bottom: 30px;
}

.admin-form.active {
    display: grid;
}

.admin-form h3 {
    color: #0f172a;
    margin-bottom: 8px;
}

.admin-form input,
.admin-form textarea,
.admin-form button {
    padding: 12px;
    border-radius: 12px;
    border: 1px solid #ccc;
    font-size: 14px;
}

.admin-form textarea {
    resize: vertical;
    min-height: 90px;
}

.admin-form button {
    background: #0ea5e9;
    color: #fff;
    font-weight: 600;
    cursor: pointer;
    border: none;
}

/* ===== TABLE ===== */
.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 12px 30px rgba(0,0,0,.08);
}

th, td {
    padding: 14px;
    font-size: 14px;
}

th {
    background: #bae6fd; /* baby blue header like other pages */
    color: #0f172a;
    font-weight: 600;
}

tr:nth-child(even) {
    background: #f8fafc;
}

tr:hover {
    background: #e0f2fe;
}

img {
    border-radius: 8px;
}

/* ===== MOBILE ===== */
@media (max-width: 768px) {
    h2 { font-size: 22px; }
    th, td { padding: 10px; font-size: 13px; }
}

@media (max-width: 480px) {
    table, thead, tbody, th, td, tr { display: block; }
    thead { display: none; }
    tr { margin-bottom: 14px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,.08); padding: 12px; }
    td { display: flex; justify-content: space-between; padding: 6px 8px; }
    td::before { content: attr(data-label); font-weight: 600; color: #334155; }
}

/* ===== ACTIONS (Edit / Delete) ===== */
.actions { display: inline-flex; gap: 10px; align-items: center; }
.edit-btn, .delete-btn {
    padding: 8px 12px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    font-weight: 600;
    text-decoration: none;
    color: #fff;
}
.edit-btn { background: #60a5fa; }
.edit-btn:hover { opacity: .95; }
.delete-btn { background: #ef4444; }
.delete-btn:hover { opacity: .95; }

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

@media (max-width: 768px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: space-around;
        padding: 10px 0;
    }

    .sidebar a { width: auto; }
}
</style>
</head>
<body>

<!-- TOP NAVBAR -->
<div class="navbar">
    <h1>Jellybox Tech Incubator- Events</h1>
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
<div class="wrapper">

    <!-- ADD BUTTON -->
    <button class="add-btn" onclick="toggleForm()">Add New Event</button>

    <!-- COLLAPSIBLE FORM -->
    <form method="post" enctype="multipart/form-data" class="admin-form" id="eventForm">
        <h3>Add New Event</h3>
        <input type="text" name="title" placeholder="Event Title" required>
        <textarea name="description" placeholder="Event Description"></textarea>
        <input type="file" name="image" accept="image/*">
        <input type="date" name="date" required>
        <input type="time" name="time" required>
        <input type="text" name="location" placeholder="Location / Online">
        <input type="number" name="price" placeholder="Price (0 = Free)">
        <input type="number" name="slots_available" placeholder="Available Slots">
        <button type="submit">Save Event</button>
    </form>

    <!-- EVENTS TABLE -->
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Location</th>
                    <th>Date</th>
                    <th>Price</th>
                    <th>Slots</th>
                     <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($e = $events->fetch_assoc()): ?>
                <tr>
                    <td data-label="Image">
                        <?php if ($e['image']): ?>
                            <img src="../<?= htmlspecialchars($e['image']) ?>" width="70">
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td data-label="Title"><?= htmlspecialchars($e['title']) ?></td>
                    <td data-label="Location"><?= htmlspecialchars($e['location']) ?></td>
                    <td data-label="Date"><?= $e['event_date'] ?> <?= $e['event_time'] ?></td>
                    <td data-label="Price"><?= $e['price'] > 0 ? "KES ".number_format($e['price']) : "Free" ?></td>
                    <td data-label="Slots"><?= $e['slots_available'] ?></td>
                    <td>
                        <div class="actions">
                            <a class="edit-btn" href="edit_event.php?id=<?= $e['id'] ?>">Edit</a>
                            <form method="post" onsubmit="return confirm('Delete this event?');" style="margin:0;">
                                <input type="hidden" name="delete_event_id" value="<?= $e['id'] ?>">
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function toggleForm() {
    document.getElementById("eventForm").classList.toggle("active");
}
</script>

</body>
</html>
