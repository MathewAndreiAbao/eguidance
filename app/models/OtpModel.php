<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class OtpModel extends Model {
    protected $table = 'otps';

    public function create_otp($user_id, $code, $expires_at) {
        return $this->insert([
            'user_id' => $user_id,
            'code' => $code,
            'expires_at' => $expires_at
        ]);
    }

    public function verify_otp($email, $code) {
        return $this->db->table($this->table)
                        ->join('users', 'otps.user_id = users.id')
                        ->where('users.email', $email)
                        ->where('otps.code', $code)
                        ->where('otps.expires_at >=', date('Y-m-d H:i:s'))
                        ->get();
    }
}

?>
