<?php
include "includes/db.php";
include "includes/header.php";

$event_id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $stmt = $conn->prepare("INSERT INTO event_bookings (event_id, full_name, email, phone, payment_status) VALUES (?, ?, ?, ?, 'pending')");
    $stmt->bind_param("isss", $event_id, $name, $email, $phone);
    $stmt->execute();

    echo "<p class='success'>Booking successful. Payment instructions will follow.</p>";
}
?>

<h2>Book Event</h2>

<form method="post">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="phone" placeholder="Phone Number" required>
    <button type="submit" class="btn">Confirm Booking</button>
</form>

<?php include "includes/footer.php"; ?>
