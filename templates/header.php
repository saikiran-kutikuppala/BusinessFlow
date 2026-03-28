<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
$currentPage = basename($_SERVER['SCRIPT_NAME']);
$isAgent = isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'agent';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Business</title>
    <link rel="stylesheet" href="/business/templates/style.css">
</head>

<body class="app-shell">
<div class="admin-shell">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="logo">⚙️</div>
            <div>
                <span class="brand-name">Business</span>
            </div>
            <button type="button" class="sidebar-toggle" aria-label="Toggle sidebar">«</button>
        </div>
        <nav class="sidebar-nav">
            <?php if ($isAgent): ?>
                <a href="/business/agent/entry.php" class="sidebar-link <?= $currentPage === 'entry.php' ? 'active' : '' ?>"><span class="link-icon">✍️</span><span class="link-text">Daily Entry</span></a>
                <a href="/business/agent/view.php" class="sidebar-link <?= $currentPage === 'view.php' ? 'active' : '' ?>"><span class="link-icon">📄</span><span class="link-text">View Entry</span></a>
            <?php else: ?>
                <a href="/business/admin/dashboard.php" class="sidebar-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>"><span class="link-icon">🏠</span><span class="link-text">Dashboard</span></a>
                <a href="/business/admin/customers.php" class="sidebar-link <?= $currentPage === 'customers.php' ? 'active' : '' ?>"><span class="link-icon">👥</span><span class="link-text">Customers</span></a>
                <a href="/business/admin/products.php" class="sidebar-link <?= $currentPage === 'products.php' ? 'active' : '' ?>"><span class="link-icon">🛒</span><span class="link-text">Products</span></a>
                <a href="/business/admin/users.php" class="sidebar-link <?= $currentPage === 'users.php' ? 'active' : '' ?>"><span class="link-icon">👤</span><span class="link-text">Users</span></a>
                <a href="/business/admin/payments.php" class="sidebar-link <?= $currentPage === 'payments.php' ? 'active' : '' ?>"><span class="link-icon">💳</span><span class="link-text">Payments</span></a>
                <a href="/business/admin/reports.php" class="sidebar-link <?= $currentPage === 'reports.php' ? 'active' : '' ?>"><span class="link-icon">📊</span><span class="link-text">Reports</span></a>
                <a href="/business/admin/archive.php" class="sidebar-link <?= $currentPage === 'archive.php' ? 'active' : '' ?>"><span class="link-icon">🗄️</span><span class="link-text">Restore</span></a>
            <?php endif; ?>
        </nav>
    </aside>
    <div class="admin-content">
        <header class="topbar">
            <div class="brand">
                <div class="logo">⚙️</div>
                <div>
                    <span class="brand-name">Business</span>
                </div>
            </div>
            <div class="topbar-actions">
                <?php if (isset($_SESSION['user'])): ?>
                    <span><?= $_SESSION['user']['role'] === 'agent' ? '👤' : '⚙️' ?> <?= htmlspecialchars($_SESSION['user']['username']) ?> (<?= htmlspecialchars($_SESSION['user']['role']) ?>)</span>
                    <a href="/business/auth/logout.php" class="btn btn-secondary">Logout</a>
                <?php endif; ?>
            </div>
        </header>
        <main class="container">

