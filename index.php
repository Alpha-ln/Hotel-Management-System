<?php
include("hoteldb.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        header {
            background: linear-gradient(90deg, #1a237e, #3949ab);
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            padding: 30px;
            background: #f8f9fa;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: #3949ab;
        }
        
        .stat-card h3 {
            font-size: 2.5rem;
            color: #1a237e;
            margin: 10px 0;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            padding: 30px;
        }
        
        .menu-card {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
        }
        
        .menu-card:hover {
            border-color: #3949ab;
            background: #f0f4ff;
            transform: scale(1.05);
        }
        
        .menu-card i {
            font-size: 2rem;
            color: #3949ab;
            margin-bottom: 15px;
        }
        
        .recent-table {
            margin: 30px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: #3949ab;
            color: white;
            padding: 15px;
            text-align: left;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        tr:hover {
            background: #f5f5f5;
        }
        
        .status {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }
        
        .available { background: #e8f5e9; color: #2e7d32; }
        .occupied { background: #ffebee; color: #c62828; }
        .confirmed { background: #e3f2fd; color: #1565c0; }
        .pending { background: #fff3e0; color: #ef6c00; }
        
        footer {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            color: #666;
            border-top: 1px solid #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-hotel"></i> Hotel Management System</h1>
            <p>Database System Project - Alexandria University</p>
        </header>
        
        <div class="stats-container">
            <?php
            // Get statistics
            $queries = [
                'total_rooms' => "SELECT COUNT(*) as count FROM Room",
                'available_rooms' => "SELECT COUNT(*) as count FROM Room WHERE room_status = 'available'",
                'total_guests' => "SELECT COUNT(*) as count FROM Guest",
                'active_bookings' => "SELECT COUNT(*) as count FROM Booking WHERE booking_status = 'confirmed'"
            ];
            
            $stats = [];
            foreach ($queries as $key => $sql) {
                $result = mysqli_query($conn, $sql);
                $row = mysqli_fetch_assoc($result);
                $stats[$key] = $row['count'];
            }
            ?>
            
            <div class="stat-card">
                <i class="fas fa-door-closed"></i>
                <h3><?php echo $stats['total_rooms']; ?></h3>
                <p>Total Rooms</p>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-bed"></i>
                <h3><?php echo $stats['available_rooms']; ?></h3>
                <p>Available Rooms</p>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3><?php echo $stats['total_guests']; ?></h3>
                <p>Total Guests</p>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-calendar-check"></i>
                <h3><?php echo $stats['active_bookings']; ?></h3>
                <p>Active Bookings</p>
            </div>
        </div>
        
        <div class="menu-grid">
            <a href="rooms.php" class="menu-card">
                <i class="fas fa-door-open"></i>
                <h3>Rooms</h3>
                <p>Manage hotel rooms</p>
            </a>
            
            <a href="guests.php" class="menu-card">
                <i class="fas fa-user-friends"></i>
                <h3>Guests</h3>
                <p>View guest information</p>
            </a>
            
            <a href="bookings.php" class="menu-card">
                <i class="fas fa-calendar-alt"></i>
                <h3>Bookings</h3>
                <p>Manage reservations</p>
            </a>
            
            <a href="add_booking.php" class="menu-card">
                <i class="fas fa-plus-circle"></i>
                <h3>New Booking</h3>
                <p>Create new reservation</p>
            </a>
            
            <a href="add_guest.php" class="menu-card">
                <i class="fas fa-user-plus"></i>
                <h3>Add Guest</h3>
                <p>Register new guest</p>
            </a>
            
            <a href="add_room.php" class="menu-card">
                <i class="fas fa-plus-square"></i>
                <h3>Add Room</h3>
                <p>Add new room to hotel</p>
            </a>

            <a href="roomtypes.php" class="menu-card">
                <i class="fas fa-list"></i>
                <h3>Room Types</h3>
                <p>Manage room types</p>
            </a>

            <a href="services.php" class="menu-card">
                <i class="fas fa-concierge-bell"></i>
                <h3>Services</h3>
                <p>Manage hotel services</p>
            </a>

            <a href="branches.php" class="menu-card">
                <i class="fas fa-building"></i>
                <h3>Branches</h3>
                <p>Manage hotel branches</p>
            </a>

            <a href="staff.php" class="menu-card">
                <i class="fas fa-user-tie"></i>
                <h3>Staff</h3>
                <p>Manage staff members</p>
            </a>
        </div>
        
        <div class="recent-table">
            <h3 style="padding: 20px; margin: 0; border-bottom: 2px solid #3949ab;">Recent Bookings</h3>
            <table>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Guest Name</th>
                        <th>Room No</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT b.booking_id, g.first_name, g.last_name, b.room_no, 
                                   b.check_in, b.check_out, b.booking_status
                            FROM Booking b
                            JOIN Guest g ON b.guest_id = g.guest_id
                            ORDER BY b.booking_date DESC 
                            LIMIT 10";
                    
                    $result = mysqli_query($conn, $sql);
                    
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $status_class = strtolower($row['booking_status']);
                            echo "<tr>
                                    <td>#{$row['booking_id']}</td>
                                    <td>{$row['first_name']} {$row['last_name']}</td>
                                    <td>Room {$row['room_no']}</td>
                                    <td>{$row['check_in']}</td>
                                    <td>{$row['check_out']}</td>
                                    <td><span class='status $status_class'>{$row['booking_status']}</span></td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align: center; padding: 20px;'>No bookings found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <footer>
            <p>© 2025 Hotel Management System | Developed for Database Course Project</p>
            <p>Alexandria University - Faculty of Computers and Data Science</p>
        </footer>
    </div>
</body>
</html>