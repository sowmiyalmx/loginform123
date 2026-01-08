<?php
class User_model extends CI_Model {

    public function store($data)
    {
        
        return $this->db->insert('user', $data);
    }

    public function getLastId()
    {
        return $this->db->insert_id();
    }

    public function get_user($email)
    {
        return $this->db->get_where('user', ['email' => $email])->row();
    }

    
    public function changeUserPassword($user_id, $new_password)
    {
        return $this->db->update(
            'user',
            ['password' => password_hash($new_password, PASSWORD_DEFAULT)],
            ['id' => $user_id]
        );
    }
 
    public function oldPasswordMatches($user_id, $old_password)
    {
        $user = $this->db->get_where('user', ['id' => $user_id])->row();

        if (!$user) {
            return false;
        }

        return password_verify($old_password, $user->password);
    }
}
?>
