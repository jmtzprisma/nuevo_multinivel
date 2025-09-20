<?php


use App\Libraries\Officetoe;

defined('BASEPATH') OR exit('No direct script access allowed');

function calcPercentByLevel($level)
{
	switch ($level)
	{
        case 0: return 5;
		case 1: return 0;
		case 2: return 0;
		case 3: return 0;
		case 4: return 0;
		case 5: return 0;
		case 6: return 0;
	}

	return 5;
}

//function verifyIfEnrollerCanGainPointsIndication($user, $level)
//{
//    if ($level == 0)
//    {
//        $direction = null;
//        $canGainBonus = false;
//
//        if (Binarytree::findByLeftSide($user->id)[0] !== null) $direction = 'uleft';
//        if (Binarytree::findByRightSide($user->id)[0] !== null) $direction = 'uright';
//
//        $affiliate = Binarytree::find_by_sql("SELECT * FROM `binarytrees` WHERE `user_id` = {$user->id} LIMIT 1")[0];
//
//        if ($direction !== null && $affiliate !== null)
//        {
//            if ($affiliate->{$direction} != 0) $canGainBonus = true;
//        }
//
//        log_message('error', " -> (verifyIfEnrollerCanGainPointsIndication) direction: {$direction} | canGainBonus = " . (int)$canGainBonus);
//
//        return $canGainBonus;
//    }
//
//    return true;
//}

function bonus_indication($userId = false, $level = false, $pedId = false)
{
    if (!is_numeric($userId) || !is_numeric($pedId) || User::count(['conditions' => ['id = ?', $userId]]) != 1) return false;

    /** @var User $user */
    $user = User::find_by_id($userId);
    $invoice = Invoice::find_by_id($pedId);
    $planActive = Plan::find_by_id($user->address_district);
    $planPurchased = Plan::find_by_id($invoice->plan_id);

//    $userCanGainPoints = verifyIfEnrollerCanGainPointsIndication($user, $level);
    $userCanGainPoints = true;

    if ($invoice->plan_id > 1 && $userCanGainPoints && $user->isActive())
    {
      //  $valorganho = ($invoice->sum * calcPercentByLevel($level)) / 100; $planPurchased
      $valorganho = ($planPurchased->value * calcPercentByLevel($level)) / 100;
        $valorganho = number_format($valorganho, 2, '.', '');

        log_message('error', "[@mty95] (bonus_indication) userId: {$user->id} | nivel: {$level} | precio: {$invoice->sum} | puntos: {$valorganho}");

//        log_message('error', "[@mty95] (bonus_indication) valor: {$valorganho}");

        /*
         * balance_reserved =   12
         * valorganho       =   10
         * user->control    =   20
         *
         * valorganho       =   8
         */

//        if (($user->balance_reserved + (float) $valorganho) > $user->control)
//        {
//            $valorganho = $user->control - $user->balance_reserved;
//        }

//        log_message('error', "[@mty95] (bonus_indication) new valor: {$valorganho}");
//        log_message('error', "[@mty95] -- control: {$user->control} | max: {$planActive->max_withdraw}");

        // --------------------------------------------------------------------
        //         Verificar el techo según el max_withdraw del plan
        // --------------------------------------------------------------------
        // log_message('error', "[@mty95] Validate Roof - A | p:{$valorganho} | max:{$planActive->max_withdraw} | c:{$user->control}");
        if ((float)$user->control + (float)$valorganho >= $planActive->max_withdraw)
        {
            $valorganho = $planActive->max_withdraw - (float)$user->control;
            $user->control = $planActive->max_withdraw;
            $user->balance_reserved += (float)$valorganho;
        } else {
            $user->control = $user->control + (float)$valorganho;
            $user->balance_reserved += (float) $valorganho;
        }
        // log_message('error', "[@mty95] Validate Roof - B | p:{$valorganho} | max:{$planActive->max_withdraw} | c:{$user->control}");

        $user->save();

        if ($valorganho > 0)
            Extract::createForIndicationBonus($user->id, $pedId, $valorganho, $level == 0 ? true : false);
        // --------------------------------------------------------------------
    }

    $level++;

    if ($level <= 6 && $user->enroller != 0)
    {
        bonus_indication($user->enroller, $level, $pedId);
    }
}

