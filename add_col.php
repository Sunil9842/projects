<?php
include 'db.php';
$conn->query("ALTER TABLE electronics ADD COLUMN description TEXT AFTER category");
echo "Added description to electronics. ";
$conn->query("ALTER TABLE items ADD COLUMN description TEXT AFTER name");
echo "Added description to items.";
?>
