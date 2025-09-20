<?php
/**
 * Project:    mmn.dev
 * File:       MY_Controller.php
 * Author:     Felipe Medeiros
 * Createt at: 26/05/2016 - 23:58
 */
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class MY_Controller
 *
 * @property Breadcrumbs $breadcrumbs
 * @property User $user
 */
class MY_Controller extends CI_Controller
{
	/**
	 * Theme functionality
	 * @var bool|string
	 */
	protected	$theme_view		= FALSE,
				$content_view	= FALSE,
				$params			= [];

	/**
	 * Global vars
	 * @var bool
	 */
	public	$settings	= FALSE,
			$admin		= FALSE,
			$user		= FALSE;
	
	/**
	 * MY_Controller constructor.
	 */
	public function __construct()
	{
		parent::__construct();

		# Load settings
		$this->settings = Setting::first();
		if($this->settings->maintenance == 'Y' AND $this->session->userdata('user')){ $this->session->unset_userdata('user'); }
		if ($this->uri->segment(1) == 'admin')
		{
			$this->theme_view	= 'admin/theme/application';
			$this->admin		= $this->session->userdata('admin') ? Admin::find_by_id($this->session->userdata('admin')) : FALSE;
			$this->contcomu 	= $this->session->userdata('admin') ? Announcement::count() : FALSE; 
			$this->saquesopen 	= $this->session->userdata('admin') ? Withdrawal::find_by_sql("SELECT count(`id`) AS `sum` FROM `withdrawals` WHERE `status` = 'open'")[0]->sum : FALSE;

			$this->breadcrumbs->push('<i class="icon-home4 position-left"></i>', '/admin');
		}
		elseif ($this->uri->segment(1) == 'backoffice')
		{
			$this->theme_view	= 'backoffice/theme/new_application';
			$this->user			= $this->session->userdata('user') ? User::find_by_id($this->session->userdata('user')) : FALSE;
			$this->contcomu 	= $this->session->userdata('user') ? Announcement::count() : FALSE; 

			$this->breadcrumbs->push('<i class="icon-home4 position-left"></i>', '/backoffice');
		}

        $this->email->set_mailtype('html');
        $this->email->charset = 'utf-8';

        $this->settings->analytics_page_views += rand(0, 1);
        $this->settings->analytics_site_visitors += rand(0, 1);
        $this->settings->analytics_total_cliks += rand(0, 2);
        $this->settings->save();

//		$this->config->load('email', true);
//		$this->email->initialize($this->config->item('email'));
	}

	/**
	 * @param $output
	 */
	public function _output($output)
	{
		# Set the default content view
		if($this->content_view !== FALSE && empty($this->content_view))
			$this->content_view = $this->router->class . '/' . $this->router->method;

		# Render the content view
		$this->params['yield'] = file_exists(APPPATH . 'views/' . $this->content_view . EXT) ? $this->load->view($this->content_view, $this->params, TRUE) : FALSE;

		# Render the theme
		if($this->theme_view)
			echo $this->load->view($this->theme_view, $this->params, TRUE);
		else 
			echo $this->params['yield'];
		
		echo $output;
	}

	protected function setModuleName($name)
    {
        $this->params['module_name'] = $name;
        return $this;
    }

    protected function setPageName($name)
    {
        $this->params['page_name'] = $name;
        return $this;
    }

    protected function setContentView($view)
    {
        $this->content_view	= $view;
        return $this;
    }

	protected function sendEmailSystem($to_email, $subject, $email_html, $parse_data, $bcc = false)
	{
		$settings = Setting::first();
		$config = array();
		//$config['protocol'] = 'smtp';
		$config['smtp_host'] = 'smtp.hostinger.com';
		$config['smtp_user'] = 'notificaciones@progresses.es';
		$config['smtp_pass'] = '8kAXoMMm$';
		$config['smtp_port'] = 465;
		$config['smtp_crypto'] = 'tls';

		
		$this->load->library('email');
		$this->email->initialize($config);

		# Enviar email com nova senha
		$this->load->library('parser');
		$this->email->from($settings->company_email, $settings->company_name ?? '');
		$this->email->reply_to($settings->company_email, $settings->company_name ?? '');
		$this->email->to($to_email);
		$this->email->subject($subject);

		if($bcc){
			$this->email->bcc('depositos@progresses.es');
			$this->email->bcc('info@progresses.es');
		}

		$message = $this->parser->parse_string($email_html, $parse_data);
		$this->email->message($message);
		$this->email->send();
	}

}
