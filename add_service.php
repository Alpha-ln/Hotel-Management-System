<?php
include 'hoteldb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean_input($_POST['name']);
    $description = clean_input($_POST['description']);
    
    // Check if service already exists
    $check_sql = "SELECT * FROM Service WHERE name = '$name'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        $error = "Service with this name already exists!";
    } else {
        $sql = "INSERT INTO Service (name, description) 
                VALUES ('$name', '$description')";
        
        if (mysqli_query($conn, $sql)) {
            $service_id = mysqli_insert_id($conn);
            $success = "Service added successfully! Service ID: #$service_id";
            // Clear form fields
            $_POST['name'] = $_POST['description'] = '';
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Service</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .header { background: linear-gradient(90deg, #1a237e, #3949ab); color: white; padding: 20px; }
        .container { max-width: 600px; margin: 20px auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 25px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        input, textarea { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 5px; font-size: 16px; transition: border-color 0.3s; }
        input:focus, textarea:focus { border-color: #3949ab; outline: none; }
        button { background: #3949ab; color: white; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; transition: background 0.3s; }
        button:hover { background: #283593; }
        .alert { padding: 15px; border-radius: 5px; margin-bottom: 20px; display: flex; align-items: center; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; margin-bottom: 20px; }
        .back-btn { display: inline-block; background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-top: 20px; }
        .back-btn:hover { background: #5a6268; }
        .form-actions { display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-plus-circle"></i> Add New Hotel Service</h1>
        <a href="services.php" style="color: white; text-decoration: none;">← Back to Services</a>
    </div>
    
    <div class="container">
        <?php if (isset($success)): ?>
            <div class="alert success">
                <i class="fas fa-check-circle" style="margin-right: 10px;"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert error">
                <i class="fas fa-exclamation-circle" style="margin-right: 10px;"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <div class="info">
            <i class="fas fa-lightbulb" style="margin-right: 10px;"></i>
            Add a new service that your hotel offers to guests.
        </div>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="name">
                    <i class="fas fa-tag"></i> Service Name:
                </label>
                <input type="text" id="name" name="name" 
                       value="<?php echo isset($_POST['name']) ? $_POST['name'] : ''; ?>" 
                       required placeholder="e.g., Spa, Gym, Room Service">
                <small style="color: #666;">Enter a descriptive name for the service</small>
            </div>
            
            <div class="form-group">
                <label for="description">
                    <i class="fas fa-align-left"></i> Description:
                </label>
                <textarea id="description" name="description" rows="4" 
                          required placeholder="Describe what this service includes"><?php echo isset($_POST['description']) ? $_POST['description'] : ''; ?></textarea>
                <small style="color: #666;">Provide details about this service (max 50 characters)</small>
            </div>
            
            <div class="form-actions">
                <a href="services.php" class="back-btn">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
                <button type="submit">
                    <i class="fas fa-save"></i> Add Service
                </button>
            </div>
        </form>
    </div>
</body>
</html>