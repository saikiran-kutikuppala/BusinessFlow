<?php
include '../auth/check.php';
include '../config/db.php';
include '../templates/header.php';

if ($_SESSION['user']['role'] !== 'admin') {
    echo '<div class="alert alert-danger">Unauthorized access. Admin only.</div>';
    include '../templates/footer.php';
    exit;
}

$selectedCustomerId = isset($_GET['customer_id']) ? (int)$_GET['customer_id'] : null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedCustomerId = (int)$_POST['cid'];
    $amount = (float)$_POST['amt'];
    if ($selectedCustomerId > 0 && $amount > 0) {
        $conn->query("INSERT INTO payments (customer_id, amount, payment_date) VALUES ($selectedCustomerId, $amount, CURDATE())");
    }
}

$customers = $conn->query("SELECT * FROM customers WHERE is_active = 1");
$paymentHistory = null;
$customerName = '';
if ($selectedCustomerId) {
    $customer = $conn->query("SELECT name FROM customers WHERE id = $selectedCustomerId")->fetch_assoc();
    $customerName = $customer['name'] ?? '';
    $paymentHistory = $conn->query("SELECT * FROM payments WHERE customer_id = $selectedCustomerId ORDER BY payment_date DESC");
}

?>

<h2>Payments</h2>
<a href="dashboard.php" class="btn btn-secondary btn-sm mb-3">Back to Dashboard</a>

<form method="post" class="mb-4">
    <div class="form-group">
        <select name="cid" class="form-control">
            <?php foreach($customers as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $selectedCustomerId === (int)$c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <input type="number" step="0.01" name="amt" class="form-control" placeholder="Amount" required>
    </div>
    <div class="form-actions">
        <button class="btn btn-success">Add</button>
    </div>
</form>

<?php if ($paymentHistory): ?>
    <div class="card mb-4">
        <div class="card-body">
            <h4 class="card-title mb-3">Payment History for <?= htmlspecialchars($customerName) ?></h4>
            <?php if ($paymentHistory->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $paymentHistory->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['payment_date']) ?></td>
                                    <td>₹ <?= number_format($row['amount'], 2) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">No payments recorded for this customer yet.</div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?php include '../templates/footer.php'; ?>