<?php
include '../auth/check.php';
include '../config/db.php';
include '../templates/header.php';

if ($_SESSION['user']['role'] !== 'admin') {
    echo '<div class="alert alert-danger">Unauthorized access. Admin only.</div>';
    include '../templates/footer.php';
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'delete_entry' && isset($_GET['entry_id'])) {
    $entryId = (int)$_GET['entry_id'];
    if ($entryId > 0) {
        $conn->query("DELETE FROM daily_entries WHERE id = $entryId");
        header('Location: dashboard.php?view=' . urlencode($_GET['view'] ?? ''));
        exit;
    }
}

$dq = $conn->query("SELECT SUM(quantity * price_per_unit) AS total FROM daily_entries WHERE date = CURDATE()");
$daily = $dq->fetch_assoc()['total'] ?: 0;

$mq = $conn->query("SELECT SUM(quantity * price_per_unit) AS total FROM daily_entries WHERE MONTH(date) = MONTH(CURDATE()) AND YEAR(date) = YEAR(CURDATE())");
$monthly = $mq->fetch_assoc()['total'] ?: 0;

$customerCount = $conn->query('SELECT COUNT(*) AS total FROM customers WHERE is_active = 1')->fetch_assoc()['total'] ?: 0;
$productCount = $conn->query('SELECT COUNT(*) AS total FROM products WHERE is_active = 1')->fetch_assoc()['total'] ?: 0;

$chartResults = $conn->query("SELECT DATE_FORMAT(date, '%Y-%m') AS month, SUM(quantity * price_per_unit) AS total FROM daily_entries GROUP BY month ORDER BY month DESC LIMIT 6");
$chartData = [];
$maxBar = 0;
while ($row = $chartResults->fetch_assoc()) {
    $row['total'] = (float)$row['total'];
    $chartData[] = $row;
    $maxBar = max($maxBar, $row['total']);
}
$chartData = array_reverse($chartData);

$view = $_GET['view'] ?? '';
$selectedMonth = isset($_GET['month']) && preg_match('/^\d{4}-\d{2}$/', $_GET['month']) ? $_GET['month'] : date('Y-m');
$entries = null;
$selectedMonthTotal = 0;
$selectedMonthEntries = 0;
$selectedMonthAvgDay = 0;
$selectedMonthGrowth = null;
$selectedMonthGrowthClass = 'text-muted';
$topCustomers = null;

$billingTotal = $conn->query("SELECT SUM(quantity * price_per_unit) AS total FROM daily_entries")->fetch_assoc()['total'] ?: 0;
$paidTotal = $conn->query("SELECT SUM(amount) AS total FROM payments")->fetch_assoc()['total'] ?: 0;
$outstandingBalance = max(0, $billingTotal - $paidTotal);

if ($view === 'month') {
    $summaryRes = $conn->query("SELECT SUM(quantity * price_per_unit) AS total, COUNT(*) AS row_count FROM daily_entries WHERE DATE_FORMAT(date, '%Y-%m') = '$selectedMonth'");
    $summary = $summaryRes->fetch_assoc();
    $selectedMonthTotal = $summary['total'] ?: 0;
    $selectedMonthEntries = $summary['row_count'] ?: 0;
    $selectedDays = cal_days_in_month(CAL_GREGORIAN, (int)substr($selectedMonth, 5, 2), (int)substr($selectedMonth, 0, 4));
    $selectedMonthAvgDay = $selectedDays ? $selectedMonthTotal / $selectedDays : 0;

    $prevMonth = date('Y-m', strtotime($selectedMonth . ' -1 month'));
    $prevSummary = $conn->query("SELECT SUM(quantity * price_per_unit) AS total FROM daily_entries WHERE DATE_FORMAT(date, '%Y-%m') = '$prevMonth'")->fetch_assoc();
    $prevTotal = $prevSummary['total'] ?: 0;
    $growthValue = $selectedMonthTotal - $prevTotal;
    $growthPct = $prevTotal > 0 ? ($growthValue / $prevTotal) * 100 : ($selectedMonthTotal > 0 ? 100 : 0);
    $selectedMonthGrowth = ($growthValue >= 0 ? '+' : '') . number_format($growthPct, 2) . '% vs ' . date('M Y', strtotime($prevMonth . '-01'));
    $selectedMonthGrowthClass = $growthValue >= 0 ? 'text-success' : 'text-danger';

    $topCustomers = $conn->query("SELECT c.name, SUM(d.quantity * d.price_per_unit) AS total FROM daily_entries d LEFT JOIN customers c ON c.id = d.customer_id WHERE DATE_FORMAT(d.date, '%Y-%m') = '$selectedMonth' GROUP BY d.customer_id ORDER BY total DESC LIMIT 5");
}

