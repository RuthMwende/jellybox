<?php
include "includes/db.php";
include "includes/header.php";

// Fetch coworking packages
$packages = $conn->query("SELECT * FROM coworking_packages WHERE status='active'");

// Fetch admin bookings (if admin view)
$bookings = [];
if(isset($_SESSION['admin_logged_in'])){
    $bookings = $conn->query("
        SELECT id, package_name, duration, full_name, email, phone, amount, payment_method, status, created_at 
        FROM coworking_bookings 
        ORDER BY created_at DESC
    ");
}
?>

<style>
/* ===== PAGE WRAPPER ===== */
.coworking-section { max-width: 1200px; margin:auto; padding:50px 16px; }
.package-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:24px; }
.package-card { background: linear-gradient(135deg, #0f2027, #203a43, #2c5364); color:#fff; border-radius:18px; padding:28px 22px; box-shadow:0 18px 40px rgba(0,0,0,.25); transition: transform .3s ease; }
.package-card:hover { transform: translateY(-6px); }
.package-card h3 { font-size:20px; margin-bottom:10px; }
.package-card p { font-size:14px; opacity:.9; line-height:1.6; }
.price { margin:16px 0; font-weight:600; }
.price span { display:block; font-size:14px; opacity:.9; }

/* ===== BUTTON ===== */
.buy-btn { display:inline-block; margin-top:14px; padding:10px 22px; border-radius:24px; background:linear-gradient(135deg,#ff512f,#dd2476); color:#fff; font-size:14px; font-weight:600; box-shadow:0 10px 25px rgba(221,36,118,.35); border:none; cursor:pointer; }

/* ===== MODAL ===== */
.modal-overlay { position:fixed; inset:0; background:rgba(0,0,0,.6); display:none; align-items:center; justify-content:center; z-index:999; }
.modal { background:#fff; width:100%; max-width:420px; border-radius:18px; padding:24px; box-shadow:0 25px 60px rgba(0,0,0,.35); }
.modal h3 { margin-bottom:14px; }
.modal input, .modal select { width:100%; padding:12px; margin-bottom:12px; border-radius:12px; border:1px solid #ddd; }
.modal .buy-btn { width:100%; text-align:center; }
.close-btn { text-align:right; font-size:14px; cursor:pointer; color:#888; }

/* ===== WALLET YANGU APP CARD ===== */
#qrPromptAppCard { display:none; position:fixed; top:50%; left:50%; transform:translate(-50%,-50%); z-index:1200; background:#fff; border-radius:18px; padding:20px; max-width:420px; width:90%; box-shadow:0 25px 60px rgba(0,0,0,.35); text-align:center; }
#qrPromptAppCard input { width:100%; padding:10px; margin-bottom:10px; border-radius:10px; border:1px solid #ccc; text-align:center; }

/* ===== MOBILE ===== */
@media(max-width:480px){ .modal{ margin:0 12px; } }
</style>

<section class="coworking-section">
    <div class="package-grid">
        <?php while($p = $packages->fetch_assoc()): ?>
        <div class="package-card">
            <h3><?= htmlspecialchars($p['name']) ?></h3>
            <p><?= htmlspecialchars($p['description']) ?></p>
            <div class="price">
                <span>KES <?= number_format($p['day_price']) ?> / day</span>
                <span>KES <?= number_format($p['month_price']) ?> / month</span>
            </div>
            <button class="buy-btn" onclick="openModal('<?= htmlspecialchars($p['name']) ?>')">Buy Package</button>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<!-- ===== MODAL ===== -->
<div class="modal-overlay" id="modal">
    <div class="modal">
        <div class="close-btn" onclick="closeModal()">✕ Close</div>

        <h3 id="packageName">Package</h3>

        <form id="coworkingForm">
            <input type="hidden" id="packageInput" name="package">

            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="tel" name="phone" placeholder="Phone Number" required>

            <select id="duration" name="duration" required>
                <option value="">Select Duration</option>
                <option value="day">Per Day</option>
                <option value="month">Per Month</option>
            </select>

            <select id="paymentMethod" name="payment_method" required>
                <option value="">Payment Method</option>
                <option value="wallet">Wallet Yangu</option>
                <option value="paypal">PayPal</option>
            </select>

            <input type="hidden" id="amountInput" name="amount">

            <button class="buy-btn" type="submit">Proceed to Payment</button>
        </form>
    </div>
</div>

<!-- ===== WALLET YANGU APP CARD ===== -->
<div id="qrPromptAppCard">
    <h3>Wallet Yangu Prompt Pay</h3>
    <span class="close-btn" id="closePromptBtn">&times;</span>
    <div id="qr-prompt-reader" style="display:none; margin:10px auto;"></div>
    <button id="startScanBtn" class="buy-btn">Scan QR Code</button>
    <button id="scanPromptAgainBtn" class="buy-btn" style="margin-top:10px; display:none;">Scan Again</button>
    <input type="email" id="promptQrData" placeholder="Recipient email (or scanned QR)">
    <input type="number" id="promptAmount" placeholder="Amount (KES)">
    <input type="hidden" id="promptPurpose">
    <button class="buy-btn" id="promptSubmitBtn">Send Prompt Payment</button>
    <div id="promptResponseMsg" style="margin-top:10px;"></div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
// ===== MODAL HANDLERS =====
function openModal(packageName){
    document.getElementById("modal").style.display="flex";
    document.getElementById("packageName").innerText = packageName;
    document.getElementById("packageInput").value = packageName;
}
function closeModal(){ document.getElementById("modal").style.display="none"; }

// ===== COWORKING FORM =====
const form = document.getElementById('coworkingForm');
form.addEventListener('submit', function(e){
    e.preventDefault();

    const packageName = document.getElementById('packageInput').value;
    const duration = document.getElementById('duration').value;
    const email = form.email.value;
    const full_name = form.full_name.value;
    const phone = form.phone.value;
    const method = document.getElementById('paymentMethod').value;

    // Determine amount based on duration
    let amount = 0;
    <?php
    // Fetch prices for JS
    $prices = [];
    $res = $conn->query("SELECT name, day_price, month_price FROM coworking_packages");
    while($row=$res->fetch_assoc()){ $prices[$row['name']] = ['day'=>$row['day_price'],'month'=>$row['month_price']]; }
    ?>
    const prices = <?= json_encode($prices) ?>;
    amount = prices[packageName][duration];
    document.getElementById('amountInput').value = amount;

    if(!duration){ alert('Select duration'); return; }
    if(!method){ alert('Select payment method'); return; }

    if(method === 'wallet'){
        document.getElementById('promptAmount').value = amount;
        document.getElementById('promptPurpose').value = `${packageName} (${duration})`;
        document.getElementById('promptQrData').value = email;

        document.getElementById('qrPromptAppCard').style.display = 'block';
        document.getElementById('modal').style.display = 'none';
        return;
    }

    if(method === 'paypal'){
        alert('PayPal integration goes here'); 
        // After successful payment, AJAX POST to save booking automatically
        return;
    }
});

// ===== WALLET YANGU HANDLERS =====
const qrPromptAppCard = document.getElementById('qrPromptAppCard');
const closePromptBtn = document.getElementById('closePromptBtn');
const startScanBtn = document.getElementById('startScanBtn');
const scanPromptAgainBtn = document.getElementById('scanPromptAgainBtn');
const qrPromptReader = document.getElementById('qr-prompt-reader');
const promptSubmitBtn = document.getElementById('promptSubmitBtn');
const promptResponseMsg = document.getElementById('promptResponseMsg');
const promptQrDataField = document.getElementById('promptQrData');

let html5PromptQrCode = null;

// Open scanner
startScanBtn.addEventListener('click', startScan);
scanPromptAgainBtn.addEventListener('click', startScan);

function startScan(){
    qrPromptReader.style.display='block';
    startScanBtn.style.display='none';
    scanPromptAgainBtn.style.display='none';
    html5PromptQrCode = new Html5Qrcode("qr-prompt-reader");
    html5PromptQrCode.start(
        {facingMode:"environment"}, 
        {fps:10, qrbox:250},
        (decodedText)=>{
            try{
                const data = JSON.parse(decodedText);
                if(data.email_address) promptQrDataField.value = data.email_address;
                promptResponseMsg.innerText = "QR scanned successfully!";
            }catch(e){
                promptQrDataField.value = decodedText;
                promptResponseMsg.innerText = "QR scanned successfully!";
            }
            html5PromptQrCode.stop().then(()=>{ qrPromptReader.style.display='none'; scanPromptAgainBtn.style.display='block'; });
        },
        (err)=>{}
    ).catch(err=>{ promptResponseMsg.innerText = "Camera not accessible."; });
}

// Close Wallet modal
closePromptBtn.addEventListener('click', ()=>{ qrPromptAppCard.style.display='none'; });

// Send Wallet Yangu Payment
promptSubmitBtn.addEventListener('click', ()=>{
    const to_email = promptQrDataField.value;
    const amount = document.getElementById('promptAmount').value;
    const purpose = document.getElementById('promptPurpose').value;

    if(!to_email || !amount){ alert('Fill all fields'); return; }

    // AJAX to backend (wallet_first.php) for payment request
    const formData = new FormData();
    formData.append('to_email', to_email);
    formData.append('amount', amount);
    formData.append('purpose', purpose);

    fetch('wallet_first.php',{method:'POST', body:formData})
    .then(res=>res.json())
    .then(data=>{
        promptResponseMsg.innerText = data.message;
        if(data.success){
            // Auto-save booking after payment
            fetch('save_coworking_booking.php',{
                method:'POST',
                body:JSON.stringify({
                    package: document.getElementById('packageInput').value,
                    duration: document.getElementById('duration').value,
                    full_name: form.full_name.value,
                    email: to_email,
                    phone: form.phone.value,
                    amount: amount,
                    payment_method: 'wallet',
                    status: 'paid'
                }),
                headers:{'Content-Type':'application/json'}
            });
        }
    }).catch(err=>{ promptResponseMsg.innerText='Error sending payment request'; });
});
</script>

<?php if(isset($_SESSION['admin_logged_in'])): ?>
<section class="coworking-admin-section">
    <h2>All Bookings</h2>
    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Package</th>
                <th>Duration</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Amount</th>
                <th>Payment Method</th>
                <th>Status</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
        <?php while($b = $bookings->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($b['package_name']) ?></td>
                <td><?= htmlspecialchars($b['duration']) ?></td>
                <td><?= htmlspecialchars($b['full_name']) ?></td>
                <td><?= htmlspecialchars($b['email']) ?></td>
                <td><?= htmlspecialchars($b['phone']) ?></td>
                <td><?= number_format($b['amount']) ?></td>
                <td><?= htmlspecialchars($b['payment_method']) ?></td>
                <td><?= htmlspecialchars($b['status']) ?></td>
                <td><?= $b['created_at'] ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</section>
<?php endif; ?>

<?php include "includes/footer.php"; ?>
