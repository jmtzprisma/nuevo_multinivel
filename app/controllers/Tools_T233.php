<?php
declare(strict_types=1);

class Tools_T233 extends CI_Controller
{
    public function migration()
    {
        $this->load->library('migration');

        $this->migration->latest();
    }
}