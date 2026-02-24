<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Staff_model extends CI_Model {


    private $table ="staff_table";

    public function staff_exists($phone)
    {
    $this->db->where('phone', $phone);
    
    return $this->db->get('staff_table')->row();// returns row if exists
      }



    //insert staff details
    public function insert_staff($data)
	{
		
        return $this->db->insert($this->table,$data);
     
	}


     // Fetch all staff
    public function get_all_staff() 
    {
        return $this->db->get($this->table)->result(); // returns an array of objects
    }

    // Fetch single staff by ID
    public function get_staff_by_id($id)
     {
        return $this->db->get_where($this->table, ['id' => $id])->row(); // returns single object
    }

    //update staff
    public function update_staff($id,$data)
    {
        return $this->db->where('id',$id)->update($this->table,$data);
    }

     //delete staff
    public function delete_staff($id)
    {
        return $this->db->delete($this->table,['id'=>$id]);
    }
    //view staff
    public function get_staff($id)
    {
        return $this->db->get_where($this->table,['id' => $id])->row();
    }




 // manaagestaff search filter  start 
// Get total count of staff matching search criteria
public function get_total_count($search = '')
{
    $this->db->from($this->table);

    if (!empty($search)) {
        $this->db->group_start();
        $this->db->like('name', $search);
        $this->db->or_like('phone', $search);
         $this->db->or_like('adhar', $search);
        $this->db->or_like('address', $search);
       
        $this->db->group_end();
    }

    return $this->db->count_all_results();
}

// Get filtered staff records with limit and offset for pagination

public function get_filtered_records($search = '', $limit = 6, $offset = 0) {
    $this->db->select('*');
    $this->db->from($this->table); // use $this->table instead of hardcoding

    if (!empty($search)) {
        $this->db->group_start(); 
        $this->db->like('name', $search);
        $this->db->or_like('phone', $search);
          $this->db->or_like('adhar', $search);
           $this->db->or_like('address', $search);
       
        
        $this->db->group_end();  
    }

    $this->db->limit($limit, $offset); // LIMIT + OFFSET for pagination
    $query = $this->db->get();

    return $query->result();
}// manage staff search filter ends..

//this is for addaccount page search staff which autofills phone and id
//account search staff name
public function search_staff($term)
{
    $this->db->select('id, name, phone');
    $this->db->from($this->table);
    // Wrap conditions in group_start()/group_end()
   
    $this->db->like('name', $term);
    $this->db->or_like('phone', $term);
    
    
    $this->db->limit(10); // limit results for performance
    $query = $this->db->get();
    return $query->result();
}


}
