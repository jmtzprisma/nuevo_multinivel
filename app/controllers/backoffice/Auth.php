<?php
/**
 * Project:    mmn.dev
 * File:       Auth.php
 * Author:     Felipe Medeiros
 * Createt at: 09/06/2016 - 07:31
 */
class Auth extends MY_Controller
{
	/**
	 * Auth constructor.
	 */
	public function __construct()
	{
		parent::__construct();
		$this->theme_view = 'backoffice/theme/auth';
		$this->params['module_name'] = 'Auth';
		$this->lang->load('message','en');
	}

	public function migrate_bitcoin_address()
    {
        $users = User::all();
        /** @var User $user */
        foreach ($users as $user)
        {
            //echo $user->bitcoin_address . '<br>';
            $user->bitcoin_address = $this->encryption->encrypt($user->bitcoin_address);
            $user->save();
        }
    }

	public function test()
    {
        $model = new \App\Libraries\BlockIoGateway();

        echo '<pre>';
        print_r($model->newAddressInfo(rand(655, 56565)));
        echo '</pre>';
        exit();
    }

	public function migrate_passwords()
    {
        $users = User::all();

        /** @var User $user */
        foreach ($users as $user)
        {
//            echo "{$user->email} | {$user->new_password_security} -> {$user->password}<br>";

//            $user->password = password_hash($user->new_password_security, PASSWORD_BCRYPT);
//            $user->save();

//            echo $this->encrypt->decode($user->password) . "<br>";
//            echo $user->new_password_security . "<br>";
//            $user->new_password_security = $this->encrypt->decode($user->password);
//            $user->save();
        }

        $admins = Admin::all();
        /** @var Admin $admin */
        /*
        foreach ($admins as $admin)
        {
            echo "{$admin->email} | {$admin->password}<br>";
            $new_password = password_hash('kare2112*', PASSWORD_BCRYPT);
            $admin->password = $new_password;
            $admin->save();
        }
        */

        die();
    }

	private function startWithNumber($str)
    {
        return preg_match('/^\d/', $str) === 1;
    }

    public function google_dashboard()
    {
        $this->content_view = 'backoffice/auth/google_dashboard';
    }

	/**
	 * Index Page
	 */
	public function index() { redirect('backoffice/login'); }

	/**
	 * Login Page
	 */
	public function login()
	{
        header('Access-Control-Allow-Origin: *');
        if (isset($_SERVER['HTTP_ORIGIN'])) {
            header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
            header('Access-Control-Allow-Credentials: true');
            header('Access-Control-Max-Age: 86400');    // cache for 1 day
        }
        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD']))
                header("Access-Control-Allow-Methods: POST, POST, OPTIONS, PUT, DELETE");
            if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']))
                header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");
            exit(0);
        }

