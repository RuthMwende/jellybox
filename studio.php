<?php
include "includes/studioheader.php";
require_once "includes/db.php";



/* ===== HANDLE STUDIO TOUR BOOKING ===== */
$tourSuccess = "";
$tourError = "";
$keepTourCard = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_tour'])) {

    $name  = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $date  = $_POST['tour_date'];
    $time  = $_POST['tour_time'];

    $stmt = $conn->prepare("
        INSERT INTO studio_tour_bookings 
        (full_name, email, phone, tour_date, tour_time)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->bind_param("sssss", $name, $email, $phone, $date, $time);

    if ($stmt->execute()) {
        $tourSuccess = "Tour booked successfully. We'll contact you soon.";
        $keepTourCard = true; // keep card open
    } else {
        $tourError = "Error saving tour booking.";
        $keepTourCard = true;
    }
}


?>

<style>
/* ===== GLOBAL DARK MODE ===== */
body {
    background: #020617;
    color: #e5e7eb;
    font-family: Inter, system-ui, sans-serif;
}

/* ===== HERO ===== */
.hero {
    position: relative;
    min-height: 90vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    overflow: hidden;
    color: #fff;
}

.hero-video {
    position: absolute;
    inset: 0;
    z-index: 1;
}

.hero-video iframe {
    width: 100%;
    height: 100%;
    pointer-events: none;
}

.hero::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.55);
    z-index: 2;
}

.hero-content {
    position: relative;
    z-index: 3;
    padding: 0 20px;
}

.hero h1 {
    font-size: clamp(25px,5vw,35px);
    margin-bottom: 12px;
    background: linear-gradient(135deg,#e5e7eb,#9ca3af,#ffffff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-shadow: 0 4px 20px rgba(255,255,255,.15),0 2px 8px rgba(0,0,0,.6);
    letter-spacing: .6px;
    font-weight: 700;
}

.hero-actions {
    display: flex;
    gap: 14px;
    margin-top: 22px;
    justify-content: center;
    flex-wrap: wrap;
}

.hero p2 {
    display: block;
    margin-top: 6px;
    opacity: .85;
    font-size: 14px;
}

/* ===== MODALS / APP CARDS ===== */
.modal, .app-card {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: #020617;
    color: #fff;
    width: 100%;
    max-width: 420px;
    padding: 26px;
    border-radius: 18px;
    box-shadow: 0 25px 60px rgba(0,0,0,.6);
    z-index: 9999;
    display: none;
}

.modal.active, .app-card.active {
    display: block;
}

.modal-card h3, .app-card h3 {
    margin-bottom: 14px;
}

.modal-card input, .modal-card select, .modal-card button,
.app-card input, .app-card select, .app-card button {
    width: 100%;
    padding: 12px;
    border-radius: 12px;
    border: none;
    margin-bottom: 12px;
    font-size: 14px;
    background: #0f172a;
    color: #fff;
}

.modal-card button, .app-card button {
    background: linear-gradient(135deg,#22c55e,#16a34a);
    font-weight: 600;
    cursor: pointer;
}

.close-btn {
    text-align: right;
    font-size: 18px;
    color: #94a3b8;
    cursor: pointer;
    margin-bottom: 10px;
}

.success { color: #22c55e; text-align: center; }
.error { color: #f87171; text-align: center; }

/* ===== WHATSAPP BUTTON ===== */
.whatsapp-float {
    position: fixed;
    bottom: 18px;
    right: 18px;
    width: 56px;
    height: 56px;
    background: #25d366;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    box-shadow: 0 12px 30px rgba(0,0,0,.35);
}

.whatsapp-float img {
    width: 28px;
}

@media (max-width:480px){
    .whatsapp-float{bottom:14px;right:14px;}
}

.form-group{margin-bottom:12px;}
.form-group input, .form-group select{width:100%;padding:10px;border-radius:10px;border:1px solid #ccc;}
.btn-primary{width:100%;padding:12px;background:#0ea5e9;color:#fff;border:none;border-radius:12px;font-weight:bold;}
</style>

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="hero-video">
        <iframe
            src="https://www.youtube.com/embed/-TJaryiiVkY?autoplay=1&mute=1&loop=1&controls=0&playsinline=1&playlist=-TJaryiiVkY"
            frameborder="0"
            allow="autoplay; fullscreen"
            allowfullscreen>
        </iframe>
    </div>

    <div class="hero-content">
        <h1>JellyBox Studio</h1>

        <div class="hero-actions">
            <a href="studio_pricing.php" class="btn">Book Shoot</a>
            <a href="javascript:void(0)" class="btn" onclick="openTourBooking()">Studio Tour</a>
        </div>

        <p2>Malindi Lamu Rd, Opposite Sea View Resort.</p2>
    </div>
</section>



<!-- ===== STUDIO TOUR BOOKING APP CARD ===== -->
<div class="app-card" id="tourBookingCard">
    <div class="app-card-header">
        <h3>Studio Tour Booking</h3>
        <span class="close-btn" onclick="closeTourBooking()">&times;</span>
    </div>

   <form method="post">
    <input type="hidden" name="book_tour" value="1">

    <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="full_name" required>
    </div>
    <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" required>
    </div>
    <div class="form-group">
        <label>Phone Number</label>
        <input type="tel" name="phone" required>
    </div>
    <div class="form-group">
        <label>Preferred Date</label>
        <input type="date" name="tour_date" required>
    </div>
    <div class="form-group">
        <label>Preferred Time</label>
        <input type="time" name="tour_time" required>
    </div>

    <button type="submit" class="btn-primary">Book Tour</button>

    <?php if($tourSuccess): ?><p class="success"><?= $tourSuccess ?></p><?php endif; ?>
    <?php if($tourError): ?><p class="error"><?= $tourError ?></p><?php endif; ?>
</form>

</div>

<!-- ===== WHATSAPP BUTTON ===== -->
<a href="https://wa.me/254710549195" class="whatsapp-float" target="_blank">
    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp">
</a>

<script>

/* ===== Studio Tour App Card Functions ===== */
function openTourBooking(){
    document.getElementById("tourBookingCard").classList.add("active");
}
function closeTourBooking(){
    document.getElementById("tourBookingCard").classList.remove("active");
}
    
    /* ===== Keep tour card open if booking success/error ===== */
<?php if(!empty($keepTourCard)): ?>
document.addEventListener("DOMContentLoaded",()=>{ openTourBooking(); });
<?php endif; ?>

</script>

<?php include "includes/studiofooter.php"; ?>
