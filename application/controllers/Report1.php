<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library(['session', 'pagination']);
        $this->load->model('Report_model');

        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    // Show the report filter page
    public function add() {
        // Prevent browser caching
        $this->output
             ->set_header('Expires: Mon, 26 Jul 1997 05:00:00 GMT')
             ->set_header('Last-Modified: ' . gmdate("D, d M Y H:i:s") . ' GMT')
             ->set_header('Cache-Control: no-store, no-cache, must-revalidate')
             ->set_header('Cache-Control: post-check=0, pre-check=0', false)
             ->set_header('Pragma: no-cache');

        $this->load->view('viewreport');
    }

    // Fetch filtered report (AJAX)
    public function get_report() {
        // Read POST data (AJAX)
        $staff_id  = $this->input->post('staff_id');
        $from_date = $this->input->post('from_date');
        $to_date   = $this->input->post('to_date');

        // Validate inputs
        if (!$staff_id || !$from_date || !$to_date) {
            echo '<div class="alert alert-warning">Staff and date range are required.</div>';
            return;
        }

        // --- Pagination setup ---
        $this->load->library('pagination');

        $config['base_url'] = site_url('report/get_report');
        $config['per_page'] = 10;
        $config['page_query_string'] = true;
        $config['query_string_segment'] = 'page';
        $config['total_rows'] = $this->Report_model->get_total_count($staff_id, $from_date, $to_date);

        // Bootstrap 5 pagination markup
        $config['full_tag_open'] = '<ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';
        $config['attributes'] = ['class' => 'page-link'];

        $this->pagination->initialize($config);

        // Current page
        $page = (int) $this->input->get('page');
        $offset = ($page) ? $page : 0;

        // Fetch records + total
        $result = $this->Report_model->get_filtered_records($staff_id, $from_date, $to_date, $config['per_page'], $offset);

        $data['records'] = $result['records'];
        $data['total_paid'] = $result['total_paid'];
        $data['pagination_links'] = $this->pagination->create_links();

        // Load partial view for AJAX
        $this->load->view('report_table', $data);
    }


    public function get_total_paid()
{
    $staff_id = $this->input->post('staff_id');
    $from_date = $this->input->post('from_date');
    $to_date = $this->input->post('to_date');

    if (!$staff_id || !$from_date || !$to_date) {
        echo json_encode(['status' => 'error', 'total_paid' => 0]);
        return;
    }

    $this->load->model('Report_model');
    $total_paid = $this->Report_model->get_total_paid($staff_id, $from_date, $to_date);

    echo json_encode(['status' => 'success', 'total_paid' => $total_paid]);
}

}
