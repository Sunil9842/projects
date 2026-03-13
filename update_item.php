<?php
session_start();
include "db.php";

// Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Get product ID
if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit;
}

$id = intval($_GET['id']);


$stmt = $conn->prepare("SELECT * FROM electronics WHERE product_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) {
    header("Location: admin_dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = htmlspecialchars($_POST['product_name']);
    $category = htmlspecialchars($_POST['category']);
    $description = isset($_POST['description']) ? htmlspecialchars($_POST['description']) : '';
    $price    = htmlspecialchars($_POST['price']);
    $image_path = $product['image']; // Keep existing image path

    // Validate inputs
    if (!preg_match('/^[a-zA-Z0-9\s\.\,\-]+$/', $name)) {
        $error = "Product name contains invalid characters.";
    } elseif (!is_numeric($price)) {
        $error = "Price must be numeric.";
    } elseif (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        // Handle image upload
        $allowed_ext = ['jpg', 'jpeg', 'png'];
        $image_tmp   = $_FILES['image']['tmp_name'];
        $extension   = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed_ext)) {
            $error = "Only JPG, JPEG, PNG images allowed.";
        } else {
            // Keep filename constant; overwrite existing image
            if (!empty($image_path) && file_exists($image_path)) {
                move_uploaded_file($image_tmp, $image_path);
            } else {
                // No previous image, save with product_id
                if (!is_dir("images")) {
                    mkdir("images", 0755, true);
                }
                $image_path = "images/electronic_" . $id . "_" . time() . "." . $extension;
                move_uploaded_file($image_tmp, $image_path);
            }
        }
    }

    // Update DB if no error
    if (!isset($error)) {
        $stmt = $conn->prepare("UPDATE electronics SET product_name=?, category=?, description=?, price=?, image=? WHERE product_id=?");
        $stmt->bind_param("sssdsi", $name, $category, $description, $price, $image_path, $id);
        $stmt->execute();
        $stmt->close();

        header("Location: admin_dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Electronics Product | ElectroMart</title>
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

        main h2 { color: #0a1a2f; margin-bottom: 30px; font-size: 28px; font-weight: 700; text-align: center; }

        .input-group { margin-bottom: 20px; text-align: left; }
        label { display: block; margin-bottom: 8px; color: #444; font-weight: 600; font-size: 14px; }
        input[type="text"], input[type="number"], input[type="file"] { width: 100%; padding: 14px 15px; border-radius: 8px; border: 1px solid #ddd; font-size: 15px; background: #fdfdfd; transition: border-color 0.3s, box-shadow 0.3s; font-family: 'Poppins'; }
        input[type="text"]:focus, input[type="number"]:focus { border-color: #0a1a2f; outline: none; box-shadow: 0 0 0 3px rgba(10, 26, 47, 0.1); }
        
        img { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; margin-bottom: 15px; border: 1px solid #eee; display: block; }
        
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
            <a href="add_item.php"><i class="fas fa-plus"></i> Add Product</a>
            <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </header>

<div class="form-wrapper">
<main>
    <h2>Update Product</h2>
    <?php if(isset($error)) echo "<p class='error'><i class='fas fa-exclamation-circle'></i> $error</p>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Product Name</label>
        <input type="text" name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>" required>

        <label>Category</label>
        <input type="text" name="category" value="<?= htmlspecialchars($product['category']) ?>" required>

        <label>Description (Optional)</label>
        <textarea name="description" rows="4" style="width: 100%; padding: 14px 15px; border-radius: 8px; border: 1px solid #ddd; font-size: 15px; background: #fdfdfd; transition: border-color 0.3s, box-shadow 0.3s; font-family: 'Poppins'; margin-bottom: 20px; resize: vertical;"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>

        <label>Price</label>
        <input type="number" name="price" value="<?= $product['price'] ?>" step="0.01" required>

        <label>Current Image</label>
        <?php if($product['image']) { ?>
            <img src="<?= htmlspecialchars($product['image']) ?>?t=<?= time() ?>" alt="Product Image">
        <?php } ?>

        <label>New Image (optional)</label>
        <input type="file" name="image" accept=".jpg,.jpeg,.png">

        <button type="submit">Update Product</button>
    </form>
</main>
</div>
</body>
</html>
