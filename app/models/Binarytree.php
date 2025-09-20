<?php
/**
 * Project:    mmn.dev
 * File:       Binarytree.php
 * Author:     Felipe Medeiros
 * Createt at: 09/06/2016 - 06:43
 */
class Binarytree extends ActiveRecord\Model
{
    public static function findByLeftSide($userId)
    {
        return self::find_by_sql("SELECT * FROM `binarytrees` WHERE `uleft` = {$userId} LIMIT 1");
    }
    public static function findByRightSide($userId)
    {
        return self::find_by_sql("SELECT * FROM `binarytrees` WHERE `uright` = {$userId} LIMIT 1");
    }

    public static function findSponsorWithAnySide($userId)
    {
        return static::find_by_sql("SELECT * FROM `binarytrees` WHERE `uleft` = {$userId} OR `uright` = {$userId}");
    }
}