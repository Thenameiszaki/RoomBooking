<?php

function loadBookings() {
    if (!file_exists("data/bookings.json")) {
        file_put_contents("data/bookings.json", json_encode([]));
    }
    return json_decode(file_get_contents("data/bookings.json"), true);
}

function saveBookings($bookings) {
    file_put_contents("data/bookings.json", json_encode($bookings, JSON_PRETTY_PRINT));
}

function isDoubleBooking($bookings, $item, $date, $time) {
    foreach ($bookings as $b) {
        if ($b['item'] == $item && $b['date'] == $date && $b['time'] == $time) {
            return true;
        }
    }
    return false;
}
