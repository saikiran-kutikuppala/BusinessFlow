<?php
include '../auth/check.php';
include '../config/db.php';
include '../templates/header.php';

if ($_SESSION['user']['role'] !== 'admin') {
    echo '<div class="alert alert-danger">Unauthorized access. Admin only.</div>';
    include '../templates/footer.php';
    exit;
}

if (isset($_GET['restore_customer'])) {
    $cid = (int)$_GET['restore_customer'];
    $conn->query("UPDATE customers SET is_active = 1 WHERE id = $cid");
    header('Location: archive.php');
    exit;
}

if (isset($_GET['restore_product'])) {
    $pid = (int)$_GET['restore_product'];
    $conn->query("UPDATE products SET is_active = 1 WHERE id = $pid");
    header('Location: archive.php');
    exit;
}

$archivedCustomers = $conn->query('SELECT * FROM customers WHERE is_active = 0');
$archivedProducts = $conn->query('SELECT * FROM products WHERE is_active = 0');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3>Restore History</h3>
        <p class="mb-0">Restore deleted customers and products that still have historical entries.</p>
    </div>
    <a href="dashboard.php" class="btn btn-secondary btn-sm">Back to Dashboard</a>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm p-3 h-100">
            <h4>Archived Customers</h4>
            <?php if ($archivedCustomers->num_rows === 0): ?>
                <div class="alert alert-info">No removed customers found.</div>
            <?php else: ?>
                <table class="table table-bordered mt-3">
                    <thead>
                        <tr><th>Name</th><th>Phone</th><th>Address</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $archivedCustomers->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['phone']) ?></td>
                                <td><?= htmlspecialchars($row['address']) ?></td>
                                <td>
                                    <a href="archive.php?restore_customer=<?= $row['id'] ?>" class="btn btn-sm btn-success">Restore</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow-sm p-3 h-100">
            <h4>Archived Products</h4>
            <?php if ($archivedProducts->num_rows === 0): ?>
                <div class="alert alert-info">No removed products found.</div>
            <?php else: ?>
                <table class="table table-bordered mt-3">
                    <thead>
                        <tr><th>Name</th><th>Unit</th><th>Price</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $archivedProducts->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['unit']) ?></td>
                                <td><?= htmlspecialchars($row['default_price']) ?></td>
                                <td>
                                    <a href="archive.php?restore_product=<?= $row['id'] ?>" class="btn btn-sm btn-success">Restore</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../templates/footer.php'; ?>