function bonus_indication_old($user_id = FALSE, $level = FALSE, $pedid = FALSE)
{

	if (!is_numeric($user_id) || !is_numeric($pedid) || User::count(array('conditions' => array('id = ?', $user_id))) != 1) return false;

	$user = User::find_by_id($user_id);

	if($level == 1) $percent = 8;

	$invoice = Invoice::find_by_id($pedid);

	$valorganho = (($invoice->sum * $percent) / 100);
	$valorganho = number_format($valorganho, 2, '.', '');

	/* Insere extrato */
	$insert = array();
	$insert['user_id']		= $user_id;
	$insert['date']			= date('Y-m-d H:i:s');
	$insert['value']		= $valorganho;
    $insert['type']         = 'lost';
    $insert['bonus_cod']    = 2;
    $insert['description'] = 'Bonus de indicação indireta.';

	if($level == 1) $insert['description'] = 'Bonus de indicação direta.';

	if($user->teto > $user->ganhos AND $user->status == 'active') 
		$insert['type']			= 'credit';
	
	if($level == 1) $insert['bonus_cod'] = 1;

	$insert['subtype']		= 'bonus';
	$insert['invoice_id']   = $pedid;
	Extract::create($insert);

    if($user->teto > $user->ganhos AND $user->status == 'active'){
        /* Atualizar usuário */
        $user->balance += $valorganho; //CREDITA VALOR BONUS
        $user->ganhos += $valorganho;
        $user->save();
    }

	if (!$level)	$level = 1;
	else			++$level;

	if ($level <= 6 AND $user->enroller != 0) bonus_indication($user->enroller, $level, $pedid);

}

function bonus_qualification($userId)
{
    if (User::count(['conditions' => ['id = ?', $userId]]) != 1)
    {
        return false;
    }

    $user = User::find_by_id($userId);
    $user->qualification = 0;
    $afilliates = User::all(['conditions' => ['enroller' => $userId]]);

    $totalLeft = 0;
    $totalRight = 0;

    foreach ($afilliates as $afilliate)
    {
        $treeLeft = Binarytree::find_by_sql("SELECT * FROM `binarytrees` WHERE `uleft` = {$afilliate->id} LIMIT 1")[0];
        $treeRight = Binarytree::find_by_sql("SELECT * FROM `binarytrees` WHERE `uright` = {$afilliate->id} LIMIT 1")[0];

        if ($treeLeft && $afilliate->address_district >= 2 && $afilliate->address_district != 13 ) $totalLeft = 1;
        if ($treeRight && $afilliate->address_district >= 2 && $afilliate->address_district != 13) $totalRight = 1;
    }

    if($totalLeft == 1 && $totalRight == 1)
    {
        $user->qualification = 1;
    }

    log_message('error', "[@mty95] (bonus_qualification) userId: {$user->id}, qualification: {$user->qualification}");

    $user->save();

    /*
    if ($user->address_district != 1){
        $user->qualification = 0;
        foreach ($afilliates as $afilliate)
        {
            $tree = Binarytree::find_by_sql("SELECT * FROM `binarytrees` WHERE `uleft` = {$afilliate->id} LIMIT 1")[0];
            //   echo "SELECT * FROM `binarytrees` WHERE `uleft` = {$afilliate->id} LIMIT 1"."<br>";
            //    echo "SELECT * FROM `binarytrees` WHERE `uright` = {$afilliate->id} LIMIT 1"."<br>";
            if ($tree && ($afilliate->address_district >= 3)) $totalLeft = 1;

            $tree = Binarytree::find_by_sql("SELECT * FROM `binarytrees` WHERE `uright` = {$afilliate->id} LIMIT 1")[0];

            if ($tree && $afilliate->address_district >= 3) $totalRight = 1;
            if($totalLeft == 1 && $totalRight == 1)
            {
                $user->qualification = 1;
                //  echo 'calificado';
                break;
            } else {
                $user->qualification = 0;
                //     echo 'no calificado'." derecha ".$totalLeft." izquierda ".$totalRight."<br>";
            }

        }

    }
    $user->save();
    */
}


function _getPlanValue($planId)
{
    $plan = Plan::find_by_id($planId);

    if (!$plan) return 0;

    return (int) $plan->value;
}

function calc_upgrade_plan($userId)
{
    $user = User::find_by_id($userId);

    if (estimateValueForRefreshPlan($user)['need_refresh'])
    {
        $user->status = 'inactive';
        $user->save();
    }
}

function estimateValueForRefreshPlan($user)
{
    $plan = Plan::find_by_id($user->address_district);
    $accumulation = (float) ($user->balance + $user->ganhos + $user->balance_reserved);
    $planValue = null === $plan ? 1 : $plan->value;

    return [
        'max_value' => $planValue * 3.5,
        'accumulation' => $accumulation,
        'percent' => number_format($accumulation / ($planValue * 3.5) * 100, 2),
        'need_refresh' => $accumulation > ($planValue * 3.5),
    ];
}

