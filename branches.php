<?php
include 'hoteldb.php';

// Handle deletion
if (isset($_GET['delete'])) {
    $branch_id = clean_input($_GET['delete']);
    
    // Check if any staff is assigned to this branch
    $check_sql = "SELECT COUNT(*) as count FROM staff WHERE fk_branchB_id = $branch_id";
    $check_result = mysqli_query($conn, $check_sql);
    $row = mysqli_fetch_assoc($check_result);
    
    if ($row['count'] > 0) {
        $error = "Cannot delete branch. There are staff members assigned to this branch.";
    } else {
        $delete_sql = "DELETE FROM Branch WHERE branch_id = $branch_id";
        if (mysqli_query($conn, $delete_sql)) {
            $success = "Branch deleted successfully!";
        } else {
            $error = "Error deleting branch: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Branch Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .header { background: linear-gradient(90deg, #1a237e, #3949ab); color: white; padding: 20px; }
        .container { max-width: 1200px; margin: 20px auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .branch-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 20px; }
        .branch-card { border: 1px solid #ddd; border-radius: 10px; padding: 20px; transition: all 0.3s; }
        .branch-card:hover { box-shadow: 0 10px 20px rgba(0,0,0,0.1); transform: translateY(-5px); }
        .branch-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .branch-name { font-size: 1.2rem; font-weight: bold; color: #1a237e; }
        .branch-rating { background: #FFD700; color: #333; padding: 3px 10px; border-radius: 15px; font-weight: bold; }
        .btn { display: inline-block; padding: 8px 15px; text-decoration: none; border-radius: 5px; margin: 5px; }
        .btn-primary { background: #3949ab; color: white; }
        .btn-danger { background: #f44336; color: white; }
        .btn-success { background: #4CAF50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 20px; }
        .alert { padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-building"></i> Branch Management</h1>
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
        
        <a href="add_branch.php" class="btn-success">
            <i class="fas fa-plus-circle"></i> Add New Branch
        </a>
        
        <div class="branch-grid">
            <?php
            $sql = "SELECT * FROM Branch ORDER BY branch_id";
            $result = mysqli_query($conn, $sql);
            
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<div class='branch-card'>
                            <div class='branch-header'>
                                <div class='branch-name'>{$row['name']}</div>
                                <div class='branch-rating'>{$row['rating']} ★</div>
                            </div>
                            <p><strong>Address:</strong> {$row['address']}</p>
                            <p><strong>City:</strong> {$row['city']}</p>
                            <div style='margin-top: 15px;'>
                                <a href='edit_branch.php?id={$row['branch_id']}' class='btn btn-primary'>
                                    <i class='fas fa-edit'></i> Edit
                                </a>
                                <a href='?delete={$row['branch_id']}' class='btn btn-danger' 
                                   onclick='return confirm(\"Are you sure you want to delete this branch?\")'>
                                    <i class='fas fa-trash'></i> Delete
                                </a>
                            </div>
                          </div>";
                }
            } else {
                echo "<p>No branches found in the database.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>