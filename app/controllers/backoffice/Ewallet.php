<?php

/**
* Author:      Felipe Medeiros
* File:        Ewallet.php
* Created in:  24/06/2016 - 18:06
*/
class Ewallet extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->user)
            redirect('backoffice/login');

        //$this->params['module_name'] = __('welcome');
        //$this->breadcrumbs->push($this->params['module_name'], '/backoffice/ewallet');
    }

    public function index(){ redirect('backoffice/ewallet/withdrawal'); }

    public function test()
    {
        $user = User::find_by_id(155);
        bonus_power_verification($user);
        exit(1);
    }

public function extract($year = FALSE, $month = FALSE)
{
    $this->setModuleName(__('application_module_extrato'))
        ->setPageName(__('application_module_Extratomensal'))
        ->setContentView('backoffice/ewallet/extract');

    if (!$year)		$year	= date('Y');
    $this->params['year']	= $year;
    if (!$month)	$month	= date('m');
    $this->params['month']	= $month;

    $start_date	= $year . '-' . $month . '-01 00:00:00';
    $end_date	= $year . '-' . $month . '-' . days_in_month($month) . ' 23:59:59';

    $this->params['credits']	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND `user_id` = '{$this->user->id}' AND `date` BETWEEN '{$start_date}' AND '{$end_date}'")[0]->value;
    $this->params['debits']		= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'debit' AND `user_id` = '{$this->user->id}' AND `date` BETWEEN '{$start_date}' AND '{$end_date}'")[0]->value;
    $this->params['losts']		= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'lost' AND `user_id` = '{$this->user->id}' AND `date` BETWEEN '{$start_date}' AND '{$end_date}'")[0]->value;
    $this->params['balance']	= $this->params['credits'] - $this->params['debits'];
    $this->params['extracts']	= Extract::find_by_sql("SELECT * FROM `extracts` WHERE `user_id` = '{$this->user->id}' AND `date` BETWEEN '{$start_date}' AND '{$end_date}' ORDER BY `date` DESC ");
}
public function withdrawal()
{
    if (false && $this->input->post())
    {
        $data = $this->input->post();

        $data['amount'] = grava_money($data['amount']);


        $creditswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` != 'recharge' AND `user_id` = '{$this->user->id}'")[0]->value;

        $debitswithdrawal	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'debit' AND `user_id` = '{$this->user->id}'")[0]->value;

        $calculo = $creditswithdrawal - $debitswithdrawal;
        if($calculo <= 0) $calculo = 0;

        #### CALCULO NECESSARIO APENAS DEVIDO A QUESTÃO DE PODER SACAR O PROPRIO SALDO RECARREGADO.

        if ($this->settings->lock_withdrawal == 'Y')
        $this->session->set_flashdata('message', array('type' => 'error', 'text' => '¡Retiros temporalmente suspendidos!'));
        elseif ($data['amount'] < $this->settings->min_withdrawal)
        $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'O valor de saque minimo é de ' . display_money($this->settings->min_withdrawal) . '!'));
        elseif (empty($data['type']))
        $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Escolha a forma de recebimento!'));
        elseif (!in_array($data['type'], array('transferencia', 'bitcoin')))
        $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Escolha a forma de recebimento!'));
        elseif ($data['amount'] > $this->user->balance)
        $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Você não tem saldo suficiente!'));
        elseif ($data['amount'] > $calculo)
        $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Você não tem saldo suficiente!'));
        elseif ((empty($this->user->bank_agency) OR empty($this->user->bank_account)) AND $data['type'] == 'transferencia')
        $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Você deve preencher seus dados bancarios!'));
        elseif (empty($this->user->bitcoin_address) AND $data['type'] == 'bitcoin')
        $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Você deve preencher seu endereço de carteira bitcoin!'));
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
        Withdrawal::create($insert);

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
        
        // $cotacao = file_get_contents('https://blockchain.info/tobtc?currency=USD&value='. $valuelesstax);

        // $post = [
        //     'coin' => 'btc',
        //     'amount' => $cotacao,
        //     'id_user'  => $this->user->id,
        //     'address' => $this->user->bitcoin_address,
        //     'callback' => base_url()."callback/retirada"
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
        //var_dump($result);

        $this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Solicitação efetuada com sucesso!'));
        }

        redirect('backoffice/ewallet/withdrawal');
        exit;
    }

    $this->params['withdrawals'] = Withdrawal::all(['conditions' => ['user_id = ?', $this->user->id], 'order' => 'id desc']);

    $this->params['creditswithdrawal']	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` != 'recharge' AND `user_id` = '{$this->user->id}'")[0]->value;

    $this->params['debitswithdrawal']	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'debit' AND `user_id` = '{$this->user->id}'")[0]->value;

    // ------------------------------------------------------------------------

    $dailyBonus = $this->_calcDailyBonus();
    $earnMoney = $this->_calcEarnBonus();
    $earnMoney = $earnMoney > 0 ? $earnMoney : 0;
//    $max_withdraw = ($this->user->ganhos + $this->user->balance_reserved);
    $plan = Plan::find_by_pk($this->user->address_district, []);
    $max_withdraw = $plan->max_withdraw;

    $this->params['max_dailyBonus'] = ($dailyBonus > $max_withdraw) ? $max_withdraw : $dailyBonus;
    $this->params['max_earnMoney'] = ($earnMoney > $max_withdraw) ? $max_withdraw : $earnMoney;

    $this->params['dailyBonus'] = ($dailyBonus > $max_withdraw) ? $max_withdraw : $dailyBonus;
    $this->params['earnMoney'] = ($earnMoney > $max_withdraw) ? $max_withdraw : $earnMoney;
    $this->params['options'] = [
//        'transferencia' => 'Transferência Bancária',
        'bitcoin' => 'Wallet Bitcoin',
    ];
    $this->params['withdrawalPercentText'] = $this->settings->withdrawal_percent == 0
        ? $this->lang->line('application_module_nenhuma')
        : $this->lang->line('application_module_taxad') . " {$this->settings->withdrawal_percent}% sobre esta solicitação.";

    $this->setModuleName(__('application_module_extrato'))
        ->setPageName(__('ewallet_requests_withdrawal'))
        ->setContentView('backoffice/ewallet/withdrawal');
}

private function _assertConditions($minWithdrawal, $data, $calculo)
{
    $plan = Plan::find_by_id($this->user->address_district);
//    $max_withdraw = $this->user->ganhos + $this->user->balance_reserved;
    $max_withdraw = $plan->max_withdraw;

    log_message('error', "(_assertConditions) {$data['amount']} | {$minWithdrawal}");

    if ($this->settings->lock_withdrawal == 'Y')
        $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'O saque está temporariamente desativado!'));
    elseif ($data['amount'] < $minWithdrawal)
        $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'O valor de saque minimo é de ' . display_money($minWithdrawal) . '!'));
    elseif ($data['amount'] > $max_withdraw)
        $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'O valor de teto máximo é de ' . display_money($max_withdraw) . '!'));
    elseif (empty($data['type']))
        $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Escolha a forma de recebimento!'));
    elseif (!in_array($data['type'], array('transferencia', 'bitcoin')))
        $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Escolha a forma de recebimento!'));
    elseif($data['amount'] > $plan->max_withdraw)
        $this->session->set_flashdata('message', array('type' => 'error', 'text' => "O maximo valor que voce pode sacar é: {$plan->max_withdraw}, você precisa atualizar seu pacote!"));
