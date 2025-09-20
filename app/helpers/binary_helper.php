<?php
/**
 * Project:    mmn.dev
 * File:       binary_helper.php
 * Author:     Felipe Medeiros
 * Createt at: 27/05/2016 - 09:25
 */
defined('BASEPATH') OR exit('No direct script access allowed');

function get_user($owner_id, $direction)
{
    $direction = 'u'.$direction;
	$tree = Binarytree::find_by_sql("SELECT * FROM `binarytrees` WHERE `user_id` = '{$owner_id}' LIMIT 1")[0];
	if (($userId = $tree->{$direction}))
	{
		$user = User::find_by_id($userId);
		return $user;
	}

	return FALSE;
}

function get_district( $val )
{
    $user = User::find_by_id($val);
    return $user->address_district;
}


function get_image_number( $val )
{
	if ($val > 1)
	{
		return sprintf('%03d', $val-1);
	}

	return "PARTINER";




	if(( $val >=1 ) && ( $val < 10 ) )  {
        $temp_num = "00".$val;
    }
    else{
        $temp_num = "PARTINER";
    }
    return $temp_num;
}

function create_tree($userId)
{
	Binarytree::create(['user_id' => $userId]);

	return Binarytree::find_by_user_id($userId);
}
function get_direction($user)
{
$user = User::find_by_id($user);

if($user->position == 'left') $ladoescolhido = 'left';
elseif($user->position == 'right') $ladoescolhido = 'right';
elseif($user->position == 'auto') {
if($user->pleft > $user->pright) $ladoescolhido = 'right';
elseif($user->pleft < $user->pright) $ladoescolhido = 'left';	
else $ladoescolhido = 'left';	
}
return $ladoescolhido;
}


function binary($user_id = FALSE, $pedid = FALSE)
{
	log_message('error', "[@mty95] binary");

	if (!is_numeric($user_id) || !is_numeric($pedid) || User::count(array('conditions' => array('id = ?', $user_id))) != 1) return false;
	
	$user = User::find_by_id($user_id);
	$posicionado = Binarytree::find_by_user_id($user_id);

	if(!$posicionado)
	{
		$createtree = create_tree($user_id);
			
		$sponsor = User::find_by_id($user->enroller);

		$tree = Binarytree::find_by_user_id($sponsor->id);
		
		$directionx = get_direction($sponsor->id);
		$direction = "u".$directionx."";

		if ($tree->{$direction} == 0)
		{
			$tree->{$direction} = $user->id;
			$tree->save();

			//return $sponsor->id;
		} else
		{
			$search = array($tree->{$direction});
			$actual = reset($search);

			while ($actual)
			{
				$tree = Binarytree::find_by_user_id($actual);
				// $directionx = get_direction($tree->user_id);
				// $direction = "u".$directionx."";
				
				if ($tree->{$direction} == 0)
				{
					$tree->{$direction} = $user->id;
					$tree->save();
					break;
				} else
				{
					$search[] = $tree->{$direction};
					$actual = next($search);
				}
			}
		}
	}

	$ped = Invoice::find_by_id($pedid);
	$points = intval($ped->sum);
    $planPurchased = Plan::find_by_id($ped->plan_id);

	if($ped->sum > '0'){
		$updatepoints = update_points($user_id, $ped->sum, $ped);
	}
  }

function update_points($user = FALSE, $points = FALSE, $ped = FALSE)
{
	$currentUser = $user;
	$continue = true;
	$index = 1;

	$uu = User::find_by_id($currentUser);
	$enroller = User::find_by_id($uu->enroller);

    log_message('error', "(update_points) planId = {$ped->plan_id} | invoiceId: {$ped->id}");

	while ($continue)
	{
		$tree = Binarytree::find_by_sql("SELECT * FROM `binarytrees` WHERE (`uleft` = '{$currentUser}' OR `uright` = '{$currentUser}') LIMIT 1")[0];

		if (!$tree)
		{
			$continue = FALSE;
			break;
		} else
		{
//		    if ($index == 1)
//            {
//                $actualUser = User::find_by_id($currentUser);
//                $enroller = User::find_by_id($actualUser->enroller);
//
//                if (!verifyIfEnrollerCanGainPointsIndication($enroller, 0))
//                {
//                    $currentUser = $tree->user_id;
//                    if (!$currentUser)
//                    {
//                        $continue = FALSE;
//                        break;
//                    }
//                    $index++;
//                    continue;
//                }
//            }

			$newUser = User::find_by_id($tree->user_id);

			if ($newUser->id == $enroller->id && $index == 1)
            {
                //Verificar que no reciba puntos si la cuenta de afiliado ($currentUser)
                //no sea la primera
                log_message('error', "(update_points) currentUser: {$newUser->id} is enroller and NOT GAIN POINTS | i: {$index}");
                $currentUser = $tree->user_id;

                if (!$currentUser)
                {
                    $continue = FALSE;
                    break;
                }
                $index++;
                continue;
            }

			if ($ped->plan_id > 1/* && $index > 1*/)
            {
                if ($tree->uleft == $currentUser)
                    $newUser->pleft += $points;
                elseif ($tree->uright == $currentUser)
                    $newUser->pright += $points;

                $newUser->save();
                log_message('error', "(update_points) currentUser: {$newUser->id} + {$points} points. | i: {$index}");

//                if (false && $index == 1) log_message('error', "(update_points) currentUser: {$newUser->id} not gain points. | i: {$index}");
//                else log_message('error', "(update_points) currentUser: {$newUser->id} + {$points} points. | i: {$index}");
            }


            $currentUser = $tree->user_id;
            if (!$currentUser)
            {
                $continue = FALSE;
                break;
            }

            $index++;
		}
	}
}

function verifyIfEnrollerCanGainPointsIndication($user, $level)
{
    $direction = null;
    $canGainBonus = true;

    log_message('error', "x ");

    return $canGainBonus;

//    if (Binarytree::findByLeftSide($user->id)[0] !== null) $direction = 'uleft';
//    if (Binarytree::findByRightSide($user->id)[0] !== null) $direction = 'uright';
//
//    $affiliate = Binarytree::find_by_sql("SELECT * FROM `binarytrees` WHERE `user_id` = {$user->id} LIMIT 1")[0];
//
//    if ($direction !== null && $affiliate !== null)
//    {
//        if ($affiliate->{$direction} != 0) $canGainBonus = false;
//    }
//
//    log_message('error', " -> (verifyIfEnrollerCanGainPointsIndication) direction: {$direction} | canGainBonus = " . (int)$canGainBonus);
//
//    return $canGainBonus;
}
