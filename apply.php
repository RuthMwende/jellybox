<?php
include "includes/db.php";
include "includes/header.php";

$success = false;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $stmt = $conn->prepare(
        "INSERT INTO startup_applications 
        (startup_name, founder_name, email, industry, stage, status)
        VALUES (?, ?, ?, ?, ?, 'pending')"
    );

    $stmt->bind_param(
        "sssss",
        $_POST['startup'],
        $_POST['founder'],
        $_POST['email'],
        $_POST['industry'],
        $_POST['stage']
    );

    $stmt->execute();
    $success = true;
}
?>

<style>
/* ===== PAGE WRAPPER ===== */
.apply-wrapper{
    min-height:80vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:40px 16px;
    background:linear-gradient(135deg,#020617,#0f172a,#1e293b);
}

/* ===== APP CARD ===== */
.apply-card{
    width:100%;
    max-width:420px;
    background:#fff;
    border-radius:22px;
    padding:28px 24px;
    box-shadow:0 30px 70px rgba(0,0,0,.35);
    animation:fadeUp .5s ease;
}

@keyframes fadeUp{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

.apply-card h2{
    margin:0 0 6px;
    text-align:center;
    font-size:24px;
    color:#020617;
}

.apply-card p{
    text-align:center;
    font-size:14px;
    color:#475569;
    margin-bottom:20px;
}

/* ===== FORM ===== */
.apply-card input{
    width:100%;
    padding:12px 14px;
    margin-bottom:12px;
    border-radius:12px;
    border:1px solid #cbd5e1;
    font-size:14px;
}

.apply-card input:focus{
    outline:none;
    border-color:#3b82f6;
}

/* ===== BUTTON ===== */
.apply-card .btn{
    width:100%;
    padding:14px;
    border:none;
    border-radius:26px;
    background:linear-gradient(135deg,#2563eb,#3b82f6,#60a5fa);
    color:#fff;
    font-weight:600;
    cursor:pointer;
    box-shadow:0 12px 30px rgba(59,130,246,.45);
}

.apply-card .btn:hover{
    opacity:.95;
}

/* ===== SUCCESS ===== */
.success{
    background:#dcfce7;
    color:#166534;
    padding:12px;
    border-radius:12px;
    text-align:center;
    font-size:14px;
    margin-bottom:16px;
}
</style>

<section class="apply-wrapper">
    <div class="apply-card">

        <h2>Apply for Incubation</h2>
        <p>Tell us about your startup and join our ecosystem</p>

        <?php if($success): ?>
            <div class="success">
                Application submitted successfully 🎉
            </div>
        <?php endif; ?>

        <form method="post">
            <input type="text" name="startup" placeholder="Startup Name" required>
            <input type="text" name="founder" placeholder="Founder Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="industry" placeholder="Industry">
            <input type="text" name="stage" placeholder="Startup Stage (Idea, MVP, Growth)">
            <button type="submit" class="btn">Submit Application</button>
        </form>

    </div>
</section>

<?php include "includes/footer.php"; ?>
