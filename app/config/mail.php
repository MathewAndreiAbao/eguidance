<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

return [
    'protocol' => 'smtp',
    'smtp_host' => 'smtp.gmail.com',
    'smtp_user' => 'your@gmail.com',
    'smtp_pass' => 'your_app_password',
    'smtp_port' => 587,
    'smtp_crypto' => 'tls'
];

?>
