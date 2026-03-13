<?php
session_start();
include 'db.php';

if (isset($_SESSION['admin_logged_in'])) {
    $admin_id = $_SESSION['admin_id'];

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = $_POST['name'];
        $price = $_POST['price'];
        $description = $_POST['description'];
        $features = $_POST['features'];
        $image = $_POST['image'];
        $history = $_POST['history'];

        $sql = "INSERT INTO items (name, price, description, features, image, history, admin_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sdssssi", $name, $price, $description, $features, $image, $history, $admin_id);

        if ($stmt->execute()) {
            echo "Item added successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }
    }
}
?>
