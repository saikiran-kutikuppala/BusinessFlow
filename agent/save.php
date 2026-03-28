<?php
include '../auth/check.php';
include '../config/db.php';

$date = $conn->real_escape_string($_POST['date'] ?? date('Y-m-d'));

foreach ($_POST as $key => $val) {
    if (strpos($key, 'qty_') === 0) {
        $parts = explode('_', $key);
        $cid = (int)($parts[1] ?? 0);
        $pid = (int)($parts[2] ?? 0);
        $qty = (float)$val;

        if ($qty > 0 && $cid > 0 && $pid > 0) {
            $productRow = $conn->query("SELECT default_price, name FROM products WHERE id = $pid")->fetch_assoc();
            $price = $productRow['default_price'] ?? 0;
            $productName = $conn->real_escape_string($productRow['name'] ?? '');

            $conn->query("INSERT INTO daily_entries (customer_id, product_id, product_name, date, quantity, price_per_unit)
                VALUES ($cid, $pid, '$productName', '$date', $qty, $price)
                ON DUPLICATE KEY UPDATE quantity = $qty, price_per_unit = $price, product_name = '$productName'");
        }
    }
}

header('Location: entry.php');
exit;
