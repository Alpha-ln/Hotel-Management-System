<?php
include 'hoteldb.php';

// Get branches for dropdown
$branches_sql = "SELECT * FROM Branch ORDER BY name";
$branches_result = mysqli_query($conn, $branches_sql);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = clean_input($_POST['first_name']);
    $last_name = clean_input($_POST['last_name']);
    $hourly_pay = clean_input($_POST['hourly_pay']);
    $role = clean_input($_POST['role']);
    $fk_branchB_id = clean_input($_POST['fk_branchB_id']);
    
    $sql = "INSERT INTO staff (first_name, last_name, hourly_pay, role, fk_branchB_id) 
            VALUES ('$first_name', '$last_name', $hourly_pay, '$role', $fk_branchB_id)";
    
    if (mysqli_query($conn, $sql)) {
        $employee_id = mysqli_insert_id($conn);
        $success = "Staff member added successfully! Employee ID: #$employee_id";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Staff Member</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .header { background: linear-gradient(90deg, #1a237e, #3949ab); color: white; padding: 20px; }
        .container { max-width: 600px; margin: 20px auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        input, select { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 5px; font-size: 16px; }
        button { background: #3949ab; color: white; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .alert { padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-user-plus"></i> Add Staff Member</h1>
        <a href="staff.php" style="color: white; text-decoration: none;">← Back to Staff Management</a>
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
                <label for="first_name">First Name:</label>
                <input type="text" id="first_name" name="first_name" required>
            </div>
            
            <div class="form-group">
                <label for="last_name">Last Name:</label>
                <input type="text" id="last_name" name="last_name" required>
            </div>
            
            <div class="form-group">
                <label for="role">Role/Position:</label>
                <select id="role" name="role" required>
                    <option value="">Select role...</option>
                    <option value="Manager">Manager</option>
                    <option value="Receptionist">Receptionist</option>
                    <option value="Housekeeping">Housekeeping</option>
                    <option value="Chef">Chef</option>
                    <option value="Waiter">Waiter</option>
                    <option value="Security">Security</option>
                    <option value="Maintenance">Maintenance</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="hourly_pay">Hourly Pay ($):</label>
                <input type="number" id="hourly_pay" name="hourly_pay" step="0.01" min="10" max="100" required>
            </div>
            
            <div class="form-group">
                <label for="fk_branchB_id">Branch:</label>
                <select id="fk_branchB_id" name="fk_branchB_id" required>
                    <option value="">Select branch...</option>
                    <?php while ($branch = mysqli_fetch_assoc($branches_result)): ?>
                        <option value="<?php echo $branch['branch_id']; ?>">
                            <?php echo $branch['name']; ?> - <?php echo $branch['city']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <button type="submit">
                <i class="fas fa-save"></i> Add Staff Member
            </button>
        </form>
    </div>
</body>
</html>