<?php
include 'hoteldb.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bookings Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .header { background: linear-gradient(90deg, #1a237e, #3949ab); color: white; padding: 20px; }
        .container { max-width: 1200px; margin: 20px auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #3949ab; color: white; padding: 15px; text-align: left; }
        td { padding: 12px 15px; border-bottom: 1px solid #e0e0e0; }
        .status { padding: 5px 15px; border-radius: 20px; font-weight: bold; }
        .confirmed { background: #e3f2fd; color: #1565c0; }
        .pending { background: #fff3e0; color: #ef6c00; }
        .cancelled { background: #ffebee; color: #c62828; }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-calendar-alt"></i> Bookings Management</h1>
        <a href="index.php" style="color: white; text-decoration: none;">← Back to Dashboard</a>
    </div>
    
    <div class="container">
        <h2>All Bookings</h2>
        <a href="add_booking.php" class="btn" style="background: #3949ab; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 20px;">
            <i class="fas fa-plus-circle"></i> New Booking
        </a>
        
        <table>
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Guest Name</th>
                    <th>Room No</th>
                    <th>Booking Date</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT b.*, g.first_name, g.last_name
                        FROM Booking b
                        JOIN Guest g ON b.guest_id = g.guest_id
                        ORDER BY b.booking_date DESC";
                
                $result = mysqli_query($conn, $sql);
                
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $status_class = strtolower($row['booking_status']);
                        echo "<tr>
                                <td>#{$row['booking_id']}</td>
                                <td>{$row['first_name']} {$row['last_name']}</td>
                                <td>Room {$row['room_no']}</td>
                                <td>{$row['booking_date']}</td>
                                <td>{$row['check_in']}</td>
                                <td>{$row['check_out']}</td>
                                <td>\${$row['total_amount']}</td>
                                <td><span class='status $status_class'>{$row['booking_status']}</span></td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='8' style='text-align: center; padding: 20px;'>No bookings found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>