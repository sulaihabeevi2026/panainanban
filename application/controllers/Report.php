<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Report extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library(['session', 'pagination']);
        $this->load->model('Report_model');

        // Redirect to login if not authenticated
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    // ---------------------------------------------------
    // Show the report filter page
    // ---------------------------------------------------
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

    // ---------------------------------------------------
    // Fetch filtered report (AJAX)
    // ---------------------------------------------------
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

    $this->load->library('pagination');

    // --- Get total records ---
    $total = $this->Report_model->get_total_count($staff_id, $from_date, $to_date);

    // --- Pagination setup ---
    $config['base_url'] = site_url('Report/get_report');
    $config['per_page'] = 10;

    // ✅ Always show pagination links, even when total <= per_page
    if ($total <= $config['per_page']) {
        $config['total_rows'] = $config['per_page'] + 1; // force pagination
    } else {
        $config['total_rows'] = $total;
    }

    $config['page_query_string'] = true;
    $config['query_string_segment'] = 'page';

    // ✅ Bootstrap 5 pagination markup (same as your staff page)
    $config['full_tag_open'] = '<ul class="pagination justify-content-center">';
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

    // --- Current page ---
    $page = (int) $this->input->get('page');
    $page = ($page) ? $page : 0;

    // --- Fetch records ---
    $result = $this->Report_model->get_filtered_records($staff_id, $from_date, $to_date, $config['per_page'], $page);

    // --- Data for view ---
    $data['records'] = $result['records'];
    $data['total_paid'] = $result['total_paid'];
    $data['pagination_links'] = $this->pagination->create_links();

    // Load partial view for AJAX
    $this->load->view('report_table', $data);
}

    // ---------------------------------------------------
    // Get total paid amount via AJAX
    // ---------------------------------------------------
    public function get_total_paid() {
        $staff_id = $this->input->post('staff_id');
        $from_date = $this->input->post('from_date');
        $to_date = $this->input->post('to_date');

        if (!$staff_id || !$from_date || !$to_date) {
            echo json_encode(['status' => 'error', 'total_paid' => 0]);
            return;
        }

        $total_paid = $this->Report_model->get_total_paid($staff_id, $from_date, $to_date);
        echo json_encode(['status' => 'success', 'total_paid' => $total_paid]);
    }

public function test_excel()
{
    $staff_id  = $this->input->get('staff_id');
    $from_date = $this->input->get('from_date');
    $to_date   = $this->input->get('to_date');

    $this->load->model('Report_model');
    $report_data = $this->Report_model->get_filtered_records($staff_id, $from_date, $to_date);
    $records = $report_data['records'];

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // HEADERS
    $headers = [
        'ID','Staff Name','Mobile','FirstCredit Amount','Date','Product','Unit',
        'Purchased','Balance','Sales','Handcash','Gpay','Total AG',
        'Salary','Advance','Balance Amount','Credit Amount','Credit Details','Notes'
    ];

    $col = 'A';
    foreach ($headers as $header) {
        $sheet->setCellValue($col.'1', $header);
        $col++;
    }

    // DATA + TOTAL
    $rowNum = 2;
    $all_credit = 0; // ✅ IMPORTANT

    foreach ($records as $row) {

        $sheet->setCellValue('A'.$rowNum, $row->id);
        $sheet->setCellValue('B'.$rowNum, $row->name);
        $sheet->setCellValue('C'.$rowNum, $row->phone);
        $sheet->setCellValue('D'.$rowNum, $row->firstcredit);
        $sheet->setCellValue('E'.$rowNum, $row->date);
        $sheet->setCellValue('F'.$rowNum, $row->product);
        $sheet->setCellValue('G'.$rowNum, $row->unit);
        $sheet->setCellValue('H'.$rowNum, $row->purchase);
        $sheet->setCellValue('I'.$rowNum, $row->balance1);
        $sheet->setCellValue('J'.$rowNum, $row->sales);
        $sheet->setCellValue('K'.$rowNum, $row->handcash);
        $sheet->setCellValue('L'.$rowNum, $row->gpay);
        $sheet->setCellValue('M'.$rowNum, $row->totalag);
        $sheet->setCellValue('N'.$rowNum, $row->salary);
        $sheet->setCellValue('O'.$rowNum, $row->advance);
        $sheet->setCellValue('P'.$rowNum, $row->balance2);
        $sheet->setCellValue('Q'.$rowNum, $row->paidamount);
        $sheet->setCellValue('R'.$rowNum, $row->creditdetails);
        $sheet->setCellValue('T'.$rowNum, $row->notes);

        // ✅ TOTAL ADD
        $all_credit += (float) ($row->paidamount ?? 0);

        $rowNum++;
    }

    // TOTAL ROW (LIKE REPORT TABLE FOOTER)
    $sheet->mergeCells('A'.$rowNum.':P'.$rowNum);
    $sheet->setCellValue('A'.$rowNum, 'Total');
    $sheet->setCellValue('Q'.$rowNum, $all_credit);

    // STYLE
    $sheet->getStyle('A'.$rowNum.':Q'.$rowNum)->getFont()->setBold(true);
    $sheet->getStyle('A'.$rowNum)
          ->getAlignment()
          ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);


    $sheet->getStyle('Q'.$rowNum)
      ->getNumberFormat()
      ->setFormatCode('0.00');


    // OUTPUT
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="report.xlsx"');
    header('Cache-Control: max-age=0');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}



  }
