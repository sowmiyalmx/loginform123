<?php
class Crud extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Crud_model');
        $this->load->helper('url');
    }

    //displaying data
    public function displaydata()
    {
        $result['data']=$this->Crud_model->display_records();
        $this->load->view('display_records',$result);
    }
    //deleting data
    public function deletedata()
    {
        $id=$this->input->get('id');
        $response=$this->Crud_model->deleteRecordById($id);
        if($response==true)
        {
            echo "record deleted successfully";
        }
        else{
            echo "deletion failed";
        }
    }
    //inserting data

    public function savedata()
    {
        
        $this->load->view('insert');
        // print_r($_POST);
        // exit();
        if($this->input->post('save'))
        {
            print_r($_POST);
            $data['first_name']= $this->input->post('first_name');
            $data['last_name']= $this->input-> post('last_name');
            $data['email']= $this->input->post('email');
            $response=$this->Crud_model->saverecords($data);
            if($response==true)
            {
                echo "inserted successfully";
            }
            else{
                echo "insertion failed";
            }
        }
    }
    //updating data
    public function updatedata()
    {
       $id=$this->input->get('id');
       $result['data']=$this->Crud_model->displayrecordsById($id);
       $this->load->view('update_record',$result);
         if($this->input->post('update'))
         {
        //   $id=$this->input->post('id');
          $first_name= $this->input->post('first_name');
          $last_name= $this->input-> post('last_name');
          $email= $this->input->post('email');
        $this->Crud_model->update_record($first_name,$last_name,$email,$id);
        echo "record updated successfully";
        
         }

    }
}
?>