<?php
include "session.php";
include "functions.php";

/* Prevent direct access */
if (!isset($_SESSION['booking'])) {
    header("Location: index.php");
    exit();
}

/* Save booking after confirmation */
if (isset($_POST['confirm'])) {
    $bookings = loadBookings();
    $bookings[] = $_SESSION['booking'];
    saveBookings($bookings);

    unset($_SESSION['booking']);
    header("Location: confirmed.php");
    exit();
}

$booking = $_SESSION['booking'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Confirm Booking</title>
    <link rel="stylesheet" href="stylee.css">
</head>
<body>

<h2>Confirm Your Booking</h2>

<p><strong>Name:</strong> <?php echo htmlspecialchars($booking['name']); ?></p>
<p><strong>Item:</strong> <?php echo htmlspecialchars($booking['item']); ?></p>
<p><strong>Date:</strong> <?php echo htmlspecialchars($booking['date']); ?></p>
<p><strong>Time:</strong> <?php echo htmlspecialchars($booking['time']); ?></p>

<form method="post">
    <button type="submit" name="confirm">Confirm Booking</button>
</form>

</body>
</html>
