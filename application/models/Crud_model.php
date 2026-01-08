<?php
class Crud_model extends CI_Model {

    public function saverecords($data)
    {
        $this->db->insert('crud1',$data);
        return true;
    }
     public function display_records()
     {
        $query=$this->db->get('crud1');
        return $query->result();         

     }
     public function deleteRecordById($id)
     {
        $this->db->query("DELETE FROM crud1 WHERE id='".$id."'");
        return true;
     }
    public  function displayrecordsById($id)
    {
      $query=$this->db->query("SELECT * FROM crud1 WHERE id='".$id." '");
        return $query->result();
       
}
    public function update_record($first_name,$last_name,$email,$id){
        $this->db->query("UPDATE crud1 SET first_name='$first_name', last_name='$last_name', email='$email' WHERE id='".$id."'");
      

    }
    public function get_user_by_email($email){
        $query = $this->db->get_where('user', array('email' => $email));
        return $query->row();
    }
    
}
?>
