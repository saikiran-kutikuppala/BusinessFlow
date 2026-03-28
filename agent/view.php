<?php
include '../auth/check.php';
include '../config/db.php';
include '../templates/header.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'agent') {
    echo '<div class="alert alert-danger">Unauthorized access. Agent only.</div>';
    include '../templates/footer.php';
    exit;
}

$selectedDate = $_GET['date'] ?? date('Y-m-d');
$selectedDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $selectedDate) ? $selectedDate : date('Y-m-d');

if (isset($_GET['delete_id'])) {
    $deleteId = (int)$_GET['delete_id'];
    if ($deleteId > 0) {
        $conn->query("DELETE FROM daily_entries WHERE id = $deleteId");
    }
    header('Location: view.php?date=' . urlencode($selectedDate));
    exit;
}

$query = "SELECT d.id, d.date, c.name AS customer, COALESCE(d.product_name, p.name, CONCAT('Product ', d.product_id)) AS product, d.quantity, d.price_per_unit, (d.quantity * d.price_per_unit) AS total FROM daily_entries d LEFT JOIN customers c ON c.id = d.customer_id LEFT JOIN products p ON p.id = d.product_id WHERE d.date = '$selectedDate' ORDER BY c.name, d.id";
$result = $conn->query($query);
?>

<h2>View Entries</h2>
<p class="text-muted">Select a date to review and remove any accidental delivery records.</p>

<form method="get" class="mb-4 row g-2 align-items-end">
    <div class="col-md-4">
        <label class="form-label">Entry Date</label>
        <input type="date" name="date" value="<?= htmlspecialchars($selectedDate) ?>" class="form-control" required>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100">Show Entries</button>
    </div>
</form>

<?php if ($result && $result->num_rows > 0): ?>
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['customer']) ?></td>
                        <td><?= htmlspecialchars($row['product']) ?></td>
                        <td><?= htmlspecialchars($row['quantity']) ?></td>
                        <td>₹ <?= number_format($row['price_per_unit'], 2) ?></td>
                        <td>₹ <?= number_format($row['total'], 2) ?></td>
                        <td><a class="action-link text-danger" onclick="return confirm('Delete this entry?');" href="view.php?date=<?= urlencode($selectedDate) ?>&delete_id=<?= $row['id'] ?>">🗑️ Delete</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="alert alert-info">No entries found for <?= htmlspecialchars($selectedDate) ?>.</div>
<?php endif; ?>

<?php include '../templates/footer.php'; ?>