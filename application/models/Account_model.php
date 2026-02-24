<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Account_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database(); // Load the database library
    }

    // Insert data into account_table
    public function insert_account($data) {
        return $this->db->insert('account_table', $data);
    }

    // Optional: get staff list for dropdown
    public function get_staff() {
        return $this->db->get('staff_table')->result();
    }
      
    // Get all account records with a join to the staff table
    public function get_all_accounts() {
        $this->db->select('account_table.*, staff_table.name, staff_table.phone');
        $this->db->from('account_table');
        $this->db->join('staff_table', 'staff_table.id = account_table.staff_id', 'left');
        return $this->db->get()->result();
    }

    // Get a single account record by its ID, with staff name
    public function get_account_by_id($id) {
    
        $this->db->select('account_table.*, staff_table.name, staff_table.phone');
        $this->db->from('account_table');
        $this->db->join('staff_table', 'account_table.staff_id = staff_table.id', 'left');
        $this->db->where('account_table.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    // Update an existing account record
    public function update_account($id, $data) {

        $this->db->where('id', $id);
        return $this->db->update('account_table', $data);
    }

    // Delete an account record
    public function delete_account($id) {
    
        $this->db->where('id', $id);
        return $this->db->delete('account_table');
    }
     



    /// autocomplete staff search staff name 

///pagination
public function get_accounts($limit, $start) {
    $this->db->limit($limit, $start);
    $this->db->select('account_table.*, staff_table.name, staff_table.phone');
    $this->db->from('account_table');
    $this->db->join('staff_table', 'staff_table.id = account_table.staff_id', 'left');
    
    $query = $this->db->get();
    return $query->result();
}
//search filter with pagination

public function get_total_count($search = '') {
    $this->db->from('account_table');
    $this->db->join('staff_table', 'staff_table.id = account_table.staff_id', 'left');

    if (!empty($search)) {
            $this->db->group_start();
        if (is_numeric($search)) {
            // Exact match for numeric ID search
            $this->db->where('account_table.id', $search);
              $this->db->or_like('staff_table.phone', $search);
        } else {
            // For non-numeric searches, search multiple fields with LIKE
        
            $this->db->or_like('staff_table.name', $search);
           
            $this->db->or_like('account_table.firstcredit', $search);
            $this->db->or_like('account_table.date', $search);
            $this->db->or_like('account_table.product', $search);
            $this->db->or_like('account_table.unit', $search);
            $this->db->or_like('account_table.purchase', $search);
            $this->db->or_like('account_table.balance1', $search);
            $this->db->or_like('account_table.sales', $search);
            $this->db->or_like('account_table.handcash', $search);
            $this->db->or_like('account_table.gpay', $search);
            $this->db->or_like('account_table.totalag', $search);
            $this->db->or_like('account_table.salary', $search);
            $this->db->or_like('account_table.advance', $search);
            $this->db->or_like('account_table.balance2', $search);
             $this->db->or_like( 'account_table.paidamount',$search);
             $this->db->or_like( 'account_table.notes',$search);
              $this->db->or_like( 'account_table.creditdetails',$search);
             
             
        }
         $this->db->group_end();
    }

    return $this->db->count_all_results();
}



   public function get_filtered_records($search = '', $limit = 10, $offset = 0) {
    $this->db->select('account_table.*, staff_table.name, staff_table.phone');
    $this->db->from('account_table');
    $this->db->join('staff_table', 'staff_table.id = account_table.staff_id', 'left');

    if (!empty($search)) {
         $this->db->group_start();
        if (is_numeric($search))
               
                 {
            // Exact match for numeric ID search
            $this->db->where('account_table.id', $search);
                $this->db->or_like('staff_table.phone', $search);
        } else {
            // For non-numeric searches, search multiple fields with LIKE
       
            $this->db->or_like('staff_table.name', $search);
        
            $this->db->or_like('account_table.date', $search);
            $this->db->or_like('account_table.product', $search);
            $this->db->or_like('account_table.unit', $search);
            $this->db->or_like('account_table.purchase', $search);
            $this->db->or_like('account_table.balance1', $search);
            $this->db->or_like('account_table.sales', $search);
            $this->db->or_like('account_table.handcash', $search);
            $this->db->or_like('account_table.gpay', $search);
            $this->db->or_like('account_table.totalag', $search);
            $this->db->or_like('account_table.salary', $search);
            $this->db->or_like('account_table.advance', $search);
            $this->db->or_like('account_table.balance2', $search);
             $this->db->or_like('account_table.firstcredit', $search);
              $this->db->or_like( 'account_table.paidamount',$search);
             $this->db->or_like( 'account_table.notes',$search);
             $this->db->or_like( 'account_table.creditdetails',$search); 
         
        }
           $this->db->group_end();
    }

    $this->db->limit($limit, $offset);
    $query = $this->db->get();
    return $query->result();
}

//auto listing when click in product input box
public function search_products($term = '') {
    $this->db->like('name', $term);
    $query = $this->db->get('products');
    return $query->result_array();
}
// Fetch filtered report data
    public function get_report_data($staff_id, $from_date, $to_date)
    {
        $this->db->select('*');
        $this->db->from('account_table'); 
        $this->db->where('staff_id', $staff_id);
        $this->db->where('date >=', $from_date);
        $this->db->where('date <=', $to_date);
        $this->db->order_by('date', 'ASC');

        $query = $this->db->get();
        return $query->result();
    }

///filter between dates for manageaccount page

public function get_records_between_dates($start_date, $end_date) {
    $this->db->select('
        account_table.*,
        staff_table.name AS staff_name,
        staff_table.phone AS staff_phone
    ');
    $this->db->from('account_table');
    $this->db->join('staff_table', 'account_table.staff_id = staff_table.id', 'left'); // Correct column
    $this->db->where('DATE(account_table.date) >=', $start_date);
    $this->db->where('DATE(account_table.date) <=', $end_date);
    $query = $this->db->get();
    return $query->result();
}

//credit check
public function get_total_paidamount($staff_id)
{
    $this->db->select_sum('paidamount');
    $this->db->where('staff_id', $staff_id);
    return $this->db->get('account_table')->row()->paidamount;
}


    
}





