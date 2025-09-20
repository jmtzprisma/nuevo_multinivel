<?php
namespace App\Libraries;

/**
 * Class BlockIoGateway
 * @package App\Libraries
 *
 * PIN:                 65732qwe2in
 * Bitcoin API Key:     423a-78c7-040f-0f87
 *
 * @todo Add The next SQL Query
 *      ALTER TABLE `invoices` ADD COLUMN `bitcoin_label` LONGTEXT NOT NULL DEFAULT '';
 *      ALTER TABLE `invoices` ADD COLUMN `bitcoin_address` LONGTEXT NOT NULL DEFAULT '';
 *      ALTER TABLE `invoices` ADD COLUMN `blockio_notification_id` LONGTEXT NOT NULL DEFAULT '';
 */
class BlockIoGateway
{
    const BITCOIN_API_KEY = '3b60-ce15-e4bb-fa9d';
    const BITCOIN_PIN = 'masteradmin2000';
//    const BITCOIN_API_KEY = '9bdd-2e34-22fa-767f';
//    const BITCOIN_PIN = '65732qwe2in';

    private $model;

    public function __construct()
    {
        $this->model = new \BlockIo(static::BITCOIN_API_KEY, static::BITCOIN_PIN, 2);
    }

    public function getAddressForPaymentFromInvoice(\Invoice &$invoice)
    {
        if ($invoice->bitcoin_address == '')
        {
            $addressInfo = $this->newAddressInfo('invoice_' . sprintf('%08d', $invoice->id));
            $invoice->bitcoin_label = $addressInfo->data->label;
            $invoice->bitcoin_address = $addressInfo->data->address;

            $data = $this->createNotificationForAddress($invoice->bitcoin_address);
            $invoice->blockio_notification_id = $data->notification_id;
            log_message('error', json_encode($data));

            $invoice->save();
        }

//        $aaa = $this->createNotificationForAddress($invoice->bitcoin_address);
//        log_message('error', json_encode($aaa));

        return $invoice->bitcoin_address;
    }

    public function newAddressInfo(string $label)
    {
        return $this->model->get_new_address(['label' => $label]);
    }

    public function createNotificationForAddress(string $address)
    {
        return $this->model->create_notification([
            'type' => 'address',
            'address' => $address,
            'url' => base_url('webhook/block_io')
        ]);
    }

    public function getAddressBalanceData(string $address)
    {
        return $this->model->get_address_balance(['addresses' => $address]);
    }
}