<?php

class Migrate extends MY_Controller
{
    public function index()
    {
        $this->load->library('migration');
    }
}