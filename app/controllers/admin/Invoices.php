<?php
class Invoices extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->admin)
			redirect('admin/login');

		$this->params['module_name']	= '';
		$this->breadcrumbs->push($this->params['module_name'], '/admin/invoices');
		$this->lang->load('message','en');
	}
	
	public function index() { redirect('admin/invoices/all'); }
	
	public function all()
	{
		$this->params['invoices']	= Invoice::all();
		$this->params['abertos']	= Invoice::find_by_sql("SELECT SUM(`sum`) AS `value` FROM `invoices` WHERE `status` = 'open'")[0]->value;
		$this->params['pagos']	= Invoice::find_by_sql("SELECT SUM(`sum`) AS `value` FROM `invoices` WHERE `status` = 'paid'")[0]->value;
		$this->params['cancelados']	= Invoice::find_by_sql("SELECT SUM(`sum`) AS `value` FROM `invoices` WHERE `status` = 'canceled'")[0]->value;
		$this->params['vencido']	= Invoice::find_by_sql("SELECT SUM(`sum`) AS `value` FROM `invoices` WHERE `status` = 'overdue'")[0]->value;

		$this->params['page_name']	= 'Lista';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/invoices/all');

		$this->content_view = 'admin/invoices/all';
	}
	
	public function inversion_activos()
	{
		$this->params['invoices']	= Invoice::all(array('conditions' => array("status = 'paid'")));
		$this->params['page_name']	= 'Planes de Inversión activos';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/invoices/all');

		$this->content_view = 'admin/invoices/inversion_activos';
	}
	
	public function monto_pagado()
	{
		$this->params['invoices']	= Invoice::all();
		$this->params['page_name']	= 'Monto pagado';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/invoices/all');

		$this->content_view = 'admin/invoices/inversion_activos';
	}
	
	public function monto_pendiente()
	{
		$this->params['invoices']	= Invoice::all();
		$this->params['page_name']	= 'Monto pendiente';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/invoices/all');

		$this->content_view = 'admin/invoices/inversion_activos';
	}

	public function expirados()
	{
		$this->params['invoices']	= Invoice::all(array('conditions' => array("status = 'overdue'")));
		$this->params['page_name']	= 'Inversión expirados';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/invoices/all');

		$this->content_view = 'admin/invoices/inversion_activos';
	}

	public function cancelados()
	{
		$this->params['invoices']	= Invoice::all(array('conditions' => array("status = 'canceled'")));
		$this->params['page_name']	= 'Inversión reembolsados';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/invoices/all');

		$this->content_view = 'admin/invoices/inversion_cancelados';
	}

	public function comisiones_plan_cancelado()
	{
		$this->params['invoices']	= Invoice::all(array('conditions' => array("status = 'canceled'")));
		$this->params['page_name']	= 'Inversión cancelados';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/invoices/all');

		$this->content_view = 'admin/invoices/inversion_activos';
	}
	
	public function manuales()
	{
		// $this->params['invoices']	= Invoice::all(array('conditions' => array("status = 'open'")));
		// $this->params['page_name']	= 'Inversión pendientes';

		$this->params['extracts']	= Extract::all(array('conditions' => array("subtype" => 'bonus', 'description' => 'Depósito manual.'), 'order' => 'id desc'));
		$this->params['page_name']	= 'Depósitos manuales';
		$this->params['ind']	= 'pendientes';

		$this->breadcrumbs->push($this->params['page_name'], '/admin/deposits/manuales');

		$this->content_view = 'admin/invoices/manuales';
	}

	public function debitos()
	{
		$this->params['extracts']	= Extract::all(array('conditions' => array("subtype" => 'withdrawal', 'description' => 'Descuento Manual.'), 'order' => 'id desc'));
		$this->params['page_name']	= 'Débitos manuales';

		$this->breadcrumbs->push($this->params['page_name'], '/admin/deposits/debitos_manuales');

		$this->content_view = 'admin/invoices/debitos_manuales';
	}

	public function pendientes()
	{
		// $this->params['invoices']	= Invoice::all(array('conditions' => array("status = 'open'")));
		// $this->params['page_name']	= 'Inversión pendientes';

		$this->params['invoices']	= Payout::all(array('conditions' => array("status = 'pending'"), 'order' => 'id desc'));
		$this->params['page_name']	= 'Depósitos pendientes';
		$this->params['ind']	= 'pendientes';

		$this->breadcrumbs->push($this->params['page_name'], '/admin/deposits/pendings');

		$this->content_view = 'admin/invoices/deposit_pending';
	}

	public function procesados()
	{
		$this->params['invoices']	= Payout::all(array('conditions' => array("status <> 'pending'"), 'order' => 'id desc'));
		$this->params['page_name']	= 'Depósitos procesados';
		$this->params['ind']	= 'procesados';

		$this->breadcrumbs->push($this->params['page_name'], '/admin/invoices/procesados');

		$this->content_view = 'admin/invoices/deposit_pending';
	}

	public function comisiones_cancelados()
	{
		$this->params['invoices']	= Invoice::all(array('conditions', array('status' => 'canceled')));

		$this->params['page_name']	= 'Comision de Planes cancelados';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/invoices/all_canceled');

		$this->content_view = 'admin/invoices/inversion_activos';
	}

	public function bonos_referidos()
	{
		$this->params['extracts']	= Extract::all(array('conditions' => array("type"=> "credit", "subtype" => 'bonus', 'description' => 'Bono por Patrocinicio.'), 'order' => 'id desc'));
		$this->params['page_name']	= 'Bonos referidos';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/invoices/all');

		$this->content_view = 'admin/invoices/bonos_referidos';
	}

	public function bonos_diarios()
	{
		$this->params['extracts']	= Extract::all();
		$this->params['page_name']	= 'Bonos diarios';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/invoices/bonos_diarios');

		$this->content_view = 'admin/invoices/pagos_diarios';
	}


	public function view($id = FALSE)
	{
		$invoice	= Invoice::find(array('conditions' => array('id = ?', $id)));
		$this->params['invoice'] = $invoice;

		$user		= User::find(array('conditions' => array('id = ?', $invoice->user_id)));
		$this->params['user'] = $user;

		$comprovant = Comprovant::all(array('conditions' => array('invoice_id = ?', $invoice->id)));
		$this->params['comprovants'] = $comprovant;

		$this->params['page_name']	= 'Ver fatura';
		$this->breadcrumbs->push('Fatura Nº' . $invoice->id, '/admin/invoices/view/' . $invoice->id);

		$this->content_view = 'admin/invoices/view';
	}

	public function paid($id = FALSE)
	{
		if (!is_numeric($id) || Invoice::count(array('conditions' => array('id = ?', $id))) != 1)
			redirect('admin/invoices');

		/** @var Invoice $invoice */
		$invoice	= Invoice::find(array('conditions' => array('id = ?', $id)));
		if ($invoice->status != 'open')
			$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Esta fatura não esta aberta!'));
		else
		{
			// Roda bonus e faz ações que tem que fazer nesse sistema 
			$this->load->helper(['string', 'invoice_paid']);
			$payment_method = '';
			invoice_paid($id, $payment_method);

			$invoice->last_att = date('Y-m-d H:i:s');
			$invoice->last_editor = $this->admin->id;

            $invoice->btc_paid = $invoice->btc_required;
            $invoice->btc_payment_id = random_string('md5') . random_string('md5') . random_string('numeric', 1);

			$invoice->save();
		}
		redirect('admin/invoices/view/' . $invoice->id);
	}
	public function cancel($id = FALSE)
	{
		if (!is_numeric($id) || Invoice::count(array('conditions' => array('id = ?', $id))) != 1)
			redirect('admin/invoices');

		$invoice	= Invoice::find(array('conditions' => array('id = ?', $id)));
		if ($invoice->status != 'open')
			$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Esta fatura não esta aberta!'));
		else 
		{
			$invoice->last_att = date('Y-m-d H:i:s');
			$invoice->last_editor = $this->admin->id;
			$invoice->status = 'canceled';
			$invoice->save();

			$this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Fatura cancelada com sucesso!'));
		}
		redirect('admin/invoices/view/' . $invoice->id);
	}

	

	public function newInvestment(){
		$data	= $this->input->post();

		//$user = User::find($this->user->id);
		$user = User::find($data['user_id']);
		$payout = Payout::find($data['deposit_id']);
		
		$data['amount'] = grava_money($data['amount']);
		if($payout->address_wallet == 'reinversion'){
			$creditswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` != 'recharge' AND `user_id` = '{$user->id}'")[0]->value;
			$debitswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'debit' AND `user_id` = '{$user->id}'")[0]->value;

			$calculo = grava_money($creditswithdrawal - $debitswithdrawal);// - $retiros_procesados;
			if((float)$calculo < (float) $data['amount'])
			{
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'El usuario no tiene los fondos suficientes para reinvertir esa cantidad'));
				return redirect('admin/invoices/pendientes');
			}
		}

		$payout->value = $data['amount'];
		$payout->save();

		$updatevisit = Setting::find(1);
		$percent = ($data['amount'] * $updatevisit->entrance_percent)/100;
		$suma = number_format($data['amount'] - $percent,2, '.', '');
		$invoice = array();
		$invoice['user_id'] 	= $user->id;
		$invoice['type'] 		= 'buy';
		$invoice['date'] 		= date('Y-m-d H:i:s');
		$invoice['sum']			= $suma;
		$invoice['id_pago']	    = $payout->id_pago;
		$invoice['status']		= 'paid';
		$invoice['payment_date']	= date('Y-m-d H:i:s');
		$invoice['plan_id']		= 0;
		$invoice['payment_method'] 		= $payout->address_wallet;

		$ped = Invoice::create($invoice);
		
		$investments = array();
		$investments['user_id'] = $user->id;
		$investments['date'] = date('Y-m-d H:i:s');
		$investments['amount'] = $data['amount'];
		Investments::create($investments);
		
		if ($ped->id  > 0)
		{
			$invoiceItem = [
				'invoice_id' => $ped->id,
				'name' => $user->lastname,
				'description' => 'Nueva Inversión',
				'value' => $suma,
				'amount' => $percent
			];
			InvoicesItem::create($invoiceItem);

			$ped->sum = $suma;
			$ped->save();


			if($payout->address_wallet == 'reinversion'){
				$user->balance -= $data['amount'];
				$user->save();

				$insert = array();
				$insert['user_id']		= $user->id;
				$insert['date']			= date('Y-m-d H:i:s');
				$insert['value']		= $data['amount'];
				$insert['description']	= 'Descuento Manual.';
				$insert['type']			= 'debit';
				$insert['subtype']		= 'withdrawal';
				$insert['date'] 		= date('Y-m-d H:i:s');
				$insert['description_user']		= 'Reinversión';
				Extract::create($insert);
			}

				// Roda bonus e faz ações que tem que fazer nesse sistema 
				$this->load->helper(['string', 'invoice_paid']);
				$payment_method = $payout->address_wallet;
				invoice_paid($ped->id, $payment_method);

				$setting = Setting::find(1);

				
				$contagem = (float) $data['amount'];
				$bonusUnroller = ($contagem * $updatevisit->unroller_percent) / 100;

				$bonus_real = 0;
                $investemnts = Invoice::all(['conditions' => ['user_id = ? and status = ? and type = ?', $user->enroller, 'paid', 'buy'], 'order' => 'id asc']);
                foreach($investemnts as $itm)
                {
					$total = Invoice::find_by_sql("SELECT SUM(`sum` * 2) as sum FROM `invoices` INNER JOIN levels_payments on `invoices`.`sum` BETWEEN min_amount AND max_amount  WHERE `status` = 'paid' AND `user_id` = '{$user->enroller}' AND `invoices`.`id` = {$itm->id}")[0]->sum;

					$pagos_diarios	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'payment' AND `description` = 'Pago Diario.' AND `user_id` = '{$user->enroller}' AND invoice_id = {$itm->id}")[0]->value;
					$pagos_bonos	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'bonus' AND (`description` = 'Bono por Patrocinicio.' or `description` = 'Depósito manual.') AND `user_id` = '{$user->enroller}' AND invoice_id = {$itm->id}")[0]->value;
					$monto_pagado = $pagos_diarios + $pagos_bonos;
					$total_pendiente_pagar = $total - $monto_pagado;
					
					if(($total_pendiente_pagar) > 0)
					{
						$bonus_ = $total_pendiente_pagar >= $bonusUnroller ? $bonusUnroller : $total_pendiente_pagar;
						$bonusUnroller = $bonusUnroller - $bonus_;
						$bonus_ = $bonus_;
						$bonus_real += $bonus_;

						Extract::createForDailyPatrociBonus($user->enroller, $user->id, $bonus_, $itm->id, $ped->id);

						$pagos_diarios_	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'payment' AND `description` = 'Pago Diario.' AND `user_id` = '{$user->enroller}' AND invoice_id = {$itm->id}")[0]->value;
						$pagos_bonos_	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'bonus' AND (`description` = 'Bono por Patrocinicio.' or `description` = 'Depósito manual.') AND `user_id` = '{$user->enroller}' AND invoice_id = {$itm->id}")[0]->value;
						$monto_pagado_ = $pagos_diarios_ + $pagos_bonos_;
						if($total - $monto_pagado_ == 0){
							$itm->status = 'overdue';
							$itm->save();

							/**
							 * Email de inversion expirada
							 */
								$update = User::find($itm->user_id);
								$parse_data = array(
									'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
									'logo' 					=> base_url('assets/templates/progresses.png'),
									'text_title' 			=> 'Plan de inversión expirado',
									'name_user' 			=> (strtoupper($update->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($update->lastname) . ']</span>'),
									'iniciar_sesion' 		=> __('iniciar_sesion'),
									'link_iniciar_sesion'	=> base_url('backoffice/login'),
									'company'				=> $this->settings->company_name,

									
									'plan_id' 					=> 'P-' . $itm->id_pago,
									'monto_invertido' 			=> display_money($itm->sum),
									'monto_pagado' 				=> display_money($monto_pagado_),
									'monto_pendiente' 			=> display_money(0.00),
									'fecha'            			=> date("d/m/Y", strtotime($itm->date)),
								);
								$email_html = read_file(APPPATH . 'views/templates/email_inversion_expirada.html');
								$this->sendEmailSystem($update->email, 'Plan de inversión expirado', $email_html, $parse_data);
							/**
							 * Email de inversion expirada
							 */
						}

					}

					if($bonusUnroller == 0) break;
				}

				if($bonus_real > 0){
				/**
				 * Email bono de referido
				 */
					$sponsor = User::find(array('conditions'	=> array('id = ? or link = ?', $user->enroller, $user->enroller)));
					$parse_data = array(
						'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
						'logo' 					=> base_url('assets/templates/progresses.png'),
						'text_title' 			=> '¡Has recibido un bono de referidos!',
						'name_user' 			=> (strtoupper($sponsor->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($sponsor->lastname) . ']</span>'),
						'iniciar_sesion' 		=> __('iniciar_sesion'),
						'link_iniciar_sesion'	=> base_url('backoffice/login'),
						'company'				=> $setting->company_name,

						'enlance_compartir'		=> site_url('sponsor/' . (!$sponsor->link ? $sponsor->id : $sponsor->link)),
						'usuario'				=> strtoupper($user->lastname),
						'plan_id' 				=> 'P-' . $ped->id_pago,
						'monto_depositado' 		=> display_money(number_format($data['amount'],2, '.', '')),
						'monto_bono' 			=> display_money($bonus_real),
						'descripcion'			=> 'Bono de referidos',
						'fecha'            		=> date("d/m/Y", strtotime($ped->date)),
					);
					$email_html = read_file(APPPATH . 'views/templates/email_bono_referido.html');
					$this->sendEmailSystem($sponsor->email, '¡Has recibido un bono de referidos!', $email_html, $parse_data);
				/**
				 * Email bono de referido
				 */
				}


				$ped->last_att = date('Y-m-d H:i:s');
				$ped->last_editor = $this->admin->id;

				$ped->btc_paid = $ped->btc_required;
				$ped->btc_payment_id = $data['deposit_id'];

				$ped->save();
			
			//$payout = Payout::find($data['deposit_id']);
			$payout->status = 'approved';
			$payout->save();

			// $this->email->from($this->settings->company_email, $this->settings->company_name);
			// $this->email->reply_to($this->settings->company_email, $this->settings->company_name);
			// $this->email->to($data['email']);
			// $this->email->subject('Nueva Inversion');

			// $this->email->message("Gracias por seguir confiando en nosotros");
			// $this->email->send();

			$investment = Invoice::find_by_sql("SELECT `invoices`.*, `levels_payments`.`min_amount`, `levels_payments`.`max_amount`, `levels_payments`.`percent_daily`, `levels_payments`.`duration_days`, `levels_payments`.`hours_payment` FROM `invoices` INNER JOIN `levels_payments` on `invoices`.`sum` BETWEEN min_amount AND max_amount WHERE `invoices`.`id` = $ped->id")[0];

			$contagem = number_format($investment->sum, 2, '.', '');
			
			$settingup_earning_daily = $investment->percent_daily;
			$account_refresh_plan = $investment->duration_days;

			$_diario = number_format((($contagem * $settingup_earning_daily) / 100) + .005, 2, '.' ,'');
			$total = $_diario * $account_refresh_plan;
			
			$parse_data = array(
				'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
				'logo' 					=> base_url('assets/templates/progresses.png'),
				'text_title' 			=> '¡Depósito verificado exitosamente!',
				'name_user' 			=> (strtoupper($user->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($user->lastname) . ']</span>'),
				'iniciar_sesion' 		=> __('iniciar_sesion'),
				'link_iniciar_sesion'	=> base_url('backoffice/login'),
				'company'				=> $this->settings->company_name,

				'plan_id' 				=> 'P-' . $ped->id_pago,
				'depositado' 			=> display_money(number_format($data['amount'],2, '.', '')),
				'monto_invertido' 		=> display_money($suma),
				'total_recibir' 		=> display_money($total),
				'pago_diario' 			=> display_money($_diario),
				'fecha_alta' 			=> date("d/m/Y", strtotime($ped->date)),
				'status' 				=> __('activo')
			);
			$email_html = read_file(APPPATH . 'views/templates/email_deposito_verificado.html');
			$this->sendEmailSystem($user->email, '¡Depósito verificado exitosamente!', $email_html, $parse_data);

		}

		$user->status = 'active';
		$user->save();

		$this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Nueva Inversion creada con exito'));
		redirect('admin/invoices/pendientes');
	}

	public function depositCancel($invoice_id)
	{
		$payout = Payout::find($invoice_id);
		$payout->status = 'rejected';
		$payout->save();

		if($payout->address_wallet == 'reinversion')
		{
			$extract = Extract::find(array('conditions'	=> array('transfer_id = ?', $invoice_id)));
			
			/* Adicionar ao extrato */
			$insert = array();
			$insert['user_id']		= $extract->user_id;
			$insert['date']			= date('Y-m-d H:i:s');
			$insert['value']		= $extract->value;
			$insert['description']	= 'Tarifa de solicitud de retiro de reinversión';
			$insert['type']			= 'credit';
			$insert['subtype']		= 'withdrawal';
			Extract::create($insert);
		}
		$user = User::find($payout->user_id);

		
		if($payout->address_wallet == 'reinversion'){
			$pay = display_money($payout->value);
		}

		$parse_data = array(
			'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
			'logo' 					=> base_url('assets/templates/progresses.png'),
			'text_title' 			=> ($payout->address_wallet == 'reinversion' ? '¡Reinversión rechazada!' : '¡Depósito rechazado!'),
			'name_user' 			=> (strtoupper($user->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($user->lastname) . ']</span>'),
			'iniciar_sesion' 		=> __('iniciar_sesion'),
			'link_iniciar_sesion'	=> base_url('backoffice/login'),
			'company'				=> $this->settings->company_name,

			'recibo' 				=> $payout->id_pago,
			'metodo_pago' 			=> $payout->address_wallet == 'binance' ? 'Binance Pay' : ($payout->address_wallet == 'binance' ? 'USDT, TRC20' : ($payout->address_wallet == 'reinversion' ? 'Reinversión' : 'Bitcoin')),
			'id_pago' 				=> ($payout->address_wallet == 'reinversion' ? $pay : $payout->payment_id),
			'fecha' 				=> date("d/m/Y", strtotime(date('Y-m-d H:i:s'))),
			'motivo' 				=> ($payout->address_wallet == 'reinversion' ? 'Fondos insuficientes' : 'Pago no encontrado'),
			'other_message'			=> ($payout->address_wallet == 'reinversion' ? 'Te invitamos a leer nuestros términos y condiciones, ya que estás haciendo uso indebido del sistema y podrías ser sancionado(a).' : 'Si hubo algún error en los datos que suministraste, por favor, realiza nuevamente la notificación de tu depósito.')
		);
		$email_html = read_file(APPPATH . 'views/templates/email_deposito_rechazado.html');
		$this->sendEmailSystem($user->email, ($payout->address_wallet == 'reinversion' ? '¡Reinversión rechazada!' : '¡Depósito rechazado!'), $email_html, $parse_data);

		$this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Él depósito fué rechazado'));
		redirect('admin/invoices/pendientes');
	}

}