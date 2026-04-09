<?php
include 'hoteldb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type_name = clean_input($_POST['type_name']);
    $description = clean_input($_POST['description']);
    $capacity = clean_input($_POST['capacity']);
    
    $sql = "INSERT INTO RoomType (type_name, description, capacity) 
            VALUES ('$type_name', '$description', '$capacity')";
    
    if (mysqli_query($conn, $sql)) {
        $type_id = mysqli_insert_id($conn);
        $success = "Room type added successfully! Type ID: #$type_id";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Room Type</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .header { background: linear-gradient(90deg, #1a237e, #3949ab); color: white; padding: 20px; }
        .container { max-width: 600px; margin: 20px auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        input, textarea, select { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 5px; font-size: 16px; }
        button { background: #3949ab; color: white; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .alert { padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-plus-circle"></i> Add Room Type</h1>
        <a href="roomtypes.php" style="color: white; text-decoration: none;">← Back to Room Types</a>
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
                <label for="type_name">Type Name:</label>
                <input type="text" id="type_name" name="type_name" required placeholder="e.g., Deluxe, Standard, Suite">
            </div>
            
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="3" required placeholder="Describe the room type features"></textarea>
            </div>
            
            <div class="form-group">
                <label for="capacity">Capacity:</label>
                <select id="capacity" name="capacity" required>
                    <option value="">Select capacity...</option>
                    <option value="1">1 person</option>
                    <option value="2">2 persons</option>
                    <option value="3">3 persons</option>
                    <option value="4">4 persons</option>
                    <option value="5">5+ persons</option>
                </select>
            </div>
            
            <button type="submit">
                <i class="fas fa-save"></i> Add Room Type
            </button>
        </form>
    </div>
</body>
</html>