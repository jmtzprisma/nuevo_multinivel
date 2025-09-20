<?php
/**
 * Created by PhpStorm.
 * User: kawaii
 * Date: 19/08/2019
 * Time: 08:25 PM
 */

class Carrer_request extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->admin)
            redirect('admin/login');

        $this->params['module_name'] = 'Gerenciar saques planes de carrera';
        $this->breadcrumbs->push($this->params['module_name'], '/admin/career_request');
    }

    public function index()
    {
        redirect('admin/career_request/all');
    }

    public function all()
    {
        $this->params['requests'] = CareerRequest::all();

        $this->params['page_name'] = 'Lista';
        $this->breadcrumbs->push($this->params['page_name'], '/admin/career_request/all');
        $this->content_view	= 'admin/career_request/all';
    }
}