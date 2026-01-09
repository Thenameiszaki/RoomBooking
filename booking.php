<?php
include "session.php";
include "functions.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name'] ?? '');
    $item = $_POST['item'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';

    if ($name === "" || $item === "" || $date === "" || $time === "") {
        $error = "All fields are required!";
    } else {
        $bookings = loadBookings();

        if (isDoubleBooking($bookings, $item, $date, $time)) {
            $error = "This item is already booked for the selected time!";
        } else {
            $_SESSION['booking'] = [
                "name" => $name,
                "item" => $item,
                "date" => $date,
                "time" => $time
            ];

            header("Location: confirm.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Room Booking</title>
    <link rel="stylesheet" href="stylee.css">
</head>
<body>

<h2>Room Booking</h2>

<p style="color:red;"><?php echo $error; ?></p>

<form method="post">

    Name:<br>
    <input type="text" name="name"><br><br>

    Room:<br>
    <select name="item">
        <option value="">-- Select --</option>
        <option value="Meeting Room">Meeting Room</option>
        <option value="Computer Lab">Computer Lab</option>
        <option value="Projector">Projector</option>
    </select><br><br>

    Date:<br>
    <input type="date" name="date"><br><br>

    Time:<br>
    <select name="time">
        <option value="">-- Select --</option>
        <option value="9AM - 11AM">9AM - 11AM</option>
        <option value="11AM - 1PM">11AM - 1PM</option>
        <option value="2PM - 4PM">2PM - 4PM</option>
    </select><br><br>

    <button type="submit">Proceed</button>
</form>

</body>
</html>
