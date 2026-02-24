<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Units_model extends CI_Model {
    protected $table = 'unit_table';

    public function __construct() {
        parent::__construct();
    }

    // Insert a product into the database
    public function add_unit($data) {
        return $this->db->insert('unit_table', $data); 
    }

    // Optional: get all products
    public function get_all_unit() {
        return $this->db->get('unit_table')->result();
    }
//autocomplete search for units
public function search_units($term) {
    $this->db->like('units', $term);
    $query = $this->db->get('unit_table'); // adjust table name if needed
    return $query->result_array();
}


public function get_total_count($search = '')
{
    $this->db->from($this->table);

    if (!empty($search)) {
      
        $this->db->like('units', $search);    
    }

    return $this->db->count_all_results();
   }



public function get_filtered_records($search = '', $limit = 6, $offset = 0) {
    $this->db->select('*');
    $this->db->from($this->table); 

    if (!empty($search)) {
       
        $this->db->like('units', $search);
       
         
    }

    $this->db->limit($limit, $offset); // LIMIT + OFFSET for pagination


    $query = $this->db->get();

    return $query->result();
}




}
