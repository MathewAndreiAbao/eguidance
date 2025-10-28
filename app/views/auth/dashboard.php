<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>EGUIDANCE - Dashboard</title>
</head>
<body>
    <h1>Welcome to EGUIDANCE</h1>
    <p>You are logged in as: <?= isset($email) ? htmlspecialchars($email) : 'Unknown' ?></p>
    <p><a href="<?= BASE_URL ?>/auth/logout">Logout</a></p>
</body>
</html>
