<?php

class Daily extends MY_Controller
{
    public function index()
    {
    }

    public function test($id = 101)
    {
        //        bonus_qualification(25);
        $this->load->helper('invoice_paid');
        invoice_paid($id, '');
    }

    private function userIsNewAndNotPaidFirstInvoice(User $user)
    {
        return !$user->isActive()
            && $user->first_recharge == 'N'
            && is_null($user->last_buy)
            && $user->create_date->getTimestamp() + 604800 < time();
    }

    public function verify()
    {
		$this->lang->load('message','en');
        $powerBonusIsExecuted = false;
        $jaexecutou = false;
        $control = 0;

        $settingup = Setting::first();
        $dtultbonus = substr($settingup->last_daybonus, 0, 10);

        if ($dtultbonus == date("Y-m-d")) {
            $jaexecutou = true;
            $powerBonusIsExecuted = true;
            echo 'Ya ejecutaste el cron de bonificación hoy!<br><br>';
        }

        //0 (para domingo) até 6 (para sábado)
        if (date('w') == 6 || date('w') == 0) {
            $jaexecutou = true;
            echo 'El fin de semana no paga bono!<br><br>';
        }

        $users = User::all();

        if (!$jaexecutou) {
            $invoices = Invoice::all(['conditions' => ['status = ? and type = ?', 'open', 'upgrade'], 'order' => 'id asc']);

            /** @var Invoice $invoice */
            foreach ($invoices as $invoice) {
                if ($invoice->type == 'upgrade' && $invoice->isOpen() && $invoice->days >= 3) {
                    echo "Eliminando la factura #{$invoice->id} ({$invoice->days} days since request it.) <br>";
                    $invoice->delete();
                } else {
                    $invoice->days += 1;
                    $invoice->save();
                }
            }
        }

        foreach ($users as $user) {
            /** @var User $user */

            if (!$powerBonusIsExecuted) {
                //   bonus_power_verification($user);
            }

            if (!$jaexecutou) {
                if ($this->userIsNewAndNotPaidFirstInvoice($user)) {
                    //echo "--> Se eliminó al usuario {$user->firstname} con id #{$user->id}!<br>";
                    //$user->delete();
                    continue;
                }
                $user->status = 'active';
                $user->control = 0;
                $user->save();

                $investemnts = Invoice::find_by_sql("SELECT `invoices`.*, `levels_payments`.`min_amount`, `levels_payments`.`max_amount`, `levels_payments`.`percent_daily`, `levels_payments`.`duration_days`, `levels_payments`.`hours_payment` FROM `invoices` INNER JOIN `levels_payments` on `invoices`.`sum` BETWEEN min_amount AND max_amount WHERE `user_id` = '{$user->id}' and status = 'paid' and type = 'buy' and (sum BETWEEN `levels_payments`.`min_amount` AND `levels_payments`.`max_amount` AND TIMESTAMPDIFF(HOUR, `date`, now()) > `levels_payments`.`hours_payment`)");
                
                foreach($investemnts as $itm)
                {
                    $settingup_earning_daily = $itm->percent_daily;
                    $contagem = number_format($itm->sum, 2, '.', '');
                    
                    $bonus = number_format((($contagem * $settingup_earning_daily) / 100) + .005, 2, '.', '');
                    if ($user->isActive()  && $user->pago  > 0) {
                        //$diario = ($itm->sum * $settingup_earning_daily) / 100;
                        //$total = number_format($diario * $itm->duration_days, 2, '.', '');
                        
                        $total = Invoice::find_by_sql("SELECT SUM(`sum` * 2) as sum FROM `invoices` INNER JOIN levels_payments on `invoices`.`sum` BETWEEN min_amount AND max_amount  WHERE `invoices`.`id` = '{$itm->id}'")[0]->sum;
						//$diario = Invoice::find_by_sql("SELECT ROUND(((`sum` * `percent_daily`) / 100) + .005, 2) as sum FROM `invoices` INNER JOIN levels_payments on `invoices`.`sum` BETWEEN min_amount AND max_amount  WHERE `invoices`.`id` = '{$itm->id}'")[0]->sum;


                        $pagos_diarios	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'payment' AND `description` = 'Pago Diario.' AND `user_id` = '{$user->id}' AND  `invoice_id` = '{$itm->id}'")[0]->value;
                        $pagos_bonos	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` = 'bonus' AND (`description` = 'Bono por Patrocinicio.' or `description` = 'Depósito manual.') AND `user_id` = '{$user->id}' AND invoice_id = {$itm->id}")[0]->value;
                        $pendiente_pagar = number_format(($total - ($pagos_diarios + $pagos_bonos)), 2, '.', '');
                        
                        // print_r($itm->id);
                        // print_r("<br>");
                        // print_r($itm->sum);
                        // print_r("<br>");
                        // print_r($pendiente_pagar);
                        // print_r("<br>");
                        // print_r($bonus);
                        // print_r("<br>");
                        // print_r($pagos_diarios + $pagos_bonos);
                        // print_r("<br>");
                        // print_r("<br>");
                        // print_r("<br>");

                        if($pendiente_pagar <= $bonus)
                        {
                            $bonus = $pendiente_pagar;
                        }
                        if($pendiente_pagar == number_format(0, 2, '.', ''))
                        {
                            print_r("cerrado1");
                            $bonus = 0;

		                    $invoice_upd = Invoice::find($itm->id);
                            $invoice_upd->status = 'overdue';
                            $invoice_upd->save();

                            
							// Email de inversion expirada
							 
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
									'monto_pagado' 				=> display_money($pagos_diarios + $pagos_bonos),
									'monto_pendiente' 			=> display_money(0.00),
									'fecha'            			=> date("d/m/Y", strtotime($itm->date)),
								);
								$email_html = read_file(APPPATH . 'views/templates/email_inversion_expirada.html');
								$this->sendEmailSystem($update->email, 'Plan de inversión expirado', $email_html, $parse_data);
							//Email de inversion expirada
                        }
                        

                        // if($pendiente_pagar > $bonus)
                        // {
                        //     if ((float)$bonus > $total) {
                        //         $bonus = (float)$bonus - $total;
                        //         $user->balance += (float)$bonus;
                        //     } else {
                        //         $user->balance += (float) $bonus;
                        //     }
                        // }else if($pendiente_pagar > 0){
                        //     $bonus = $pendiente_pagar;
                        //     $user->balance += (float) $bonus;
                            
                        // }else{
                        //     $bonus = 0;
                        // }
                        //$user->save();


                        // --------------------------------------------------------------------
                        if ((float)$bonus > 0)
                        {
                            $extract = Extract::createForDailyProfitBonus($user->id, $bonus, $itm->id);
                            
                            $parse_data = array(
                                'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
                                'logo' 					=> base_url('assets/templates/progresses.png'),
                                'text_title' 			=> '¡Has recibido un pago diario!',
					            'name_user' 			=> (strtoupper($user->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($user->lastname) . ']</span>'),
                                'iniciar_sesion' 		=> __('iniciar_sesion'),
                                'link_iniciar_sesion'	=> base_url('backoffice/login'),
                                'company'				=> $settingup->company_name,

                                'plan_id' 				=> 'P-' . $itm->id_pago,
                                'monto_invertido' 		=> display_money($itm->sum),
                                'id_pago' 				=> $extract->id,
                                'monto_pago' 			=> display_money($bonus),
                                'fecha_pago'            => date("d/m/Y", strtotime($extract->date)),
                            );
                            $email_html = read_file(APPPATH . 'views/templates/email_pago_diario.html');
                            $this->sendEmailSystem($user->email, '¡Has recibido un pago diario!', $email_html, $parse_data);
                        }
                    }
                }
            }
        }
        
        $this->valida_usuarios();

        if (!$jaexecutou) {
            $settingup->last_daybonus = date("Y-m-d H:i:s");
            $settingup->save();
        }

        //calc_upgrade_plan($user->id);
    }

    public function valida_usuarios()
    {
        Invoice::query("UPDATE `users` SET `status` = 'inactive'");
		Invoice::query("UPDATE `users` SET `status` = 'active' WHERE id IN (SELECT distinct user_id FROM `invoices` WHERE `status` = 'paid')");
    }
    
}
