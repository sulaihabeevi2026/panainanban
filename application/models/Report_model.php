<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    
    /**
     * Get filtered records + total paid
     */
    public function get_filtered_records($staff_id, $from_date, $to_date, $limit = 0, $offset = 0) {
        // Fetch records with staff details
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
            a.paidamount,
            a.creditdetails,
			a.notes
        ');
        $this->db->from('account_table a');
        $this->db->join('staff_table s', 's.id = a.staff_id', 'left');
        $this->db->where('a.staff_id', $staff_id);
        $this->db->where('a.date >=', $from_date);
        $this->db->where('a.date <=', $to_date);
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        $records = $this->db->get()->result();

        // Total paid sum
        $this->db->select_sum('paidamount');
        $this->db->from('account_table');
        $this->db->where('staff_id', $staff_id);
        $this->db->where('date >=', $from_date);
        $this->db->where('date <=', $to_date);
        $total_paid = $this->db->get()->row()->paidamount ?? 0;

        return [
            'records' => $records,
            'total_paid' => $total_paid
        ];
    }

    /**
     * Get total paid amount only (for AJAX update)
     */
    public function get_total_paid($staff_id, $from_date, $to_date) {
        $this->db->select_sum('paidamount');
        $this->db->from('account_table');
        $this->db->where('staff_id', $staff_id);
        $this->db->where('date >=', $from_date);
        $this->db->where('date <=', $to_date);
        return $this->db->get()->row()->paidamount ?? 0;
    }

    /**
     * Staff search for autocomplete
     */
    public function search_staff($term) {
        $this->db->select('id, name');
        $this->db->from('staff_table'); 
        $this->db->like('name', $term);
        $query = $this->db->get();
        $result = [];
        foreach ($query->result() as $row) {
            $result[] = [
                'id' => $row->id,
                'label' => $row->name,
                'value' => $row->name
            ];
        }
        return $result;
    }


    /**
     * Get total number of records for pagination
     */
    public function get_total_count($staff_id, $from_date, $to_date) {
        $this->db->from('account_table');
        $this->db->where('staff_id', $staff_id);
        $this->db->where('date >=', $from_date);
        $this->db->where('date <=', $to_date);
        return $this->db->count_all_results();
    }


    

}
