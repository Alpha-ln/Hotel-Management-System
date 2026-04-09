<?php
include 'hoteldb.php';

// Get available rooms and guests for dropdowns
$rooms_sql = "SELECT room_no, ppn FROM Room WHERE room_status = 'available' ORDER BY room_no";
$rooms_result = mysqli_query($conn, $rooms_sql);

$guests_sql = "SELECT guest_id, first_name, last_name FROM Guest ORDER BY last_name";
$guests_result = mysqli_query($conn, $guests_sql);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $guest_id = clean_input($_POST['guest_id']);
    $room_no = clean_input($_POST['room_no']);
    $check_in = clean_input($_POST['check_in']);
    $check_out = clean_input($_POST['check_out']);
    
    // Get room price
    $price_sql = "SELECT ppn FROM Room WHERE room_no = $room_no";
    $price_result = mysqli_query($conn, $price_sql);
    $room_data = mysqli_fetch_assoc($price_result);
    $ppn = $room_data['ppn'];
    
    // Calculate total amount
    $date1 = new DateTime($check_in);
    $date2 = new DateTime($check_out);
    $days = $date1->diff($date2)->days;
    $total_amount = $days * $ppn;
    
    // Insert booking
    $sql = "INSERT INTO Booking (guest_id, room_no, booking_date, total_amount, check_in, check_out, booking_status)
            VALUES ($guest_id, $room_no, CURDATE(), $total_amount, '$check_in', '$check_out', 'confirmed')";
    
    if (mysqli_query($conn, $sql)) {
        $booking_id = mysqli_insert_id($conn);
        
        // Update room status
        mysqli_query($conn, "UPDATE Room SET room_status = 'occupied' WHERE room_no = $room_no");
        
        $success = "Booking created successfully! Booking ID: #$booking_id, Total Amount: \$$total_amount";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Booking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .header { background: linear-gradient(90deg, #1a237e, #3949ab); color: white; padding: 20px; }
        .container { max-width: 600px; margin: 20px auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        select, input { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 5px; font-size: 16px; }
        button { background: #3949ab; color: white; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .alert { padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .room-info { background: #f0f4ff; padding: 10px; border-radius: 5px; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-calendar-plus"></i> Add New Booking</h1>
        <a href="index.php" style="color: white; text-decoration: none;">← Back to Dashboard</a>
    </div>
    
    <div class="container">
        <?php if (isset($success)): ?>
            <div class="alert success">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="guest_id">Select Guest:</label>
                <select id="guest_id" name="guest_id" required>
                    <option value="">Choose a guest...</option>
                    <?php while ($guest = mysqli_fetch_assoc($guests_result)): ?>
                        <option value="<?php echo $guest['guest_id']; ?>">
                            <?php echo $guest['first_name'] . ' ' . $guest['last_name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="room_no">Select Room:</label>
                <select id="room_no" name="room_no" required>
                    <option value="">Choose a room...</option>
                    <?php 
                    mysqli_data_seek($rooms_result, 0); // Reset pointer
                    while ($room = mysqli_fetch_assoc($rooms_result)): 
                    ?>
                        <option value="<?php echo $room['room_no']; ?>" data-price="<?php echo $room['ppn']; ?>">
                            Room <?php echo $room['room_no']; ?> - $<?php echo $room['ppn']; ?>/night
                        </option>
                    <?php endwhile; ?>
                </select>
                <div id="room-price" class="room-info"></div>
            </div>
            
            <div class="form-group">
                <label for="check_in">Check-in Date:</label>
                <input type="date" id="check_in" name="check_in" required>
            </div>
            
            <div class="form-group">
                <label for="check_out">Check-out Date:</label>
                <input type="date" id="check_out" name="check_out" required>
            </div>
            
            <div id="price-calc" class="room-info" style="display: none;">
                <p>Total amount will be calculated automatically.</p>
            </div>
            
            <button type="submit">
                <i class="fas fa-calendar-check"></i> Create Booking
            </button>
        </form>
    </div>
    
    <script>
        // Set minimum dates
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('check_in').min = today;
        
        // Update check-out min date
        document.getElementById('check_in').addEventListener('change', function() {
            document.getElementById('check_out').min = this.value;
        });
        
        // Show room price
        document.getElementById('room_no').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const price = selectedOption.getAttribute('data-price');
            if (price) {
                document.getElementById('room-price').innerHTML = 
                    `Price per night: $${price}`;
                document.getElementById('price-calc').style.display = 'block';
            }
        });
    </script>
</body>
</html>