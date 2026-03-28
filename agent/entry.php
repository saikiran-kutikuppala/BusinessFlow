<?php
include '../auth/check.php';
include '../config/db.php';
include '../templates/header.php';

$date = $_GET['date'] ?? date('Y-m-d');

$customers = $conn->query("SELECT * FROM customers WHERE is_active = 1");
$products = $conn->query("SELECT * FROM products WHERE is_active = 1");
?>

<h2>Daily Entry</h2>

<form method="post" action="save.php" class="mb-4">
    <div class="mb-3">
        <label class="form-label">Entry Date</label>
        <input type="date" name="date" value="<?= htmlspecialchars($date) ?>" class="form-control" required>
    </div>

    <div class="table-responsive mb-3">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Customer</th>
                    <?php foreach ($products as $p): ?>
                        <th><?= htmlspecialchars($p['name']) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['name']) ?></td>
                        <?php foreach ($products as $p): ?>
                            <td>
                                <input type="number" step="0.1" min="0" name="qty_<?= $c['id'] ?>_<?= $p['id'] ?>" class="form-control">
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <button class="btn btn-success">Save</button>
</form>

<?php include '../templates/footer.php'; ?>