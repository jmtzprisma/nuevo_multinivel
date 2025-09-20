<?php

/**
 * Project:    mmn.dev
 * File:       Extract.php
 * Author:     Felipe Medeiros
 * Createt at: 09/06/2016 - 06:43
 */
class Extract extends ActiveRecord\Model
{
    public static function getBalanceByUserId($userId)
    {
        $sql = "SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = '%s' AND `user_id` = '%s' AND `bonus_cod` != 3";

        return static::find_by_sql(sprintf($sql, 'credit', $userId))[0]->value
            - static::find_by_sql(sprintf($sql, 'debit', $userId))[0]->value;

        return static::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'credit' AND  `subtype` != 'recharge' AND `user_id` = '{$userId}' AND `bonus_cod` != 3")[0]->value
        - static::find_by_sql("SELECT SUM(`value`) AS `value` FROM `extracts` WHERE `type` = 'debit' AND `user_id` = '{$userId}' AND `bonus_cod` != 3")[0]->value;
    }

    public static function createForIndicationBonus($userId, $invoiceId, $bonus, $isDirect = true)
    {
        $data = [
            'user_id' => $userId,
            'invoice_id' => $invoiceId,
            'date' => date('Y-m-d H:i:s'),
            'description' => 'Bono Referencia Directa',
            'type' => 'credit',
            'subtype' => 'bonus',
            'value' => number_format($bonus, 2, '.', ''),
            'bonus_cod' => 2,
            'transfer_id' => 0,
            'lottery_id' => 0,
        ];

        if ($isDirect)
        {
            $data['description'] = 'Bono Referencia Directa';
            $data['bonus_cod'] = 1;
        }

        return static::create($data);
    }

    public static function createForDailyProfitBonus($userId, $bonus, $invoice_id)
    {
        $data = [
            'transfer_id' => 0,
            'user_id' => $userId,
            'invoice_id' => $invoice_id,
            'date' => date('Y-m-d H:i:s'),
            'value' => number_format($bonus, 2, '.', ''),
            'description' => 'Pago Diario.',
            'type' => 'credit',
            'bonus_cod' => 3,
            'subtype' => 'payment',
        ];

        return static::create($data);
    }

    public static function createForDailyPatrociBonus($userId, $userReferedId, $bonus, $invoice_id, $invoice_id_rel)
    {
        $data = [
            'transfer_id' => 0,
            'user_id' => $userId,
            'user_refered_id' => $userReferedId,
            'invoice_id' => $invoice_id,
            'invoice_id_rel' => $invoice_id_rel,
            'date' => date('Y-m-d H:i:s'),
            'value' => $bonus,
            'description' => 'Bono por Patrocinicio.',
            'type' => 'credit',
            'bonus_cod' => 3,
            'subtype' => 'bonus',
        ];

        return static::create($data);
    }
    
    public static function createExtract($userId, $type, $value, $description, $invoice_id)
    {
        $data = [
            'user_id' => $userId,
            'type' => $type,
            'value' => $value,
            'description' => $type == 'credit' ? 'Depósito manual.' : $description,
            'description_user' => $description ?? '',
            'date' => date('Y-m-d H:i:s'),
            'bonus_cod' => 3,
            'transfer_id' => 0,
            'invoice_id' => $invoice_id,
            'subtype' => $type == 'credit' ? 'bonus' : 'other',
        ];

        return static::create($data);
    }

    public static function createForBinaryBonus($userId, $bonus, $type = 'credit')
    {
        $data = [
            'user_id' => $userId,
            'date' => date('Y-m-d H:i:s'),
            'value' => $bonus,
            'description' => 'Bonus binário.',
            'type' => $type,
            'bonus_cod' => 5,
            'subtype' => 'bonus',
        ];

        return static::create($data);
    }
}