if ($view === 'day') {
    $entries = $conn->query("SELECT d.id, d.date, c.name AS customer, COALESCE(d.product_name, p.name, CONCAT('Product ', d.product_id)) AS product, d.quantity, d.price_per_unit, (d.quantity * d.price_per_unit) AS total FROM daily_entries d LEFT JOIN customers c ON c.id = d.customer_id LEFT JOIN products p ON p.id = d.product_id WHERE d.date = CURDATE() ORDER BY c.name, product");
}

if ($view === 'month') {
    $entries = $conn->query("SELECT d.id, d.date, c.name AS customer, COALESCE(d.product_name, p.name, CONCAT('Product ', d.product_id)) AS product, d.quantity, d.price_per_unit, (d.quantity * d.price_per_unit) AS total FROM daily_entries d LEFT JOIN customers c ON c.id = d.customer_id LEFT JOIN products p ON p.id = d.product_id WHERE DATE_FORMAT(d.date, '%Y-%m') = '$selectedMonth' ORDER BY d.date, c.name, product");
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3>Admin Dashboard</h3>
        <p class="mb-0">Welcome, <?= htmlspecialchars($_SESSION['user']['username']) ?></p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <a href="dashboard.php?view=day" class="text-decoration-none text-dark">
            <div class="card shadow-sm p-3 h-100 hover-shadow <?= $view === 'day' ? 'active-card' : '' ?>">
                <h5>Today's Sales</h5>
                <h2>₹ <?= number_format($daily, 2) ?></h2>
                <p class="text-muted mb-0">Click to view today’s entries</p>
            </div>
        </a>
    </div>
    <div class="col-md-6 mb-3">
        <a href="dashboard.php?view=month" class="text-decoration-none text-dark">
            <div class="card shadow-sm p-3 h-100 hover-shadow <?= $view === 'month' ? 'active-card' : '' ?>">
                <h5>Monthly Sales</h5>
                <h2>₹ <?= number_format($monthly, 2) ?></h2>
                <p class="text-muted mb-0">Click to view this month’s entries</p>
            </div>
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm p-3 h-100">
            <h5>Active Customers</h5>
            <h2><?= intval($customerCount) ?></h2>
            <p class="text-muted mb-0">Customers currently receiving service</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm p-3 h-100">
            <h5>Active Products</h5>
            <h2><?= intval($productCount) ?></h2>
            <p class="text-muted mb-0">Products available for delivery</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm p-3 h-100">
            <h5>Current Month</h5>
            <h2><?= date('F Y') ?></h2>
            <p class="text-muted mb-0">Sales overview for the month</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm p-3 h-100">
            <h5>Outstanding Balance</h5>
            <h2>₹ <?= number_format($outstandingBalance, 2) ?></h2>
            <p class="text-muted mb-0">Unpaid customer balance across accounts</p>
        </div>
    </div>
</div>

<?php if (!empty($chartData)): ?>
<div class="card chart-card mb-4">
    <h5>Last 6 Months Sales</h5>
    <p class="text-muted mb-3">Click any month to drill into that month’s entries.</p>
    <div class="chart">
        <?php if (!empty($chartData)): ?>
            <?php foreach ($chartData as $point):
                $width = $maxBar > 0 ? ($point['total'] / $maxBar) * 100 : 0;
                $isSelected = $view === 'month' && $selectedMonth === $point['month'];
            ?>
                <a href="dashboard.php?view=month&month=<?= htmlspecialchars($point['month']) ?>" class="chart-row-link <?= $isSelected ? 'selected' : '' ?>">
                    <div class="chart-label"><?= htmlspecialchars($point['month']) ?></div>
                    <div class="chart-bar"><div class="chart-fill" style="width: <?= number_format($width, 2) ?>%;"></div></div>
                    <div class="chart-value">₹ <?= number_format($point['total'], 2) ?></div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted">No historical sales data available yet.</p>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<?php if ($view === 'month'): ?>
    <div class="row mb-4 summary-grid">
        <div class="col-md-4">
            <div class="card summary-card h-100">
                <h5>Selected Month</h5>
                <p class="summary-label"><?= date('F Y', strtotime($selectedMonth . '-01')) ?></p>
                <p class="summary-value">₹ <?= number_format($selectedMonthTotal, 2) ?></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card summary-card h-100">
                <h5>Total Entries</h5>
                <p class="summary-value"><?= intval($selectedMonthEntries) ?></p>
                <p class="summary-note">Transactions in this month</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card summary-card h-100">
                <h5>Avg Per Day</h5>
                <p class="summary-value">₹ <?= number_format($selectedMonthAvgDay, 2) ?></p>
                <p class="summary-note">Daily average for selected month</p>
            </div>
        </div>
    </div>

    <div class="card shadow-sm p-3 mb-4">
        <h5>Month Performance</h5>
        <div class="row">
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="card summary-card h-100">
                    <h5>Growth vs Previous</h5>
                    <p class="summary-value <?= $selectedMonthGrowthClass ?>"><?= htmlspecialchars($selectedMonthGrowth) ?></p>
                </div>
            </div>
            <div class="col-md-8">
                <div class="chart">
                    <?php if ($topCustomers && $topCustomers->num_rows > 0): ?>
                        <?php while ($customer = $topCustomers->fetch_assoc()):
                            $width = $selectedMonthTotal > 0 ? ($customer['total'] / $selectedMonthTotal) * 100 : 0;
                        ?>
                            <div class="chart-row">
                                <div class="chart-label"><?= htmlspecialchars($customer['name']) ?></div>
                                <div class="chart-bar"><div class="chart-fill" style="width: <?= number_format($width, 2) ?>%;"></div></div>
                                <div class="chart-value">₹ <?= number_format($customer['total'], 2) ?></div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-muted">No customer revenue data for this month.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if ($view === 'day' || $view === 'month'): ?>
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h4 class="card-title mb-3"><?= $view === 'day' ? 'Today' : 'Month' ?> Entry Details</h4>
                    <?php if ($entries && $entries->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Customer</th>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Price</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $grandTotal = 0;
                                    while ($row = $entries->fetch_assoc()):
                                        $grandTotal += $row['total'];
                                    ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['date']) ?></td>
                                            <td><?= htmlspecialchars($row['customer']) ?></td>
                                            <td><?= htmlspecialchars($row['product']) ?></td>
                                            <td><?= htmlspecialchars($row['quantity']) ?></td>
                                            <td><?= htmlspecialchars($row['price_per_unit']) ?></td>
                                            <td><?= htmlspecialchars(number_format($row['total'], 2)) ?></td>
                                            <td class="text-center">
                                                <a href="dashboard.php?view=<?= urlencode($view) ?>&action=delete_entry&entry_id=<?= $row['id'] ?>" class="action-link text-danger" onclick="return confirm('Delete this entry?');">🗑️ Delete</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="fw-bold">
                                        <td colspan="5">Grand Total</td>
                                        <td>₹ <?= number_format($grandTotal, 2) ?></td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">No entries found for this <?= $view === 'day' ? 'day' : 'month' ?>.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card chart-card h-100">
                <h5>6-Month Revenue Trend</h5>
                <div class="chart">
                    <?php if (!empty($chartData)): ?>
                        <?php foreach ($chartData as $point):
                            $width = $maxBar > 0 ? ($point['total'] / $maxBar) * 100 : 0;
                        ?>
                            <div class="chart-row">
                                <div class="chart-label"><?= htmlspecialchars($point['month']) ?></div>
                                <div class="chart-bar"><div class="chart-fill" style="width: <?= number_format($width, 2) ?>%;"></div></div>
                                <div class="chart-value">₹ <?= number_format($point['total'], 2) ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No sales trend data available yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include '../templates/footer.php'; ?>
