<?php
session_start();
include "db.php";
if(!isset($_SESSION['admin_id'])) header("Location: login.php");

$result = mysqli_query($conn, "SELECT * FROM electronics");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', Arial, sans-serif; background-color: #f4f7f6; color: #333; }
        
        /* Header */
        header { background-color: #0a1a2f; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; color: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        header h1 { font-size: 24px; font-weight: 700; display: flex; align-items: center; gap: 10px; }
        header h1 i { color: #ff9800; }
        
        .top-links { display: flex; gap: 15px; }
        .top-links a { text-decoration: none; color: white; background-color: rgba(255,255,255,0.1); padding: 10px 20px; border-radius: 8px; font-weight: 500; transition: all 0.3s ease; }
        .top-links a:hover { background-color: rgba(255,255,255,0.2); transform: translateY(-2px); }
        .top-links a.active { background-color: #ff9800; color: white; }
        .top-links a.active:hover { background-color: #e68a00; }
        .top-links a.logout { border: 1px solid #ff9800; color: #ff9800; background: transparent; }
        .top-links a.logout:hover { background: #ff9800; color: white; }

        /* Main Container */
        .dashboard-container { width: 95%; max-width: 1200px; margin: 40px auto; background-color: #fff; padding: 40px; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .dashboard-container h2 { margin-bottom: 30px; color: #0a1a2f; font-size: 28px; font-weight: 700; display: flex; align-items: center; gap: 10px; }

        /* Table */
        table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 10px; }
        th, td { padding: 16px 20px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #f8fafc; color: #0a1a2f; font-weight: 600; text-transform: uppercase; font-size: 13px; letter-spacing: 0.5px; border-bottom: 2px solid #e2e8f0; }
        tr:hover td { background-color: #f8fafc; }
        
        /* Action buttons */
        .action-links { display: flex; gap: 10px; }
        .action-links a, .action-links button { text-decoration: none; padding: 8px 16px; border-radius: 6px; font-weight: 600; font-size: 14px; transition: all 0.3s ease; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; }
        .edit-btn { background-color: #e0f2fe; color: #0284c7; }
        .edit-btn:hover { background-color: #bae6fd; color: #0369a1; transform: translateY(-1px); }
        .delete-btn { background-color: #fee2e2; color: #ef4444; }
        .delete-btn:hover { background-color: #fecaca; color: #dc2626; transform: translateY(-1px); }
        
        /* Image thumbnail */
        .product-thumb { width: 60px; height: 60px; object-fit: contain; border-radius: 8px; background: #f9f9f9; padding: 5px; border: 1px solid #eee; }
    </style>
</head>
<body>
    <header>
        <h1><i class="fas fa-tools"></i> Admin Box</h1>
        <div class="top-links">
            <a href="admin_dashboard.php" class="active"><i class="fas fa-box"></i> Products</a>
            <a href="manage_orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
            <a href="add_item.php"><i class="fas fa-plus"></i> Add Product</a>
            <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </header>

    <div class="dashboard-container">
        <h2>Manage Products</h2>


       <table>
    <tr>
        <th>Image</th>
        <th>Product Name</th>
        <th>Price</th>
        <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td>
            <img src="<?= $row['image']; ?>" 
                 alt="<?= htmlspecialchars($row['product_name']); ?>" 
                 class="product-thumb">
        </td>

        <td style="font-weight: 500;"><?= htmlspecialchars($row['product_name']); ?></td>
        <td style="color: #28a745; font-weight: 600;">Rs. <?= number_format($row['price'], 2); ?></td>

        <td class="action-links">
            <a href="update_item.php?id=<?= $row['product_id']; ?>" class="edit-btn"><i class="fas fa-edit"></i> Edit</a>

            <form action="delete_item.php" method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?= $row['product_id']; ?>">
                <button type="submit" 
                        onclick="return confirm('Are you sure you want to delete this product?')"
                        class="delete-btn">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </form>
        </td>
    </tr>
    <?php } ?>
</table>


    </div>
</body>
</html>
