<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Units extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Units_model');
        $this->load->helper(array('form', 'url'));
        $this->load->library('session');
 


         if (!$this->session->userdata('logged_in')) {
        redirect('auth/login');
    }
    }
        
       

    // Display the add product form
    public function index() {


         $this->output
             ->set_header('Expires: Mon, 26 Jul 1997 05:00:00 GMT')
             ->set_header('Last-Modified: ' . gmdate("D, d M Y H:i:s") . ' GMT')
             ->set_header('Cache-Control: no-store, no-cache, must-revalidate')
             ->set_header('Cache-Control: post-check=0, pre-check=0', false)
             ->set_header('Pragma: no-cache');
    
        $this->load->view('addproduct'); // adjust path as needed
    }

    // Handle form submission without validatio
    public function add() {
    if ($this->input->method() === 'post') {
        // collect the POST data
        $units = $this->input->post('units');
        $data = array('units' => $units);

        // call the model to add the data
        if ($this->Units_model->add_unit($data)) {
            $this->session->set_flashdata('unit_success', 'Units added successfully!');
        } else {
            $this->session->set_flashdata('unit_success', 'Failed to add units.');
        }
    }

    // after processing, redirect or load a view
    redirect('units');  // or wherever you want to show the form again
}

///autocomplete serach for units
public function search() {
    $term = $this->input->get('term');
    $this->load->model('Units_model');
    $results = $this->Units_model->search_units($term);

    $data = array();
    foreach ($results as $row) {
        $data[] = $row['units'];
    }

    echo json_encode($data);
}

   public function manage()
   {
    $this->load->library('pagination');
    $search = $this->input->get('search', true) ?? '';   // fallback to empty string if null
    $search = (string) $search;
    $search = trim($search);
    $search = preg_replace('/[^\P{C}]+/u', '', $search);

    // Pagination settings
    $config['base_url'] = site_url('Units/manage?search=' . urlencode($search ?? ''));
    $config['total_rows'] = $this->Units_model->get_total_count($search); // use real count
 
    $config['per_page'] = 10;

    $total = $this->Units_model->get_total_count($search);
    if ($total <= $config['per_page']) {
    $config['total_rows'] = $config['per_page'] + 1; // Force one extra row to always show pagination
     } else {
    $config['total_rows'] = $total;
     }
    $config['page_query_string'] = true;
    $config['query_string_segment'] = 'page';
  

    // Bootstrap 5 / Sneat-style pagination
    $config['full_tag_open'] = '<ul class="pagination">';
    $config['full_tag_close'] = '</ul>';
    $config['first_tag_open'] = '<li class="page-item">';
    $config['first_tag_close'] = '</li>';
    $config['first_link'] = '<i class="tf-icon bx bx-chevrons-left"></i>';
    $config['last_tag_open'] = '<li class="page-item">';
    $config['last_tag_close'] = '</li>';
    $config['last_link'] = '<i class="tf-icon bx bx-chevrons-right"></i>';
    $config['next_tag_open'] = '<li class="page-item">';
    $config['next_tag_close'] = '</li>';
    $config['next_link'] = '<i class="tf-icon bx bx-chevron-right"></i>';
    $config['prev_tag_open'] = '<li class="page-item">';
    $config['prev_tag_close'] = '</li>';
    $config['prev_link'] = '<i class="tf-icon bx bx-chevron-left"></i>';
    $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
    $config['cur_tag_close'] = '</a></li>';
    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';
    $config['attributes'] = ['class' => 'page-link'];

    $this->pagination->initialize($config);

    // Convert ?page=2 to offset
    $page = (int) $this->input->get('page');
     $page = ($page) ? $page : 0;
    //$offset = ($page > 0) ? ($page - 1) * $config['per_page'] : 0;

    $data['unit'] = $this->Units_model->get_filtered_records($search, $config['per_page'], $page);
    $data['pagination_links'] = $this->pagination->create_links();
    $data['search'] = $search;

    $this->load->view('manageunit', $data);
}


        


}

    