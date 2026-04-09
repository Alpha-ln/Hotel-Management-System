<?php
include 'hoteldb.php';

// Get room types for dropdown
$types_sql = "SELECT * FROM RoomType ORDER BY type_name";
$types_result = mysqli_query($conn, $types_sql);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type_id = clean_input($_POST['type_id']);
    $floor = clean_input($_POST['floor']);
    $ppn = clean_input($_POST['ppn']);
    
    // Auto-increment will handle room_no
    $sql = "INSERT INTO Room (type_id, floor, ppn, room_status) 
            VALUES ($type_id, '$floor', $ppn, 'available')";
    
    if (mysqli_query($conn, $sql)) {
        $room_no = mysqli_insert_id($conn);
        $success = "Room added successfully! Room Number: #$room_no";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Room</title>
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
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-plus-square"></i> Add New Room</h1>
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
                <label for="type_id">Room Type:</label>
                <select id="type_id" name="type_id" required>
                    <option value="">Choose room type...</option>
                    <?php while ($type = mysqli_fetch_assoc($types_result)): ?>
                        <option value="<?php echo $type['type_id']; ?>">
                            <?php echo $type['type_name']; ?> - <?php echo $type['description']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="floor">Floor:</label>
                <select id="floor" name="floor" required>
                    <option value="">Choose floor...</option>
                    <option value="1st">1st Floor</option>
                    <option value="2nd">2nd Floor</option>
                    <option value="3rd">3rd Floor</option>
                    <option value="4th">4th Floor</option>
                    <option value="5th">5th Floor</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="ppn">Price Per Night ($):</label>
                <input type="number" id="ppn" name="ppn" step="0.01" min="10" max="1000" required>
            </div>
            
            <button type="submit">
                <i class="fas fa-save"></i> Add Room
            </button>
        </form>
    </div>
</body>
</html>