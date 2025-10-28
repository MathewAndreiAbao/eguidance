<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class UserModel extends Model {
    protected $table = 'users';

    public function get_user_by_email($email) {
        return $this->db->table($this->table)
                        ->where('email', $email)
                        ->get();
    }

    public function create_user($data) {
        return $this->insert($data);
    }
}

?>
