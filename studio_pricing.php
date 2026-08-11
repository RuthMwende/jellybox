<?php
include "includes/studioheader.php";
require_once "includes/db.php";

/* ===== HANDLE PRICING BOOKING ===== */
$success = "";
$error = "";
$keepModalOpen = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pricing_booking'])) {

    $bookingType = $_POST['booking_type'];
    $name  = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $date  = $_POST['date'];
    $time  = $_POST['time'];

    /* ==== CHECK SLOT ACROSS ALL BOOKINGS ==== */
    $check = $conn->prepare("
        SELECT id FROM studio_bookings 
        WHERE shoot_date = ? AND shoot_time = ?
        UNION
        SELECT id FROM studio_pricing_bookings 
        WHERE shoot_date = ? AND shoot_time = ?
        LIMIT 1
    ");

    $check->bind_param("ssss", $date, $time, $date, $time);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $error = "This date and time is already booked. Please choose another slot.";
        $keepModalOpen = true;
    } else {

        /* ==== INSERT BOOKING ==== */
        $stmt = $conn->prepare("
            INSERT INTO studio_pricing_bookings
            (booking_type, full_name, email, phone, shoot_date, shoot_time)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssssss",
            $bookingType,
            $name,
            $email,
            $phone,
            $date,
            $time
        );

        if ($stmt->execute()) {
            $success = "Booking received. We’ll contact you shortly.";
            $keepModalOpen = true; // KEEP MODAL OPEN
        } else {
            $error = "Something went wrong. Please try again.";
            $keepModalOpen = true;
        }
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
    padding: 80px 20px;
    display: flex;
    justify-content: center;
}

/* ===== PRICING GRID ===== */
.pricing-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 24px;
    max-width: 1100px;
    width: 100%;
}

/* ===== PRICING CARD ===== */
.pricing-card {
    background: #020617;
    border: 1px solid #0f172a;
    border-radius: 20px;
    padding: 26px;
    box-shadow: 0 20px 40px rgba(0,0,0,.45);
    transition: .3s;
}

.pricing-card:hover {
    transform: translateY(-6px);
}

.price {
    font-size: 28px;
    font-weight: 700;
    margin: 14px 0;
    background: linear-gradient(
        155deg,
        #1f2933,
        #2b3a42,
        #4b6cb7
    );
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.btn-primary {
    width: 100%;
    padding: 12px;
     background: linear-gradient(
        135deg,
        #1f2933,
        #2b3a42,
        #4b6cb7
    );
    color: #fff;
    border: none;
    border-radius: 14px;
    font-weight: 600;
    cursor: pointer;
}

/* ===== MODAL ===== */
.modal {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.8);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}
.modal.active { display:flex; }

.modal-card {
    background: #020617;
    width: 100%;
    max-width: 420px;
    padding: 26px;
    border-radius: 18px;
}

.modal-card input,
.modal-card button {
    width: 100%;
    padding: 12px;
    border-radius: 12px;
    border: none;
    margin-bottom: 12px;
}

.modal-card input {
    background: #0f172a;
    color: #fff;
}

.modal-card button {
    background: linear-gradient(135deg,#22c55e,#16a34a);
    font-weight: 600;
}

.close-btn {
    text-align: right;
    cursor: pointer;
    margin-bottom: 10px;
}

.success { color:#22c55e;text-align:center; }
.error { color:#f87171;text-align:center; }

/* ===== WHATSAPP ===== */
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
}
.whatsapp-float img { width:28px; }
</style>

<!-- ===== PRICING ===== -->
<section class="hero">
<div class="pricing-grid">

<div class="pricing-card">
    <h3>In-Studio Photography</h3>
    <div class="price">KES 500 / photo</div>
    <ul class="features"> <li>Professional studio lighting</li> <li>High-resolution images</li> <li>Color correction & retouching</li> <li>Perfect for portraits & branding</li> </ul>
    <button class="btn-primary" onclick="openPricingBooking('In-Studio')">Book Studio Shoot</button>
</div>

<div class="pricing-card">
    <h3>Outdoor Shoot</h3>
    <div class="price">KES 3,500 / Session</div>
    <ul class="features"> <li>Professional studio lighting</li> <li>High-resolution images</li> <li>Color correction & retouching</li> <li>Perfect for portraits & branding</li> </ul>
    <button class="btn-primary" onclick="openPricingBooking('Outdoor')">Book Outdoor Shoot</button>
</div>

<div class="pricing-card">
    <h3>Private Shoot</h3>
    <div class="price">KES 4,000 / Session</div>
    <ul class="features"> <li>On-location shooting</li> <li>Natural light photography</li> <li>Professional editing included</li> <li>Ideal for lifestyle & fashion</li> </ul>
    <button class="btn-primary" onclick="openPricingBooking('Private')">Book Private Shoot</button>
</div>

<div class="pricing-card">
    <h3>Event Coverage</h3>
    <div class="price">KES 2,000 / hour</div>
    <ul class="features"> <li>Corporate & social events</li> <li>High-volume photography</li> <li>Fast turnaround time</li> <li>Reliable event coverage</li> </ul>
    <button class="btn-primary" onclick="openPricingBooking('Event')">Book Event Coverage</button>
</div>

</div>
</section>

<!-- ===== BOOKING MODAL ===== -->
<div class="modal" id="pricingModal">
<div class="modal-card">

    <div class="close-btn" onclick="closePricing()">✕ Close</div>
    <h3 id="bookingTitle">Booking</h3>

    <?php if($success): ?><p class="success"><?= $success ?></p><?php endif; ?>
    <?php if($error): ?><p class="error"><?= $error ?></p><?php endif; ?>

    <form method="post">
        <input type="hidden" name="pricing_booking" value="1">
        <input type="hidden" name="booking_type" id="bookingType">

        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <input type="date" name="date" required>
        <input type="time" name="time" required>

        <button type="submit">Confirm Booking</button>
    </form>
</div>
</div>

<a href="https://wa.me/254710549195" class="whatsapp-float" target="_blank">
<img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg">
</a>

<script>
function openPricingBooking(type){
    document.getElementById('pricingModal').classList.add('active');
    document.getElementById('bookingType').value = type;
    document.getElementById('bookingTitle').innerText = type + " Booking";
}
function closePricing(){
    document.getElementById('pricingModal').classList.remove('active');
}
</script>

<?php if($keepModalOpen): ?>
<script>
document.addEventListener("DOMContentLoaded", () => {
    document.getElementById('pricingModal').classList.add('active');
});
</script>
<?php endif; ?>

<?php include "includes/studiofooter.php"; ?>
