<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Pagination extends CI_Pagination
{
    public function create_links()
    {
        // Fix for ctype_digit() warning if cur_page is null
        if ($this->cur_page === null) {
            $this->cur_page = 0;
        }

        // Make sure cur_page is string before ctype_digit check
        if (!ctype_digit((string) $this->cur_page)) {
            $this->cur_page = 0;
        }

        return parent::create_links();
    }
}
