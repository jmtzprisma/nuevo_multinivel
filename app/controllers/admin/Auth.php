<?php
class Auth extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();

		$this->theme_view = 'admin/theme/auth';
		$this->params['module_name'] = 'Auth';
		date_default_timezone_set('America/New_York');
	}
	
	public function index() { redirect('admin/login'); }

	public function login()
	{
			
		date_default_timezone_set('America/New_York');
		if ($this->input->post())
		{
			$email		= $this->input->post('email');
			$password	= $this->input->post('password');
			$return = ['success' => FALSE];
			if (empty($email) || empty($password))
				$return['message'] = '¡Rellena todos los campos!';
			elseif (!($admin = Admin::find(['conditions' => ['email = ?', $email]])))
				$return['message'] = '¡Correo electrónico inválido y / o contraseña!';
			elseif (!password_verify($password, $admin->password))
			//			elseif ($password != $this->encrypt->decode($admin->password))
				$return['message'] = '¡Correo electrónico inválido y / o contraseña!';
			elseif ($admin->status != 'Y')
				$return['message'] = '¡La cuenta está inactiva en el sistema!';
			else
			{
				$admin->code_auth = null;
				$admin->save();

				$this->session->set_userdata('admin', $admin->id);
				$return['success']	= TRUE;
				$return['message']	= '¡Espera mientras te redirigimos!';
				$return['redirect']	= site_url('admin/home');
				// // // // $this->load->library('GoogleAuthenticator');
				// // // // $ga = new GoogleAuthenticator();
				// // // // $secret = $ga->createSecret();
				// // // // $oneCode = $ga->getCode($secret);

				// // // // $admin->code_auth = $oneCode;
				// // // // $admin->save();

				// // // // $config = array();
				// // // // //$config['protocol'] = 'smtp';
				// // // // $config['smtp_host'] = 'smtp.hostinger.com';
				// // // // $config['smtp_user'] = 'pruebas@progresses.online';
				// // // // $config['smtp_pass'] = '@D4n14r3n4s';
				// // // // $config['smtp_port'] = 465;
				// // // // $config['smtp_crypto'] = 'tls';

				// // // // $this->load->library('email');
				// // // // $this->email->initialize($config);

				// // // // # Enviar email com nova senha
				// // // // $this->load->library('parser');
				// // // // $this->email->from($this->settings->company_email, $this->settings->company_name ?? '');
				// // // // $this->email->reply_to($this->settings->company_email, $this->settings->company_name ?? '');
				// // // // $this->email->to($admin->email);
				// // // // $this->email->subject('Autenticación de 2 factores');
				
				// // // // $parse_data = array(
				// // // // 	'text_title' => 'Código de Autenticación',
				// // // // 	'name_user' 			=> (strtoupper($admin->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($admin->lastname) . ']</span>'),
				// // // // 	'text_hello' => __('email_verification_hello'),
				// // // // 	'text_your_code' => __('email_verification_your_code'),
				// // // // 	'text_regards' => __('email_verification_regards'),
				// // // // 	'iniciar_sesion' 		=> __('iniciar_sesion'),
				// // // // 	'link_iniciar_sesion'	=> base_url('admin/login'),
					
				// // // // 	'verification_code'	=> $oneCode,
				// // // // 	'logo'		=> $this->settings->company_name,
				// // // // 	'logo_dark'	=> $this->settings->company_name,
				// // // // 	'company'	=> $this->settings->company_name
				// // // // );
				// // // // $email = read_file(APPPATH . 'views/templates/email_withdrawal_verification_code.html');
				// // // // $message = $this->parser->parse_string($email, $parse_data);
				// // // // $this->email->message($message);
				
				// // // // $this->email->send();
				// // // // $return['success']	= TRUE;
				// // // // $return['message']	= 'Por favor ingrese el código de verificación';
				// // // // $return['redirect']	= site_url('admin/valid_code');
			}
			exit(json_encode($return));
		}

		// $this->load->library('GoogleAuthenticator');
		// $ga = new GoogleAuthenticator();
		// //$secret = $ga->createSecret();//WRALIV662N4QGE6P 
		// $secret = 'WRALIV662N4QGE6P';
		// echo "Secret is: ".$secret."\n\n";

		// // $qrCodeUrl = $ga->getQRCodeGoogleUrl('Blog', $secret);
		// // echo "Google Charts URL for the QR-Code: ".$qrCodeUrl."\n\n";

		// // $oneCode = $ga->getCode($secret);
		// // echo "Checking Code '$oneCode' and Secret '$secret':\n";

		// $checkResult = $ga->verifyCode($secret, '863827', 2);    // 2 = 2*30sec clock tolerance
		// if ($checkResult) {
		// 	echo 'OK';
		// } else {
		// 	echo 'FAILED';
		// }

		$this->params['page_name']	= 'Acesso';
		$this->content_view			= 'admin/auth/login';
	}
	
	public function forgot($token = FALSE)
	{
		if ($token)
		{
			if (!($admin = Admin::find(['conditions' => ['token_forgot = ?', $token]])) /*|| $admin->token_forgot_timestamp < time()*/)
				$this->session->set_flashdata('message', ['title' => 'Token Invalido', 'text' => 'El token proporcionado no es válido o ya ha caducado!', 'type' => 'error']);
			else
			{
				# Gerar nova senha
				$new_password = substr(str_shuffle(strtolower(sha1(rand() . time() . "nekdotlggjaoudlpqwejvlfk"))), 0, 8);

				# Salvar nova senha
				$admin->password					= password_hash($new_password, PASSWORD_BCRYPT);
				//				$admin->password					= $this->encrypt->encode($new_password);
				$admin->token_forgot				= '';
				$admin->token_forgot_timestamp	= 0;
				$admin->save();

				# Enviar email com nova senha
				// // // $this->load->library('parser');
				// // // $this->email->from($this->settings->company_email, $this->settings->company ?? '');
				// // // $this->email->reply_to($this->settings->company_email, $this->settings->company ?? '');
				// // // $this->email->to($admin->email);
				// // // $this->email->subject('Nova senha');
				// // // $parse_data = array(
				// // // 	'password'	=> $new_password,
				// // // 	'link'		=> site_url('admin/login'),
				// // // 	'logo'		=> $this->settings->company_name,
				// // // 	'logo_dark'	=> $this->settings->company_name,
				// // // 	'company'	=> $this->settings->company_name
				// // // );
				// // // $email = read_file(APPPATH . 'views/templates/email_new_pwd.html');
				// // // $message = $this->parser->parse_string($email, $parse_data);
				// // // $this->email->message($message);
				// // // $this->email->send();
					
				$parse_data = array(
					'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
					'logo' 					=> base_url('assets/templates/progresses.png'),
					'text_title' 			=> 'Nueva contraseña',
					'name_user' 			=> (strtoupper($admin->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($admin->lastname) . ']</span>'),
					'iniciar_sesion' 		=> __('iniciar_sesion'),
					'link_iniciar_sesion'	=> base_url('admin/login'),
					'company'				=> $this->settings->company_name,

					'password'				=> $new_password,
				);
				$email_html = read_file(APPPATH . 'views/templates/email_new_pwd.html');
				$this->sendEmailSystem($admin->email, 'Nueva contraseña', $email_html, $parse_data);

				$this->session->set_flashdata('message', ['title' => 'Nueva contraseña', 'text' => 'Se ha creado una contraseña temporal y se ha enviado a su correo electrónico!', 'type' => 'success']);
			}
			redirect('admin/login');
		}
		else
		{
			if ($this->input->post())
			{
				$email = $this->input->post('email');
				$return = ['success' => FALSE];
				if (empty($email))
					$return['message'] = '¡Rellena todos los campos!';
				elseif (!($admin = Admin::find(array('conditions' => array('email = ?', $email)))))
					$return['message'] = '¡Administrador no localizado!';
				else
				{
					$timestamp = time();
					# Gerar token baseado com o timestamp atual
					$token = md5($timestamp);

					# Atualiza informações
					$admin->token_forgot				= $token;
					$admin->token_forgot_timestamp	= $timestamp;
					$admin->save();

					# Enviar email
					// // // $this->load->library('parser');
					// // // $this->email->from($this->settings->company_email, $this->settings->company_name);
					// // // $this->email->reply_to($this->settings->company_email, $this->settings->company_name);
					// // // $this->email->to($admin->email);
					// // // $this->email->subject('Olvidaste tu contraseña');
					// // // $parse_data = array(
					// // // 	'link'		=> site_url('admin/forgot/' . $token),
					// // // 	'logo'		=> $this->settings->company_name,
					// // // 	'logo_dark'	=> $this->settings->company_name,
					// // // 	'company'	=> $this->settings->company_name
					// // // );
					// // // $email = read_file(APPPATH . 'views/templates/email_pw_reset_link.html');
					// // // $message = $this->parser->parse_string($email, $parse_data);
					// // // $this->email->message($message);
					// // // $this->email->send();

					
					$parse_data = array(
						'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
						'logo' 					=> base_url('assets/templates/progresses.png'),
						'text_title' 			=> 'Olvidaste tu contraseña',
						'name_user' 			=> (strtoupper($admin->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($admin->lastname) . ']</span>'),
						'iniciar_sesion' 		=> __('iniciar_sesion'),
						'link_iniciar_sesion'	=> base_url('admin/login'),
						'company'				=> $this->settings->company_name,

						'link'		=> site_url('admin/forgot/' . $token),
					);
					$email_html = read_file(APPPATH . 'views/templates/email_recovery_pass.html');
					$this->sendEmailSystem($admin->email, 'Olvidaste tu contraseña', $email_html, $parse_data);



					$return['success']	= TRUE;
					$return['message']	= 'Para continuar con la recuperación de contraseña, siga las instrucciones enviadas a su correo electrónico.';
					$return['redirect']	= site_url('admin/login');
				}
				exit(json_encode($return));
			}
			$this->params['page_name']	= 'Recuperar Conta';
			$this->content_view			= 'admin/auth/forgot';
		}
	}
	
	public function logout()
	{
		if ($this->session->userdata('admin'))
			$this->session->unset_userdata('admin');

		redirect('admin/login');
	}

	public function valid_code()
	{
		if ($this->input->post())
		{
			$code		= $this->input->post('code');
			$email		= $this->input->post('email');

			if ($admin = Admin::find(['conditions' => ['email = ? AND code_auth = ?', $email, $code]]))
			{
				$admin->code_auth = null;
				$admin->save();

				$this->session->set_userdata('admin', $admin->id);
				$return['success']	= TRUE;
				$return['message']	= '¡Espera mientras te redirigimos!';
				$return['redirect']	= site_url('admin/home');
			}else{
				$return['success']	= FALSE;
				$return['message']	= 'El código no coincide, verifique.';
			}
			exit(json_encode($return));
		}

		$this->params['email']		= $this->input->get('email');
		$this->params['page_name']	= 'Acesso';
		$this->content_view			= 'admin/auth/auth_code';
	}

}