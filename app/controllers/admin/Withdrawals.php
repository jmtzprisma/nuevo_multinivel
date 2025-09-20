<?php
class Withdrawals extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->admin)
			redirect('admin/login');

		$this->params['module_name'] = 'Administrar Retiros';
		$this->breadcrumbs->push($this->params['module_name'], '/admin/withdrawals');
		$this->lang->load('message','en');
	}
	
	public function index() { redirect('admin/withdrawals/all'); }
	
	public function all()
	{
		$this->params['withdrawals']	= Withdrawal::all();
		$this->params['abertos']	= Withdrawal::find_by_sql("SELECT SUM(`value`) AS `sum` FROM `withdrawals` WHERE `status` = 'open'")[0]->sum;
		$this->params['pagos']	= Withdrawal::find_by_sql("SELECT SUM(`value`) AS `sum` FROM `withdrawals` WHERE `status` = 'paid'")[0]->sum;
		$this->params['cancelados']	= Withdrawal::find_by_sql("SELECT SUM(`value`) AS `sum` FROM `withdrawals` WHERE `status` = 'cancel'")[0]->sum;
		$this->params['estornados']	= Withdrawal::find_by_sql("SELECT SUM(`value`) AS `sum` FROM `withdrawals` WHERE `status` = 'chargeback'")[0]->sum;
		$this->params['taxas']	= Withdrawal::find_by_sql("SELECT SUM(`tax`) AS `sum` FROM `withdrawals` WHERE `status` = 'paid'")[0]->sum;
		
		$this->params['page_name'] = 'Lista';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/withdrawals/all');
		$this->content_view	= 'admin/withdrawals/all';
	}

	/**
	 * Retiros Pendientes
	 */
	public function pendientes()
	{
		$this->params['withdrawals']	= Withdrawal::all(array('conditions' => array("status = 'open'")));
		
		$this->params['page_name'] = 'Retiros pendientes';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/withdrawals/all');
		$this->content_view	= 'admin/withdrawals/all_status';
	}
	
	/**
	 * Retiros Procesados
	 */
	public function procesados()
	{
		$this->params['withdrawals']	= Withdrawal::all(array('conditions' => array("status != 'open'"), 'order' => 'last_edit desc'));
		
		$this->params['page_name'] = 'Retiros procesados';
		$this->params['title_col_monto_neto'] = 'Monto Neto Retirado';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/withdrawals/all');
		$this->content_view	= 'admin/withdrawals/all_status';
	}
	
	/**
	 * Comisiones de Retiro
	 */
	public function comisiones_retiro()
	{
		$this->params['withdrawals']	= Withdrawal::all(array('conditions' => array("status = 'paid'")));
		
		$this->params['page_name'] = 'Comisiones de retiro';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/withdrawals/all');
		$this->content_view	= 'admin/withdrawals/all_comisiones_retiro';
	}
	
	/**
	 * Comisiones de Depósito
	 */
	public function comisiones_deposito()
	{
		$this->params['withdrawals']	= Withdrawal::all(array('conditions' => array("status = 'paid'")));
		
		$this->params['page_name'] = 'Comisiones de depósito';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/withdrawals/all');
		$this->content_view	= 'admin/withdrawals/all_comisiones_deposito';
	}
	
	public function view($id = FALSE)
	{
		if (!$id || !is_numeric($id) || !($withdrawal = Withdrawal::find_by_id($id))) redirect('admin/withdrawals/all');

		$this->params['header_button']	= '<div class="btn-group heading-btn">
			<a href="' . site_url('admin/withdrawals/all') . '" class="btn bg-teal btn-labeled">
				<b><i class="icon-circle-left2"></i></b>
				Voltar
			</a>
		</div>';

		$this->params['page_name'] = 'Retiro #'.$id;
		$this->breadcrumbs->push($this->params['page_name'], '/admin/withdrawals/view/'.$id);

		$this->params['withdrawal'] = $withdrawal;
		$this->params['beneficiario'] = User::find_by_id($withdrawal->user_id);
		$this->params['bank'] = Bank::find_by_code($withdrawal->bank_code);
		//$this->content_view	= 'admin/withdrawals/view';
		echo $this->load->view('admin/withdrawals/view', $this->params, TRUE);
		exit;
	}

	public function paid($id = FALSE)
	{
		if (!is_numeric($id) || Withdrawal::count(array('conditions' => array('id = ?', $id))) != 1)
			redirect('admin/withdrawals/all');

		$withdrawal	= Withdrawal::find(array('conditions' => array('id = ?', $id)));
		if ($withdrawal->status != 'open' AND $withdrawal->status != 'chargeback')
			$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Este saque não pode ser pago!'));
		else
		{
			if($withdrawal->status == 'open')
			{
                /* Atualizar saldos */
//                $update = User::find($withdrawal->user_id);
//                $update->balance_reserved -= ($withdrawal->value + $withdrawal->tax);
//                $update->save();
			}

			$creditswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` != 'recharge' AND `user_id` = '{$withdrawal->user_id}'")[0]->value;
			$debitswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'debit' AND `user_id` = '{$withdrawal->user_id}'")[0]->value;

			
			$calculo = grava_money(($creditswithdrawal - $debitswithdrawal) + ($withdrawal->value + $withdrawal->tax));// - $retiros_procesados;
			
			if((float)$calculo < (float) grava_money($withdrawal->value + $withdrawal->tax))
			{
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'El usuario no tiene los fondos suficientes para retirar esa cantidad'));
				return redirect('admin/withdrawals/pendientes');
			}

			$withdrawal->status = 'paid';
			$withdrawal->last_update = date('Y-m-d H:i:s');
			$withdrawal->payment_date = date('Y-m-d H:i:s');
			$withdrawal->last_edit = date('Y-m-d H:i:s');
			$withdrawal->last_editor = $this->admin->id;
			$withdrawal->save();


			
			/**
			 * Email de solicitud de retiro
			 */
				$update = User::find($withdrawal->user_id);
				$parse_data = array(
					'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
					'logo' 					=> base_url('assets/templates/progresses.png'),
					'text_title' 			=> '¡Tu retiro ha sido procesado exitosamente!',
					'name_user' 			=> (strtoupper($update->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($update->lastname) . ']</span>'),
					'iniciar_sesion' 		=> __('iniciar_sesion'),
					'link_iniciar_sesion'	=> base_url('backoffice/login'),
					'company'				=> $this->settings->company_name,

					'enlance_compartir'		=> site_url('sponsor/' . (!$update->link ? $update->id : $update->link)),
					'id_retiro' 			=> $withdrawal->id,
					'metodo_pago' 			=> 'Binance Pay',
					'monto_retiro' 			=> display_money($withdrawal->value + $withdrawal->tax),
					'comision_retiro' 		=> display_money($withdrawal->tax),
					'monto_neto' 			=> display_money($withdrawal->value),
					'fecha'            		=> date("d/m/Y", strtotime(date('Y-m-d H:i:s'))),
				);
				$email_html = read_file(APPPATH . 'views/templates/email_retiro_procesado.html');
				$this->sendEmailSystem($update->email, '¡Tu retiro ha sido procesado exitosamente!', $email_html, $parse_data);
			/**
			 * Email de solicitud de retiro
			 */

			
		}
		//redirect('admin/withdrawals/all/' . $id);
		
		$this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Él retiro fué procesado correctamente'));
		redirect('admin/withdrawals/procesados');
  }
	public function cancel($id = FALSE)
	{
		if (!is_numeric($id) || Withdrawal::count(array('conditions' => array('id = ?', $id))) != 1)
			redirect('admin/withdrawals/all');

		$withdrawal	= Withdrawal::find(array('conditions' => array('id = ?', $id)));
		if ($withdrawal->status == 'cancel')
			$this->session->set_flashdata('message', array('type' => 'error', 'text' => '¡Este retiro no se puede cancelar.!'));
		else
		{
			/* Atualizar saldos */
			$update = User::find($withdrawal->user_id);
			$update->balance += ($withdrawal->value + $withdrawal->tax);
			if($withdrawal->status == 'open') $update->balance_reserved -= ($withdrawal->value + $withdrawal->tax);
			$update->save();

			/* Adicionar ao extrato */
			$insert = array();
			$insert['user_id']		= $withdrawal->user_id;
			$insert['date']			= date('Y-m-d H:i:s');
			$insert['value']		= $withdrawal->value;
			$insert['description']	= 'Solicitud de Reversión de Retiro';
			$insert['type']			= 'credit';
			$insert['subtype']		= 'withdrawal';
			Extract::create($insert);

			if($withdrawal->tax > 0){
			/* Adicionar ao extrato */
			$insert = array();
			$insert['user_id']		= $withdrawal->user_id;
			$insert['date']			= date('Y-m-d H:i:s');
			$insert['value']		= $withdrawal->tax;
			$insert['description']	= 'Tarifa de solicitud de retiro de reversión';
			$insert['type']			= 'credit';
			$insert['subtype']		= 'withdrawal';
			Extract::create($insert);
			}

			$withdrawal->status = 'cancel';
			$withdrawal->last_update = date('Y-m-d H:i:s');
			$withdrawal->last_edit = date('Y-m-d H:i:s');
			$withdrawal->last_editor = $this->admin->id;
			$withdrawal->save();
		}
		//redirect('admin/withdrawals/view/' . $id);
		redirect('admin/withdrawals/pendientes');
	}
	public function chargeback($id = FALSE)
	{
		if (!is_numeric($id) || Withdrawal::count(array('conditions' => array('id = ?', $id))) != 1)
			redirect('admin/withdrawals/all');

		$withdrawal	= Withdrawal::find(array('conditions' => array('id = ?', $id)));
		if ($withdrawal->status != 'paid')
			$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Este saque não pode ser estornado!'));
		else
		{

			$withdrawal->status = 'chargeback';
			$withdrawal->last_update = date('Y-m-d H:i:s');
			$withdrawal->last_edit = date('Y-m-d H:i:s');
			$withdrawal->last_editor = $this->admin->id;
			$withdrawal->save();
		}
		//redirect('admin/withdrawals/view/' . $id);
		redirect('admin/withdrawals/all');
  }
}