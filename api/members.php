<?php
require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json');

$result = db()->query("SELECT id, name, email, phone, plan, status, joined_on FROM members WHERE status = 'Active' ORDER BY id DESC");
echo json_encode($result->fetch_all(MYSQLI_ASSOC));
