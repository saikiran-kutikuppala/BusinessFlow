<?php
session_start();
$_SESSION = [];
session_destroy();
header('Location: /business/index.php');
exit;
