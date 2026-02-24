<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {

protected $table = 'product_table';

    public function __construct() {
        parent::__construct();
    }

    // Insert a product into the database
    public function add_product($data) {
        return $this->db->insert('product_table', $data); 
    }

    // Optional: get all products
    public function get_all_products() {
        return $this->db->get('product_table')->result();
    }
   //autocomplete search
    public function search_products($term) {
    $this->db->like('name', $term);
    $query = $this->db->get('product_table'); // adjust table name if needed
    return $query->result_array();
}




public function get_total_count($search = '')
{
    $this->db->from($this->table);

    if (!empty($search)) {
      
        $this->db->like('name', $search);
        
       
    }

    return $this->db->count_all_results();
   }



public function get_filtered_records($search = '', $limit = 6, $offset = 0) {
    $this->db->select('*');
    $this->db->from($this->table); // use $this->table instead of hardcoding

    if (!empty($search)) {
       
        $this->db->like('name', $search);
       
         
    }

    $this->db->limit($limit, $offset); // LIMIT + OFFSET for pagination


    $query = $this->db->get();

    return $query->result();
}// manage staff search filter ends..





}
