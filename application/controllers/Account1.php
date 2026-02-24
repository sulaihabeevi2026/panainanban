<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Account extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('form', 'url'));
        $this->load->model('Account_model');
        $this->load->model('Accreport_model');
     
        $this->load->library('session');

        if (!$this->session->userdata('logged_in')) {
        redirect('auth/login');
        }
         $this->output
         ->set_header('Expires: Mon, 26 Jul 1997 05:00:00 GMT')
         ->set_header('Last-Modified: ' . gmdate("D, d M Y H:i:s") . ' GMT')
         ->set_header('Cache-Control: no-store, no-cache, must-revalidate')
         ->set_header('Cache-Control: post-check=0, pre-check=0', false)
         ->set_header('Pragma: no-cache');

    }
    // Show add account form
    public function add() {
        $data['staff'] = $this->Account_model->get_staff(); // get staff list
        $this->load->view('addaccount', $data);
    }

    // Handle form submission
    public function save() {
       if ($this->input->post()) {

            $account_data = [
                'staff_id'  => $this->input->post('staff_id'),
                'date'      => $this->input->post('date'),
                'product'   => $this->input->post('product'),
                'unit'      => $this->input->post('unit'),
                'purchase'  => $this->input->post('purchase'),
                'balance1'  => $this->input->post('balance1'),
                'sales'     => $this->input->post('sales'),
                'handcash'  => $this->input->post('handcash'),
                'gpay'      => $this->input->post('gpay'),
                'totalag'   => $this->input->post('totalag'),
                'salary'    => $this->input->post('salary'),
                'advance'   => $this->input->post('advance'),
                'balance2'  => $this->input->post('balance2'),
                'firstcredit' => $this->input->post('firstcredit'),
                'paidamount'  => $this->input->post('paidamount'),
                 'notes'    =>$this->input->post('notes'),
                
            ];
           if ($this->Account_model->insert_account($account_data)) {
            $this->session->set_flashdata('account_success', 'Account added successfully!');
        } else {
            $this->session->set_flashdata('account_error', 'Failed to add account.');
        }
    } else {
        $this->session->set_flashdata('account_error', 'No form data submitted.');
    }

    redirect('account/add'); // go back to the form
}
           
       

public function view_log() {
       redirect('account/index');
}


// editt account data for editing
    public function edit($id) {
     $data['account'] = $this->Account_model->get_account_by_id($id);

        $data['staff'] = $this->Account_model->get_staff();
        $this->load->view('editaccount', $data);
    }

    // Update account record
    public function update() {
        if ($this->input->post()) {
            $id = $this->input->post('id');
            $account_data = [
                'staff_id'  => $this->input->post('staff_id'),
                'date'      => $this->input->post('date'),
                'product'   => $this->input->post('product'),
                'unit'      => $this->input->post('unit'),
                'purchase'  => $this->input->post('purchase'),
                'balance1'  => $this->input->post('balance1'),
                'sales'     => $this->input->post('sales'),
                'handcash'  => $this->input->post('handcash'),
                'gpay'      => $this->input->post('gpay'),
                'totalag'   => $this->input->post('totalag'),
                'salary'    => $this->input->post('salary'),
                'advance'   => $this->input->post('advance'),
                'balance2'  => $this->input->post('balance2'),
               
                'firstcredit' => $this->input->post('firstcredit'),
                'paidamount'  => $this->input->post('paidamount'),
                 'notes'    =>$this->input->post('notes'),
            ];

            if ($this->Account_model->update_account($id, $account_data)) {
                $this->session->set_flashdata('success', 'Account updated successfully!');
            } else {
                $this->session->set_flashdata('error', 'Error: Failed to update account.');
            }
        }
        redirect('account/index');
    }

    // Delete account record
    public function delete($id) {
        if ($this->Account_model->delete_account($id)) {
            $this->session->set_flashdata('success', 'Account deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Error: Failed to delete account.');
        }
        redirect('account/index');
    }

    // View single account record details
    public function view($id) {
        $data['record'] = $this->Account_model->get_account_by_id($id);
        if ($data['record']) {
            $this->load->view('viewaccount', $data);
        } else {
            $this->session->set_flashdata('error', 'Account record not found.');
            redirect('account/view_log');
        }
    
    }


    



