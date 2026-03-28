<?php
include '../auth/check.php';
include '../config/db.php';
include '../templates/header.php';

if ($_SESSION['user']['role'] !== 'admin') {
    echo '<div class="alert alert-danger">Unauthorized access. Admin only.</div>';
    include '../templates/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['name']))) {
    $name = $conn->real_escape_string(trim($_POST['name']));
    $phone = $conn->real_escape_string(trim($_POST['phone']));
    $address = $conn->real_escape_string(trim($_POST['address']));

    $conn->query("INSERT INTO customers (name, phone, address) VALUES ('$name', '$phone', '$address')");
}

if (isset($_GET['del'])) {
    $cid = (int)$_GET['del'];
    $conn->query("UPDATE customers SET is_active = 0 WHERE id = $cid");
}

$res = $conn->query('SELECT * FROM customers WHERE is_active = 1');
?>

<h2>Customers</h2>
<a href="dashboard.php" class="btn btn-secondary btn-sm mb-3">Back to Dashboard</a>

<form method="post" class="row g-2 mb-3">
    <div class="col-md-4">
        <input name="name" placeholder="Name" class="form-control" required>
    </div>
    <div class="col-md-3">
        <input name="phone" placeholder="Phone" class="form-control">
    </div>
    <div class="col-md-4">
        <input name="address" placeholder="Address" class="form-control">
    </div>
    <div class="col-md-1">
        <button class="btn btn-success w-100">Add</button>
    </div>
</form>

<div class="form-group mb-4">
    <input id="customerSearch" type="search" class="form-control" placeholder="Search customers...">
</div>

<table class="table table-bordered">
    <thead>
        <tr><th>Name</th><th>Phone</th><th>Address</th><th>Action</th></tr>
    </thead>
    <tbody>
        <?php while ($r = $res->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($r['name']) ?></td>
                <td><?= htmlspecialchars($r['phone']) ?></td>
                <td><?= htmlspecialchars($r['address']) ?></td>
                <td>
                    <a class="action-link text-danger" onclick="return confirm('Archive customer?')" href="?del=<?= $r['id'] ?>">🗄️ Archive</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<script>
document.getElementById('customerSearch').addEventListener('input', function() {
    var query = this.value.toLowerCase();
    document.querySelectorAll('table tbody tr').forEach(function(row) {
        var text = row.textContent.toLowerCase();
        row.style.display = text.includes(query) ? '' : 'none';
    });
});
</script>

<?php include '../templates/footer.php'; ?>