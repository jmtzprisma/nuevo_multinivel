<?php
/**
 * Project:    mmn.dev
 * File:       Home.php
 * Author:     Felipe Medeiros
 * Createt at: 09/06/2016 - 06:41
 */

class Home extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->user)
			redirect('backoffice/login');
		// if ($this->user->status == 'inactive')
		// 	redirect('backoffice/resume');//redirect('backoffice/invoices/all');
			

		$this->params['module_name'] = 'Home';
		$this->breadcrumbs->push($this->params['module_name'], '/backoffice/home');
		$this->lang->load('message','en');
	}
	public function index()
	{
		redirect('backoffice/resume');

		if ($this->input->post()){
		$data = $this->input->post();
		if (!in_array($data['position'], array('auto','left','right')))
			$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Selecione uma posição existente!'));
		else{
			$this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Alterado com sucesso!'));
			$update = User::find($this->user->id);
			$update->position = $data['position'];
			$update->save();
			$this->user->position = $data['position']; // ATUALIZA NA TELA
			}
		}
		
		$this->params['setting'] = Setting::find(1);
		
		
		$this->params['page_name'] = 'Dashboard';
		$this->breadcrumbs->push($this->params['page_name'], '/backoffice/home/index');
		$this->content_view	= 'backoffice/home/index';

		$this->params['sponsored']		= User::count([
			'conditions'	=> [
				'enroller = ?',
				$this->user->id
			]
		]);
		$this->params['l_sponsored']	= User::all([
			'conditions' => [
				'enroller = ?',
				$this->user->id
			],
			'limit' => 5,
			'order' => 'id desc'
		]);
		
		
		$getuser = User::find([
			'limit' => 1,
			'order' => 'id desc'
		]);
		
		if($getuser->gender == 'male') $sex = 'o';
		else $sex = 'a';
		$this->params['alerthome'] = '<h3>Deem boas-vindas à <img src="'.base_url('assets/images/flags').'/'.$getuser->country.'.png"> '.$getuser->firstname.' '.$getuser->lastname.'!</h3>';
		
		$this->params['investido'] = Invoice::find_by_sql("SELECT sum(`sum`)  as `value` FROM `invoices` WHERE `user_id`='".$this->user->id."' AND `status`='paid' AND `type`='buy' AND `days` < '75'")[0]->value;
		$this->params['diario'] = number_format((($this->params['investido'] * 3) / 100), 2, '.', '');
	}
}