/**
 * @deprecated
 * @param $user
 * @return array
 */
function getDataIfUserNeedRefreshPlan($user)
{
    $plan = Plan::find_by_id($user->address_district);
    $acumulation = (float) ($user->balance + $user->ganhos + $user->balance_reserved);
    $maxEarnsByPlan = ($plan->max_withdraw == 0)
        ? 0
        : ($plan->value * (Officetoe::getAccountLimitToRefreshPlan() / 100));

    $percent = 0;
    $percent2 = 0;

    if ($acumulation > 0 && $maxEarnsByPlan !=0)
    {
        $percent = ($acumulation * 100) / $maxEarnsByPlan;
        $percent2 = ($acumulation * Officetoe::getAccountLimitToRefreshPlan()) / $maxEarnsByPlan;
    }

    return [
        'acumulation' => $acumulation,
        'plan_value' => $plan->value,
        'max_earns' => $maxEarnsByPlan,
        'percent' => number_format($percent, 2, '.', ''),
        'percent_raw' => number_format($percent2, 1, '.', '')
    ];
}

/**
 * @inheritdoc
 * ALTER TABLE `users` ADD COLUMN `power_last_update` datetime NOT NULL DEFAULT 0;
 *
 * @param User $user
 * @throws Exception
 */
function bonus_power_verification(&$user)
{
    $date = is_null($user->power_last_update) ? DateTime::createFromFormat('d-m-Y', '01-01-2000')->format('d-m-Y') : $user->power_last_update->format('d-m-Y');

    $date = DateTime::createFromFormat('d-m-Y H:i:s', $date . ' 00:00:00');
    $date->modify('+1 month');

    /** @var User $user*/
    if (time() >= $date->getTimestamp() && $user->status == 'active' && $user->qualification == '1')
    {
        $user->power_last_update = new DateTime();
        $user->status = 'inactive';
        $user->save();

        $plan = Plan::find_by_id($user->address_district);

        $invoice = Invoice::create([
            'user_id' => $user->id,
            'type' => 'recharge',
            'date' => date('Y-m-d H:i:s'),
            'sum' => $plan->value * 0.07,
            'status' => 'open',
            'plan_id' => $user->address_district
        ]);
        InvoicesItem::create([
            'invoice_id' => $invoice->id,
            'name' => 'Residual Power',
            'description' => 'Residual bonus pagar',
            'value' => $plan->value * 0.07,
            'amount' => 1
        ]);

        echo "[@mty95] (bonus_power_verification) userId: {$user->id} is been inactive, need to pay {$invoice->sum} for re-activate, plan {$user->address_district}.<br><br>";

        log_message('error', "[@mty95] (bonus_power_verification) userId: {$user->id} is been inactive, need to pay {$invoice->sum} for re-activate, plan {$user->address_district}.");
    }
}

function bonus_power_activate(&$user, $invoice)
{
    if ($invoice->type == 'recharge')
    {
        $user->power_last_update = new DateTime();
        $user->status = 'active';
        $user->save();

        $level = 1;
        $enroller = User::find_by_id($user->enroller);

        while ($level <= 6)
        {
            $bonus = $invoice->sum * calcBonusPower($level);
            $bonus = number_format($bonus, 2, '.', '');

            log_message('error', "[@mty95] (bonus_power_activate) userId: {$enroller->id} | nivel: {$level} | precio: {$invoice->sum} | puntos: +{$bonus}");

            $extract = Extract::create([
                'user_id' => $enroller->id,
                'invoice_id' => $invoice->id,
                'date' => date('Y-m-d H:i:s'),
                'description' => 'Residual Power Bonus',
                'type' => 'credit',
                'subtype' => 'recharge',
                'value' => $bonus,
                'bonus_cod' => 1
            ]);
            $enroller->balance += ($invoice->sum * calcBonusPower($level));
            $enroller->save();

            $enroller = User::find_by_id($enroller->enroller);
            if (null === $enroller) break;

            $level++;
        }
    }
}
function calcBonusPower($level)
{
    switch ($level)
    {
        case 1: return 0.01;
        case 2: return 0.02;
        case 3: return 0.03;
        case 4: return 0.05;
        case 5: return 0.09;
        case 6: return 0.10;
    }

    return 0;
}