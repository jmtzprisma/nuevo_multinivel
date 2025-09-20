<?php
/**
 * Project:    mmn.dev
 * File:       depositFounds.php
 * Author:     Felipe Medeiros
 * Createt at: 09/06/2016 - 06:41
 */

class DepositFounds extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->user)
			redirect('backoffice/login');
		// if ($this->user->status == 'inactive')
		// 	redirect('backoffice/invoices/all');

		$this->params['module_name'] = 'Deposit';
		$this->breadcrumbs->push($this->params['module_name'], '/backoffice/Deposit');
		$this->lang->load('message','en');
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
		
		
		$this->params['page_name'] = 'DeositFounds';
		$this->breadcrumbs->push($this->params['page_name'], '/backoffice/deposit/index');
		$this->content_view	= 'backoffice/deposit/index';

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

	public function newDeposit(){

		$data = $this->input->post();
		//$invoice = Invoice::find(array('conditions' => array('status = ? and user_id = ?', 'open', $this->user->id)));
		
		/*if (empty($invoice)){
			$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'No tiene factura a pagar'));
			redirect('backoffice/depositFounds/notification');
		}*/
		
			
		if($data['binance'] != ''){
			$pay = $data['binance'];
			$address = 'binance';
		}else if($data['hash'] != '' ){
			$pay = $data['hash'];
			$address = 'usdt';
		}else if($data['bitcoin'] != '' ){
			$pay = $data['bitcoin'];
			$address = 'bitcoin';
		}else if($data['reinversion'] != '' ){
			$pay = '';
			$address = 'reinversion';
		}else if($data['hash'] == '' && $data['binance'] == '' && $data['bitcoin'] == '' && $data['reinversion'] == ''){
			$this->session->set_flashdata('message', array('type' => 'error', 'text' => $this->lang->line('agregar_pago')));
			return redirect('backoffice/depositFounds/notification');
		}
		
		if($address == 'reinversion'){
			$creditswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` != 'recharge' AND `user_id` = '{$this->user->id}'")[0]->value;
			$debitswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'debit' AND `user_id` = '{$this->user->id}'")[0]->value;

			$data['reinversion'] = grava_money($data['reinversion']);
			$calculo = grava_money($creditswithdrawal - $debitswithdrawal);// - $retiros_procesados;
			if((float)$calculo < (float) $data['reinversion'])
			{
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => 'No tiene los fondos suficientes para reinvertir esa cantidad'));
				return redirect('backoffice/depositFounds/notification');
			}
		}

		
		if($address != 'reinversion')
		{
			$payout = Payout::find(array('conditions' => array('payment_id = ?',  $pay)));
			if(!empty($payout))
			{
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => $this->lang->line('pago_registrado_previamente')));
				return redirect('backoffice/depositFounds/notification');
			}
		}

		if(isset($_FILES["fileToUpload"]) && !empty($_FILES["fileToUpload"]["name"])){
			$nameFile = basename($_FILES["fileToUpload"]["name"]);
			
			$target_dir = "uploads/";
			$target_file = $target_dir . $nameFile;
			$uploadOk = 1;

			$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
			$target_file_nn = $target_dir . $pay . '.' . $imageFileType;
			
			
			// Check if image file is a actual image or fake image
			if(isset($_POST["submit"])) {
				$check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
				if($check !== false) {
					//echo "File is an image - " . $check["mime"] . ".";
					$uploadOk = 1;
				} else {
					$this->session->set_flashdata('message', array('type' => 'error', 'text' => $this->lang->line('file_not_image')));
					return redirect('backoffice/depositFounds/notification');
				}
			}
			
			// Check if file already exists
			if (file_exists($target_file_nn)) {
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => $this->lang->line('archivo_existe')));
				return redirect('backoffice/depositFounds/notification');
			}
			
			// Check file size
			if ($_FILES["fileToUpload"]["size"] > 12000000) {
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => $this->lang->line('archivo_grande')));
				return redirect('backoffice/depositFounds/notification');
			}
			
			// Allow certain file formats
			if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
				&& $imageFileType != "gif" ) {
				$this->session->set_flashdata('message', array('type' => 'error', 'text' => $this->lang->line('solo_aceptan')));
				return redirect('backoffice/depositFounds/notification');
			}
		}else{
			$uploadOk = 1;
		}
		// Check if $uploadOk is set to 0 by an error
		if ($uploadOk != 0 || $address == 'reinversion') {
			if($address != 'reinversion'){
			if(isset($_FILES["fileToUpload"]) && !empty($_FILES["fileToUpload"]["name"])){
				if (!move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file_nn)){
					echo "Sorry, there was an error uploading your file.";exit();
				}
			}
			}

			$id_pago = Payout::all(['limit' => 1, 'order' => 'id desc']);
			$id_pago = count($id_pago) > 0 ? $id_pago[0]->id_pago + 1 : 1;

			$valuelesstax = 0;
			$extract = null;
			if($address == 'reinversion'){
				$tax = (($data['reinversion'] * $this->settings->withdrawal_percent) / 100);
				$tax = number_format($tax, 2, '.', '');
		
				$valuelesstax = $data['reinversion'] - $tax;
				$valuelesstax = number_format($valuelesstax, 2, '.', '');

				$insert = array();
				$insert['user_id']		= $this->user->id;
				$insert['date']			= date('Y-m-d H:i:s');
				$insert['value']		= $tax;
				$insert['description']	= 'Service request fee for reinvestment.';
				$insert['type']			= 'debit';
				$insert['subtype']		= 'withdrawal';
				$extract = Extract::create($insert);
			}

			/* Adicionar pagamento de fatura */
			$insert = array();
			$insert['user_id']			= $this->user->id;
			$insert['owner_id']			= $this->user->id;
			$insert['invoice_id']		= $data['invoice_id'];
			$insert['date']				= date('Y-m-d H:i:s');
			$insert['value']			= ($address == 'reinversion') ? floatval($valuelesstax) : 0;
			$insert['payment_id']		= $pay;
			$insert['id_pago']			= $id_pago;
			$insert['address_wallet']	= $address;
			$insert['msg']				= '';
			$pgid = Payout::create($insert);

			if($address == 'reinversion'){
				$pay = display_money($valuelesstax);
			}

			$payoutid = $pgid->id;
			if(!is_null($extract))
			{
				$extract->transfer_id = $pgid->id;
				$extract->save();
			}
			
			$parse_data = array(
				'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
				'logo' 					=> base_url('assets/templates/progresses.png'),
				'text_title' 			=> 'Nuevo depósito recibido',
				'name_user' 			=> (strtoupper($this->user->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($this->user->lastname) . ']</span>'),
				'iniciar_sesion' 		=> __('iniciar_sesion'),
				'link_iniciar_sesion'	=> base_url('backoffice/login'),
				'company'				=> $this->settings->company_name,

				'plan_id' 				=> $payoutid,
				'metodo_pago' 			=> $address == 'binance' ? 'Binance Pay' : ($address == 'usdt' ? 'USDT, TRC20' : ($address == 'bitcoin' ? 'Bitcoin' : 'Reinversión')),
				'id_pago' 				=> $pay,
				'fecha' 				=> date("d/m/Y", strtotime(date('Y-m-d H:i:s'))),
			);
			$email_html = read_file(APPPATH . 'views/templates/email_deposito_recibido.html');
			$this->sendEmailSystem($this->user->email, 'Nuevo depósito recibido', $email_html, $parse_data, true);


			/* Roda bonus e faz ações que tem que fazer nesse sistema */
			//$this->load->helper('invoice_paid');
			//$payment_method = 'payout';
			//invoice_paid($data['invoice_id'], $payment_method);


			$this->session->set_flashdata('message', array('type' => 'success', 'text' => $this->lang->line('deposito_notificado')));
			return redirect('backoffice/depositFounds/notification');
		}
	}


	public function notification(){
		$creditswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` != 'recharge' AND `user_id` = '{$this->user->id}'")[0]->value;
		$debitswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'debit' AND `user_id` = '{$this->user->id}'")[0]->value;
		
		$calculo = ($creditswithdrawal - $debitswithdrawal);// - $retiros_procesados;
		$this->params['monedero_retiro'] = (float) $calculo;
		
		$this->params['page_name'] = 'Notification';
		$this->breadcrumbs->push($this->params['page_name'], '/backoffice/deposit/notfication');
		$this->content_view	= 'backoffice/deposit/notification';
	}
}