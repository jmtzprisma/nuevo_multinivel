<?php
/**
 * Project:    mmn.dev
 * File:       Invoice.php
 * Author:     Felipe Medeiros
 * Createt at: 09/06/2016 - 02:41
 *
 * @property $id
 * @property $user_id
 * @property $type
 * @property $date
 * @property $due_date
 * @property $sum
 * @property $status
 * @property $payment_date
 * @property $payment_method
 * @property $notes
 * @property $plan_id
 * @property $discount
 * @property $avatar_id
 * @property $btc_required
 * @property $btc_paid
 * @property $btc_payment_id
 * @property $status_btc
 * @property $last_att
 * @property $last_editor
 * @property $days
 *
 * @property $bitcoin_label
 * @property $bitcoin_address
 * @property $blockio_notification_id
 */
class Invoice extends ActiveRecord\Model
{
	static $belongs_to = array(
		array('user')
	);
	static $has_many = array(
		array("invoices_items")
	);

	public function isOpen()
    {
        return $this->status == 'open';
    }

    public function isPaid()
    {
        return $this->status == 'paid';
    }

    public static function findAllUpgradeUnpaidForUser($userId)
    {
        return static::all(['conditions' => [
            'user_id = ? AND type = ? AND status = ?', $userId, 'upgrade', 'open'
        ]]);
    }
}