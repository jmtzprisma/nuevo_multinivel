<?php
/**
 * Project:    mmn.dev
 * File:       wallet.php
 * Author:     Felipe Medeiros
 * Createt at: 09/06/2016 - 06:41
 */

class Wallet extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->user)
			return redirect('backoffice/login');
		// if ($this->user->status == 'inactive')
		// 	redirect('backoffice/invoices/all');

		$this->params['module_name'] = 'Wallet';
		$this->breadcrumbs->push($this->params['module_name'], '/backoffice/Wallet');
		$this->lang->load('message','en');
	}

	public function updateWallet(){
		$data =$this->input->post();
		if(!$data['terms']){
			$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'No esta aceptando los terminos y condiciones'));
			redirect('backoffice/wallet');
		}
		$user = User::find($this->user->id);

			$binance = $data['binance'];
			$hash = $data['hash'];
			$btc_address = $data['btc_address'];
		
		$user->bitcoin_address = $hash;
		$user->binance_address = $binance;
		$user->btc_address = $btc_address;
		
		if($user->save()){

			
			/**
			 * Email de edita metodos de pago
			 */
				$parse_data = array(
					'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
					'logo' 					=> base_url('assets/templates/progresses.png'),
					'text_title' 			=> 'Has actualizado tus métodos de pago',
					'name_user' 			=> (strtoupper($user->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($user->lastname) . ']</span>'),
					'iniciar_sesion' 		=> __('iniciar_sesion'),
					'link_iniciar_sesion'	=> base_url('backoffice/login'),
					'company'				=> $this->settings->company_name,
				);
				$email_html = read_file(APPPATH . 'views/templates/email_edita_metodos_pago.html');
				$this->sendEmailSystem($user->email, 'Has actualizado tus métodos de pago', $email_html, $parse_data);
			/**
			 * Email de edita metodos de pago
			 */

			$this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Wallets actualizadas con exito'));
			redirect('backoffice/wallet');
		}
		
	}

	public function index()
	{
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
		
		$this->params['user'] = User::find($this->user->id);
		$this->params['page_name'] = 'Wallet';
		$this->breadcrumbs->push($this->params['page_name'], '/backoffice/wallet/index');
		$this->content_view	= 'backoffice/wallet/index';


	}
}