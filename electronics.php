<?php
include "db.php";
if(!isset($_SESSION['user_id'])) header("Location: user_login.php");

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<h2>Electronic Items</h2>
<a href="logout.php">Logout</a>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<div>
    <h3><?= $row['name']; ?></h3>
    <p><?= $row['category']; ?></p>
    <p>Rs. <?= $row['price']; ?></p>
    <p><?= $row['description']; ?></p>
    <hr>
</div>
<?php } ?>
