<?php
session_start();
include "db.php";
if(!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Handle status update
if (isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_orders.php");
    exit();
}

$query = "SELECT orders.*, user_login.name as user_name, user_login.email FROM orders JOIN user_login ON orders.user_id = user_login.user_id ORDER BY order_date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders | Admin Dashboard</title>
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
        
        /* Select & Button */
        select { padding: 8px 12px; border-radius: 6px; border: 1px solid #ddd; font-family: 'Poppins'; font-size: 14px; outline: none; transition: border-color 0.3s; background-color: #fdfdfd; }
        select:focus { border-color: #0a1a2f; }
        button { padding: 8px 16px; background-color: #0a1a2f; color: white; border: none; border-radius: 6px; font-weight: 600; font-family: 'Poppins'; font-size: 14px; cursor: pointer; transition: all 0.3s ease; }
        button:hover { background-color: #ff9800; transform: translateY(-1px); }
        
        .status-badge { display: inline-block; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .status-pending { background-color: #fef08a; color: #854d0e; }
        .status-confirmed { background-color: #bfdbfe; color: #1e40af; }
        .status-shipped { background-color: #e9d5ff; color: #6b21a8; }
        .status-delivered { background-color: #bbf7d0; color: #166534; }
        .status-cancelled { background-color: #fecaca; color: #991b1b; }
    </style>
</head>
<body>
    <header>
        <h1><i class="fas fa-tools"></i> Admin Box</h1>
        <div class="top-links">
            <a href="admin_dashboard.php"><i class="fas fa-box"></i> Products</a>
            <a href="manage_orders.php" class="active"><i class="fas fa-shopping-cart"></i> Orders</a>
            <a href="add_item.php"><i class="fas fa-plus"></i> Add Product</a>
            <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </header>

    <div class="dashboard-container">
        <h2>Manage Orders</h2>

        <table>
            <tr>
                <th>Order ID</th>
                <th>User Details</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td>#<?= $row['order_id'] ?></td>
                <td>
                    <strong><?= htmlspecialchars($row['user_name']) ?></strong><br>
                    <small><?= htmlspecialchars($row['email']) ?></small>
                </td>
                <td><?= htmlspecialchars($row['product_name']) ?></td>
                <td><?= $row['quantity'] ?></td>
                <td>Rs. <?= number_format($row['total_price'], 2) ?></td>
                <td><?= date('M j, Y H:i', strtotime($row['order_date'])) ?></td>
                <td>
                    <?php if($row['status'] == 'Cancelled') { ?>
                        <span class="status-badge status-cancelled">Cancelled</span>
                    <?php } else { ?>
                        <form method="POST" style="display:flex; gap:10px;">
                            <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
                            <select name="status">
                                <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="Shipped" <?= $row['status'] == 'Shipped' ? 'selected' : '' ?>>Shipped</option>
                                <option value="Delivered" <?= $row['status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                                <option value="Cancelled" <?= $row['status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                            <button type="submit" name="update_status">Update</button>
                        </form>
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
