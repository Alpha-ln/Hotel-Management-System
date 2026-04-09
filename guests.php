<?php
include 'hoteldb.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Guests Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .header { background: linear-gradient(90deg, #1a237e, #3949ab); color: white; padding: 20px; }
        .container { max-width: 1200px; margin: 20px auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #3949ab; color: white; padding: 15px; text-align: left; }
        td { padding: 12px 15px; border-bottom: 1px solid #e0e0e0; }
        tr:hover { background: #f5f5f5; }
        .btn { display: inline-block; padding: 8px 15px; background: #3949ab; color: white; text-decoration: none; border-radius: 5px; }
        .btn-back { background: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-user-friends"></i> Guests Management</h1>
        <a href="index.php" style="color: white; text-decoration: none;">← Back to Dashboard</a>
    </div>
    
    <div class="container">
        <h2>All Guests</h2>
        <a href="add_guest.php" class="btn" style="margin-bottom: 20px;">
            <i class="fas fa-user-plus"></i> Add New Guest
        </a>
        
        <table>
            <thead>
                <tr>
                    <th>Guest ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Bookings</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT g.*, COUNT(b.booking_id) as booking_count
                        FROM Guest g
                        LEFT JOIN Booking b ON g.guest_id = b.guest_id
                        GROUP BY g.guest_id
                        ORDER BY g.last_name, g.first_name";
                
                $result = mysqli_query($conn, $sql);
                
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>#{$row['guest_id']}</td>
                                <td>{$row['first_name']} {$row['last_name']}</td>
                                <td>{$row['email']}</td>
                                <td>{$row['phone']}</td>
                                <td>{$row['booking_count']} booking(s)</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align: center; padding: 20px;'>No guests found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>