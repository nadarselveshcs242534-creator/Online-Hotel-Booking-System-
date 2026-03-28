<?php
$servername = "localhost";
$username = "root"; // Change to your MySQL username
$password = "root@123"; // Change to your MySQL password
$dbname = "hotel_booking";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create tables if they don't exist
$sql = "CREATE TABLE IF NOT EXISTS bookings (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    checkin DATE NOT NULL,
    checkout DATE NOT NULL,
    roomtype VARCHAR(30) NOT NULL,
    special_requests TEXT,
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === FALSE) {
    echo "Error creating table: " . $conn->error;
}

$sql = "CREATE TABLE IF NOT EXISTS room_prices (
    room_type VARCHAR(30) PRIMARY KEY,
    price DECIMAL(10,2) NOT NULL
)";

if ($conn->query($sql) === FALSE) {
    echo "Error creating table: " . $conn->error;
}

// Insert room prices if they don't exist
$rooms = [
    ['Deluxe', 5000],
    ['Executive', 8000],
    ['Presidential', 15000],
    ['Special Room', 12000]
];

foreach ($rooms as $room) {
    $sql = "INSERT IGNORE INTO room_prices (room_type, price) VALUES ('{$room[0]}', {$room[1]})";
    $conn->query($sql);
}
?>