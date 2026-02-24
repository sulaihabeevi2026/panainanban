<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Database extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->dbutil();
        $this->load->helper('file');
        $this->load->helper('download');
        $this->load->helper(array('form','url'));
        $this->load->library('session');
    }

    public function export()
    {
        // Backup preferences
        $prefs = array(
            'format'      => 'zip',     // zip or txt
            'filename'    => 'panainanban.sql'
        );

        // Backup your database
        $backup = $this->dbutil->backup($prefs);

        // File name
        $db_name = 'db-backup-' . date("Y-m-d-H-i-s") . '.zip';

        // Download it
        force_download($db_name, $backup);
    }


    // Import page
    public function import()
    {
        $this->load->view('db_import');
    }


    public function import_process()
{
    if (empty($_FILES['sql_file']['tmp_name'])) {
        $this->session->set_flashdata('error', 'Please choose a SQL file');
        redirect('Database/import');
    }

    $sql_file = $_FILES['sql_file']['tmp_name'];
    $sql = file_get_contents($sql_file);

    if ($sql === false) {
        $this->session->set_flashdata('error', 'Unable to read SQL file');
        redirect('Database/import');
    }

    //  FOREIGN KEY OFF (VERY IMPORTANT)
    $this->db->query("SET FOREIGN_KEY_CHECKS = 0");

    //  DROP OLD TABLES
    $tables = $this->db->list_tables();
    foreach ($tables as $table) {
        $this->db->query("DROP TABLE IF EXISTS `$table`");
    }

    //  IMPORT SQL (still FK OFF)
    $queries = explode(';', $sql);
    foreach ($queries as $query) {
        $query = trim($query);
        if (!empty($query)) {
            $this->db->query($query);
        }
    }

    //  NOW FK ON (ONLY AFTER FULL IMPORT)
    $this->db->query("SET FOREIGN_KEY_CHECKS = 1");

    $this->session->set_flashdata('success', 'Database imported successfully');
    redirect('Database/import');
}



}





