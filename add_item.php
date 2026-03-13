<?php
session_start();
include 'db.php';

// Check if the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = htmlspecialchars($_POST['product_name']);
    $category = htmlspecialchars($_POST['category']);
    $description = isset($_POST['description']) ? htmlspecialchars($_POST['description']) : '';
    $price = htmlspecialchars($_POST['price']);

    // Validate inputs
    if (!preg_match('/^[a-zA-Z0-9\s\.\,\-]+$/', $product_name)) {
        $error = "Product name contains invalid characters.";
    } elseif (!is_numeric($price)) {
        $error = "Price must be a numeric value.";
    } elseif ($_FILES['image']['name']) {
        $allowed_extensions = ['jpg', 'jpeg', 'png'];
        $image = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $extension = strtolower(pathinfo($image, PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed_extensions)) {
            $error = "Only JPG, JPEG, and PNG files are allowed.";
        } else {
            // Generate a unique image name to avoid overwrites
            $unique_image_name = time() . '_' . basename($image);
            $image_folder = "images/" . $unique_image_name;
            if (move_uploaded_file($image_tmp, $image_folder)) {
                // Insert into the database
                $query = "INSERT INTO electronics (product_name, category, description, price, image, admin_id) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("sssdsi", $product_name, $category, $description, $price, $image_folder, $_SESSION['admin_id']);
                $stmt->execute();
                header("Location: admin_dashboard.php");
                exit;
            } else {
                $error = "Error uploading the image.";
            }
        }
    } else {
        $error = "Image is required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Electronics Item</title>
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

        /* Form Container */
        .form-wrapper { display: flex; justify-content: center; align-items: center; padding: 60px 20px; }
        main { background-color: #fff; padding: 50px 40px; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.08); width: 100%; max-width: 500px; }

        main h2 { color: #0a1a2f; margin-bottom: 30px; font-size: 32px; font-weight: 700; text-align: center; }

        .input-group { margin-bottom: 20px; text-align: left; }
        label { display: block; margin-bottom: 8px; color: #444; font-weight: 600; font-size: 14px; }
        input[type="text"], input[type="number"], input[type="file"] { width: 100%; padding: 14px 15px; border-radius: 8px; border: 1px solid #ddd; font-size: 15px; background: #fdfdfd; transition: border-color 0.3s, box-shadow 0.3s; font-family: 'Poppins'; }
        input[type="text"]:focus, input[type="number"]:focus { border-color: #0a1a2f; outline: none; box-shadow: 0 0 0 3px rgba(10, 26, 47, 0.1); }
        
        button { width: 100%; padding: 15px; background-color: #ff9800; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 1px; margin-top: 10px; font-family: 'Poppins'; }
        button:hover { background-color: #e68900; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(255, 152, 0, 0.3); }

        .error { background-color: #fee2e2; color: #dc2626; padding: 12px; border-radius: 8px; text-align: center; margin-bottom: 20px; font-weight: 500; font-size: 14px; }
    </style>
</head>
<body>
    <header>
        <h1><i class="fas fa-tools"></i> Admin Box</h1>
        <div class="top-links">
            <a href="admin_dashboard.php"><i class="fas fa-box"></i> Products</a>
            <a href="manage_orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
            <a href="add_item.php" class="active"><i class="fas fa-plus"></i> Add Product</a>
            <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </header>

    <div class="form-wrapper">
    <main>
        <h2>Add Item</h2>
        <?php if (isset($error)): ?>
        <p class="error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="product_name" placeholder="Product Name" required>
            <input type="text" name="category" placeholder="Category" required>
            <textarea name="description" placeholder="Product Description (Optional)" rows="4" style="width: 100%; padding: 14px 15px; border-radius: 8px; border: 1px solid #ddd; font-size: 15px; background: #fdfdfd; transition: border-color 0.3s, box-shadow 0.3s; font-family: 'Poppins'; margin-bottom: 20px; resize: vertical;"></textarea>
            <input type="number" name="price" placeholder="Price" required>
            <input type="file" name="image" accept=".jpg,.jpeg,.png" required>
            <button type="submit">Add Product</button>
        </form>
    </main>
</body>
</html>
