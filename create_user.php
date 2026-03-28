<?php
include 'config/db.php';

$adminPass = password_hash("admin123", PASSWORD_DEFAULT);
$agentPass = password_hash("agent123", PASSWORD_DEFAULT);

$conn->query("INSERT INTO users (username,password_hash,role)
VALUES ('admin','$adminPass','admin')");

$conn->query("INSERT INTO users (username,password_hash,role)
VALUES ('agent','$agentPass','agent')");

echo "Users created. Delete this file now.";