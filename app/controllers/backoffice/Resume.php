<?php
/**
 * Project:    mmn.dev
 * File:       resume.php
 * Author:     Felipe Medeiros
 * Createt at: 09/06/2016 - 06:41
 */

class Resume extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->user)
			redirect('backoffice/login');
		// if ($this->user->status == 'inactive')
		// 	redirect('backoffice/invoices/all');

		$this->params['module_name'] = 'Resumen';
		$this->breadcrumbs->push($this->params['module_name'], '/backoffice/Resumen');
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
		
		$this->params['setting'] = Setting::find(1);

		$total_invertido = Invoice::find_by_sql("SELECT SUM(sum) AS sum FROM `invoices` WHERE (`status` = 'paid') AND `user_id` = '{$this->user->id}'")[0]->sum;
		
		$pagos_diarios	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'payment' AND `description` = 'Pago Diario.' AND `user_id` = '{$this->user->id}' AND invoice_id IN (SELECT id FROM `invoices` WHERE (`status` = 'paid') AND `user_id` = '{$this->user->id}')")[0]->value;
		$pagos_bonos	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'bonus' AND (`description` = 'Bono por Patrocinicio.' or `description` = 'Depósito manual.') AND `user_id` = '{$this->user->id}' AND invoice_id IN (SELECT id FROM `invoices` WHERE (`status` = 'paid') AND `user_id` = '{$this->user->id}')")[0]->value;

		$total = Invoice::find_by_sql("SELECT SUM(`sum` * 2) as sum FROM `invoices` INNER JOIN levels_payments on `invoices`.`sum` BETWEEN min_amount AND max_amount  WHERE (`status` = 'paid') AND `user_id` = '{$this->user->id}'")[0]->sum;

		$this->params['monto_total_recibir'] = $total;

		$creditswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` != 'recharge' AND `user_id` = '{$this->user->id}'")[0]->value;
		$debitswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'debit' AND `user_id` = '{$this->user->id}'")[0]->value;
		

		$retiros_pendientes = Invoice::find_by_sql("SELECT SUM(`value` + `tax`) AS sum FROM `withdrawals` WHERE `status` = 'open' AND `user_id` = '{$this->user->id}'")[0]->sum; 
		$retiros_procesados = Invoice::find_by_sql("SELECT SUM(`value` + `tax`) AS sum FROM `withdrawals` WHERE `status` = 'paid' AND `user_id` = '{$this->user->id}'")[0]->sum; 
		$this->params['retiros_pendientes'] = $retiros_pendientes;
		$this->params['retiros_procesados'] = $retiros_procesados;

		$calculo = ($creditswithdrawal - $debitswithdrawal);// - $retiros_procesados;
		// print_r($calculo);
		// exit();
		$this->params['monedero_retiro'] = display_money((float) $calculo);
		$this->params['monto_invertido'] = $total_invertido;
		
		$monto_pagado = $pagos_diarios + $pagos_bonos;
		$this->params['monto_pagado'] = $monto_pagado;
		$this->params['monto_pendiente_pagar'] = $total - $monto_pagado;


		$this->params['pagos_diarios'] = $pagos_diarios;
		$this->params['pagos_bonos'] = $pagos_bonos;

		$this->params['count_overdue'] = Invoice::find_by_sql("SELECT count(id) AS count FROM `invoices` where `status` = 'overdue' AND `user_id` = '{$this->user->id}'")[0]->count;

		// $this->params['referidos_activos'] = Invoice::find_by_sql("SELECT count(user_id) AS count FROM `invoices` WHERE `status` = 'paid' AND user_id in (SELECT user_id FROM users where `enroller` = '{$this->user->id}') group by user_id")[0]->count;
		// $this->params['referidos_noactivos'] = Invoice::find_by_sql("SELECT count(user_id) AS count FROM `invoices` WHERE `status` != 'paid' AND user_id in (SELECT user_id FROM users where `enroller` = '{$this->user->id}') group by user_id")[0]->count;
		
		$this->params['referidos_activos'] = Invoice::find_by_sql("SELECT count(id) AS count FROM users where `enroller` = '{$this->user->id}' AND id in (SELECT user_id FROM `invoices` WHERE `status` = 'paid')")[0]->count;
		$this->params['referidos'] = Invoice::find_by_sql("SELECT count(id) AS count FROM users where `enroller` = '{$this->user->id}'")[0]->count;
		$this->params['referidos_noactivos'] = Invoice::find_by_sql("SELECT count(id) AS count FROM users where `enroller` = '{$this->user->id}' AND `status` = 'inactive'")[0]->count;
		
		
		$this->params['inversion_expirados'] = 0;//Invoice::find_by_sql("SELECT SUM(sum) AS sum FROM `invoices` WHERE `status` = 'paid' AND `user_id` = '{$this->user->id}'")[0]->sum; 
		
		
		// $invertido_cancelado = Invoice::find_by_sql("SELECT SUM(`sum`) AS sum FROM `invoices` WHERE `status` = 'canceled' AND `user_id` = '{$this->user->id}'")[0]->sum;
		// $pagos_diarios_cancelado = Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'payment' AND `description` = 'Pago Diario.' AND `user_id` = '{$this->user->id}' AND invoice_id IN (SELECT id FROM `invoices` WHERE `status` = 'canceled' AND `user_id` = '{$this->user->id}')")[0]->value;
		// $this->params['planes_cancelados'] = $invertido_cancelado - $pagos_diarios_cancelado;
		$pago_cancelado = Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'other' AND `description` = 'Reembolso.' AND `user_id` = '{$this->user->id}' AND invoice_id IN (SELECT id FROM `invoices` WHERE `status` = 'canceled' AND `user_id` = '{$this->user->id}')")[0]->value;
		$this->params['planes_cancelados'] = $pago_cancelado;


		$this->params['page_name'] = 'Resumen';
		$this->breadcrumbs->push($this->params['page_name'], '/backoffice/resumen/index');
		$this->content_view	= 'backoffice/resumen/index';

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