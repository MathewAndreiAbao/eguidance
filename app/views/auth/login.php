<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>EGUIDANCE - Login</title>
</head>
<body>
    <h1>Login (enter email)</h1>
    <form method="post" action="<?= BASE_URL ?>/auth/login">
        <label>Email: <input type="email" name="email" required></label>
        <button type="submit">Send OTP</button>
    </form>
</body>
</html>
