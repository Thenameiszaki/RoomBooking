<?php
include "session.php";
include "functions.php";

if (!isset($_SESSION['admin'])) {
    header("Location: adminlogin.php");
    exit();
}

$bookings = loadBookings();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="stylee.css">
</head>
<body>

<h2>All Bookings</h2>

<table>
    <tr>
        <th>Name</th>
        <th>Item</th>
        <th>Date</th>
        <th>Time</th>
    </tr>

    <?php foreach ($bookings as $b): ?>
    <tr>
        <td><?= $b['name'] ?></td>
        <td><?= $b['item'] ?></td>
        <td><?= $b['date'] ?></td>
        <td><?= $b['time'] ?></td>
    </tr>
    <?php endforeach; ?>

</table>

<br>
<a href="logout.php">Logout</a>

</body>
</html>
