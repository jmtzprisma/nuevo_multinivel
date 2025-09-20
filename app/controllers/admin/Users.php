<?php
class Users extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->admin)
			redirect('admin/login');

		$this->params['module_name'] = 'Usuários';
		$this->breadcrumbs->push($this->params['module_name'], '/admin/users');
		$this->lang->load('message','en');
	}
	public function index()
	{
		$this->params['page_name'] = 'Activos';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/users/index');
		$this->content_view = 'admin/users/index';

		$firstday_in_month					= strtotime(date('Y') . "-" . date('m') . "-01");
		$this->params['users_total']		= User::count();
		$this->params['users_active']		= User::count(array('conditions' => array('status = ?', 'active')));
		$this->params['users_month']		= User::count(array('conditions' => array('UNIX_TIMESTAMP(`create_date`) <= ? and UNIX_TIMESTAMP(`create_date`) >= ?', time(), $firstday_in_month)));

		$this->params['users']	= User::find_by_sql("SELECT * FROM `users` WHERE `status` = 'active' ORDER BY `id` DESC");
	}

	public function inactive()
	{
		$this->params['page_name'] = 'Inactivos';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/users/index');
		$this->content_view = 'admin/users/index';

		$firstday_in_month					= strtotime(date('Y') . "-" . date('m') . "-01");
		$this->params['users_total']		= User::count();
		$this->params['users_active']		= User::count(array('conditions' => array('status = ?', 'inactive')));
		$this->params['users_month']		= User::count(array('conditions' => array('UNIX_TIMESTAMP(`create_date`) <= ? and UNIX_TIMESTAMP(`create_date`) >= ?', time(), $firstday_in_month)));

		$this->params['users']	= User::find_by_sql("SELECT * FROM `users` WHERE `status` = 'inactive' ORDER BY `id` DESC");
	}

	public function view($id = FALSE)
	{
		if (!$id || !is_numeric($id) || !($user = User::find_by_id($id)))
			redirect('admin/users');

		$this->params['sponsored']	= User::all(array('conditions' => array('enroller = ?', $user->id)));
		$this->params['invoices']	= Invoice::all(array('conditions' => array('user_id = ?', $user->id)));
		$this->params['withdrawals']= Withdrawal::all(array('conditions' => array('user_id = ?', $user->id)));
		$this->params['user']		= $user;

		$this->params['page_name'] = 'Ver';
		$this->breadcrumbs->push($this->params['page_name'] . ' - ' . $user->firstname . ' ' . $user->lastname, '/admin/users/view/' . $id);
		$this->content_view			= 'admin/users/view';
	}
	public function edit($id = FALSE)
	{
		if (!$id || !is_numeric($id) || !($user = User::find_by_id($id)))
			redirect('admin/users');

		if ($this->input->post())
		{
			$data = $this->input->post();

			//if (!check_cpf($data['cpf']))
				//$this->session->set_flashdata('message', ['text' => 'Informe um CPF válido!', 'type' => 'error']);
			//elseif (User::count(array('conditions' => array('cpf' => $data['cpf']))) != 0 && $data['cpf'] != $user->cpf)
				//$this->session->set_flashdata('message', ['text' => 'Já existe um cadastro para este CPF!', 'type' => 'error']);
			//elseif (calc_age($data['birthday']) < 18)
				//$this->session->set_flashdata('message', ['text' => 'Para se cadastrar você deve ter 18+ anos!', 'type' => 'error']);
			if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL))
				$this->session->set_flashdata('message', ['text' => 'Ingrese um email válido!', 'type' => 'error']);
			elseif (User::count(array('conditions' => array('email' => $data['email']))) != 0 && $data['email'] != $user->email)
				$this->session->set_flashdata('message', ['text' => 'Este correo electrónico ya está en uso!', 'type' => 'error']);
			elseif (!empty($data['password']) && $data['password'] != $data['confirm_password'])
				$this->session->set_flashdata('message', ['text' => 'Las contraseñas no coinciden!', 'type' => 'error']);
			elseif (!empty($data['password']) && strlen($data['password']) < 6)
				$this->session->set_flashdata('message', ['text' => 'La contraseña debe tener al menos 6 caracteres!', 'type' => 'error']);
			//elseif (empty($data['phone']) && empty($data['mobilephone']))
				//$this->session->set_flashdata('message', ['text' => 'É necessario informar ao menos um telefone para contato!', 'type' => 'error']);
			else
			{
				unset($data['confirm_password']);
				if (!empty($data['password']))
				    $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
//				    $data['password'] = $this->encrypt->encode($data['password']);
				else
				    unset($data['password']);

				list($bday, $bmonth, $byear)	= explode('/', $data['birthday']);
				$birthday						= mktime(0, 0, 0, $bmonth, $bday, $byear);
				$data['birthday']				= date('Y-m-d', $birthday);

				foreach ($data as $key => $value)
					$user->{$key} = $value;
				if ($user->save())
					$this->session->set_flashdata('message', ['text' => 'La información se guardó exitosamente.!', 'type' => 'success']);
				else
					$this->session->set_flashdata('message', ['text' => 'No se pueden aplicar cambios!', 'type' => 'error']);
			}
			redirect('admin/users/edit/' . $user->id);
			exit;
		}

		$this->params['user']		= $user;
		$this->params['sponsor']	= User::find_by_id($user->enroller);

		$this->params['page_name'] = 'Editar';
		$this->breadcrumbs->push($this->params['page_name'] . ' - ' . $user->firstname . ' ' . $user->lastname, '/admin/users/edit/' . $id);
		$this->content_view			= 'admin/users/edit';
	}
	public function backoffice($id = FALSE)
	{
		if (!$id || !is_numeric($id) || !($user = User::find_by_id($id)))
			redirect('admin/users');

		$this->session->set_userdata('user', $user->id);
		redirect('backoffice');
	}
	public function link($id = FALSE)
	{
		if (!$id || !is_numeric($id) || !($user = User::find_by_id($id)))
			redirect('admin/users');

		$user->link = '';
		if ($user->save())
			$this->session->set_flashdata('message', ['text' => 'Ahora el miembro puede elegir un nuevo enlace de referencia.!', 'type' => 'success']);
		else
			$this->session->set_flashdata('message', ['text' => '¿Hubo algún problema?!', 'type' => 'error']);

		redirect('admin/users/view/' . $id);
	}

	public function delete($id = FALSE){
		if (!$id)
		redirect('admin/users');

		$user = User::find_by_id($id);
		$user->status = 'inactive';
		$user->save();

		redirect('admin/users/backoffice/' . $id);
	}

	public function ban($id = FALSE)
	{
		if (!$id || !is_numeric($id) || !($user = User::find_by_id($id)))
			redirect('admin/users');

		$data = $this->input->post();
		$user->banned = $data['ban'];
		$user->ban_description = $data['ban_description'];
		if ($user->save()) {
		if($data['ban'] == 'Y') $this->session->set_flashdata('message', ['text' => 'Usuario bloqueado!', 'type' => 'success']);
		else $this->session->set_flashdata('message', ['text' => 'Usuario desbloqueado!', 'type' => 'success']);
		} else {
			$this->session->set_flashdata('message', ['text' => '¿Hubo algún problema?!', 'type' => 'error']);
		}

		redirect('admin/users/view/' . $id);
	}
	public function balance($id = FALSE)
	{
		if (!$id || !is_numeric($id) || !($user = User::find_by_id($id)))
			redirect('admin/users');

		if ($this->input->post())
		{
			$data = $this->input->post();
			$data['value'] = grava_money($data['value']);

			if (!in_array($data['type'], array('credit', 'debit')))
				$this->session->set_flashdata('message', ['text' => 'Seleccione tipo.', 'type' => 'error']);
			elseif (!is_numeric($data['value']) || $data['value'] <= 0)
				$this->session->set_flashdata('message', ['text' => 'Debes ingresar un valor mayor a 0.', 'type' => 'error']);
			elseif (empty($data['description']) || strlen(trim($data['description'])) < 10 || strlen(trim($data['description'])) > 120)
				$this->session->set_flashdata('message', ['text' => 'La descripción debe tener entre 10 y 120 caracteres.', 'type' => 'error']);
			else
			{

				$setting = Setting::find(1);

				$bonusManual = $data['value'];

				if ($data['type'] == 'credit')
				{
					$bonus_real = 0;
					$investemnts = Invoice::all(['conditions' => ['user_id = ? and status = ? and type = ?', $user->id, 'paid', 'buy'], 'order' => 'id asc']);
					foreach($investemnts as $itm)
					{
						$total = Invoice::find_by_sql("SELECT SUM(`sum` * 2) as sum FROM `invoices` INNER JOIN levels_payments on `invoices`.`sum` BETWEEN min_amount AND max_amount WHERE (`status` = 'paid' OR `status` = 'overdue') AND `invoices`.`id` = {$itm->id}")[0]->sum;

						$pagos_diarios	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'payment' AND `description` = 'Pago Diario.' AND `user_id` = '{$user->id}' AND invoice_id = {$itm->id}")[0]->value;
						$pagos_bonos	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'bonus' AND (`description` = 'Bono por Patrocinicio.' or `description` = 'Depósito manual.') AND `user_id` = '{$user->id}' AND invoice_id = {$itm->id}")[0]->value;
						$monto_pagado = $pagos_diarios + $pagos_bonos;
						$total_pendiente_pagar = number_format($total - $monto_pagado, 2, '.', '');

						if(($total_pendiente_pagar) > 0)
						{
							$bonus_ = $total_pendiente_pagar >= $bonusManual ? $bonusManual : $total_pendiente_pagar;
							$bonusManual = $bonusManual - $bonus_;

							$bonus_ = number_format($bonus_, 2, '.', '');
							$bonus_real += $bonus_;

							$user->balance += $bonus_;
							$user->save();

							Extract::createExtract($user->id, $data['type'], $bonus_, $data['description'], $itm->id);

							if(($total_pendiente_pagar - $bonus_) == 0)
							{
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
										'monto_pagado' 				=> display_money($monto_pagado),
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

						if($bonusManual == 0) break;
					}
			
					if($bonus_real > 0){
					/**
					 * Email bono de empresa
					 */
						$parse_data = array(
							'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
							'logo' 					=> base_url('assets/templates/progresses.png'),
							'text_title' 			=> 'Has recibido un bono de la empresa',
							'name_user' 			=> (strtoupper($user->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($user->lastname) . ']</span>'),
							'iniciar_sesion' 		=> __('iniciar_sesion'),
							'link_iniciar_sesion'	=> base_url('backoffice/login'),
							'company'				=> $setting->company_name,

							'enlance_compartir'		=> site_url('sponsor/' . (!$user->link ? $user->id : $user->link)),
							'monto_bono' 			=> display_money($bonus_real),
							'descripcion'			=> $data['description'],
							'fecha'            		=> date("d/m/Y", strtotime(date('Y-m-d H:i:s'))),
						);
						$email_html = read_file(APPPATH . 'views/templates/email_bono_empresa.html');
						$this->sendEmailSystem($user->email, 'Has recibido un bono de la empresa', $email_html, $parse_data);
					/**
					 * Email bono de empresa
					 */
					}
				
				}elseif ($data['type'] == 'debit')
				{
					$user->balance -= $data['value'];

					$user->save();
					//Extract::createExtract($user->id, $data['type'], $data['value'], $data['description'], $itm->id);

					

					$insert = array();
					$insert['user_id']		= $user->id;
					$insert['date']			= date('Y-m-d H:i:s');
					$insert['value']		= $data['value'];
					$insert['description']	= 'Descuento Manual.';
					$insert['type']			= 'debit';
					$insert['subtype']		= 'withdrawal';
					$insert['date'] 		= date('Y-m-d H:i:s');
					$insert['description_user']		= $data['description'];
					Extract::create($insert);
					

				}



				$this->session->set_flashdata('message', ['text' => 'La acción se completó con éxito.', 'type' => 'success']);
			}
		}
		redirect('admin/users/view/' . $id);
	}
}