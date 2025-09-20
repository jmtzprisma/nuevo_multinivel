<?php
use App\Libraries\Datatables;

class Packages extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->admin)
            redirect('admin/login');

        $this->params['module_name'] = 'Planes';
        $this->breadcrumbs->push($this->params['module_name'], '/admin/package');
    }
    public function index()
    {
        redirect('admin/packages/create');
    }

    public function create()
    {
        if ($this->input->post())
        {
            $data = $this->input->post();
            if (empty($data['nombre']))
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o nombre!'));
            elseif (empty($data['valor']))
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha a valor!'));
            elseif (empty($data['punto']))
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o punto!'));
            elseif (empty($data['porcentaje']))
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha o porcentaje!'));
            else
            {
                if (Package::create($data))
                    $this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Paquete adicionado!'));
                else
                    $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Algum problema ocorreu!'));

                redirect('admin/packages');

                exit;
            }
        }

        $this->params['page_name'] = 'Novo Paquete';
        $this->breadcrumbs->push($this->params['page_name'], '/admin/package/create');
        $this->content_view	= 'admin/package/create';
    }
}