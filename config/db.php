<?php
$conn = new mysqli("localhost","root","","business");
if ($conn->connect_error) die("DB Error");

$check = $conn->query("SHOW COLUMNS FROM daily_entries LIKE 'product_name'");
if ($check && $check->num_rows === 0) {
    $conn->query("ALTER TABLE daily_entries ADD COLUMN product_name VARCHAR(100) NULL AFTER product_id");
    $conn->query("UPDATE daily_entries d JOIN products p ON d.product_id = p.id SET d.product_name = p.name WHERE d.product_name IS NULL OR d.product_name = ''");
}
?>
