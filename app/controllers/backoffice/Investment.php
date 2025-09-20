<?php



class Investment extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->user)
			redirect('backoffice/login');

		$this->params['module_name']	= 'Investments';
		$this->breadcrumbs->push($this->params['module_name'], '/backoffice/investment');
		$this->lang->load('message','en');
	}	
	public function index() { 
		$invoices = Invoice::all(array('conditions' => array('user_id = ?', $this->user->id), 'order' => 'id desc'));
		$this->params['setting'] = Setting::find('1');
		$this->params['invoices'] = $invoices;
		$this->params['status'] = 0;
		foreach($invoices as $invoice){
			if ($invoice->status == 'open'){
				$this->params['status'] = 1;
			}
		}
        $this->params['page_name']	= 'investment';
		$this->breadcrumbs->push($this->params['page_name'], '/backoffice/investment/index');
		$this->content_view = 'backoffice/investment/index';
    }
    public function dailyPay() { 
		$this->params['extracts'] = Extract::all(array('conditions' => array('user_id = ? and type = ? and subtype = ?', $this->user->id, 'credit', 'payment'), 'order' => 'id desc'));
		//$this->params['invoices'] = Invoice::all(array('conditions' => array('status = ? and user_id = ?', 'open', $this->user->id)));
		$this->params['setting'] = Setting::find('1');
        $this->params['page_name']	= 'dailyPay';
		$this->breadcrumbs->push($this->params['page_name'], '/backoffice/investment/dailyPay');
		$this->content_view = 'backoffice/investment/dailyPay';
    }
    public function myBonds() { 
		$extracts = Extract::all(array('conditions' => array('user_id = ? and type = ? and subtype = ?', $this->user->id, 'credit', 'bonus'), 'order' => 'id desc'));
		$this->params['extracts'] = $extracts;
		
        $this->params['page_name']	= 'myBond';
		$this->breadcrumbs->push($this->params['page_name'], '/backoffice/investment/bonds');
		$this->content_view = 'backoffice/investment/bonds';
    }
	

	public function newInvestment(){
		$data	= $this->input->post();

		$user = User::find($this->user->id);

		$updatevisit = Setting::find(1);

		$percent = ($data['amount'] * $updatevisit->entrance_percent)/100;
		$suma = $data['amount'] + $percent;

		$invoice = array();
		$invoice['user_id'] 	= $this->user->id;
		$invoice['type'] 		= 'buy';
		$invoice['date'] 		= date('Y-m-d H:i:s');
		$invoice['sum']			= $data['amount'];
		$invoice['status']		= 'open';
		$invoice['payment_date']	= date('Y-m-d H:i:s');
		$invoice['plan_id']		= 0;

		$ped = Invoice::create($invoice);
		
		$investments = array();
		$investments['user_id'] = $this->user->id;
		$investments['date'] = date('Y-m-d H:i:s');
		$investments['amount'] = $data['amount'];
		Investments::create($investments);
		
		if ($ped->id  > 0)
		{
			$invoiceItem = [
				'invoice_id' => $ped->id,
				'name' => $user->lastname,
				'description' => 'Nueva Inversión',
				'value' => $data['amount'],
				'amount' => 1
			];
			InvoicesItem::create($invoiceItem);

			$ped->sum =number_format($suma, 2);
			$ped->save();

			  $this->email->from($this->settings->company_email, $this->settings->company_name);
				$this->email->reply_to($this->settings->company_email, $this->settings->company_name);
				$this->email->to($data['email']);
				$this->email->subject('Nueva Inversion');

				$this->email->message("Gracias por seguir confiando en nosotros");
				$this->email->send();
		}
		$this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Nueva Inversion creada con exito'));
		redirect('backoffice/investment');
	}

	public function withdrawal() { 

		
		if ($this->input->post())
		{
			
			$data = $this->input->post();

			if(empty($data['amount']) || $data['amount'] < 1)
			{
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Por favor indique un monto a retirar'));
				
				redirect('backoffice/investment/withdrawal');
				exit;
			}

			$data['amount'] = grava_money($data['amount']);
			$creditswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` != 'recharge' AND `user_id` = '{$this->user->id}'")[0]->value;	
			$debitswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'debit' AND `user_id` = '{$this->user->id}'")[0]->value;
	
			$calculo = grava_money($creditswithdrawal - $debitswithdrawal);
			if($calculo <= 0) $calculo = 0;
	
			#### CALCULO NECESSARIO APENAS DEVIDO A QUESTÃO DE PODER SACAR O PROPRIO SALDO RECARREGADO.
	
			if ($this->settings->lock_withdrawal == 'Y')
			$this->session->set_flashdata('message', array('type' => 'error', 'text' => __('retiro_desactivado')));
			elseif ($data['amount'] < $this->settings->min_withdrawal)
			$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'El monto mímino para realizar un retiro es de ' . display_money($this->settings->min_withdrawal) . '!'));
			elseif (empty($data['type']))
			$this->session->set_flashdata('message', array('type' => 'error', 'text' => '¡Elige el método de recepción!'));
			// elseif (!in_array($data['type'], array('transferencia', 'bitcoin')))
			// $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Escolha a forma de recebimento!'));
			// elseif ($data['amount'] > $this->user->balance)
			// $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Tu saldo es insuficiente. El monto mínimo de retiro son ' . display_money($this->settings->min_withdrawal) . '!'));
			elseif ($data['amount'] > $calculo)
			$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Tu saldo es insuficiente. El monto mínimo de retiro son ' . display_money($this->settings->min_withdrawal) . '!'));
			elseif ((empty($this->user->bank_agency) OR empty($this->user->bank_account)) AND $data['type'] == 'transferencia')
			$this->session->set_flashdata('message', array('type' => 'error', 'text' => '¡Debes rellenar tus datos bancarios!'));
			elseif (empty($this->user->bitcoin_address) AND $data['type'] == 'bitcoin')
			$this->session->set_flashdata('message', array('type' => 'error', 'text' => '¡Debes completar la dirección de tu billetera bitcoin!'));
			else
			{
	
			$tax = (($data['amount'] * $this->settings->withdrawal_percent) / 100);
			$tax = number_format($tax, 2, '.', '');
	
			$valuelesstax = $data['amount'] - $tax;
			$valuelesstax = number_format($valuelesstax, 2, '.', '');
	
	
			/* Adicionar solicitação de saque */
			$insert = array();
			$insert['user_id']				= $this->user->id;
			$insert['date']					= date('Y-m-d H:i:s');
			$insert['value']				= $valuelesstax;
			$insert['tax']					= $tax;
			$insert['bank_code']			= $this->user->bank_code;
			$insert['bank_agency']			= $this->user->bank_agency . ' - ' . $this->user->bank_agency_digit;
			$insert['bank_account']			= $this->user->bank_account . ' - ' . $this->user->bank_account_digit;
			$insert['bank_account_type']	= $this->user->bank_account_type;
			$insert['gateway']				= $data['type'];
			$insert['bank_account_type']	= $this->user->bank_account_type;
			$insert['bitcoin_address']		= $this->user->getBitcoinAddressDecrypt();
			$retiro_ = Withdrawal::create($insert);
	
			/* Adicionar ao extrato */
			$insert = array();
			$insert['user_id']		= $this->user->id;
			$insert['date']			= date('Y-m-d H:i:s');
			$insert['value']		= $valuelesstax;
			$insert['description']	= 'Drawing request.';
			$insert['type']			= 'debit';
			$insert['subtype']		= 'withdrawal';
			Extract::create($insert);
	
			/* Adicionar ao extrato */
			$insert = array();
			$insert['user_id']		= $this->user->id;
			$insert['date']			= date('Y-m-d H:i:s');
			$insert['value']		= $tax;
			$insert['description']	= 'Service request fee.';
			$insert['type']			= 'debit';
			$insert['subtype']		= 'withdrawal';
			Extract::create($insert);
	
			/* Atualizar saldos */
			$update = User::find($this->user->id);
			$update->balance -= $data['amount'];
			$update->balance_reserved += $data['amount'];
			$update->save();
			

			
			/**
			 * Email de solicitud de retiro
			 */
				$parse_data = array(
					'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
					'logo' 					=> base_url('assets/templates/progresses.png'),
					'text_title' 			=> 'Solicitud de retiro recibida',
					'name_user' 			=> (strtoupper($update->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($update->lastname) . ']</span>'),
					'iniciar_sesion' 		=> __('iniciar_sesion'),
					'link_iniciar_sesion'	=> base_url('backoffice/login'),
					'company'				=> $this->settings->company_name,

					
					'id_retiro' 			=> $retiro_->id,
					'metodo_pago' 			=> ($update->bitcoin_address == $retiro_->gateway) ? 'USDT, TRC20' : (($update->binance_address == $retiro_->gateway) ? 'Binance Pay' : (($update->btc_address == $retiro_->gateway) ? 'Bitcoin' : '')),
					'monto_retiro' 			=> display_money($data['amount']),
					'comision_retiro' 		=> display_money($tax),
					'monto_neto' 			=> display_money($valuelesstax),
					'fecha'            		=> date("d/m/Y", strtotime(date('Y-m-d H:i:s'))),
				);
				$email_html = read_file(APPPATH . 'views/templates/email_solicitud_retiro.html');
				$this->sendEmailSystem($update->email, 'Solicitud de retiro recibida', $email_html, $parse_data);
			/**
			 * Email de solicitud de retiro
			 */

			// $cotacao = file_get_contents('https://blockchain.info/tobtc?currency=USD&value='. $valuelesstax);
	
			// $post = [
			// 	'coin' => 'btc',
			// 	'amount' => $cotacao,
			// 	'id_user'  => $this->user->id,
			// 	'address' => $this->user->bitcoin_address,
			// 	'callback' => base_url()."callback/retirada"
			// ];
	
			// $request_headers = array();
			// $request_headers[] = 'Authorization: TOKEN 8f2caa73cf3102f11434146bfae2c675';
	
			// $ch = curl_init('https://hiperpay.io/withdraw/save');
			// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			// curl_setopt($ch, CURLOPT_HTTPHEADER, $request_headers);
			// curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
			// $response = curl_exec($ch);
			// curl_close($ch);
			// //var_dump($user);
	
			// $result = json_decode($response, true);
			// //var_dump($result);
	
			$this->session->set_flashdata('message', array('type' => 'success', 'text' => '¡Solicitud realizada con éxito!'));
			}
	
			redirect('backoffice/investment/withdrawal');
			exit;
		}
		

		$user= User::find(array('conditions' => array('id = ?', $this->user->id)));

		$this->params['user'] = $user;
        $this->params['page_name']	= 'Withdrawal';
		$this->breadcrumbs->push($this->params['page_name'], '/backoffice/investment/withdrawal');
		$this->content_view = 'backoffice/investment/withdrawal';
    }
	public function historic() { 
		$this->params['setting'] = Setting::find('1');
		$this->params['extracts'] = Withdrawal::all(array('conditions' => array('user_id = ?', $this->user->id)));

        $this->params['page_name']	= 'Historic';
		$this->breadcrumbs->push($this->params['page_name'], '/backoffice/investment/historic');
		$this->content_view = 'backoffice/investment/historic';
    }
	
	public function deposits() { 
		$this->params['setting'] = Setting::find('1');
		$this->params['depositos']	= Payout::all(array('conditions' => array("user_id = ?", $this->user->id), 'order' => 'id desc'));
		//$this->params['depositos'] = Withdrawal::all(array('conditions' => array('user_id = ?', $this->user->id)));

        $this->params['page_name']	= 'Depósitos';
		$this->breadcrumbs->push($this->params['page_name'], '/backoffice/investment/deposits');
		$this->content_view = 'backoffice/investment/deposits';
    }

	public function save_whatsapp(){
		
		$profile = User::find($this->user->id);

		$data	= $this->input->post();
		$profile->whatsapp = $data['wsp'];
		$profile->save();
		
		/**
		 * Email de actualiza contraseña
		 */
			$parse_data = array(
				'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
				'logo' 					=> base_url('assets/templates/progresses.png'),
				'text_title' 			=> 'Has actualizado tus datos de contacto',
				'name_user' 			=> (strtoupper($profile->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($profile->lastname) . ']</span>'),
				'iniciar_sesion' 		=> __('iniciar_sesion'),
				'link_iniciar_sesion'	=> base_url('backoffice/login'),
				'company'				=> $this->settings->company_name,
			);
			$email_html = read_file(APPPATH . 'views/templates/email_datos_contacto.html');
			$this->sendEmailSystem($profile->email, 'Has actualizado tus datos de contacto', $email_html, $parse_data);
		/**
		 * Email de actualiza contraseña
		 */
			

		redirect('backoffice/Wallet');
	}

	public function save_beneficiario(){
		
		$profile = User::find($this->user->id);

		$data	= $this->input->post();
		$profile->nombre_ben = $data['nombre'];
		$profile->email_ben = $data['email_ben'];
		$profile->save();

		/**
		 * Email de beneficiario secundario
		 */
			$parse_data = array(
				'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
				'logo' 					=> base_url('assets/templates/progresses.png'),
				'text_title' 			=> 'Has designado a un beneficio secundario',
				'name_user' 			=> (strtoupper($profile->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($profile->lastname) . ']</span>'),
				'iniciar_sesion' 		=> __('iniciar_sesion'),
				'link_iniciar_sesion'	=> base_url('backoffice/login'),
				'company'				=> $this->settings->company_name,

				'beneficiario'			=> $data['nombre'],
				'email_beneficiario'	=> $data['email_ben']
			);
			$email_html = read_file(APPPATH . 'views/templates/email_beneficiario.html');
			$this->sendEmailSystem($profile->email, 'Has designado a un beneficio secundario', $email_html, $parse_data);
		/**
		 * Email de beneficiario secundario
		 */


		redirect('backoffice/Wallet');
	}
	
}