<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class Lauth {
    /** @var Invoker|null */
    protected $call;

    /** @var Session|null */
    protected $session;

    protected $userModel;
    protected $otpModel;
    protected $mailer;

    public function __construct()
    {
        // Ensure database and session libraries are available
        $this->call = load_class('invoker', 'kernel');
        $this->call->database();
        $this->call->library('session');

        // Load models
        $this->call->model('UserModel');
        $this->call->model('OtpModel');

        $this->userModel = lava_instance()->UserModel;
        $this->otpModel = lava_instance()->OtpModel;

        // Mailer
        $this->call->library('Mailer');
        $this->mailer = lava_instance()->Mailer;
    }

    public function send_otp($email)
    {
        // find user
        $user = $this->userModel->get_user_by_email($email);
        if (!$user) return ['success' => false, 'message' => 'User not found'];

        $user_id = $user['id'];
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expires = date('Y-m-d H:i:s', time() + 300); // 5 minutes

        $this->otpModel->create_otp($user_id, $code, $expires);

        $sent = $this->mailer->send_otp_email($email, $code);
        if ($sent) {
            return ['success' => true, 'message' => 'OTP sent'];
        }
        return ['success' => false, 'message' => 'Failed to send OTP'];
    }

    public function verify_otp($email, $code)
    {
        $row = $this->otpModel->verify_otp($email, $code);
        if (!$row) return ['success' => false, 'message' => 'Invalid or expired OTP'];

        // Fetch user
        $user = $this->userModel->get_user_by_email($email);
        if (!$user) return ['success' => false, 'message' => 'User not found'];

        // Set session and return
        $this->session = lava_instance()->session;
        $this->session->set_userdata(['user_id' => $user['id'], 'user_role' => $user['role'], 'user_email' => $user['email']]);

        return ['success' => true, 'message' => 'OTP verified', 'user' => $user];
    }
}

?>
