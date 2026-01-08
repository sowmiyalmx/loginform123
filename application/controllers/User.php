<?php

class User extends CI_Controller {
    public function __construct()
    {
    parent::__construct();
    $this->load->library('session');
    $this->load->helper('url');
     $this->load->database();
    $this->load->model('user_model');
    $this->load->library('form_validation');

    }


    public function index()
    {
        // $this->load->helper('url');
        $this->load->view('register');
    }
    public function register()
    {
        // $this->load->database();
        // $this->load->model('user_model');
        // $this->load->helper('url');
        $data['name'] = $this->input->post('name');
        $data ['email']= $this->input->post('email');
        $data['password'] = password_hash(
        $this->input->post('password'),PASSWORD_DEFAULT);

       $response= $this->user_model->store($data);
       $last_id= $this->user_model->getLastId();
       if($response==true){
        echo "Registration successful.Your user id is ".$last_id;
       }
       else{
        echo "Registration failed";
       }
    }


    public function signup()
    {


        // $this->load->helper('url');
        // $this->load->library('form_validation');
        $this->load->view('signup_form');
        

    }
    public function submit()
    {
        // $this->load->helper('url');
        // $this->load->library('form_validation');
        // $this->load->database();

        $this->form_validation->set_rules('email','email','required|is_unique[user.email]',array('is_unique'=>'This email already exists'));
        $this->form_validation->set_rules('name','name','required');
        $this->form_validation->set_rules('password','password','required');
        if($this->form_validation->run()==false){
           $this->load->view('signup_form');
           
        }else{
            $data['name'] = $this->input->post('name');
            $data ['email']= $this->input->post('email');
            $data['password'] = password_hash(
    $this->input->post('password'),
    PASSWORD_DEFAULT
);

            // $this->load->database();
            // $this->load->model('user_model');
            $response= $this->user_model->store($data);
            if($response==true){
                echo "Data recorded successfully";
            }
            else{
                echo "Data not recorded";
            }
        }
       
    }
    public function login()
    {
        // $this->load->helper('url');
        // $this->load->library('session');
         
       if($this->session->has_userdata('id'))
       {
            redirect('user/home');
       }

   
       
        // $this->load->library('form_validation');
        $this->load->view('login_form');
       }
    
    public function login_form()
    {
        // $this->load->helper('url');
        // $this->load->library('form_validation');
        $this->form_validation->set_rules('email','email','required');
        $this->form_validation->set_rules('password','password','required');
        if($this->form_validation->run()==false){
            $this->load->view('login_form');
        }
        else{
    
        $email = $this->input->post('email');
        $password = $this->input->post('password');
        $this->load->database();
        // $this->load->model('user_model');
        if($user=$this->user_model->get_user($email)){
            if($user->password==$password){
                // $this->load->library('session');
                $this->session->set_userdata('id',$user->id);
                redirect('user/home');
              
            }
            else{
                echo "login error";
            }
        }
            else{
                echo "User not found,no acc exists";
            }

        }
    }
    

        
        
        public function home()
        {
            // $this->load->helper('url');
            $this->load->view('home');
        }
    public function logout(){
        // $this->load->helper('url');
        // $this->load->library('session');
        $this->session->unset_userdata('id');
        redirect('user/login');
    }
    public function change_password()
    {
        if($this->session->has_userdata('id')){
            $this->load->view('change_password_form');
        }
        else{
            redirect('user/login');
        }
        }
        public function update_password()
        {
            // $this->load->helper('url');
            // $this->load->library('form_validation');
            $this->form_validation->set_rules('old_password','old_password','required');
            $this->form_validation->set_rules('new_password','new_password','required');
            $this->form_validation->set_rules('confirm_password','confirm_password','required|matches[new_password]');
            
            
            if($this->form_validation->run()==false){
                $this->load->view('change_password_form');
            }
            else{
                $old_password= $this->input->post('old_password');
                $new_password= $this->input->post('new_password');
               $confirm_password= $this->input->post('confirm_password');



               if(strcmp($old_password,$new_password)==0)
               {
                    $message=("Old and new password must be different");

               }
               else{
                $id=$this->session->userdata('id');
                $this->user_model->oldPasswordMatches($id,$old_password);
                $this->user_model->changeUserPassword($id,$new_password);
                $message="Password changed successfully";
               }

               $this->load->view('change_password_form',array('message'=>$message));
                
          

                
            
        }
            
                
        }
        public function forgot_password()
        {
            // $this->load->helper('url');
            $this->load->view('forgot_password_form');
        }
        
            
            
            
}
        
    
       


 










   

   

?>