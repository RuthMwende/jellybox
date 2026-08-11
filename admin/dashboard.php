<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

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

.sidebar a.logout-link {
    margin-top: auto;
    margin-bottom: 15px;
    background: linear-gradient(135deg, #0f172a, #1e293b, #60a5fa);
    color: #fff;
}

/* ===== MAIN CONTENT ===== */
.main-content {
    margin-left: 240px;
    margin-top: 80px;
    padding: 40px 20px 20px;
}

/* ===== DASHBOARD CARDS ===== */
.dashboard-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    max-width: 1000px;
    margin: auto;
}

.dashboard-card {
    background: linear-gradient(135deg, #bae6fd, #f1f5f9);
    border-radius: 18px;
    padding: 24px;
    text-align: center;
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    text-decoration: none;
    color: inherit;
}

.dashboard-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.25);
}

.dashboard-card h3 {
    margin: 0;
    font-size: 20px;
    color: #0f172a;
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
        padding: 10px 0;
    }

    .main-content {
        margin-left: 0;
        margin-top: 100px;
        padding: 20px 10px;
    }

    .dashboard-container {
        grid-template-columns: 1fr;
    }

    .sidebar a {
        width: auto;
    }
}

</style>
</head>

<body>

<!-- TOP NAVBAR -->
<div class="navbar">
    <h1>Jellybox Tech Incubator</h1>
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
    <a href="admin_startup_applications.php">Start-up Incubation Application</a> 
    <a href="logout.php">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="dashboard-container">

        <a href="events.php" class="dashboard-card">
            <h3>Manage Events</h3>
        </a>

        <a href="startups.php" class="dashboard-card">
            <h3>Manage Startups</h3>
        </a>
        
         <a href="admin_investors.php" class="dashboard-card">
            <h3>Interested Investors</h3>
        </a>
        
        <a href="admin_bookings.php" class="dashboard-card">
            <h3>View Co-Working Bookings</h3>
        </a>

        <a href="admin_event_bookings.php" class="dashboard-card">
            <h3>View Event Bookings</h3>
        </a>
        
         <a href="admin_startup_applications.php" class="dashboard-card">
            <h3>Start-ups Incubation Applications</h3>
        </a> 
        
        
         <a href="admin_studio_bookings.php" class="dashboard-card">
            <h3>Studio Shoot Bookings</h3>
        </a>
        
         <a href="admin_tour_bookings.php" class="dashboard-card">
            <h3>Studio Tour Bookings</h3>
        </a>
        

    </div>
</div>

</body>
</html>
