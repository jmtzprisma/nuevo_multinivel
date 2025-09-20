<?php
class System extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->admin)
			redirect('admin/login');

		$this->params['module_name']	= 'Sistema';
		$this->breadcrumbs->push($this->params['module_name'], '/admin/system');
	}
	public function index() {

			if ($this->input->post()){
			$data = $this->input->post();
			$data['min_withdrawal'] = grava_money($data['min_withdrawal']);
			$data['min_recharge'] = grava_money($data['min_recharge']);
			$data['transfer_min'] = grava_money($data['transfer_min']);
			$data['dolar'] = grava_money($data['dolar']);
			$data['earning_daily'] = grava_money($data['earning_daily']);

			if (empty($data['company_name']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o nome da empresa!'));
			elseif (empty($data['company_email']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o e-mail da empresa!'));
			elseif (empty($data['currency']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o simbolo da moeda!'));
			elseif (!in_array($data['date_format'], array('Y/m/d', 'm/d/Y', 'd/m/Y','d.m.Y','d-m-Y')))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o formato da data!'));
			elseif (!in_array($data['date_time_format'], array('g:i a', 'g:i A', 'H:i')))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o formato da hora!'));
			elseif (!in_array($data['money_format'], array('1','2','3','4')))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o formato do valor!'));
			elseif (!in_array($data['money_currency_position'], array('1','2')))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha a posição do simbolo!'));
			elseif (empty($data['visits']) && $data['visits'] != 0)
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o numero de visitantes!'));
			elseif (empty($data['registers']) && $data['registers'] != 0)
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o numero de registros!'));
			elseif (empty($data['bet']) && $data['bet'] != 0)
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o numero de partidas!'));
			elseif (empty($data['min_withdrawal']) && $data['min_withdrawal'] != 0)
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o saque minimo!'));
			elseif (empty($data['min_recharge']) && $data['min_recharge'] != 0)
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha a recarga minima!'));
			elseif (empty($data['transfer_min']) && $data['transfer_min'] != 0)
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha a transferencia minima!'));
			elseif (empty($data['transfer_percent']) && $data['transfer_percent'] != 0)
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha a % sob a transferencia!'));
			elseif (empty($data['withdrawal_percent']) && $data['withdrawal_percent'] != 0)
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha a % sob o saque!'));
			elseif (empty($data['dolar']) && $data['dolar'] != 0)
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o valor do dolar!'));
			elseif (empty($data['earning_daily']) && $data['earning_daily'] != 0)
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o valor do Earnings Daily!'));
			else {

				if($data['maintenance'] != 'Y') $data['maintenance'] = 'N';
				if($data['lock_login'] != 'Y') $data['lock_login'] = 'N';
				if($data['lock_register'] != 'Y') $data['lock_register'] = 'N';
				if($data['lock_withdrawal'] != 'Y') $data['lock_withdrawal'] = 'N';
				if($data['lock_transfer'] != 'Y') $data['lock_transfer'] = 'N';
				if($data['lock_payout'] != 'Y') $data['lock_payout'] = 'N';

				$update = Setting::first();
				$update->company_name = $data['company_name'];
				$update->company_email = $data['company_email'];
				$update->maintenance = $data['maintenance'];
				$update->lock_login = $data['lock_login'];
				$update->lock_register = $data['lock_register'];
				$update->lock_withdrawal = $data['lock_withdrawal'];
				$update->lock_payout = $data['lock_payout'];
				$update->currency = $data['currency'];
				$update->date_format = $data['date_format'];
				$update->date_time_format = $data['date_time_format'];
				$update->money_format = $data['money_format'];
				$update->money_currency_position = $data['money_currency_position'];
				$update->visits = $data['visits'];
				$update->registers = $data['registers'];
				$update->bet = $data['bet'];
				$update->min_withdrawal = $data['min_withdrawal'];
				$update->min_withdrawal_daily = $data['min_withdrawal_daily'];
				$update->min_withdrawal_earn = $data['min_withdrawal_earn'];
				$update->min_recharge = $data['min_recharge'];
				$update->lock_transfer = $data['lock_transfer'];
				$update->transfer_percent = $data['transfer_percent'];
				$update->withdrawal_percent = $data['withdrawal_percent'];
				$update->unroller_percent = $data['patrocinador_percent'];
				$update->cancellation_percent = $data['cacelation_percent'];
				$update->progreso_cacelation = $data['progreso_cacelation'];
				$update->entrance_percent = $data['enter_percent'];
				$update->earning_daily = $data['earning_daily'];
				$update->hours_first_payment = $data['hours_first_payment'];
				$update->account_refresh_plan = $data['account_refresh_plan'];
				$update->save();
				$this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Informações alteradas com sucesso!'));
			}
			redirect('admin/system/index');
			exit;
		}

		$this->params['page_name']	= 'Configuraciones';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/system');
		$this->content_view				= 'admin/settings/system';

		$this->params['settings']		= Setting::first();
	}
	public function users()
	{
		$this->params['page_name'] = 'Lista de administradores';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/system/users');
		$this->content_view	= 'admin/settings/all';

		$this->params['admins']	= Admin::all();
	}
	public function usercreate()
	{
			if ($this->input->post()){
			$data = $this->input->post();
			if (empty($data['email']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o e-mail!'));
			elseif (empty($data['password']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha a senha!'));
			elseif (empty($data['repassword']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha a senha!'));
			elseif ($data['password'] != $data['repassword'])
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'As senhas não conferem!'));	
			elseif (!in_array($data['status'], array('Y', 'N')))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o status!'));
			elseif (empty($data['firstname']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o nome!'));
			elseif (empty($data['lastname']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o sobrenome!'));
			elseif (Admin::count(array('conditions' => array('email' => $data['email']))) > 0)
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'E-mail já em uso! Tente outro.'));
			else {
			$data['create_date'] = date('Y-m-d H:i:s');
			$data['last_editor'] = $this->admin->id;
			unset($data['repassword']);
//			$data['password'] = $this->encrypt->encode($data['password']);
			$data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);

			if (Admin::create($data)) 
				$this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Administrador adicionado!'));					
			else 
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Algum problema ocorreu!'));

			redirect('admin/system/users');
			exit;
			}
		}
		
		$this->params['page_name'] = 'Nuevo Administrador';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/system/usercreate');
		$this->content_view	= 'admin/settings/create';
	}
	public function useredit($id = FALSE)
	{

			if (!$id || !is_numeric($id) || !($admin = Admin::find_by_id($id)))
			redirect('admin/system/users');

			if ($this->input->post()){
			$data = $this->input->post();
			if (empty($data['email']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o e-mail!'));
			elseif (($data['password'] != $data['repassword']) AND (!empty($data['password']) OR !empty($data['repassword'])))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'As senhas não conferem!'));	
			elseif (!in_array($data['status'], array('Y', 'N')))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o status!'));
			elseif (empty($data['firstname']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o nome!'));
			elseif (empty($data['lastname']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o sobrenome!'));
			elseif (Admin::count(array('conditions' => array('email' => $data['email']))) > 0 AND $data['email'] != $admin->email)
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'E-mail já em uso! Tente outro.'));
			elseif (($data['status']  == N) AND ($id == $this->admin->id))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Você não pode inativar si proprio!'));
			else {
			$admin->email = $data['email'];
			$admin->status = $data['status'];
			$admin->firstname = $data['firstname'];
			$admin->lastname = $data['lastname'];
			$admin->last_edit = date('Y-m-d H:i:s');
			$admin->last_editor = $this->admin->id;
			if ($data['password'] == $data['repassword'] AND !empty($data['password']) AND !empty($data['repassword'])){
//			    $admin->password = $this->encrypt->encode($data['password']);
			    $admin->password = password_hash($data['password'], PASSWORD_BCRYPT);
			}
			if ($admin->save()) 
				$this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Administrador actalizado!'));
			else 
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Ocurrió un problema!'));

			redirect('admin/system/useredit/' .$id);
			exit;
			}
		}

		$this->params['admin']	= $admin;
		$this->params['lasteditor']	= Admin::find_by_id($admin->last_editor);

		$this->params['page_name'] = 'Actualizar Administrador';
		$this->breadcrumbs->push($this->params['page_name'] . ' - ' . $admin->firstname . ' '.$admin->lastname, '/admin/system/useredit/' . $id);
		$this->content_view	= 'admin/settings/edit';
	}
	public function userdelete($id = FALSE)
	{
		if (!$id || !is_numeric($id) || !($adminis = Admin::find_by_id($id)))
			redirect('admin/system/users');

		if($id == $this->admin->id) {
			$this->session->set_flashdata('message', ['text' => 'Você não pode deletar si proprio!', 'type' => 'error']);
		} else {

		if ($adminis->delete())
			$this->session->set_flashdata('message', ['text' => 'Administrador excluido!', 'type' => 'success']);
		else
			$this->session->set_flashdata('message', ['text' => 'Houve algum problema!', 'type' => 'error']);

	}

		redirect('admin/system/users');
	}
	public function plans()
	{
		$this->params['page_name'] = 'Lista de Planes';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/system/plans');
		$this->content_view	= 'admin/settings/plans';

		$this->params['plans']	= Plan::all();
	}
	public function plancreate()
	{
			if ($this->input->post()){
			$data = $this->input->post();
			$data['value'] = grava_money($data['value']);
			
			if (empty($data['name']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o nome!'));
			elseif (empty($data['description']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha a a descrição!'));
			elseif (empty($data['value']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o valor!'));	
			elseif (!in_array($data['status'], array('Y', 'N')))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o status!'));
			else {
				
			$data['create_date'] = date('Y-m-d H:i:s');
			$data['last_editor'] = $this->admin->id;
			$data['value'] = grava_money($data['value']);

			if (Plan::create($data)) 
				$this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Plano adicionado!'));					
			else 
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Algum problema ocorreu!'));

			redirect('admin/system/plans');
			exit;
			}
		}
		
		$this->params['page_name'] = 'Novo Plano';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/system/plancreate');
		$this->content_view	= 'admin/settings/plancreate';
	}
	public function planedit($id = FALSE)
	{

			if (!$id || !is_numeric($id) || !($plan = Plan::find_by_id($id)))
			redirect('admin/system/plans');

			if ($this->input->post()){
			$data = $this->input->post();
			$data['value']  = grava_money($data['value']);
			$data['old_value'] = grava_money($data['old_value']);
			
			if (empty($data['name']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o nome!'));
			elseif (!in_array($data['status'], array('Y', 'N')))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o status!'));
			elseif (empty($data['description']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha a descrição!'));
			elseif (empty($data['value']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o valor!'));
			elseif (empty($data['old_value']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o valor antigo!'));
			else {
				
			$plan->name = $data['name'];
			$plan->status = $data['status'];
			$plan->description = $data['description'];
			$plan->value = $data['value'];
			$plan->old_value = $data['old_value'];
			$plan->last_edit = date('Y-m-d H:i:s');
			$plan->last_editor = $this->admin->id;

			if ($plan->save()) 
				$this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Plano alterado!'));
			else 
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Algum problema ocorreu!'));

			redirect('admin/system/planedit/' .$id);
			exit;
			}
		}

		$this->params['plan']	= $plan;
		$this->params['lasteditor']	= Admin::find_by_id($plan->last_editor);

		$this->params['page_name'] = 'Alterar Plano';
		$this->breadcrumbs->push($this->params['page_name'] . ' - ' . $admin->name, '/admin/system/planedit/' . $id);
		$this->content_view	= 'admin/settings/planedit';
	}
	public function plandelete($id = FALSE)
	{
		if (!$id || !is_numeric($id) || !($plan = Plan::find_by_id($id)))
			redirect('admin/system/plans');

		if ($plan->delete())
			$this->session->set_flashdata('message', ['text' => 'Plano excluido!', 'type' => 'success']);
		else
			$this->session->set_flashdata('message', ['text' => 'Houve algum problema!', 'type' => 'error']);

		redirect('admin/system/plans');
	}

	
	public function levels_payment()
	{
		$this->params['page_name'] = 'Lista de niveles de pago';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/system/levels_payments');
		$this->content_view	= 'admin/settings/levels_payments';

		$this->params['levels_payments']	= LevelsPayment::all();
	}
	
	public function levels_payment_create()
	{
		if ($this->input->post()){
			$data = $this->input->post();
			if (empty($data['name']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'El nombre es requerido'));
			elseif (empty($data['min_amount']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'El monto mínimo es requerido'));
			elseif (empty($data['max_amount']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'El monto máximo es requerido'));
			elseif (empty($data['percent_daily']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'El porcentaje diario es requerido'));
			elseif (empty($data['duration_days']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Los dias de duración son requeridos'));
			elseif (empty($data['hours_payment']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Horas de espera es requerido'));
			else {

				if (LevelsPayment::create($data)) 
					$this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Nuevo nivel agregado'));					
				else 
					$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'error'));

				redirect('admin/system/levels_payment');
				exit;
			}
		}
		
		$this->params['page_name'] = 'Nuevo nivel de pago';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/system/levels_payment_create');
		$this->content_view	= 'admin/settings/levels_payments_form';
	}
	public function levels_payment_edit($id = FALSE)
	{
		
		if (!$id || !is_numeric($id) || !($level_payment = LevelsPayment::find_by_id($id)))
			redirect('admin/system/levels_payment');

		if ($this->input->post()){
			$data = $this->input->post();
			if (empty($data['name']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'El nombre es requerido'));
			elseif (empty($data['min_amount']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'El monto mínimo es requerido'));
			elseif (empty($data['max_amount']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'El monto máximo es requerido'));
			elseif (empty($data['percent_daily']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'El porcentaje diario es requerido'));
			elseif (empty($data['duration_days']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Los dias de duración son requeridos'));
			elseif (empty($data['hours_payment']))
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Horas de espera es requerido'));
			else {
				$level_payment->name = $data['name'];
				$level_payment->min_amount = $data['min_amount'];
				$level_payment->max_amount = $data['max_amount'];
				$level_payment->percent_daily = $data['percent_daily'];
				$level_payment->duration_days = $data['duration_days'];
				$level_payment->hours_payment = $data['hours_payment'];

				if ($level_payment->save()) 
					$this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Nivel de pago actualizado'));
				else 
					$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Ocurrió un problema!'));

				redirect('admin/system/levels_payment_edit/' .$id);
				exit;
			}
		}
		
		$this->params['level_payment']	= $level_payment;
		$this->params['page_name'] = 'Actualizar nivel de pago';
		$this->breadcrumbs->push($this->params['page_name'] . ' - ' . $level_payment->name, '/admin/system/levels_payments_edit/' . $id);
		$this->content_view	= 'admin/settings/levels_payments_form';
	}

	public function levels_payment_delete($id = FALSE)
	{
		if (!$id || !is_numeric($id) || !($level_payment = LevelsPayment::find_by_id($id)))
			redirect('admin/system/levels_payment');

		if ($level_payment->delete())
			$this->session->set_flashdata('message', ['text' => 'Nivel de pago eliminado', 'type' => 'success']);
		else
			$this->session->set_flashdata('message', ['text' => 'Error', 'type' => 'error']);


		redirect('admin/system/levels_payment');
	}
}