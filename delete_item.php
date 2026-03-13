<?php
session_start();
include 'db.php';

// Only allow admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}


if (isset($_POST['id'])) {
    $id = intval($_POST['id']); // Ensure it's an integer

  
    $stmt = $conn->prepare("DELETE FROM electronics WHERE product_id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Product deleted successfully.";
    } else {
        $_SESSION['error'] = "Error deleting product: " . $conn->error;
    }

    $stmt->close();
} else {
    $_SESSION['error'] = "No product ID provided.";
}

$conn->close();
header("Location: admin_dashboard.php");
exit;
?>