//    elseif ($data['amount'] > $this->user->balance)
//        $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Você não tem saldo suficiente!'));
    elseif ($this->session->userdata('withdrawal_verification_code') != sha1($data['verification_code']))
        $this->session->set_flashdata('message', array('type' => 'error', 'text' => "Código de verificação ({$data['verification_code']}) incorreto"));
    elseif ($data['amount'] > $calculo)
        $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Você não tem saldo suficiente!'));
    elseif ((empty($this->user->bank_agency) OR empty($this->user->bank_account)) AND $data['type'] == 'transferencia')
        $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Você deve preencher seus dados bancarios!'));
    elseif (empty($this->user->bitcoin_address) AND $data['type'] == 'bitcoin')
        $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Você deve preencher seu endereço de carteira bitcoin!'));
    else
    {
        return true;
    }

    return false;
}

private function _showWithdrawalPage()
{
    $this->params['page_name'] = 'Solicitações de saque';
    $this->breadcrumbs->push($this->params['page_name'], '/backoffice/ewallet/withdrawal');
    $this->params['withdrawals'] = Withdrawal::all(array('conditions' => array('user_id = ?', $this->user->id)));

    $this->params['creditswithdrawal']	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` != 'recharge' AND `user_id` = '{$this->user->id}'")[0]->value;
    $this->params['debitswithdrawal']	= Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'debit' AND `user_id` = '{$this->user->id}'")[0]->value;

    // ------------------------------------------------------------------------
    $dailyBonus = $this->_calcDailyBonus();
    $earnMoney = $this->_calcEarnBonus();

    $this->params['dailyBonus'] = $dailyBonus;
    $this->params['earnMoney'] = $earnMoney;
    $this->params['options'] = [
//        'transferencia' => 'Transferência Bancária',
        'bitcoin' => 'Wallet Bitcoin',
    ];
    $this->params['withdrawalPercentText'] = $this->settings->withdrawal_percent == 0
        ? $this->lang->line('application_module_nenhuma')
        : $this->lang->line('application_module_taxad') . " {$this->settings->withdrawal_percent}% sobre esta solicitação.";

    $this->content_view	= 'backoffice/ewallet/withdrawal';
}

private function _toApplyForWithdrawal($data, $withdrawalType = '', $bonusCod = 1)
{
    $tax = ($data['amount'] * $this->settings->withdrawal_percent) / 100;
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
    $insert['withdrawal_description'] = $withdrawalType;
    $insert['btc_required']         = file_get_contents('https://blockchain.info/tobtc?currency=USD&value='. $valuelesstax);


    Withdrawal::create($insert);

    /* Adicionar ao extrato */
    $insert = array();
    $insert['user_id']		= $this->user->id;
    $insert['date']			= date('Y-m-d H:i:s');
    $insert['value']		= $valuelesstax;
    $insert['description']	= 'Solicitação de saque.';
    $insert['type']			= 'debit';
    $insert['subtype']		= 'withdrawal';
    $insert['bonus_cod']    = $bonusCod;
    Extract::create($insert);

    /* Adicionar ao extrato */
    $insert = array();
    $insert['user_id']		= $this->user->id;
    $insert['date']			= date('Y-m-d H:i:s');
    $insert['value']		= $tax;
    $insert['description']	= 'Service request fee.';
    $insert['type']			= 'debit';
    $insert['subtype']		= 'withdrawal';
    $insert['bonus_cod']    = $bonusCod;
    $extract = Extract::create($insert);


    // ========================= ========================= =========================
    // ========================= ========================= =========================
    // ========================= ========================= =========================
    $this->email->from($this->settings->company_email, $this->settings->company_name);
    $this->email->reply_to($this->settings->company_email, $this->settings->company_name);
    $this->email->to('programadorpower@gmail.com');
    $this->email->subject('¡Hay una nueva solicitud de retiro!');

    $this->email->message("Extract ID: {$extract->id}");
    $this->email->send();
    // ========================= ========================= =========================
    // ========================= ========================= =========================
    // ========================= ========================= =========================

    /* Atualizar saldos [Deprecated] */
    /*
    $update = User::find($this->user->id);

    $amountWithdrawal = $data['amount'];
    $balancedReservedAmount = 0;
    $ganhosAmount = 0;

    if ($update->balance_reserved <= $amountWithdrawal)
    {
        if ($update->balance_reserved - $amountWithdrawal < 0)
        {
            $balancedReservedAmount = $update->balance_reserved;
            $amountWithdrawal -= $balancedReservedAmount;
            $ganhosAmount = $amountWithdrawal;
        } else {
            $balancedReservedAmount = $data['amount'];
            $amountWithdrawal -= $balancedReservedAmount;
            $ganhosAmount = $amountWithdrawal;
        }
    }
    elseif ($update->balance_reserved > $amountWithdrawal)
    {
        $balancedReservedAmount = $data['amount'];
    }

    $update->balance_reserved -= $balancedReservedAmount;
    $update->ganhos -= $ganhosAmount;

//    $update->balance -= $data['amount'];
//    $update->balance_reserved += $data['amount'];
    $update->save();
    */
    
}

public function withdrawal_daily()
{
    $data = $this->input->post();
    $data['amount'] = grava_money($data['amount']);
    $dailyBonus = $this->_calcDailyBonus();
    $dailyBonus = $dailyBonus <= 0 ? 0 : $dailyBonus;

    $calculo = $dailyBonus;

    if ($this->_assertConditions($this->settings->min_withdrawal_daily, $data, $calculo))
    {
        $this->_toApplyForWithdrawal($data, 'daily', 3);
        $this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Solicitação efetuada com sucesso!'));
    }

    redirect('backoffice/ewallet/withdrawal');
}
public function withdrawal_earn()
{
    $data = $this->input->post();
    $data['amount'] = grava_money($data['amount']);
    $dailyBonus = $this->_calcEarnBonus();
    $dailyBonus = $dailyBonus <= 0 ? 0 : $dailyBonus;

    $calculo = $dailyBonus;

    if ($this->_assertConditions($this->settings->min_withdrawal_earn, $data, $calculo))
    {
        $this->_toApplyForWithdrawal($data, 'earn', 1);
        $this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Solicitação efetuada com sucesso!'));
    }

            $cotacao = file_get_contents('https://blockchain.info/tobtc?currency=USD&value='. $data["amount"]);

        $post = [
            'coin' => 'btc',
            'amount' => $cotacao,
            'id_user'  => $this->user->id,
            'address' => $this->user->bitcoin_address,
            'callback' => base_url()."callback/retirada"
        ];

        $request_headers = array();
        $request_headers[] = 'Authorization: TOKEN 8f2caa73cf3102f11434146bfae2c675';

        $ch = curl_init('https://hiperpay.io/withdraw/save');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $request_headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
        $response = curl_exec($ch);
        curl_close($ch);
        //var_dump($user);

        $result = json_decode($response, true);
        //var_dump($result);

    redirect('backoffice/ewallet/withdrawal');
}

private function _calcDailyBonus()
{
    $value = Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` != 'recharge' AND `user_id` = '{$this->user->id}' AND `bonus_cod` = 3")[0]->value
        - Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'debit' AND `user_id` = '{$this->user->id}' AND `bonus_cod` = 3")[0]->value;

    return floor_dec($value, 2);
}
private function _calcEarnBonus()
{
    $value = Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` != 'recharge' AND `user_id` = '{$this->user->id}' AND `bonus_cod` != 3")[0]->value
        - Extract::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'debit' AND `user_id` = '{$this->user->id}' AND `bonus_cod` != 3")[0]->value;

    return floor_dec($value, 2);
}

    public function view($id = FALSE)
    {
        if (!$id || !is_numeric($id) || !($withdrawal = Withdrawal::find(array('conditions' => array('id = ? and user_id = ?', $id, $this->user->id))))) redirect('backoffice/ewallet/withdrawal');

        $this->params['header_button']	= '<div class="btn-group heading-btn">
            <a href="' . site_url('backoffice/ewallet/withdrawal') . '" class="btn bg-teal btn-labeled">
            <b><i class="icon-circle-left2"></i></b>
            Voltar
            </a>
            </div>';

        $withdrawal->btc_required = file_get_contents('https://blockchain.info/tobtc?currency=USD&value='. $withdrawal->value);
        $withdrawal->save();

        $this->setModuleName(__('application_module_extrato'))
            ->setPageName(__('Saque #'.$id))
            ->setContentView('backoffice/ewallet/view');

        $this->params['withdrawal'] = $withdrawal;
        $this->params['beneficiario'] = User::find_by_id($withdrawal->user_id);
        $this->params['bank'] = Bank::find_by_code($withdrawal->bank_code);
    }

    public function transfer()
    {
        if ($this->input->post())
        {
            $data = $this->input->post();

            $valorcru = grava_money($data['amount']);

            $calculo = (($valorcru * $this->settings->transfer_percent) / 100);

            $valorcheio = $calculo + $valorcru;

            if ($this->settings->lock_transfer == 'Y')
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'A transferência está temporariamente desativada!'));
            elseif ($valorcheio < $this->settings->transfer_min)
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'O valor de transferência minimo é de ' . display_money($this->settings->transfer_min) . '!'));
            elseif (empty($data['id_to']))
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Digite o ID do destinatario!'));
            elseif (empty($data['msg']))
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Digite a referencia!'));
            elseif ($valorcheio > $this->user->balance)
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Você não tem saldo suficiente!'));
            elseif (User::count(array('conditions' => array('id' => $data['id_to']))) == 0)
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'O ID destinatario não existe!'));
//elseif ($data['password'] != $this->encrypt->decode($this->user->password))
            elseif (!password_verify($data['password'], $this->user->password))
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Senha incorreta!'));
            elseif ($data['id_to'] == $this->user->id)
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Não pode transferir para si proprio!'));
            else
            {
                /* Adicionar  transferencia */
                $insert = array();
                $insert['id_from']			= $this->user->id;
                $insert['id_to']			= $data['id_to'];
                $insert['date']				= date('Y-m-d H:i:s');
                $insert['valuefull']		= $valorcheio;
                $insert['valuewithdisc']	= $valorcru;
                $insert['valuedisc']		= $calculo;
                $insert['percentdisc']		= $this->settings->transfer_percent;
                $insert['msg']				= $data['msg'];
                $pgid = Transfer::create($insert);

                $transferid = $pgid->id;

                /* Adicionar ao extrato */
                $insert = array();
                $insert['user_id']		= $this->user->id;
                $insert['date']			= date('Y-m-d H:i:s');
                $insert['value']		= $valorcheio;
                $insert['description']	= 'Transferência.';
                $insert['type']			= 'debit';
                $insert['subtype']		= 'transfer';
                $insert['transfer_id']  = $transferid;
                Extract::create($insert);

                $insert = array();
                $insert['user_id']		= $data['id_to'];
                $insert['date']			= date('Y-m-d H:i:s');
                $insert['value']		= $valorcru;
                $insert['description']	= 'Transferência.';
                $insert['type']			= 'credit';
                $insert['subtype']		= 'transfer';
                $insert['transfer_id']  = $transferid;
                Extract::create($insert);

                /* Atualizar saldos */
                $update = User::find($this->user->id);
                $update->balance -= $valorcheio;
                $update->save();

                $update = User::find($data['id_to']);
                if($update->first_recharge == 'N' AND $update->status == 'inactive') $update->status = 'active';
                $update->balance += $valorcru;
                $update->save();

                $this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Transferência efetuada com sucesso!'));
            }

            redirect('backoffice/ewallet/transfer');
            exit;
        }

        $this->params['page_name'] = __('ewallet_transfer_balance');
        $this->breadcrumbs->push($this->params['page_name'], '/backoffice/ewallet/transfer');

        $this->params['transfers'] = Transfer::find_by_sql("SELECT * FROM `transfers` WHERE (`id_from` = '{$this->user->id}' OR  `id_to` = '{$this->user->id}')");


        Transfer::all(array('conditions' => array('id_from = ?', $this->user->id)));
        $this->content_view	= 'backoffice/ewallet/transfer';

    }
public function payout()
{
if ($this->input->post())
{
$data = $this->input->post();

$value = grava_money($data['value']);

if ($this->settings->lock_payout == 'Y')
$this->session->set_flashdata('message', array('type' => 'error', 'text' => __('ewallet_payout_closed')));
elseif (empty($data['invoice_id']))
$this->session->set_flashdata('message', array('type' => 'error', 'text' => __('ewallet_payout_num_required')));
elseif (empty($data['msg']))
$this->session->set_flashdata('message', array('type' => 'error', 'text' => __('ewallet_payout_reference_required')));
elseif ($value > $this->user->balance)
$this->session->set_flashdata('message', array('type' => 'error', 'text' => __('ewallet_payout_insufficient_funds')));
elseif (!($invoice = Invoice::find(['conditions' => ['id = ?', $data['invoice_id']]])))
$this->session->set_flashdata('message', array('type' => 'error', 'text' => __('ewallet_payout_not_exists')));
//elseif ($data['password'] != $this->encrypt->decode($this->user->password))
elseif (!password_verify($data['password'], $this->user->password))
$this->session->set_flashdata('message', array('type' => 'error', 'text' => __('ewallet_payout_bad_password')));
elseif ($invoice->sum != $value)
$this->session->set_flashdata('message', array('type' => 'error', 'text' => __('ewallet_payout_funds_not_match')));
elseif ($invoice->status != 'open')
$this->session->set_flashdata('message', array('type' => 'error', 'text' => __('ewallet_payout_not_open')));
else
{

/* Adicionar pagamento de fatura */
$insert = array();
$insert['user_id']			= $this->user->id;
$insert['owner_id']			= $invoice->user_id;
$insert['invoice_id']		= $data['invoice_id'];
$insert['date']				= date('Y-m-d H:i:s');
$insert['value']			= $value;
$insert['msg']				= $data['msg'];
$pgid = Payout::create($insert);

$payoutid = $pgid->id;

/* Adicionar ao extrato */
$insert = array();
$insert['user_id']		= $this->user->id;
$insert['date']			= date('Y-m-d H:i:s');
$insert['value']		= $value;
$insert['description']	= 'Pagar facturas.';
$insert['type']			= 'debit';
$insert['subtype']		= 'payment';
$insert['transfer_id']  = $payoutid;
Extract::create($insert);

/* Atualizar saldos */
$update = User::find($this->user->id);
$update->balance -= $value;
$update->save();


/* Roda bonus e faz ações que tem que fazer nesse sistema */
$this->load->helper('invoice_paid');
$payment_method = 'payout';
invoice_paid($data['invoice_id'], $payment_method);


$this->session->set_flashdata('message', array('type' => 'success', 'text' => __('ewallet_invoice_paid_success')));
}

redirect('backoffice/ewallet/payout');
exit;
}

$this->params['page_name'] = __('application_module_pagar');
$this->breadcrumbs->push($this->params['page_name'], '/backoffice/ewallet/payout');

$this->params['payouts'] = Payout::all(array('conditions' => array('user_id = ?', $this->user->id)));
$this->content_view	= 'backoffice/ewallet/payout';
}

    public function career_plan()
    {
        $this->load->library('career_plan');
        $this->params['awards'] = (new Career_plan())->all();

        $this->content_view	= 'backoffice/ewallet/career_plan';
    }

    public function career_plan_select($id)
    {
        $this->load->library('career_plan');
        $model = new Career_plan();
        $points = (int)$this->user->career_bonus;

        if (!$model->exitsId($id))
        {
            set_flashdata('career_alert', __('request_select_other_award'), 'danger');
            redirect('backoffice/ewallet/career_plan');
            return;
        }

        $award = $model->find($id);

        if ($points < $award[2])
        {
            set_flashdata('career_alert', __('request_need_more_points'), 'danger');
            redirect('backoffice/ewallet/career_plan');
            return;
        }

        CareerRequest::createNew($this->user->id, $id);

        $this->user->ganhos = $points - $award[2];
        $this->user->save();

        set_flashdata('career_alert', __('request_created'));
        redirect('backoffice/ewallet/career_plan');
    }

    public function upgrade_plan()
    {
        $user = User::find_by_id($this->user->id);

     
        $this->params['availablePlans'] = Plan::all(['conditions' => ['id > ?', $user->address_district]]);
        


        $invoicesUnpaid = Invoice::findAllUpgradeUnpaidForUser($this->user->id);

        $lastUnpaidUpgrade = $invoicesUnpaid;
        $this->params['last_unpaid_upgrade'] = $lastUnpaidUpgrade;

        $this->content_view	= 'backoffice/ewallet/upgrade_plan';
    }

    public function renew_plan()
    {
        $user = User::find_by_id($this->user->id);

        if ($user->address_district == 1)
        {
            redirect('backoffice/ewallet/upgrade_plan');
            return;
        }

        $plan = Plan::find_by_id($user->address_district);
        $previousPlan = Plan::find_by_id($user->address_district - 1);
//        $newPrice = $plan->value - $previousPlan->value;

        $invoice = [
            'user_id' => $this->user->id,
            'type' => 'recharge',
            'date' => date('Y-m-d H:i:s'),
            'sum' => $plan->value,
            'plan_id' => $plan->id,
            'status' => 'open',
        ];

        $ped = Invoice::create($invoice);

        if ($ped->id  > 0)
        {
            $invitem = array();
            $invitem['invoice_id']		= $ped->id;
            $invitem['name']			= "Renew plan";
            $invitem['description']		= "-";
            $invitem['value']			= $plan->value;
            $invitem['amount']			= 1;

            InvoicesItem::create($invitem);
            redirect("backoffice/invoices/view/{$ped->id}");
        } else {
            redirect('backoffice/ewallet/upgrade_plan');
        }
    }

    public function select_plan($planId)
    {
        $plan = Plan::find_by_id($planId);

        if (!$plan)
        {
            redirect('backoffice/ewallet/upgrade_plan');
            return;
        }

        $user = User::find_by_id($this->user->id);
        $currentPlan = Plan::find_by_id($user->address_district);
        $availablePlans = Plan::all(['conditions' => ['id > ?', $user->address_district]]);

        /*
        if ($plan->id < $currentPlan->id)
        {
            redirect('backoffice/ewallet/upgrade_plan');
            return;
        }
        */

        $discount = $currentPlan->id == 1 ? 0 : $currentPlan->value;

        $invoice = [
            'user_id' => $this->user->id,
            'type' => 'upgrade',
            'date' => date('Y-m-d H:i:s'),
            'sum' => $plan->value - $discount,
            'plan_id' => $plan->id,
            'status' => 'open',
            'due_date' => '1974-01-01 00:00:00',
            'payment_date' => '1974-01-01 00:00:00',
            'payment_method' => '',
            'notes' => '',
            'discount' => 0,
            'avatar_id' => 0,
            'last_att' => '1974-01-01 00:00:00',
        ];

        $ped = Invoice::create($invoice);

        if ($ped->id  > 0)
        {
            $invitem = array();
            $invitem['invoice_id']		= $ped->id;
            $invitem['name']			= "Upgrade plan";
            $invitem['description']		= $plan->name;
            $invitem['value']			= $plan->value - $discount;
            $invitem['amount']			= 1;
            $invitem['plan_id']			= 0;

            InvoicesItem::create($invitem);
            redirect("backoffice/invoices/view/{$ped->id}");
        } else {
            redirect('backoffice/ewallet/upgrade_plan');
        }
    }

    public function generate_verification_code()
    {
//        $this->email->initialize($config);
        $this->load->library('parser');

        $this->email->from($this->settings->company_email, $this->settings->company_name);
        $this->email->reply_to($this->settings->company_email, $this->settings->company_name);
        $this->email->to($this->user->email);
        $this->email->subject(__('ewallet_withdrawal_email_verification_title'));

        $this->load->helper('string');
        $verificationCode = random_string('alnum', 30);

        $parse_data = array(
            'text_title' => __('ewallet_withdrawal_email_verification_title'),
            'text_hello' => __('ewallet_withdrawal_email_verification_hello'),
            'text_your_code' => __('ewallet_withdrawal_email_verification_your_code'),
            'text_regards' => __('ewallet_withdrawal_email_verification_regards'),

            'verification_code'	=> $verificationCode,
            'logo'		=> $this->settings->company_name,
            'logo_dark'	=> $this->settings->company_name,
            'company'	=> $this->settings->company_name
        );
        $email = read_file(APPPATH . 'views/templates/email_withdrawal_verification_code.html');
        $this->email->message($this->parser->parse_string($email, $parse_data));
        $this->email->send();

        $this->session->set_userdata('withdrawal_verification_code', sha1($verificationCode));
        log_message('error', 'mmmty@95 => ' . $verificationCode);

        exit(json_encode(['status' => true]));
    }

    public function verify_code($code)
    {
        exit(json_encode([
            'status' => $this->session->userdata('withdrawal_verification_code') == sha1($code)
        ]));
    }
}