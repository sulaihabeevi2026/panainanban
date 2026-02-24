<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Staff extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Staff_model');
        $this->load->library('session');
        $this->load->library('upload'); 

        if (!$this->session->userdata('logged_in')) {
        redirect('auth/login');
        }
    }

    // Show Add Staff form
    public function add() {
         // ✅ Set cache prevention headers here — this is correct!
        $this->output
             ->set_header('Expires: Mon, 26 Jul 1997 05:00:00 GMT')
             ->set_header('Last-Modified: ' . gmdate("D, d M Y H:i:s") . ' GMT')
             ->set_header('Cache-Control: no-store, no-cache, must-revalidate')
             ->set_header('Cache-Control: post-check=0, pre-check=0', false)
             ->set_header('Pragma: no-cache');

        $this->load->view('addstaff');
    }

    // Handle form submission
   // --------------------------
    // ADD / SAVE NEW STAFF
    // --------------------------
    public function save() {
        if ($this->input->post()) {

        $phone = trim($this->input->post('phone'));
        $adhar = trim($this->input->post('adhar'));

       $data = [
            'name'    => $this->input->post('name'),
            'phone'   => $this->input->post('phone'),
            'address' => $this->input->post('address'),
             'adhar'   => $this->input->post('adhar'),
            'image'   => null
        ];

        // ----------------------------
        // ✅ CHECK STAFF ALREADY EXISTS
        // ----------------------------
         // ✅ duplicate check (ONLY phone & adhar)
        if ($this->Staff_model->staff_exists($data['phone'])) {
            $this->session->set_flashdata('error', 'Staff already exists');
            redirect('staff/add');
            return;
        }

      
            // --- Upload Configuration ---
            $config = [
                'upload_path'   => './uploads/',
                'allowed_types' => 'jpg|jpeg|png|gif',
                'max_size'      => 2048, // 2MB
                'encrypt_name'  => TRUE
            ];

            // Create upload folder if not exists
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }

            $this->upload->initialize($config);
            $image_name = null;

            // --- Attempt Upload ---
            if ($this->upload->do_upload('image')) {
                $uploadData = $this->upload->data();
                $image_name = $uploadData['file_name'];
            }

            // --- Prepare Data ---
            $data = [
                'name'    => $this->input->post('name'),
                'phone'   => $this->input->post('phone'),
                'address' => $this->input->post('address'),
                'adhar'   => $this->input->post('adhar'),
                'image'   => $image_name
            ];


            

            // --- Insert to DB ---
            $this->Staff_model->insert_staff($data);

            $this->session->set_flashdata('success', 'Staff details added successfully!');
            redirect('staff/manage');
        }

        // Load Add Staff Form
        $this->load->view('addstaff');
    }

    // --------------------------
    // MANAGE / LIST STAFF
    // --------------------------
    public function manage() {
        $data['staff'] = $this->Staff_model->get_all_staff();
        $this->load->view('managestaff', $data);
    }

    // --------------------------
    // EDIT STAFF
    // --------------------------
    public function edit($id) {
    $data['staff'] = $this->Staff_model->get_staff_by_id($id);

    if ($this->input->post()) {

        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size']      = 2048; // 2MB
        $config['encrypt_name']  = TRUE;

        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, true);
        }

        // Initialize upload library with config
        $this->upload->initialize($config);

        $image_name = $data['staff']->image; // default to old image

        // Only attempt upload if a file was selected
        if (!empty($_FILES['image']['name'])) {
            if ($this->upload->do_upload('image')) {
                $uploadData = $this->upload->data();
                $image_name = $uploadData['file_name'];

                // Optionally delete old image
                if (!empty($data['staff']->image) && file_exists('./uploads/' . $data['staff']->image)) {
                    unlink('./uploads/' . $data['staff']->image);
                }
            } else {
                // Upload failed — capture errors
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('staff/edit/' . $id);
                return;
            }
        }

        // Update staff record
        $update_data = [
            'name'    => $this->input->post('name'),
            'phone'   => $this->input->post('phone'),
            'address' => $this->input->post('address'),
             'adhar'   => $this->input->post('adhar'),
            'image'   => $image_name
        ];

        $this->Staff_model->update_staff($id, $update_data);
        $this->session->set_flashdata('success', 'Staff updated successfully!');
        redirect('staff/manage');
    }

    $this->load->view('editstaff', $data);
}


    // --------------------------
    // DELETE STAFF
    // --------------------------
    public function delete($id) {
        $staff = $this->Staff_model->get_staff_by_id($id);

        if ($staff && !empty($staff->image) && file_exists('./uploads/' . $staff->image)) {
            unlink('./uploads/' . $staff->image);
        }

        $this->Staff_model->delete_staff($id);
        $this->session->set_flashdata('success', 'Staff deleted successfully!');
        redirect('staff/index');
    }

    // --------------------------
    // VIEW STAFF DETAILS
    // --------------------------
    public function view($id) {
        $staff = $this->Staff_model->get_staff_by_id($id);
        if (!$staff) {
            show_404();
        }

        $data['staff'] = $staff;
        $this->load->view('viewstaff', $data);
    }


         
        // Autocomplete search for staff member
public function search_staff()
{
    $term = $this->input->get('term');
    $results = $this->Staff_model->search_staff($term);

    $data = [];
    foreach ($results as $row) {
        $data[] = [
            'id'    => $row->id,
            'label' => $row->name,  // label is what autocomplete shows
            'value' => $row->name,  // value is what fills input field
            'phone' => $row->phone,
         'creditdetails'=> $row->creditdetails
        ];
    }

    echo json_encode($data);
}



        

         
         ////pagination and flter
    public function index()
{
    $this->load->library('pagination');
     $search = $this->input->get('search', true) ?? '';   // fallback to empty string if null
    $search = (string) $search;
    $search = trim($search);
    $search = preg_replace('/[^\P{C}]+/u', '', $search);

    // Pagination settings
    $config['base_url'] = site_url('staff/index?search=' . urlencode($search ?? ''));
    $config['total_rows'] = $this->Staff_model->get_total_count($search); // use real count
 
    $config['per_page'] = 6;

    $total = $this->Staff_model->get_total_count($search);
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

    $data['staff'] = $this->Staff_model->get_filtered_records($search, $config['per_page'], $page);
    $data['pagination_links'] = $this->pagination->create_links();
    $data['search'] = $search;

    $this->load->view('managestaff', $data);
}




        }