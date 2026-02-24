<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Product extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Product_model');
        $this->load->library('session');


         if (!$this->session->userdata('logged_in')) {
        redirect('auth/login');
    }
    }
         public function index() {
        // ✅ Set cache prevention headers here — this is correct!
        $this->output
             ->set_header('Expires: Mon, 26 Jul 1997 05:00:00 GMT')
             ->set_header('Last-Modified: ' . gmdate("D, d M Y H:i:s") . ' GMT')
             ->set_header('Cache-Control: no-store, no-cache, must-revalidate')
             ->set_header('Cache-Control: post-check=0, pre-check=0', false)
             ->set_header('Pragma: no-cache');

        $this->load->view('addproduct'); // adjust path as needed
    }

    // Handle form submission without validation
    public function add() {


         if ($this->input->method() === 'post') {
        $name  = $this->input->post('name');
      

        $data = array(
            'name'  => $name,
           
        );
    }

    // Save to DB using model
       if ($this->Product_model->add_product($data)) {
       $this->session->set_flashdata('product_success', 'Product added successfully!');
            } else {
    $this->session->set_flashdata('product_success', 'Failed to add product.');
         }
   // Redirect back to form
        redirect('product');
    }
//autocomplete search for product
      public function search() {
    $term = $this->input->get('term');
    $this->load->model('Product_model');
    $results = $this->Product_model->search_products($term);

    $data = array();
    foreach ($results as $row) {
        $data[] = $row['name'];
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
    $config['base_url'] = site_url('product/manage?search=' . urlencode($search ?? ''));
    $config['total_rows'] = $this->Product_model->get_total_count($search); // use real count
 
    $config['per_page'] = 10;

    $total = $this->Product_model->get_total_count($search);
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

    $data['product'] = $this->Product_model->get_filtered_records($search, $config['per_page'], $page);
    $data['pagination_links'] = $this->pagination->create_links();
    $data['search'] = $search;

    $this->load->view('manageproduct', $data);
}


}

    