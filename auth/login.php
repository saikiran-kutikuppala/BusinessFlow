<?php
session_start();
include __DIR__ . '/../config/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $stmt = $conn->prepare('SELECT id, username, password_hash, role FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($row = $res->fetch_assoc()) {
            if (password_verify($password, $row['password_hash'])) {
                if ($row['role'] === 'delivery') {
                    $row['role'] = 'agent';
                    $updateRole = $conn->prepare("UPDATE users SET role = 'agent' WHERE id = ?");
                    $updateRole->bind_param('i', $row['id']);
                    $updateRole->execute();
                }

                $_SESSION['user'] = [
                    'id' => $row['id'],
                    'username' => $row['username'],
                    'role' => $row['role']
                ];

                if ($row['role'] === 'admin') {
                    header('Location: ../admin/dashboard.php');
                    exit;
                }

                header('Location: ../agent/entry.php');
                exit;
            }
        }

        $error = 'Invalid username or password.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Business Login</title>
    <link rel="stylesheet" href="/business/templates/style.css">
</head>
<body class="app-shell">
<main class="container">
    <div class="page-title">
        <div>
            <h2>Business Login</h2>
            <p class="text-muted">Sign in to access your dashboard.</p>
        </div>
    </div>
    <div class="card" style="max-width: 540px; margin: 0 auto;">
        <h4>Sign In</h4>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>
</main>
</body>
</html>