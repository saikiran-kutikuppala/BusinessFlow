<?php
session_start();

if (isset($_SESSION['user']['role'])) {
    if ($_SESSION['user']['role'] === 'admin') {
        header('Location: admin/dashboard.php');
        exit;
    }

    if($_SESSION['user']['role'] === 'agent'){
        header('Location: agent/entry.php');
        exit;
    }

    header('Location: auth/login.php');
    exit;
}

header('Location: auth/login.php');
exit;