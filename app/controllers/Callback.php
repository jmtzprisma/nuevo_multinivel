<?php

class Callback extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
	}

	public function bitcoin() { 

		$order_id = $this->input->get_post('order_id');
		$status = $this->input->get_post('status');
		$amount = $this->input->get_post('amount');

		if (empty($order_id))
			exit;
		
		echo 'Pedido #' . $order_id . ' - Status: ' . $status . '<br />';
	
		if (!($invoice = Invoice::find_by_id($order_id)))
			exit('Pedido n existe ou n numerico!');
	
		$invoice = Invoice::find_by_id($order_id);
		$invoice->btc_required		= $amount;
		$invoice->btc_paid			= $amount;
		$invoice->btc_payment_id	= $order_id;
		$invoice->status_btc		= 'paid';
		$invoice->save();

		if($status == '2' && $amount >= $invoice->btc_required && $invoice->status == 'open')
		{
			/* Roda bonus e faz ações que tem que fazer nesse sistema */
			$this->load->helper('invoice_paid');
			$payment_method = 'bitcoin';
			invoice_paid($invoice->id, $payment_method);
			echo 'Pedido liberado com sucesso!';
		}
		
	}
}