<?php



class Invoices extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->user)
			redirect('backoffice/login');

		$this->params['module_name']	= 'Invoices';
		$this->breadcrumbs->push($this->params['module_name'], '/backoffice/invoices');
	}	
	public function index() { redirect('backoffice/invoices/all'); }

	public function all($filter = FALSE)
	{

		$this->params['page_name']	= 'Invoices';
		$this->breadcrumbs->push($this->params['page_name'], '/backoffice/invoices/all');

		$this->params['invoices'] = Invoice::all(array('conditions' => array('user_id = ?', $this->user->id)));
		$this->content_view = 'backoffice/invoices/all';
	}

    public function voucher($invoiceId)
    {
        $config['upload_path']   = './assets/uploads/';
        $config['allowed_types'] = 'jpg|png|pdf';
        $this->load->library('upload', $config);
        $upload =& get_instance()->upload;

        if (!$upload->do_upload('document'))
        {
            echo '<pre>';
            var_dump($upload->error_msg);
            echo '</pre>';
            set_flashdata('career_alert', __('Error occurred while saving file, try again later.'), 'danger');
            redirect('backoffice/invoices/view/' . $invoiceId);
            return;
        }

        $upload_data = $this->upload->data();
        $fileName = $upload_data['file_name'];

        Comprovant::create(
            [
                'invoice_id' => $invoiceId,
                'filename' => $fileName,
                'filename_original' => $fileName,
                'date' => date('Y-m-d H:i:s'),
            ]
        );

        set_flashdata('career_alert', __('Saved'), 'success');

        redirect('backoffice/invoices/view/' . $invoiceId);
    }

	public function view($id = false)
    {
        if (!is_numeric($id) || Invoice::count(array('conditions' => array('id = ? and user_id = ?', $id, $this->user->id))) != 1)
            redirect('backoffice/invoices');

        $invoice	 = Invoice::find(array('conditions' => array('id = ? and user_id = ?', $id, $this->user->id)));
        $this->params['invoice'] = $invoice;

        $user		 = User::find(array('conditions' => array('id = ?', $invoice->user_id)));
        $this->params['user'] = $user;

        $comprovant = Comprovant::all(array('conditions' => array('invoice_id = ?', $invoice->id)));
        $cotacao = file_get_contents('https://blockchain.info/tobtc?currency=USD&value='. $invoice->sum);

        $invoice->payment_method = 'USDT';
        $invoice->btc_required = $cotacao;
        $invoice->save();

     //   $gateway = new \App\Libraries\BlockIoGateway();
      //  $address = $gateway->getAddressForPaymentFromInvoice($invoice);

        // --------------------------------------------------------------------

      //  $this->params['bitcoin_address'] = ['address' => $address];
    $this->params['comprovants'] = $comprovant;

        $this->params['page_name']	= 'View invoice';
        $this->breadcrumbs->push('Fatura Nº' . $invoice->id, '/backoffice/invoices/view/' . $invoice->id);

        $this->content_view = 'backoffice/invoices/view';
    }

	public function view_old($id = FALSE)
	{
		if (!is_numeric($id) || Invoice::count(array('conditions' => array('id = ? and user_id = ?', $id, $this->user->id))) != 1)
			redirect('backoffice/invoices');

		$invoice	 = Invoice::find(array('conditions' => array('id = ? and user_id = ?', $id, $this->user->id)));
		$this->params['invoice'] = $invoice;

		$user		 = User::find(array('conditions' => array('id = ?', $invoice->user_id)));
		$this->params['user'] = $user;
		
		$comprovant = Comprovant::all(array('conditions' => array('invoice_id = ?', $invoice->id)));
		
		$cotacao = file_get_contents('https://blockchain.info/tobtc?currency=USD&value='. $invoice->sum);
		
		$invoice->payment_method = 'bitcoin';
		$invoice->btc_required = $cotacao;
		$invoice->save();
		
		$post = [
            'coin' => 'btc',
            'email' => $user->email,
            'amount' => $cotacao,
            'type'  => 'invoice',
			'order_id' => $invoice->id,
			'callback' => base_url()."callback/bitcoin"
        ];

        $request_headers = array();
        $request_headers[] = 'Authorization: TOKEN 8f2caa73cf3102f11434146bfae2c675';

        $ch = curl_init('https://hiperpay.io/gateway/create');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $request_headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
        $response = curl_exec($ch);
        curl_close($ch);
		//var_dump($user);
		
		$result = json_decode($response, true);

		$this->params['bitcoin_address'] = $result;
		$this->params['comprovants'] = $comprovant;

		$this->params['page_name']	= 'View invoice';
		$this->breadcrumbs->push('Fatura Nº' . $invoice->id, '/backoffice/invoices/view/' . $invoice->id);

		$this->content_view = 'backoffice/invoices/view';
	}
}