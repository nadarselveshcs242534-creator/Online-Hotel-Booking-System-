<?php
include 'db_connect.php';

// Get parameters from URL
$name = htmlspecialchars($_GET['name'] ?? '');
$email = htmlspecialchars($_GET['email'] ?? '');
$checkin = htmlspecialchars($_GET['checkin'] ?? '');
$checkout = htmlspecialchars($_GET['checkout'] ?? '');
$roomtype = htmlspecialchars($_GET['roomtype'] ?? '');
$nights = intval($_GET['nights'] ?? 0);
$price = floatval($_GET['price'] ?? 0);
$total = floatval($_GET['total'] ?? 0);

// Format dates
$checkin_date = date("F j, Y", strtotime($checkin));
$checkout_date = date("F j, Y", strtotime($checkout));

// Generate download file content
$download_content = "LUXURY STAYS - BOOKING CONFIRMATION\n";
$download_content .= "===================================\n\n";
$download_content .= "Guest Name: $name\n";
$download_content .= "Email: $email\n";
$download_content .= "Room Type: $roomtype Suite\n";
$download_content .= "Check-in Date: $checkin_date\n";
$download_content .= "Check-out Date: $checkout_date\n";
$download_content .= "Duration: $nights nights\n";
$download_content .= "Price per night: ₹" . number_format($price, 2) . "\n";
$download_content .= "Total Amount: ₹" . number_format($total, 2) . "\n\n";
$download_content .= "Thank you for choosing Luxury Stays!\n";
$download_content .= "We look forward to serving you.";

// Create filename
$filename = preg_replace('/[^A-Za-z0-9_]/', '_', $name) . "_" . preg_replace('/[^A-Za-z0-9_]/', '_', $roomtype) . ".txt";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation | Luxury Stays</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Booking Confirmed!</h1>
            <p>Thank you for choosing Luxury Stays</p>
        </header>

        <div class="confirmation-details">
            <div class="confirmation-card">
                <div class="confirmation-header">
                    <h2><i class="fas fa-check-circle"></i> Your booking is confirmed</h2>
                    <p>We've sent the details to <?php echo $email; ?></p>
                </div>
                
                <div class="confirmation-body">
                    <div class="detail-row">
                        <span class="detail-label">Name:</span>
                        <span class="detail-value"><?php echo $name; ?></span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Room Type:</span>
                        <span class="detail-value"><?php echo $roomtype; ?> Suite</span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Check-in:</span>
                        <span class="detail-value"><?php echo $checkin_date; ?></span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Check-out:</span>
                        <span class="detail-value"><?php echo $checkout_date; ?></span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Duration:</span>
                        <span class="detail-value"><?php echo $nights; ?> nights</span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Price per night:</span>
                        <span class="detail-value">₹<?php echo number_format($price, 2); ?></span>
                    </div>
                    
                    <div class="detail-row total">
                        <span class="detail-label">Total Amount:</span>
                        <span class="detail-value">₹<?php echo number_format($total, 2); ?></span>
                    </div>
                </div>
                
                <div class="confirmation-footer">
                    <p>We're preparing something special for your stay <i class="fas fa-heart"></i></p>
                    <div class="button-group">
                        <a href="index.html" class="btn-back">Book Another Room</a>
                        <button id="downloadBtn" class="btn-download">Download Details</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('downloadBtn').addEventListener('click', function() {
            const content = `<?php echo addslashes($download_content); ?>`;
            const filename = `<?php echo $filename; ?>`;
            
            const element = document.createElement('a');
            element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(content));
            element.setAttribute('download', filename);
            
            element.style.display = 'none';
            document.body.appendChild(element);
            
            element.click();
            
            document.body.removeChild(element);
        });
    </script>

    <style>
        .confirmation-details {
            max-width: 800px;
            margin: 0 auto 40px;
        }
        
        .confirmation-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .confirmation-header {
            background: linear-gradient(45deg, #ff6b6b, #794afa);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .confirmation-header h2 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 10px;
            font-size: 1.8rem;
        }
        
        .confirmation-header i {
            margin-right: 10px;
        }
        
        .confirmation-body {
            padding: 30px;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        
        .detail-row.total {
            border-top: 2px solid #794afa;
            border-bottom: none;
            margin-top: 20px;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .detail-label {
            color: #453c5c;
            font-weight: 600;
        }
        
        .detail-value {
            color: #ff6b6b;
            font-weight: 600;
        }
        
        .confirmation-footer {
            padding: 20px 30px;
            background: #f8f9fa;
            text-align: center;
            border-top: 1px solid #eee;
        }
        
        .confirmation-footer p {
            margin-bottom: 20px;
            color: #453c5c;
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
        }
        
        .btn-back, .btn-download {
            display: inline-block;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .btn-back {
            background: #453c5c;
            color: white;
        }
        
        .btn-download {
            background: #4CAF50;
            color: white;
        }
        
        .btn-back:hover {
            background: #794afa;
            transform: translateY(-3px);
        }
        
        .btn-download:hover {
            background: #45a049;
            transform: translateY(-3px);
        }
    </style>
</body>
</html>