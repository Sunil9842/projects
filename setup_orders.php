<?php
include 'db.php';

$sql = "CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    quantity INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Shipped', 'Delivered', 'Cancelled') DEFAULT 'Pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES user_login(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES electronics(product_id) ON DELETE CASCADE
)";

if (mysqli_query($conn, $sql)) {
    echo "Orders table created successfully";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}
?>
