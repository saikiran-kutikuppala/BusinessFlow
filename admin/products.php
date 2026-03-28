<?php include '../auth/check.php'; include '../config/db.php'; include '../templates/header.php'; ?>
<?php
if ($_SESSION['user']['role'] !== 'admin') {
    echo '<div class="alert alert-danger">Unauthorized access. Admin only.</div>';
    include '../templates/footer.php';
    exit;
}
?>

<h2>Products</h2>
<a href="dashboard.php" class="btn btn-secondary btn-sm mb-3">Back to Dashboard</a>

<form method="post" class="mb-3">
    <div class="form-group">
        <input type="text" name="name" class="form-control" placeholder="Name" required>
    </div>
    <div class="form-group">
        <input type="text" name="unit" class="form-control" placeholder="Unit" required>
    </div>
    <div class="form-group">
        <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" required>
    </div>
    <div class="form-actions">
        <button class="btn btn-success">Add</button>
    </div>
</form>

<div class="form-group mb-4">
    <input id="productSearch" type="search" class="form-control" placeholder="Search products...">
</div>

<?php
if($_POST){
    $name = $conn->real_escape_string(trim($_POST['name']));
    $unit = $conn->real_escape_string(trim($_POST['unit']));
    $price = (float)$_POST['price'];
    $conn->query("INSERT INTO products (name, unit, default_price) VALUES ('$name', '$unit', $price)");
}

if(isset($_GET['del'])){
    $pid = (int)$_GET['del'];
    $conn->query("UPDATE products SET is_active = 0 WHERE id = $pid");
}

$res = $conn->query("SELECT * FROM products WHERE is_active = 1");
?>

<table class="table" id="productTable">
<thead>
<tr><th>Name</th><th>Price</th><th>Action</th></tr>
</thead>
<tbody>
<?php while($r=$res->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($r['name']) ?></td>
<td><?= htmlspecialchars($r['default_price']) ?></td>
<td>
    <a class="action-link text-danger" onclick="return confirm('Archive product?')" href="?del=<?= $r['id'] ?>">🗄️ Archive</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
<script>
document.getElementById('productSearch').addEventListener('input', function() {
    var query = this.value.toLowerCase();
    document.querySelectorAll('#productTable tbody tr').forEach(function(row) {
        var text = row.textContent.toLowerCase();
        row.style.display = text.includes(query) ? '' : 'none';
    });
});
</script>

<?php include '../templates/footer.php'; ?>