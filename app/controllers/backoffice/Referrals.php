<?php

class Referrals extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->user)
			redirect('backoffice/login');

		$this->params['module_name']	= 'Referrals';
		$this->breadcrumbs->push($this->params['module_name'], '/backoffice/referrals');
		$this->lang->load('message','en');
	}	

	public function index() { 


		$users = User::all(array('conditions' => array('status = ? AND enroller = ?', 'active', $this->user->id)));
		$this->params['users'] = $users;

        $this->params['page_name']	= 'Referidos Activos';
		$this->breadcrumbs->push($this->params['page_name'], '/backoffice/referrals/');
		$this->content_view = 'backoffice/referrals/index';
    }

    public function inactive() { 
		$users = User::all(array('conditions' => array('status = ? AND enroller = ?', 'inactive', $this->user->id)));
		$this->params['users'] = $users;

        $this->params['page_name']	= 'Referidos No Activos';
		$this->breadcrumbs->push($this->params['page_name'], '/backoffice/referrals/inactive');
		$this->content_view = 'backoffice/referrals/index_inactivo';
    }

}