////pagination and flter
    public function index()
{
    $this->load->library('pagination');
    $search = $this->input->get('search', true) ?? '';   // fallback to empty string if null
    $search = (string) $search;
    $search = trim($search);
    $search = preg_replace('/[^\P{C}]+/u', '', $search); // Remove invisible/control characters (Unicode-safe)

    

    // Setup pagination config
    $config['base_url'] = site_url('account/index?search=' . urlencode($search ?? ''));
    $config['total_rows'] = $this->Account_model->get_total_count($search);
    $config['per_page'] = 6;
    $total = $this->Account_model->get_total_count($search);
    if ($total <= $config['per_page']) {
    $config['total_rows'] = $config['per_page'] + 1; // Force one extra row to always show pagination
     } else {
    $config['total_rows'] = $total;
     }
   
    
    $config['page_query_string'] = true; //  use ?search= instead of URI segment
    $config['query_string_segment'] = 'page';

    // Sneat-style pagination
    $config['full_tag_open'] = '<ul class="pagination">';
    $config['full_tag_close'] = '</ul>';
    $config['first_tag_open'] = '<li class="page-item first">';
    $config['first_tag_close'] = '</li>';
    $config['first_link'] = '<i class="tf-icon bx bx-chevrons-left"></i>';
    $config['last_tag_open'] = '<li class="page-item last">';
    $config['last_tag_close'] = '</li>';
    $config['last_link'] = '<i class="tf-icon bx bx-chevrons-right"></i>';
    $config['next_tag_open'] = '<li class="page-item next">';
    $config['next_tag_close'] = '</li>';
    $config['next_link'] = '<i class="tf-icon bx bx-chevron-right"></i>';
    $config['prev_tag_open'] = '<li class="page-item prev">';
    $config['prev_tag_close'] = '</li>';
    $config['prev_link'] = '<i class="tf-icon bx bx-chevron-left"></i>';
    $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
    $config['cur_tag_close'] = '</a></li>';
    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';
    $config['attributes'] = ['class' => 'page-link'];

    $this->pagination->initialize($config);

    // Get page offset from query string (e.g., ?page=6)
    $page = (int) $this->input->get('page');
    $page = ($page) ? $page : 0;

    // Get paginated and filtered records
    $data['records'] = $this->Account_model->get_filtered_records($search, $config['per_page'], $page);
    $data['pagination_links'] = $this->pagination->create_links();
    $data['search'] = $search; // to show search input value in view

    $this->load->view('manageaccount', $data);
}

////filter between two dates in manage account page
public function get_filter() {
        $this->load->view('manageaccount'); // Load a view with date input fields
    }

    public function filter_data() {
        $start_date = $this->input->post('start_date'); // Get start date from POST
        $end_date = $this->input->post('end_date');   // Get end date from POST

        // Load the model
        $this->load->model('account_model');

        // Call the model method to get data between dates
        $data['records'] = $this->account_model->get_records_between_dates($start_date, $end_date);

        $this->load->view('manageaccount_table', $data); // Load a view to display results
    }

    public function export_excel()
{
    $from_date = $this->input->get('from_date');
    $to_date   = $this->input->get('to_date');

    if (!$from_date || !$to_date) {
        show_error('Date range missing');
    }

    $records = $this->Accreport_model->get_records_by_date_only(
        $from_date,
        $to_date
    );

    $filename = "Account_Report_{$from_date}_to_{$to_date}.xls";

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=$filename");

    echo "<table border='1'>";
    echo "<tr>
            <th>ID</th>
            <th>Staff Name</th>
            <th>Phone</th>
            <th>First Credit</th>
            <th>Date</th>
            <th>Product</th>
            <th>Unit</th>
            <th>Purchase</th>
            <th>Balance</th>
            <th>Sales</th>
            <th>Handcash</th>
            <th>Gpay</th>
            <th>Total AG</th>
            <th>Salary</th>
            <th>Advance</th>
            <th>Balance Amount</th>
            <th>Paid Amount</th>
            <th>Notes</th>
          </tr>";

    foreach ($records as $row) {
        echo "<tr>
                <td>{$row->id}</td>
                <td>{$row->name}</td>
                <td>{$row->phone}</td>
                <td>{$row->firstcredit}</td>
                <td>{$row->date}</td>
                <td>{$row->product}</td>
                <td>{$row->unit}</td>
                <td>{$row->purchase}</td>
                <td>{$row->balance1}</td>
                <td>{$row->sales}</td>
                <td>{$row->handcash}</td>
                <td>{$row->gpay}</td>
                <td>{$row->totalag}</td>
                <td>{$row->salary}</td>
                <td>{$row->advance}</td>
                <td>{$row->balance2}</td>
                <td>{$row->paidamount}</td>
                <td>{$row->notes}</td>
              </tr>";
    }

    echo "</table>";
    exit;
}




}




        
