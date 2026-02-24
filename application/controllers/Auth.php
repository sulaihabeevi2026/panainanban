<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
       
    }

    public function index() {
        $this->load->view('login');
    }  


    public function login() {
        $identity = $this->input->post('identity');
        $password = $this->input->post('password');
        $user = $this->User_model->check_login($identity, $password);

        if ($user) {
            //  session data on successful login
            $this->session->set_userdata([
                'user_id'   => $user->id,
                'username'  => $user->username,
                'logged_in' => true
            ]);
            redirect('dashboard'); //  success → go to dashboard
        } else {
            $this->session->set_flashdata('error', 'Invalid Email/Username or Password');
            redirect('auth'); //  failure → back to login
        }
    }
     ///logout

    public function logout() {
    $user_id = $this->session->userdata('user_id');

    if ($user_id) {
        // Call model to log the logout time
        $this->User_model->log_logout_time($user_id);
    }

    //  Remove session data on logout
        $this->session->unset_userdata(['user_id', 'username', 'logged_in']);

        //  Destroy session completely
        $this->session->sess_destroy();

        // Redirect to login page with full refresh
        redirect('auth', 'refresh');
    }
        
    
}


