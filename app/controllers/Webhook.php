<?php
/**
 * Created by PhpStorm.
 * User: kawaii
 * Date: 05/09/2019
 * Time: 04:01 PM
 */

class Webhook extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function block_io()
    {
        $post = $this->security->xss_clean($this->input->raw_input_stream);
        log_message('error', $post);
        $post = json_decode($post);

        try {
//            if($post->type == 'new-transactions')
            if($post->type == 'address')
            {
                $this->handleBlockIoRequest($post);
            }
        } catch (Exception $e) {
            log_message('error', "Block Io Webhook Error: " . $e->getMessage());
        }

        $this->output->set_header('HTTP/1.0 200 OK');
    }

    private function handleBlockIoRequest($post)
    {
        /** @var Invoice $invoice */
        $invoice = Invoice::find_by_bitcoin_address($post->data->address);
        $data = $post->data;

        if (null === $invoice)
            throw new Exception("Invoice with address {$data->address} not exists");

        if ($invoice->isOpen() && $data->confirmations >= 1)
        {
            $btcRequired = ((float) $invoice->btc_required) * 0.98;

            if ($data->amount_received >= $btcRequired)
            {
                $invoice->btc_paid = $data->amount_received;
                $invoice->btc_payment_id = $data->txid;
                $invoice->status_btc = 'paid';
                $invoice->save();

                $this->load->helper('invoice_paid');
                $payment_method = 'bitcoin';
                invoice_paid($invoice->id, $payment_method);
                throw new Exception("El invoice #{$invoice->id} se ha pagado con éxito. -- {$data->amount_received}/{$btcRequired}");
            }

            throw new Exception("Esperando la confirmación de pago ({$data->confirmations}/1) -- {$data->amount_received}/{$btcRequired}");
        }

        /*
        if ($invoice->isOpen() && $data->confirmations >= 3)
        {

            $model = new \App\Libraries\BlockIoGateway();

            $response = $model->getAddressBalanceData($invoice->bitcoin_address);
            log_message('error', json_encode($response));
            $availableBalance = $response->data->available_balance;

            if ($response->status == 'success' && $availableBalance >= $invoice->btc_required)
            {
                $invoice->btc_paid = $availableBalance;
                $invoice->btc_payment_id = $data->txid;
                $invoice->status_btc = 'paid';
                $invoice->save();

                $this->load->helper('invoice_paid');
                $payment_method = 'bitcoin';
                invoice_paid($invoice->id, $payment_method);
                throw new Exception("El invoice #{$invoice->id} se ha pagado con éxito.");
            }

            throw new Exception("Esperando la comfirmación de pago ({$data->confirmations}/3) -- {$availableBalance}/{$invoice->btc_required}");
        }
        */

        throw new Exception("Nothing Business Logic");
    }

    public function blockio_ip_echo()
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://block.io/ip_echo');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        $dataV4 = curl_exec($ch);
        curl_close($ch);


        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://block.io/ip_echo');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V6);
        $dataV6 = curl_exec($ch);
        curl_close($ch);

        echo '<pre>';
        var_dump([$dataV4, $dataV6]);
        echo '</pre>';
    }
}
