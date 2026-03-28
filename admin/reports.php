<?php include '../auth/check.php'; include '../config/db.php'; include '../templates/header.php'; ?>
<?php
if ($_SESSION['user']['role'] !== 'admin') {
    echo '<div class="alert alert-danger">Unauthorized access. Admin only.</div>';
    include '../templates/footer.php';
    exit;
}
?>

<h2>Detailed Report<?= isset($customerName) && $customerName ? ' for ' . htmlspecialchars($customerName) : '' ?></h2>
<a href="dashboard.php" class="btn btn-secondary btn-sm mb-3">Back to Dashboard</a>

<?php $customers = $conn->query("SELECT * FROM customers"); ?>

<form method="get" class="mb-3">
    <div class="form-group">
        <select name="cid" class="form-control" required>
            <option value="">Select Customer</option>
            <?php foreach($customers as $c): ?>
                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <input type="month" name="month" class="form-control" required>
    </div>
    <div class="form-actions">
        <button class="btn btn-success">View</button>
    </div>
</form>

<?php
if (isset($_GET['cid'])) {
    $cid = (int)$_GET['cid'];
    $month = $conn->real_escape_string($_GET['month']);
    $customerName = $conn->query("SELECT name FROM customers WHERE id = $cid")->fetch_assoc()['name'] ?? 'Customer';

    $q = "SELECT d.date,
        COALESCE(d.product_name, p.name, CONCAT('Product ', d.product_id)) AS name,
        d.quantity,
        d.price_per_unit,
        (d.quantity * d.price_per_unit) AS total
    FROM daily_entries d
    LEFT JOIN products p ON p.id = d.product_id
    WHERE d.customer_id = $cid AND DATE_FORMAT(d.date, '%Y-%m') = '$month'
    ORDER BY d.date";

    $res = $conn->query($q);

    $totalQty = 0;
    $totalAmt = 0;
    $paid = $conn->query("SELECT SUM(amount) p FROM payments WHERE customer_id=$cid")->fetch_assoc()['p'] ?? 0;
    $balance = 0;
?>

<div class="no-print page-actions mb-3">
    <a href="payments.php?customer_id=<?= $cid ?>" class="btn btn-outline-secondary">View Payment History</a>
    <button type="button" class="btn btn-secondary" onclick="window.print()">Export PDF</button>
</div>

<div class="printable">
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = $res->fetch_assoc()):
                    $totalQty += $r['quantity'];
                    $totalAmt += $r['total'];
                ?>
                    <tr>
                        <td><?= htmlspecialchars($r['date']) ?></td>
                        <td><?= htmlspecialchars($r['name']) ?></td>
                        <td><?= htmlspecialchars($r['quantity']) ?></td>
                        <td>₹ <?= htmlspecialchars(number_format($r['price_per_unit'], 2)) ?></td>
                        <td>₹ <?= htmlspecialchars(number_format($r['total'], 2)) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr class="fw-bold">
                    <td colspan="2">TOTAL</td>
                    <td><?= htmlspecialchars(number_format($totalQty, 2)) ?></td>
                    <td></td>
                    <td>₹ <?= htmlspecialchars(number_format($totalAmt, 2)) ?></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <?php $balance = $totalAmt - $paid; ?>
    <div class="row report-summary">
        <div class="col-md-4 card shadow-sm p-3 mb-3">
            <h5>Paid</h5>
            <p class="fs-5">₹ <?= htmlspecialchars(number_format($paid, 2)) ?></p>
        </div>
        <div class="col-md-4 card shadow-sm p-3 mb-3">
            <h5>Balance</h5>
            <p class="fs-5">₹ <?= htmlspecialchars(number_format($balance, 2)) ?></p>
        </div>
    </div>
</div>

<?php } ?>

<?php include '../templates/footer.php'; ?>