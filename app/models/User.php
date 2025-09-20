<?php

use App\Services\RefreshPlan;

/**
 * Project:    mmn.dev
 * File:       User.php
 * Author:     Felipe Medeiros
 * Created at: 09/06/2016 - 06:43
 *
 * @method static find_by_email(string $email)
 *
 * @property $id;
 * @property $email;
 * @property $password;
 * @property $status;
 * @property $banned;
 * @property $firstname;
 * @property $lastname;
 * @property $birthday;
 * @property $cpf;
 * @property $gender;
 * @property $address_zip;
 * @property $address_street;
 * @property $address_number;
 * @property $address_complement;
 * @property $address_district;
 * @property $address_city;
 * @property $address_state;
 * @property $phone;
 * @property $mobilephone;
 * @property $create_date;
 * @property $last_activity;
 * @property $last_login;
 * @property $balance;
 * @property $balance_reserved;
 * @property $balance_special;
 * @property $pacpoints;
 * @property $enroller;
 * @property $link;
 * @property $bank_code;
 * @property $bank_account;
 * @property $bank_account_digit;
 * @property $bank_agency;
 * @property $bank_agency_digit;
 * @property $bank_account_type;
 * @property $bitcoin_address;
 * @property $token_forgot;
 * @property $token_forgot_timestamp;
 * @property $avatar;
 * @property $theme;
 * @property $first_recharge;
 * @property $ban_description;
 * @property $last_buy;
 * @property $month_validate;
 * @property $country;
 * @property $ganhos;
 * @property $teto;
 * @property $position;
 * @property $pleft;
 * @property $pright;
 * @property $qualification;
 * @property $control;
 * @property $pago;
 * @property $power_last_update;
 * @property $career_bonus
 * @property $bitcoin_address_last_update
 *
 *          ALTER TABLE `users` ADD COLUMN `bitcoin_address_last_update` datetime NOT NULL DEFAULT 0;
 *          ALTER TABLE `users` MODIFY `bitcoin_address` LONGTEXT;
 *
 * @method static find_by_id($user_id);
 *
 * @property int $acm_daily
 * @property int $acm_daily_limit
 * @property int $need_refresh_plan
 *
 */
class User extends ActiveRecord\Model
{
	static $belongs_to	= [
		['sponsor', 'foreign_key' => 'enroller', 'class_name' => 'User']
	];

    /**
     * @var null|RefreshPlan
     */
    private $refreshPlan = null;

	public function isActive()
    {
        return $this->status == 'active';
    }

    public function getBitcoinAddressDecrypt()
    {
        return get_instance()->encryption->decrypt($this->bitcoin_address);
    }

    /**
     * Run this query:
     *      ALTER TABLE `users` ADD COLUMN `career_bonus` INT NOT NULL DEFAULT 0;
     */

    /**
     * @return void
     */
    public function checkIfNeedUpgradePlan(): void
    {
        $refreshPlan = $this->getRefreshPlan();

        if ($refreshPlan->isNeedRefresh()) {
            $this->status = 'inactive';
            $this->save();
        }
    }

    /**
     * @return RefreshPlan|null
     */
    public function getRefreshPlan(): ?RefreshPlan
    {
        if (null === $this->refreshPlan) {
            $this->refreshPlan = RefreshPlan::fromUser($this);
        }

        return $this->refreshPlan;
    }
}