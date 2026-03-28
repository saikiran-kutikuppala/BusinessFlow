<?php include '../auth/check.php'; include '../config/db.php'; include '../templates/header.php'; ?>
<?php
if ($_SESSION['user']['role'] !== 'admin') {
    echo '<div class="alert alert-danger">Unauthorized access. Admin only.</div>';
    include '../templates/footer.php';
    exit;
}
?>

<h2>Users</h2>
<a href="dashboard.php" class="btn btn-secondary btn-sm mb-3">Back to Dashboard</a>

<form method="post" class="mb-3">
    <div class="form-group">
        <input type="text" name="username" class="form-control" placeholder="Username" required>
    </div>
    <div class="form-group">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
    </div>
    <div class="form-group">
        <select name="role" class="form-control">
            <option value="admin">Admin</option>
            <option value="agent">Agent</option>
        </select>
    </div>
    <div class="form-actions">
        <button class="btn btn-success">Add</button>
    </div>
</form>

<div class="form-group mb-4">
    <input id="userSearch" type="search" class="form-control" placeholder="Search users...">
</div>

<?php
if($_POST){
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (username,password_hash,role)
    VALUES ('{$_POST['username']}','$pass','{$_POST['role']}')");
}

if(isset($_GET['del'])){
    $conn->query("DELETE FROM users WHERE id=".$_GET['del']);
}

$res = $conn->query("SELECT * FROM users");
?>

<table class="table" id="userTable">
    <thead>
        <tr><th>User</th><th>Role</th><th>Action</th></tr>
    </thead>
    <tbody>
        <?php while($r=$res->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($r['username']) ?></td>
            <td><?= htmlspecialchars($r['role']) ?></td>
            <td>
                <a class="action-link text-danger" onclick="return confirm('Delete user?')" href="?del=<?= $r['id'] ?>">🗑️ Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<script>
document.getElementById('userSearch').addEventListener('input', function() {
    var query = this.value.toLowerCase();
    document.querySelectorAll('#userTable tbody tr').forEach(function(row) {
        var text = row.textContent.toLowerCase();
        row.style.display = text.includes(query) ? '' : 'none';
    });
});
</script>

<?php include '../templates/footer.php'; ?>