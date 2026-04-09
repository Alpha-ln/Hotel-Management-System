<?php
include 'hoteldb.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rooms Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .header { background: linear-gradient(90deg, #1a237e, #3949ab); color: white; padding: 20px; }
        .container { max-width: 1200px; margin: 20px auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .room-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 20px; }
        .room-card { border: 1px solid #ddd; border-radius: 10px; padding: 20px; transition: all 0.3s; }
        .room-card:hover { box-shadow: 0 10px 20px rgba(0,0,0,0.1); transform: translateY(-5px); }
        .room-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .room-number { font-size: 1.5rem; font-weight: bold; color: #1a237e; }
        .room-status { padding: 5px 15px; border-radius: 20px; font-weight: bold; }
        .available { background: #e8f5e9; color: #2e7d32; }
        .occupied { background: #ffebee; color: #c62828; }
        .btn { display: inline-block; padding: 10px 20px; background: #3949ab; color: white; text-decoration: none; border-radius: 5px; margin-top: 10px; }
        .btn-back { background: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-door-open"></i> Hotel Rooms Management</h1>
        <a href="index.php" style="color: white; text-decoration: none;">← Back to Dashboard</a>
    </div>
    
    <div class="container">
        <h2>All Rooms</h2>
        <p>Total Rooms: 
            <?php 
            $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM Room");
            $row = mysqli_fetch_assoc($result);
            echo $row['count'];
            ?>
        </p>
        
        <div class="room-grid">
            <?php
            $sql = "SELECT r.room_no, rt.type_name, r.floor, r.ppn, r.room_status
                    FROM Room r
                    JOIN RoomType rt ON r.type_id = rt.type_id
                    ORDER BY r.room_no";
            
            $result = mysqli_query($conn, $sql);
            
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $status_class = $row['room_status'];
                    echo "<div class='room-card'>
                            <div class='room-header'>
                                <div class='room-number'>Room {$row['room_no']}</div>
                                <div class='room-status $status_class'>{$row['room_status']}</div>
                            </div>
                            <p><strong>Type:</strong> {$row['type_name']}</p>
                            <p><strong>Floor:</strong> {$row['floor']}</p>
                            <p><strong>Price per night:</strong> \${$row['ppn']}</p>
                            <a href='#' class='btn'>View Details</a>
                          </div>";
                }
            } else {
                echo "<p>No rooms found in the database.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>