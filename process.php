<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone']));
    $checkin = htmlspecialchars(trim($_POST['checkin']));
    $checkout = htmlspecialchars(trim($_POST['checkout']));
    $roomtype = htmlspecialchars(trim($_POST['roomtype']));
    $special = htmlspecialchars(trim($_POST['special']));

    // Get room price
    $price_sql = "SELECT price FROM room_prices WHERE room_type = ?";
    $stmt = $conn->prepare($price_sql);
    $stmt->bind_param("s", $roomtype);
    $stmt->execute();
    $price_result = $stmt->get_result();
    $price_row = $price_result->fetch_assoc();
    $price = $price_row['price'];
    
    // Calculate total nights and amount
    $checkin_date = new DateTime($checkin);
    $checkout_date = new DateTime($checkout);
    $interval = $checkin_date->diff($checkout_date);
    $nights = $interval->days;
    $total_amount = $nights * $price;

    // Insert booking into database
    $sql = "INSERT INTO bookings (name, email, phone, checkin, checkout, roomtype, special_requests) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $name, $email, $phone, $checkin, $checkout, $roomtype, $special);
    
    if ($stmt->execute()) {
        // Redirect to display page with booking details
        header("Location: display.php?name=" . urlencode($name) . 
               "&email=" . urlencode($email) . 
               "&checkin=" . urlencode($checkin) . 
               "&checkout=" . urlencode($checkout) . 
               "&roomtype=" . urlencode($roomtype) . 
               "&nights=" . $nights . 
               "&price=" . $price . 
               "&total=" . $total_amount);
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    
    $stmt->close();
    $conn->close();
}
?>