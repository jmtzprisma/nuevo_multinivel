<?php
/**
 * Created by PhpStorm.
 * User: kawaii
 * Date: 19/08/2019
 * Time: 07:40 PM
 */

class CareerRequest extends ActiveRecord\Model
{
    public static function createNew($userId, $id)
    {
        $award = (new Career_plan)->find($id);

        $data = [
            'user_id' => $userId,
            'code' => $id,
            'date' => date('Y-m-d H:i:s'),
            'description' => $award[3],
            'value' => $award[2],
            'status' => 0,
        ];

        return static::create($data);
    }
}