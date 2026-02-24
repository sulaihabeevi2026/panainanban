<?php
class Report_model extends CI_Model {

      
    public function __construct() {
        parent::__construct();
        $this->load->database(); // Load the database library
    }

   

  
    public function get_filtered_records($staff_id, $from_date, $to_date) {
        $this->db->select('
            a.id,
            s.name,
            s.phone,
            a.firstcredit,
            a.date,
            a.product,
            a.unit,
            a.purchase,
            a.balance1,
            a.sales,
            a.handcash,
            a.gpay,
            a.totalag,
            a.salary,
            a.advance,
            a.balance2,
            a.paidamount
        ');
        $this->db->from('account_table a');
        $this->db->join('staff_table s', 's.id = a.staff_id', 'left');
        $this->db->where('a.staff_id', $staff_id);
        $this->db->where('a.date >=', $from_date);
        $this->db->where('a.date <=', $to_date);
        $this->db->order_by('a.date', 'ASC');

        return $this->db->get()->result();
    }



}




