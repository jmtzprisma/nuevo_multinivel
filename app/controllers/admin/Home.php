<?php
class Home extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->admin)
			redirect('admin/login');

		$this->params['module_name'] = 'Home';
		$this->breadcrumbs->push($this->params['module_name'], '/admin/home');
	}
	public function index()
	{
        Invoice::query("UPDATE `users` SET `status` = 'inactive'");
		Invoice::query("UPDATE `users` SET `status` = 'active' WHERE id IN (SELECT distinct user_id FROM `invoices` WHERE `status` = 'paid')");

		$this->params['page_name'] = 'Dashboard';
		$this->breadcrumbs->push($this->params['page_name'], '/admin/home/index');
		$this->content_view = 'admin/home/index';

		$this->params['members']	= User::count(); 
		$this->params['active']	= User::find_by_sql("SELECT COUNT(*) AS cant FROM `users` WHERE `status` = 'active'"); 
		$this->params['inactive']	= User::find_by_sql("SELECT COUNT(*) AS cant FROM `users` WHERE `status` = 'inactive'"); 
		$setting = Setting::find(1);
		
		$total_invertido = Invoice::find_by_sql("SELECT SUM(sum) AS sum FROM `invoices` WHERE (`status` = 'paid' OR `status` = 'overdue')")[0]->sum;
		$total_invertido_cancelado = Invoice::find_by_sql("SELECT SUM(sum) AS sum FROM `invoices` WHERE (`status` = 'canceled')")[0]->sum;

		
		$total_recibir = Invoice::find_by_sql("SELECT SUM(`sum` * 2) as sum FROM `invoices` INNER JOIN levels_payments on `invoices`.`sum` BETWEEN min_amount AND max_amount WHERE (`status` = 'paid' OR `status` = 'overdue')")[0]->sum;

		$this->params['montos_debitados'] = Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'debit' AND  `subtype` = 'withdrawal' AND `description` = 'Descuento Manual.'")[0]->value;
		$pagos_diarios	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'payment' AND `description` = 'Pago Diario.' AND invoice_id IN (SELECT id FROM `invoices` WHERE (`status` = 'paid' OR `status` = 'overdue'))")[0]->value;
		$pagos_bonos	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'bonus' AND (`description` = 'Bono por Patrocinicio.' or `description` = 'Depósito manual.') AND invoice_id IN (SELECT id FROM `invoices` WHERE (`status` = 'paid' OR `status` = 'overdue'))")[0]->value;
		// $pagos_diarios	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'payment' AND `description` = 'Pago Diario.'")[0]->value;
		// $pagos_bonos	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'bonus' AND (`description` = 'Bono por Patrocinicio.' or `description` = 'Depósito manual.')")[0]->value;
		$this->params['depositos_manuales'] = Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'bonus' AND `description` = 'Depósito manual.' AND invoice_id IN (SELECT id FROM `invoices` WHERE (`status` = 'paid' OR `status` = 'overdue'))")[0]->value;
		$this->params['depositos_manuales_cancelados'] = Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'bonus' AND `description` = 'Depósito manual.' AND invoice_id IN (SELECT id FROM `invoices` WHERE `status` = 'canceled')")[0]->value;
		$monto_pagado = $pagos_diarios + $pagos_bonos;

		$this->params['comisiones_cancelado'] = ($total_invertido_cancelado * $setting->cancellation_percent)/100;

		$this->params['total_recibir'] = $total_recibir;
		$this->params['inversion_activos'] = $total_invertido;
		$this->params['monto_pagado'] = $monto_pagado;
		$this->params['monto_pendiente_pagar'] = $total_recibir - $monto_pagado;

		$this->params['retiros_pendientes'] = Invoice::find_by_sql("SELECT SUM(`value` + `tax`) AS sum FROM `withdrawals` WHERE `status` = 'open'")[0]->sum; 
		$this->params['retiros_pendientes_count'] = Withdrawal::find_by_sql("SELECT count(*) AS count FROM `withdrawals` WHERE `status` = 'open'")[0]->count; 
		$this->params['retiros_procesados'] = Invoice::find_by_sql("SELECT SUM(`value`) AS sum FROM `withdrawals` WHERE `status` = 'paid'")[0]->sum; 
		
		//$this->params['comisiones_retiro'] = Invoice::find_by_sql("SELECT SUM(`value`) AS sum FROM `extracts` WHERE `type` = 'debit' AND `subtype` = 'withdrawal' AND (`description` = 'Service request fee.' OR `description` = 'Service request fee for reinvestment.')")[0]->sum;
		$this->params['comisiones_retiro'] = Invoice::find_by_sql("SELECT SUM(`value`) AS sum FROM `extracts` WHERE `type` = 'debit' AND `subtype` = 'withdrawal' AND (`description` = 'Service request fee.')")[0]->sum;
		$this->params['comisiones_retiro_canceladas'] = Invoice::find_by_sql("SELECT SUM(`value`) AS sum FROM `extracts` WHERE `type` = 'credit' AND `subtype` = 'withdrawal' AND `description` = 'Tarifa de solicitud de retiro de reversión'")[0]->sum;
		$this->params['comisiones_deposito'] = InvoicesItem::find_by_sql("SELECT SUM(`amount`) AS sum FROM `invoices_items`")[0]->sum;
		$this->params['comisiones_retiro_inversiones'] = Invoice::find_by_sql("SELECT SUM(`value`) AS sum FROM `extracts` WHERE `type` = 'debit' AND `subtype` = 'withdrawal' AND (`description` = 'Service request fee for reinvestment.')")[0]->sum;
		$this->params['comisiones_retiro_inversiones_canceladas'] = Invoice::find_by_sql("SELECT SUM(`value`) AS sum FROM `extracts` WHERE `type` = 'credit' AND `subtype` = 'withdrawal' AND (`description` = 'Tarifa de solicitud de retiro de reinversión')")[0]->sum;
		

		$this->params['planes_cancelados'] = Invoice::find_by_sql("SELECT sum(`value`)  as `sum` FROM `extracts` WHERE type='credit' and `subtype` = 'other' and description = 'Reembolso.'")[0]->sum;
		$this->params['bonos_referidos'] = Invoice::find_by_sql("SELECT SUM(`value`) AS sum FROM `extracts` WHERE `type` = 'credit' AND `description` = 'Bono por Patrocinicio.' AND invoice_id IN (SELECT id FROM `invoices` WHERE (`status` = 'paid' OR `status` = 'overdue'))")[0]->sum;
		$this->params['bonos_referidos_cancelados'] = Invoice::find_by_sql("SELECT SUM(`value`) AS sum FROM `extracts` WHERE `type` = 'credit' AND `description` = 'Bono por Patrocinicio.' AND invoice_id IN (SELECT id FROM `invoices` WHERE `status` = 'canceled')")[0]->sum;
		$this->params['bonos_diarios'] = Invoice::find_by_sql("SELECT SUM(`value`) AS sum FROM `extracts` WHERE `type` = 'credit' AND `description` = 'Bono Diario.'")[0]->sum;

		$this->params['inversion_expirados'] = Invoice::find_by_sql("SELECT count(*) AS count FROM `invoices` WHERE `status` = 'overdue'")[0]->count;//Invoice::find_by_sql("SELECT SUM(sum) AS sum FROM `invoices` WHERE `status` = 'paid'")[0]->sum; 


		$this->params['depositos_pendientes'] = Payout::find_by_sql("SELECT count(*) AS count FROM `payouts` WHERE `status` = 'pending'")[0]->count; 
		$this->params['depositos_aprobados'] = Payout::find_by_sql("SELECT sum(`value`) AS sum FROM `payouts` WHERE `status` = 'approved'")[0]->sum; 
		$this->params['depositos_rechazados'] = Payout::find_by_sql("SELECT count(*) AS count FROM `payouts` WHERE `status` = 'rejected'")[0]->count; 

		$start_month	= date('Y-m', strtotime('-6 months')) . '-01';
		$end_month		= date('Y-m-d');
		$this->params['members_graph']			= User::find_by_sql("SELECT COUNT(`id`) AS `amount`, DATE_FORMAT(`create_date`, '%Y-%m') AS `date_formatted` FROM `users` WHERE DATE_FORMAT(`create_date`, '%Y-%m-%d') BETWEEN '{$start_month}' AND '{$end_month}' GROUP BY SUBSTR(`date_formatted` ,1 ,7)");
	
		//$this->params['plans_graph']	= User::find_by_sql("SELECT COUNT(`u`.`id`) AS `amount`, `u`.`plan_id`,`p`.`name` FROM `users` AS `u` LEFT JOIN `plans` AS `p` ON `u`.`plan_id` = `p`.`id` GROUP BY `p`.`id`");

		$this->params['last_logins']	= User::all([
			'conditions'	=> [
				'last_login != ?',
				'0000-00-00 00:00:00'
			],
			'limit' => 5, 
			'order' => 'last_login desc']);
			
		$this->params['last_members']	= User::all(['limit' => 5, 'order' => 'create_date desc']);

		$this->params['revenues']	= Invoice::find_by_sql("SELECT SUM(`sum`) AS `value` FROM `invoices` WHERE `status` = 'paid'")[0]->value;
		$this->params['expenses']	= Extract::find_by_sql("SELECT SUM(`value`) AS `sum` FROM `extracts` WHERE `type` = 'credit' AND `subtype` = 'bonus'")[0]->sum;
		$this->params['balance']	= $this->params['revenues'] - $this->params['expenses'];
	}
}