<?php
include "includes/db.php";
include "includes/header.php";

// Get events
$sql = "SELECT * FROM events ORDER BY event_date ASC";
$result = $conn->query($sql);
?>
<style>
/* ===== HERO WITH VIDEO ===== */
.hero {
    position: relative;
    min-height: 90vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    color: #fff;
    padding: 0 20px;
    overflow: hidden;
}

/* YouTube video wrapper */
.hero-video {
    position: absolute;
    inset: 0;
    z-index: 1;
    overflow: hidden;
}

/* YouTube iframe */
.hero-video iframe {
    width: 100%;
    height: 100%;
    pointer-events: none;
}

/* Dark overlay */
.hero::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.55);
    z-index: 2;
}

/* Hero content */
.hero-content {
    position: relative;
    z-index: 3;
}

.hero h1 {
    font-size: clamp(22px, 5vw, 25px);
    margin-bottom: 12px;
}

.hero p {
    max-width: 620px;
    margin: auto;
    opacity: 0.85;
}

.hero .btn {
    display: inline-block;
    margin-top: 18px;
    padding: 14px 32px;
    border-radius: 30px;
       background: linear-gradient(
        135deg,
        #1f2933,
        #2b3a42,
        #4b6cb7
    );
    color: #fff;
    font-weight: 600;
    text-decoration: none;
   box-shadow: 0 10px 24px rgba(31, 41, 51, 0.35);
}
.hero-actions{
    display:flex;
    gap:14px;
    margin-top:22px;
    flex-wrap:wrap;
    justify-content:center;
}

.secondary-btn{
    background:linear-gradient(135deg,#22c55e,#16a34a);
}


/* ONLY IMAGE SIZE CHANGE — UI REMAINS SAME */
.feature-card .card-image {
    width: 100%;
    height: 170px;      /* bigger image */
    margin-bottom: 12px;
    border-radius: 12px;
    overflow: hidden;
}

.feature-card .card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;  /* keep image clean */
    border-radius: 12px;
}


/* Keep rest of your UI untouched */
</style>

<!-- ===== HERO SECTION ===== -->
<section class="hero">
    <div class="hero-video">
        <iframe 
            src="https://www.youtube.com/embed/O41Nm6l0sbY?autoplay=1&mute=1&loop=1&playlist=O41Nm6l0sbY&controls=0&showinfo=0&modestbranding=1"
            frameborder="0"
            allow="autoplay; fullscreen"
            allowfullscreen>
        </iframe>
    </div>

  <div class="hero-content">
    <h1>A modern tech incubator & co-working space for founders, builders and investors.</h1>
    <p>We Build Africa’s Mind-Blowing Tech Projects</p>

    <div class="hero-actions">
        <a href="apply.php" class="btn">Apply to Incubate</a>
        <a href="investors.php" class="btn secondary-btn">Invest in a Startup</a>
        <a href="co-working_page.php" class="btn outline-btn">Co-working Space</a>
    </div>
</div>

</section>

<!-- ===== FEATURES ===== -->
<section class="features">
    <a href="apply.php" class="feature-card">
        <div class="card-image">
            <img src="assets/images/hero-bg.jpg">
        </div>
        <h3>Incubation</h3>
        <p>We provide Engineering & Technical Support for high growth startups.</p>
    </a>

    <a href="co-working_page.php" class="feature-card">
        <div class="card-image">
            <img src="assets/images/hero-bg.jpg">
        </div>
        <h3>Co-working</h3>
        <p>Flexible workspaces built for productivity.</p>
    </a>

    <a href="events.php" class="feature-card">
        <div class="card-image">
            <img src="assets/images/hero-bg.jpg">
        </div>
        <h3>Events</h3>
        <p>Pitch days, hackathons & workshops.</p>
    </a>
</section>


<!-- ===== UPCOMING EVENTS ===== -->
<section class="cta">
    <h2 class="section-title">Upcoming Events</h2>

    <div class="events-scroll">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($event = $result->fetch_assoc()): ?>
               <div class="event-card">
    <?php if($event['image']): ?>
        <img
            src="<?= htmlspecialchars($event['image']) ?>"
            alt=""
            style="border-radius: 14px; width: 100%; display: block;"
        >
    <?php endif; ?>

    <div class="event-info">
        <h3><?= htmlspecialchars($event['title']) ?></h3>
        <p>📍 <?= htmlspecialchars($event['location']) ?></p>
        <p>💰 <?= $event['price'] > 0 ? "KES " . number_format($event['price']) : "Free" ?></p>
        <p>📅 <?= date("d M Y", strtotime($event['event_date'])) ?></p>

        <a href="event_view.php?id=<?= $event['id'] ?>" class="book-btn">
            Book Event
        </a>
    </div>
</div>

            <?php endwhile; ?>
        <?php else: ?>
            <p>No upcoming events.</p>
        <?php endif; ?>
    </div>
</section>

<?php include "includes/footer.php"; ?>
