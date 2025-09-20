<?php
namespace App\Libraries;

use BlockIo;

/**
 * Class BlockIoGateway
 * @package App\Libraries
 *
 * PIN:                 65732qwe2in
 * Bitcoin API Key:     423a-78c7-040f-0f87
 *
 * Transfer bitcoin testnet here: https://bitcoinfaucet.uo1.net/
 *
 * @todo Add The next SQL Query
 *      ALTER TABLE `invoices` ADD COLUMN `bitcoin_label` LONGTEXT NOT NULL DEFAULT '';
 *      ALTER TABLE `invoices` ADD COLUMN `bitcoin_address` LONGTEXT NOT NULL DEFAULT '';
 *      ALTER TABLE `invoices` ADD COLUMN `blockio_notification_id` LONGTEXT NOT NULL DEFAULT '';
 */
class BlockIoGateway
{
    private $model;

    public function __construct()
    {
        get_instance()->load->helper('string');

        $this->model = new BlockIo(
            getenv('BLOCK_IO_BTC_API_KEY'),
            getenv('BLOCK_IO_PIN'),
            2
        );
    }

    public function getAddressForPaymentFromInvoice(\Invoice &$invoice)
    {
        if ($invoice->bitcoin_address == '')
        {
            $label = sprintf(
                '%s_invoice_%s_%s',
                getenv('BLOCK_IO_LABEL_PREFIX'),
                random_string('alnum', 12),
                sprintf('%08d', $invoice->id)
            );
            log_message('error', $label);

            $addressInfo = $this->newAddressInfo($label);
            $invoice->bitcoin_label = $addressInfo->data->label;
            $invoice->bitcoin_address = $addressInfo->data->address;

            log_message('error', json_encode((array)$invoice));

            try {
                $data = $this->createNotificationForAddress($invoice->bitcoin_address);
                log_message('error', json_encode($data));
                $invoice->blockio_notification_id = $data->data->notification_id;
            } catch (\Exception $e) {
                log_message('error', $e);
            }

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