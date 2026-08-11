<?php
session_start();
require_once __DIR__ . "/includes/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid event");
}

$event_id = (int) $_GET['id'];

$q = $conn->query("SELECT * FROM events WHERE id = $event_id");

if (!$q || $q->num_rows !== 1) {
    die("Event not found");
}

$e = $q->fetch_assoc();
$isFull = ((int)$e['slots_available'] <= 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($e['title']) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
.modal-overlay{
    position:fixed; inset:0;
    background:rgba(0,0,0,.6);
    display:flex; align-items:center; justify-content:center;
    z-index:9999;
}
.modal-card{
    width:95%; max-width:420px;
    background:#fff;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 25px 60px rgba(0,0,0,.35);
}
.modal-card img{
    width:100%; height:220px; object-fit:cover;
}
.modal-body{padding:20px;}
.modal-body h2{margin:0 0 6px;}
.modal-body p{font-size:14px; margin:6px 0;}
.price{font-weight:700; margin-top:8px;}
.status{
    display:inline-block;
    padding:6px 12px;
    border-radius:14px;
    font-size:13px;
    margin-top:8px;
}
.available{background:#e0f2fe;color:#0369a1;}
.full{background:#fee2e2;color:#b91c1c;}
select,input{
    width:100%;
    padding:10px;
    margin-top:10px;
    border-radius:10px;
    border:1px solid #ddd;
}
.book-btn{
    width:100%;
    margin-top:14px;
    padding:12px;
    border:none;
    border-radius:22px;
    background:linear-gradient(135deg,#020617,#1e293b,#3b82f6);
    color:#fff;
    font-weight:600;
    cursor:pointer;
}
.book-btn:disabled{
    background:#cbd5e1;
    cursor:not-allowed;
}
.close-btn{
    position:absolute;
    top:14px;
    right:18px;
    font-size:22px;
    color:#fff;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="modal-overlay">
    <span class="close-btn" onclick="window.history.back()">×</span>

    <div class="modal-card">

        <?php if ($e['image']): ?>
            <img src="<?= htmlspecialchars($e['image']) ?>">
        <?php endif; ?>

        <div class="modal-body">
            <h2><?= htmlspecialchars($e['title']) ?></h2>
            <p><?= htmlspecialchars($e['description']) ?></p>
            <p>📅 <?= date("d M Y", strtotime($e['event_date'])) ?></p>

            <p class="price">
                💰 <?= $e['price'] > 0 ? "KES ".number_format($e['price']) : "Free Event" ?>
            </p>

            <span class="status <?= $isFull ? 'full' : 'available' ?>">
                <?= $isFull ? "Fully Booked" : "Slots Available: ".$e['slots_available'] ?>
            </span>

            <?php if (!$isFull): ?>
            <!-- SAME FLOW AS EVENTS PAGE -->
            <form id="bookingForm">
                <input type="hidden" id="eventId" value="<?= $e['id'] ?>">
                <input type="hidden" id="amount" value="<?= $e['price'] ?>">

                <input type="text" placeholder="Full Name" required>
                <input type="email" placeholder="Email" required>
                <input type="tel" placeholder="Phone Number" required>

                <select id="donationMethod" required>
                    <option value="">Choose Payment Method</option>
                    <option value="wallet">Wallet Yangu</option>
                    <option value="paypal">PayPal</option>
                    <option value="card">Card</option>
                </select>

                <button class="book-btn">Proceed</button>
            </form>
            <?php endif; ?>

        </div>
    </div>
</div>

<script>
document.getElementById("bookingForm")?.addEventListener("submit", function(e){
    e.preventDefault();

    const method = document.getElementById("donationMethod").value;
    const amount = document.getElementById("amount").value;
    const title  = <?= json_encode($e['title']) ?>;

    if(!method){
        alert("Select payment method");
        return;
    }

    if(method === "wallet"){
        document.getElementById("promptAmount").value = amount;
        document.getElementById("promptPurpose").value = "Event Booking: " + title;
        openPromptModal(); // existing Wallet Yangu logic
        return;
    }

    alert("Payment method coming soon");
});
</script>

</body>
</html>
