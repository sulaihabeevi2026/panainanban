<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Logout extends CI_Controller {

    public function logout()
	{

        $this->session->set_flashdata('success','You Have Successfully Logged Out.');
        $this->session->unset_userdata('user_id');
        $this->session->sess_destroy();
        
        redirect('auth');


	}
}


