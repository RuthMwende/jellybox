<?php
include __DIR__ . "/includes/db.php";
include __DIR__ . "/includes/header.php";

$result = $conn->query("SELECT * FROM startups WHERE status='approved'");
if (!$result) {
    die("Database query failed: " . $conn->error);
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $country = trim($_POST['country']);
    $startup_name = trim($_POST['startup']); // <- now storing name
    $industry = trim($_POST['industry']);
    $investment_type = trim($_POST['investment_type']);

    $stmt = $conn->prepare("
        INSERT INTO investor_interests 
        (investor_name, email, country, startup_name, industry, investment_type)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    if ($stmt) {
        $stmt->bind_param(
            "ssssss",
            $name,
            $email,
            $country,
            $startup_name,
            $industry,
            $investment_type
        );

        $stmt->execute();
        $stmt->close();
    } else {
        die("Insert failed: " . $conn->error);
    }
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Invest With Jellybox</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* ===== GENERAL ===== */
body {
    margin: 0;
    font-family: Inter, system-ui, sans-serif;
    background: #f1f5f9;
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
    
    margin-top: 10px;
    padding: 10px 10px;
}

/* ===== FORM CARD ===== */
.form-card {
    max-width: 500px;
    margin: auto;
    background: #fff;
    padding: 20px;
    border-radius: 18px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.form-card h2 {
    text-align: center;
    margin-bottom: 10px;
}

.form-card p {
    text-align: center;
    margin-bottom: 25px;
    color: #475569;
}

/* ===== FORM ===== */
form input,
form select {
    width: 100%;
    padding: 12px;
    margin-bottom: 14px;
    border-radius: 10px;
    border: 1px solid #cbd5f5;
    font-size: 15px;
    background: #fff;
}

form input:focus,
form select:focus {
    outline: none;
    border-color: #0ea5e9;
}

form button {
    width: 100%;
    padding: 12px;
    border-radius: 24px;
    border: none;
    font-weight: 600;
    background: linear-gradient(135deg, #0ea5e9, #3b82f6);
    color: #fff;
    cursor: pointer;
}

form button:hover {
    opacity: 0.9;
}
</style>
</head>

<body>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="form-card">

        <h2>Invest With Jellybox Tech Incubator</h2>
        <p>Apply to invest in our vetted startups.</p>

        <!-- FORM (LOGIC UNCHANGED) -->
        <form method="post" action="">

            <input type="text" name="name" placeholder="Investor Name" required>

            <input type="email" name="email" placeholder="Email" required>

            <input type="text" name="country" placeholder="Country" required>

            <!-- DYNAMIC STARTUPS SELECT -->
          <select name="startup" required>
    <option value="">Select Startup</option>
    <?php while ($startup = $result->fetch_assoc()): ?>
        <option value="<?= htmlspecialchars($startup['name']) ?>">
            <?= htmlspecialchars($startup['name']) ?>
        </option>
    <?php endwhile; ?>
</select>


            <!-- INDUSTRY -->
            <select name="industry" required>
                <option value="">Select Industry</option>
                <option value="Fintech">Fintech</option>
                <option value="Aerospace">Aerospace</option>
                <option value="EdTech">EdTech</option>
                <option value="HealthTech">HealthTech</option>
                <option value="AgriTech">AgriTech</option>
                <option value="AI & Data">AI & Data</option>
            </select>

            <!-- INVESTMENT TYPE -->
            <select name="investment_type" required>
                <option value="">Type of Investment</option>
                <option value="Equity">Equity</option>
                <option value="Grant">Grant</option>
                <option value="Free Grant">Free Grant</option>
                <option value="Full Acquisition">Full Acquisition</option>
            </select>

            <button class="btn">Submit</button>
        </form>

    </div>
</div>

</body>
</html>

<?php include __DIR__ . "/includes/footer.php"; ?>
