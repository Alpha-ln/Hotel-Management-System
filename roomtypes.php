<?php
include 'hoteldb.php';

// Handle deletion
if (isset($_GET['delete'])) {
    $type_id = clean_input($_GET['delete']);
    
    // Check if any room uses this type
    $check_sql = "SELECT COUNT(*) as count FROM Room WHERE type_id = $type_id";
    $check_result = mysqli_query($conn, $check_sql);
    $row = mysqli_fetch_assoc($check_result);
    
    if ($row['count'] > 0) {
        $error = "Cannot delete room type. There are rooms using this type.";
    } else {
        $delete_sql = "DELETE FROM RoomType WHERE type_id = $type_id";
        if (mysqli_query($conn, $delete_sql)) {
            $success = "Room type deleted successfully!";
        } else {
            $error = "Error deleting room type: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Room Types Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .header { background: linear-gradient(90deg, #1a237e, #3949ab); color: white; padding: 20px; }
        .container { max-width: 1200px; margin: 20px auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #3949ab; color: white; padding: 15px; text-align: left; }
        td { padding: 12px 15px; border-bottom: 1px solid #e0e0e0; }
        .btn { display: inline-block; padding: 8px 15px; text-decoration: none; border-radius: 5px; margin: 0 5px; }
        .btn-primary { background: #3949ab; color: white; }
        .btn-danger { background: #f44336; color: white; }
        .btn-back { background: #666; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 20px; }
        .alert { padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-list"></i> Room Types Management</h1>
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
        
        <a href="add_roomtype.php" class="btn-primary btn" style="margin-bottom: 20px;">
            <i class="fas fa-plus"></i> Add New Room Type
        </a>
        
        <table>
            <thead>
                <tr>
                    <th>Type ID</th>
                    <th>Type Name</th>
                    <th>Description</th>
                    <th>Capacity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM RoomType ORDER BY type_id";
                $result = mysqli_query($conn, $sql);
                
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>#{$row['type_id']}</td>
                                <td><strong>{$row['type_name']}</strong></td>
                                <td>{$row['description']}</td>
                                <td>{$row['capacity']} person(s)</td>
                                <td>
                                    <a href='edit_roomtype.php?id={$row['type_id']}' class='btn btn-primary'>
                                        <i class='fas fa-edit'></i> Edit
                                    </a>
                                    <a href='?delete={$row['type_id']}' class='btn btn-danger' 
                                       onclick='return confirm(\"Are you sure you want to delete this room type?\")'>
                                        <i class='fas fa-trash'></i> Delete
                                    </a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align: center; padding: 20px;'>No room types found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>