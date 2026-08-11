<?php
include "includes/db.php";
include "includes/header.php";

$result = $conn->query("
    SELECT id, title, description, image, event_date, price, slots_available
    FROM events 
    WHERE status='active'
    ORDER BY event_date ASC
");
?>

<style>
/* ===== PAGE ===== */
.page-title {
    text-align: center;
    font-size: 28px;
    margin: 40px 0 20px;
}
/* ===== EVENTS GRID ===== */
.events-grid {
    max-width: 1200px;
    margin: auto;
    padding: 20px;
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(260px,1fr));
    gap: 22px;
}
/* ===== EVENT CARD ===== */
.event-card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 14px 35px rgba(0,0,0,.12);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: .3s ease;
}
.event-card:hover { transform: translateY(-6px); }
.event-card img {
    width: 100%;
    height: 170px;
    object-fit: cover;
}
.event-body { padding: 18px; flex: 1; }
.event-body h3 { font-size: 18px; margin-bottom: 8px; }
.event-body p { font-size: 14px; opacity: .85; margin-bottom: 6px; }
.price { font-weight: 600; margin-top: 8px; }
/* ===== BUTTON ===== */
.book-btn {
    margin-top: 12px;
    padding: 10px 18px;
    border-radius: 22px;
    border: none;
    cursor: pointer;
    background: linear-gradient(135deg,#0f172a,#1e293b,#3b82f6);
    color: #fff;
    font-size: 14px;
    box-shadow: 0 8px 18px rgba(59,130,246,.45);
}
</style>

<h2 class="page-title">Upcoming Events</h2>

<div class="events-grid">
<?php while ($e = $result->fetch_assoc()): 

    // ✅ SLOT FIX (ONLY CHANGE)
    $slots = isset($e['slots_available']) && $e['slots_available'] !== ''
        ? (int)$e['slots_available']
        : 0;
?>
<div class="event-card"
     onclick="openEvent(<?= $e['id'] ?>)"
     role="button"
     tabindex="0">

    <?php if ($e['image']): ?>
        <img
            src="<?= htmlspecialchars($e['image']) ?>"
            alt="<?= htmlspecialchars($e['title']) ?>"
            style="border-radius: 14px; width: 100%; display: block;"
        >
    <?php endif; ?>

    <div class="event-body">
        <h3><?= htmlspecialchars($e['title']) ?></h3>
        <p><?= htmlspecialchars($e['description']) ?></p>
        <p>📅 <?= date("d M Y", strtotime($e['event_date'])) ?></p>

        <p class="price">
            💰 <?= $e['price'] > 0 ? "KES " . number_format($e['price']) : "Free" ?>
        </p>

        <!-- ✅ FIXED SLOT DISPLAY -->
        <p>Slots Available: <?= $slots ?></p>

        <button class="book-btn"
                onclick="event.stopPropagation();"
                data-id="<?= $e['id'] ?>"
                data-title="<?= htmlspecialchars($e['title']) ?>"
                data-price="<?= $e['price'] ?>">
            Book Slot
        </button>
    </div>
</div>

<?php endwhile; ?>
</div>

<script>
function openEvent(eventId) {
    window.location.href = "event_view.php?id=" + eventId;
}
</script>

<?php include "includes/footer.php"; ?>
