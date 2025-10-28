<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>EGUIDANCE - Verify OTP</title>
</head>
<body>
    <h1>Enter OTP</h1>
    <form method="post" action="<?= BASE_URL ?>/auth/verify_otp">
        <label>Email: <input type="email" name="email" required></label>
        <label>OTP: <input type="text" name="code" required></label>
        <button type="submit">Verify</button>
    </form>
</body>
</html>