		if ($this->input->post())
		{
			$email		= $this->input->post('email');
			$password	= $this->input->post('password');
			$return = ['success' => FALSE];

			if (empty($email) || empty($password))
				$return['message'] = __('auth_fill_all_fields');
            elseif ($this->settings->lock_login == 'Y')
                $return['message'] = __('auth_access_closed');
            elseif ($this->settings->maintenance == 'Y')
                $return['message'] = __('auth_under_maintenance');
			elseif (!($user = User::find(['conditions' => ['email = ?', $email]])) && !($user = User::find(['conditions' => ['lastname = ?', $email]])))
				$return['message'] = __('auth_invalid_fields_1');
			elseif (!password_verify($password, $user->password))
			//			elseif ($password != $this->encrypt->decode($user->password))
				$return['message'] = __('auth_invalid_fields_2');
			elseif ($user->banned == 'Y')
				$return['message'] = __('auth_account_locked');
			else
			{


				
				$user->last_login = date("Y-m-d H:i:s");
				$user->code_auth = null;
				$user->save();

				$this->session->set_userdata('user', $user->id);
				$return['success']	= TRUE;
				$return['message'] = __('welcome') . " {$user->firstname}!";
				$return['redirect']	= site_url('backoffice/resume');


				// // // // // $this->load->library('GoogleAuthenticator');
				// // // // // $ga = new GoogleAuthenticator();
				// // // // // $secret = $ga->createSecret();
				// // // // // $oneCode = $ga->getCode($secret);

				// // // // // $user->code_auth = $oneCode;
				// // // // // $user->save();

				// $config = array();
				// //$config['protocol'] = 'smtp';
				// $config['smtp_host'] = 'smtp.hostinger.com';
				// $config['smtp_user'] = 'pruebas@progresses.online';
				// $config['smtp_pass'] = '@D4n14r3n4s';
				// $config['smtp_port'] = 465;
				// $config['smtp_crypto'] = 'tls';

				// $this->load->library('email');
				// $this->email->initialize($config);

				// # Enviar email com nova senha
				// $this->load->library('parser');
				// $this->email->from($this->settings->company_email, $this->settings->company_name ?? '');
				// $this->email->reply_to($this->settings->company_email, $this->settings->company_name ?? '');
				// $this->email->to($user->email);
				// $this->email->subject('Autenticación de 2 factores');

				// // // // // $parse_data = array(
				// // // // // 	'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
				// // // // // 	'logo' 					=> base_url('assets/templates/progresses.png'),
				// // // // // 	'text_title' => 'Código de Autenticación',
				// // // // // 	'name_user' 			=> (strtoupper($user->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($user->lastname) . ']</span>'),
				// // // // // 	'iniciar_sesion' 		=> __('iniciar_sesion'),
				// // // // // 	'link_iniciar_sesion'	=> base_url('backoffice/login'),
				// // // // // 	'text_your_code' 		=> __('email_verification_your_code'),
				// // // // // 	'verification_code'		=> $oneCode,
				// // // // // 	'company'				=> $this->settings->company_name
				// // // // // );
				// // // // // $email_html = read_file(APPPATH . 'views/templates/email_withdrawal_verification_code.html');
				// // // // // $this->sendEmailSystem($user->email, 'Autenticación de 2 factores', $email_html, $parse_data);

				// // // // // $return['success']	= TRUE;
				// // // // // $return['message']	= 'Por favor ingrese el código de verificación';
				// // // // // $return['redirect']	= site_url('backoffice/valid_code');


				/*$cookie = array(
				'name' => 'userid',
				'value' => $user->id,
				'expire' => time()+(365*24*60*60),
				);
				$this->input->set_cookie($cookie);*/

                // @todo fix this error: Message: PDOException: SQLSTATE[22007]: Invalid datetime format: 1292 Incorrect datetime value: '2022-01-05 00:01:52 EST' for column `officetoe`.`users`.`last_login` at row 1 in
				
                /*
				ALTER TABLE `settings` ADD COLUMN analytics_page_views INT NOT NULL DEFAULT 0;
                ALTER TABLE `settings` ADD COLUMN analytics_site_visitors INT NOT NULL DEFAULT 0;
                ALTER TABLE `settings` ADD COLUMN analytics_total_cliks INT NOT NULL DEFAULT 0;
                ALTER TABLE `settings` ADD COLUMN analytics_visitors_24h INT NOT NULL DEFAULT 0;
                ALTER TABLE `settings` ADD COLUMN analytics_visitors_30m INT NOT NULL DEFAULT 0;

                UPDATE `settings` SET analytics_page_views = 1372, analytics_site_visitors = 342, analytics_total_cliks = 34500, analytics_visitors_24h = 23528, analytics_visitors_30m = 746;
                */
			}
			exit(json_encode($return));
		}
		$this->params['type']		= 'login';
		$this->params['page_name']	= 'Acesso';
		$this->content_view			= 'backoffice/auth/login';
	}

	public function logout()
	{
		if ($this->session->userdata('user'))
			$this->session->unset_userdata('user');

		redirect('backoffice/login');
	}

	public function forgot($token = FALSE)
	{
		if ($token)
		{
			if (!($user = User::find(['conditions' => ['token_forgot = ?', $token]])) || $user->token_forgot_timestamp < time())
				$this->session->set_flashdata('message', ['title' => __('auth_invalid_token'), 'text' => __('auth_invalid_token_message'), 'type' => 'error']);
			else
			{
				# Gerar nova senha
				$new_password = substr(str_shuffle(strtolower(sha1(rand() . time() . "nekdotlggjaoudlpqwejvlfk"))), 0, 12);

				# Salvar nova senha
				$user->password					= password_hash($new_password, PASSWORD_BCRYPT);
				//$user->password					= $this->encrypt->encode($new_password);
				$user->token_forgot				= '';
				$user->token_forgot_timestamp	= 0;
				$user->save();

				# Enviar email com nova senha
				$this->load->library('parser');
				$this->email->from($this->settings->company_email, $this->settings->company_name);
				$this->email->reply_to($this->settings->company_email, $this->settings->company_name);
				$this->email->to($user->email);
				$this->email->subject('New password');
				$parse_data = array(
                    'title' => __('email_new_pw_title'),
                    'welcome' => __('welcome'),
                    'email_your_new_password' => __('email_your_new_password'),
                    'regards' => __('regards'),

                    'password'	=> $new_password,
					'link'		=> site_url('backoffice/login'),
					'logo'		=> $this->settings->company_name,
					'logo_dark'	=> $this->settings->company_name,
					'company'	=> $this->settings->company_name
				);
				$email = read_file(APPPATH . 'views/templates/email_pw_reset.html');
				$message = $this->parser->parse_string($email, $parse_data);
				$this->email->message($message);
				$this->email->send();

				$this->session->set_flashdata('message', [
				    'title' => __('auth_new_password'),
                    'text' => __('auth_new_password_message') . $new_password, 'type' => 'success'
                ]);
			}
			redirect('backoffice/login');
		}
		else
		{
			if ($this->input->post())
			{
				$email = $this->input->post('email');
				$username = $this->input->post('username');
				
				$return = ['success' => FALSE];
				if (empty($email))
					$return['message'] = __('auth_fill_all_fields');
				elseif (!($user = User::find(array('conditions' => array('email' => $email, 'lastname' => $username)))))
					$return['message'] = __('auth_entrepreneur_not_located');
				else
				{
					$time = time();
					$timestamp = $time + 3600; //uma hora pra alterar a senha.
					# Gerar token baseado com o timestamp atual
					$token = md5($timestamp);

					# Atualiza informações
					$user->token_forgot				= $token;
					$user->token_forgot_timestamp	= $timestamp;
					$user->save();

					# Enviar email
					$this->load->library('parser');
                    $this->email->from($this->settings->company_email, $this->settings->company_name);
					$this->email->reply_to($this->settings->company_email, $this->settings->company_name);
					$this->email->to($user->email);
					$this->email->subject(__('auth_forgot_your_password'));
					$parse_data = array(
					    'title' => __('email_new_pw_title'),
					    'welcome' => __('welcome'),
					    'email_click_generate_new_password' => __('email_click_generate_new_password'),
					    'regards' => __('regards'),

						'link'		=> site_url('backoffice/forgot/' . $token),
						'logo'		=> $this->settings->company_name,
						'logo_dark'	=> $this->settings->company_name,
						'company'	=> $this->settings->company_name
					);
					$email = read_file(APPPATH . 'views/templates/email_pw_reset_link.html');
					$message = $this->parser->parse_string($email, $parse_data);
					$this->email->message($message);
					$this->email->send();

					$return['success']	= TRUE;
					$return['message']	= __('auth_forgot_your_password_message');
					$return['redirect']	= site_url('backoffice/login');
				}
				exit(json_encode($return));
			}
			$this->params['page_name']	= 'Recuperar Conta';
			$this->content_view			= 'backoffice/auth/forgot';
		}
	}
	
	public function cancelInvoive($id)
	{
		$invoice = Invoice::find($id);
		$invoice->status = 'canceled';
		$invoice->save();
		
		$bonos	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND `invoice_id` = '{$id}'")[0]->value;
		//$amount = $invoice->sum - $bonos;//630
		//$amount = $amount < 0 ? 0 : $amount;

		$updatevisit = Setting::find(1);
		
		$total = Invoice::find_by_sql("SELECT SUM(`sum` * 2) as sum FROM `invoices` INNER JOIN levels_payments on `invoices`.`sum` BETWEEN min_amount AND max_amount WHERE `invoices`.`id` = '{$id}'")[0]->sum;

		$percent = ($invoice->sum * $updatevisit->cancellation_percent)/100;
		$amount = $invoice->sum - $percent;
		$new_amount = $amount - $bonos;

        $data = [
            'transfer_id' => 0,
            'user_id' => $invoice->user_id,
            'user_refered_id' => 0,
            'invoice_id' => $id,
            'date' => date('Y-m-d H:i:s'),
            'value' => number_format($new_amount, 2, '.', ''),
            'description' => 'Reembolso.',
            'type' => 'credit',
            'bonus_cod' => 3,
            'subtype' => 'other',
        ];

        Extract::create($data);

		
			
		/**
		 * Email de solicitud de cancelacion
		 */
			$update = User::find($invoice->user_id);
			$parse_data = array(
				'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
				'logo' 					=> base_url('assets/templates/progresses.png'),
				'text_title' 			=> 'Has cancelado un plan de inversión',
				'name_user' 			=> (strtoupper($update->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($update->lastname) . ']</span>'),
				'iniciar_sesion' 		=> __('iniciar_sesion'),
				'link_iniciar_sesion'	=> base_url('backoffice/login'),
				'company'				=> $this->settings->company_name,

				
				'plan_id' 					=> 'P-' . $invoice->id_pago,
				'monto_invertido' 			=> display_money($invoice->sum),
				'total_recibir' 			=> display_money($total),
				'monto_pagado' 				=> display_money($bonos),
				'comision_cancelacion' 		=> display_money($percent),
				'monto_reembolsado' 		=> display_money($new_amount),
				'fecha'            			=> date("d/m/Y", strtotime($invoice->date)),
			);
			$email_html = read_file(APPPATH . 'views/templates/email_inversion_cancelada.html');
			$this->sendEmailSystem($update->email, 'Has cancelado un plan de inversión', $email_html, $parse_data);
		/**
		 * Email de solicitud de cancelacion
		 */


		$this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Pago cancelado'));
		redirect('backoffice/investment');
	}
	public function sponsor($id = FALSE)
	{

		if(empty($id)) $id = mt_rand(1,2);
		// print_r(User::find(array('conditions'	=> array('id = ? or link = ?', $id, $id))));
		// exit();
		if (!($sponsor = User::find(array('conditions'	=> array('id = ? or link = ?', $id, $id)))))
		{
			$this->session->set_flashdata('message', array(
				'type'	=> 'error',
				'title'	=> __('auth_oops_we_have_problems'),
				'text'	=> __('auth_invalid_link'),
			));
			redirect('backoffice/login');
		} else
		{
			if ($this->input->post())
			{
				$return['success'] = FALSE;
				// if ($sponsor->status != 'active' OR $sponsor->banned != 'N')
				// 	$return['message']	= __('auth_non_qualified_sponsor');
				// else
				// {
					error_reporting(E_ALL);
					ini_set('display_errors', 'on');
					$data	= $this->input->post();
					$data['lastname'] = str_replace(' ', '', $data['lastname']);

					if ($this->settings->lock_register == 'Y')
						$return['message']	= __('auth_new_registers_disabled');
					/*elseif (!check_cpf($data['cpf']))
						$return['message']	= 'Informe um CPF válido!';*/
					/*elseif (User::count(array('conditions' => array('cpf' => $data['cpf']))) != 0)
						$return['message']	= 'Já existe um cadastro para este CPF!';*/
					/*elseif (calc_age($data['birthday']) < 18)
						$return['message']	= 'Para se cadastrar você deve ter 18+ anos!';*/
					elseif (!isset($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL))
						$return['message']	= __('auth_invalid_email');
					elseif (User::count(array('conditions' => array('email' => $data['email']))) != 0)
						$return['message']	= __('auth_email_in_use');
                    elseif ($this->startWithNumber($data['lastname']))
                        $return['message']	= sprintf(__('auth_username_not_number'), $data['lastname']);
					elseif (User::count(array('conditions' => array('lastname' => $data['lastname']))) != 0)
						$return['message']	= sprintf(__('auth_username_in_use'), $data['lastname']);


                    elseif ($data['password'] != $data['confirm_password'])
						$return['message']	= __('auth_password_do_not_match');
					elseif (strlen($data['password']) < 6)
						$return['message']	= __('auth_min_password_required');
					else
					{
						$data['address_district'] = 0;

						unset($data['confirm_password']);
						//$data['password']		= $this->encrypt->encode($data['password']);
						$data['password']		= password_hash($data['password'], PASSWORD_BCRYPT);
						$data['create_date']	= date('Y-m-d H:i:s');

						$data['birthday']		= '2000-01-01';

						$data['enroller']		= $sponsor->id;
                        $data['amount'] = $data['amount'] ?? 0;
                        $data['link'] = $data['lastname'];
						$user = User::create($data);

						$updatevisit = Setting::find(1);
						$updatevisit->registers += 1;
						$updatevisit->real_registers += 1;
						$updatevisit->save();

						$parse_data = array(
							'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
							'logo' 					=> base_url('assets/templates/progresses.png'),
							'text_title' 			=> __('bienvenido_progresses'),
							'name_user' 			=> (strtoupper($user->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($user->lastname) . ']</span>'),
							'iniciar_sesion' 		=> __('iniciar_sesion'),
							'enlace_referido'		=> site_url('sponsor/' . (!$user->link ? $user->id : $user->link)),
							'link_iniciar_sesion'	=> base_url('backoffice/login'),
							'company'				=> $this->settings->company_name
						);
						$email_html = read_file(APPPATH . 'views/templates/email_bienvenida.html');
						$this->sendEmailSystem($user->email, __('bienvenido_progresses'), $email_html, $parse_data);
						
				                            
						$parse_data = array(
							'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
							'logo' 					=> base_url('assets/templates/progresses.png'),
							'text_title' 			=> '¡Felicitaciones, tienes un nuevo referido!',
							'name_user' 			=> (strtoupper($sponsor->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($sponsor->lastname) . ']</span>'),
							'iniciar_sesion' 		=> __('iniciar_sesion'),
							'link_iniciar_sesion'	=> base_url('backoffice/login'),
							'company'				=> $this->settings->company_name,

							'enlance_compartir'		=> site_url('sponsor/' . (!$sponsor->link ? $sponsor->id : $sponsor->link)),
							'usuario' 				=> strtoupper($user->lastname),
							'nombre' 				=> (strtoupper($user->firstname)),
							'email' 				=> $user->email,
							'fecha_registro'        => date("d/m/Y", strtotime($user->create_date)),
						);
						$email_html = read_file(APPPATH . 'views/templates/email_nuevo_referido.html');
						$this->sendEmailSystem($sponsor->email, '¡Felicitaciones, tienes un nuevo referido!', $email_html, $parse_data);

						// $this->email->from($this->settings->company_email, $this->settings->company_name);
						// $this->email->reply_to($this->settings->company_email, $this->settings->company_name);
						// $this->email->to($data['email']);
						// $this->email->subject('Bienvenido');

						// $this->email->message("Gracias por registrarte en nuestra plataforma");
						// $this->email->send();

						if($data['amount'] > 0)
						{
							$investments = array();
							$investments['user_id'] = $user->id;
							$investments['date'] = date('Y-m-d H:i:s');
							$investments['amount'] = $data['amount'];
							Investments::create($investments);


							$percent = ($data['amount'] * $updatevisit->entrance_percent)/100;
							$suma = $data['amount'] + $percent;

							$invoice = array();
							$invoice['user_id'] 	= $user->id;
							$invoice['type'] 		= 'buy';
							$invoice['date'] 		= date('Y-m-d H:i:s');
							$invoice['sum']			= '0.00';
							$invoice['status']		= 'open';
							$invoice['due_date']	= '1974-01-01';
							$invoice['payment_date']	= date('Y-m-d H:i:s');
							$invoice['last_att']	= date('Y-m-d H:i:s');
							$invoice['plan_id']		= $data['amount'];

							$ped = Invoice::create($invoice);
			
							if ($ped->id  > 0)
							{
								$invoiceItem = [
									'invoice_id' => $ped->id,
									'name' => $data['lastname'],
									'description' => 'Nueva Inversión',
									'value' => $data['amount'],
									'amount' => 1
								];
								InvoicesItem::create($invoiceItem);

								$ped->sum =$suma;
								$ped->save();

							}
						}

						$return['success']	= TRUE;
						$return['message']	= __('auth_congrats_registered');
						$return['redirect']	= site_url('backoffice/login');							

					}
				//}
				exit(json_encode($return));
			}

			$plans = Plan::all();
			$percent = Setting::find(1);
			foreach($plans as $plan){
				$per = ($plan->value * $percent->entrance_percent)/100;
				$plan->percent = $plan->value + $per;
			}

			$this->params['sponsor'] = $sponsor;
			$this->params['plans'] = $plans;
			$this->params['page_name']	= 'Cadastro';
			//$this->content_view	= 'backoffice/auth/sponsor';
			$this->theme_view = 'backoffice/auth/sponsor';
			
			$query = Countrie::all(['order' => 'name asc']);
			$loadinfo = array();
			foreach ($query as $row) {
				$code = $row->code;
				$loadinfo[$code] = $row->name;
			}

			$plans = Plan::all(['order' => 'value asc']);
			$planList = array();
            foreach ($plans as $plan)
            {
                if ($plan->status == 'Y')
                {
                    if ($plan->id == 1)
                        $planList[$plan->id] = "{$plan->name} - {$plan->value}$";
                    else
                        $planList[$plan->id] = "{$plan->name} - {$plan->value}$ + 0$";
                }
            }

			$this->params['options'] = $loadinfo;
			$this->params['planList'] = $planList;
		}
	}
	
	public function valid_code()
	{
		if ($this->input->post())
		{
			$code		= $this->input->post('code');
			$email		= $this->input->post('email');

			if (($user = User::find(['conditions' => ['email = ? AND code_auth = ?', $email, $code]])) 
			|| ($user = User::find(['conditions' => ['lastname = ? AND code_auth = ?', $email, $code]])))
			{
				$user->last_login = date("Y-m-d H:i:s");
				$user->code_auth = null;
				$user->save();

				$this->session->set_userdata('user', $user->id);
				$return['success']	= TRUE;
				$return['message'] = __('welcome') . " {$user->firstname}!";
				$return['redirect']	= site_url('backoffice/resume');

				
				$this->settings->analytics_page_views += rand(1, 10);
				$this->settings->analytics_site_visitors += rand(1, 3);
				$this->settings->analytics_total_cliks += rand(2, 12);
				$this->settings->analytics_visitors_24h += rand(1, 4);
				$this->settings->analytics_visitors_30m += rand(1, 4);
				$this->settings->save();
				
				/**
				 * Email de nuevo inicio de sesión
				 */
					$parse_data = array(
						'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
						'logo' 					=> base_url('assets/templates/progresses.png'),
						'text_title' 			=> 'Nuevo inicio de sesión detectado',
						'name_user' 			=> (strtoupper($user->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($user->lastname) . ']</span>'),
						'iniciar_sesion' 		=> __('iniciar_sesion'),
						'link_iniciar_sesion'	=> base_url('backoffice/login'),
						'company'				=> $this->settings->company_name,
					);
					$email_html = read_file(APPPATH . 'views/templates/email_nuevo_inicio_sesion.html');
					$this->sendEmailSystem($user->email, 'Nuevo inicio de sesión detectado', $email_html, $parse_data);
				/**
				 * Email de nuevo inicio de sesión
				 */

			}else{
				$return['success']	= FALSE;
				$return['message']	= 'El código no coincide, verifique.';
			}
			exit(json_encode($return));
		}

		$this->params['type']		= '2fa';
		$this->params['email']		= $this->input->get('email');
		$this->params['page_name']	= 'Acesso';
		$this->content_view			= 'backoffice/auth/auth_code';
	}

}