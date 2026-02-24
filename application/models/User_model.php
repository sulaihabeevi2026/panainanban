<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class User_model extends CI_Model {

    public function check_login($identity, $password) {
        $this->db->group_start()
                 ->where('email', $identity)
                 ->or_where('username', $identity)
                 ->group_end();
       

        $query = $this->db->get('panaicode_table');
        if ($query->num_rows() == 1) {
        $user = $query->row();

        // Verify password with password_verify
        if (password_verify($password, $user->password)) {
            return $user;
        }
    }

    return false;
}
       
    
    // Update email and/or password for a user
    public function update_profile($user_id, $email, $password = null) {
        $data = ['email' => $email];

        if (!empty($password)) {
            // Hash the password before saving
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->db->where('id', $user_id);
        return $this->db->update('panaicode_table', $data);
    }


     public function get_user_by_id($user_id) {
        return $this->db->get_where('panaicode_table', ['id' => $user_id])->row();
    }


    // logout
    public function log_logout_time($user_id) {
        $this->db->where('id', $user_id);
        return $this->db->update('panaicode_table', [
            'last_logout' => date('Y-m-d H:i:s')
        ]);
    }
}


