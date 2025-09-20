<?php

/**
 * Class Settings
 *
 * @property Pdf $pdf
 */
class Settings extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->user)
            redirect('backoffice/login');

        $this->params['module_name']    = 'settings';
        $this->breadcrumbs->push($this->params['module_name'], '/backoffice/settings');
		$this->lang->load('message','en');
    }
    public function index()
    {
        redirect('backoffice/settings/profile');
    }
    public function profile()
    {
        if ($this->input->post()) {
            $data = $this->input->post();
            if (!in_array($data['gender'], array('female', 'male')))
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Invalid information!'));
            elseif (empty($data['phone']) && empty($data['mobilephone']))
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'You must provide at least one contact phone number!'));
            else {
                $update = User::find($this->user->id);
                //                $update->gender = $data['gender'];
                //                $update->phone = $data['phone'];
                //                $update->mobilephone = $data['mobilephone'];
                $update->cpf = $data['cpf'];
                $update->save();
                $this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Information changed successfully!'));
            }
            redirect('backoffice/settings/profile');
            exit;
        }

        $this->params['page_name']    = 'Profile';
        $this->breadcrumbs->push($this->params['page_name'], '/backoffice/settings/profile');
        $this->content_view                = 'backoffice/settings/profile';

        $this->params['sponsor']        = User::find_by_id($this->user->enroller);
    }
    public function address()
    {
        if ($this->input->post()) {
            $data = $this->input->post();
            if (empty($data['address_zip']) || empty($data['address_street']) || empty($data['address_number']) || empty($data['address_district']) || empty($data['address_city']) || empty($data['address_state'])  || empty($data['country']))
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha todos os campos!'));
            elseif (Countrie::count(array('conditions' => array('code = ?', $data['country']))) != 1)
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Pais inexistente!'));
            else {
                $update = User::find($this->user->id);
                foreach ($data as $key => $value)
                    $update->{$key} = $value;;
                $update->save();
                $this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Information changed successfully!'));
            }
            redirect('backoffice/settings/address');
            exit;
        }
        $this->params['page_name']    = 'Endereço';
        $this->breadcrumbs->push($this->params['page_name'], '/backoffice/settings/address');
        $this->content_view                = 'backoffice/settings/address';

        $query = Countrie::all(['order' => 'name asc']);
        $loadinfo = array();
        foreach ($query as $row) {
            $code = $row->code;
            $loadinfo[$code] = $row->name;
        }

        $this->params['options'] = $loadinfo;
    }
    public function bank()
    {
        if ($this->input->post()) {
            $data = $this->input->post();
            if (empty($data['bank_code']) || empty($data['bank_agency']) || !isset($data['bank_agency_digit']) || empty($data['bank_account']) || !isset($data['bank_account_digit']))
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Preencha todos os campos!'));
            elseif (!in_array($data['bank_account_type'], array('corrente', 'poupanca')))
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Tipo de conta invalido!'));
            else {
                $update = User::find($this->user->id);
                foreach ($data as $key => $value)
                    $update->{$key} = $value;
                $update->save();
                $this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Informações alteradas com sucesso!'));
            }
            redirect('backoffice/settings/bank');
            exit;
        }

        $this->params['page_name'] = 'Conta bancária';
        $this->breadcrumbs->push($this->params['page_name'], '/backoffice/settings/bank');

        $this->params['banks'] = Bank::all(array('order' => 'code asc'));
        $this->content_view = 'backoffice/settings/bank';
    }

    public function password()
    {
        if ($this->input->post()) {
            $data = $this->input->post();
            //            if ($data['password'] != $this->encrypt->decode($this->user->password))
            if (!password_verify($data['password'], $this->user->password))
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => '¡La contraseña actual no coincide!'));
            elseif ($data['password'] == $data['new_password'])
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'La nueva contraseña debe ser diferente a la actual!'));
            elseif ($data['new_password'] != $data['confirm_new_password'])
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Las contraseñas no coinciden!'));
            elseif (strlen($data['new_password']) < 6)
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => '¡La nueva contraseña debe tener al menos 6 caracteres!'));
            else {
                $update = User::find($this->user->id);
                //                $update->password = $this->encrypt->encode($data['new_password']);
                $update->password = password_hash($data['new_password'], PASSWORD_BCRYPT);
                $update->save();

                
                /**
                 * Email de actualiza contraseña
                 */
                    $parse_data = array(
                        'icon_logo' 			=> base_url('assets/templates/icon_progresses.png?v1'),
                        'logo' 					=> base_url('assets/templates/progresses.png'),
                        'text_title' 			=> 'Has cambiado tu contraseña',
						'name_user' 			=> (strtoupper($update->firstname) . ' <span style="color: #3366FF;">[' . strtoupper($update->lastname) . ']</span>'),
                        'iniciar_sesion' 		=> __('iniciar_sesion'),
                        'link_iniciar_sesion'	=> base_url('backoffice/login'),
                        'company'				=> $this->settings->company_name,
                    );
                    $email_html = read_file(APPPATH . 'views/templates/email_actualiza_pass.html');
                    $this->sendEmailSystem($update->email, 'Has cambiado tu contraseña', $email_html, $parse_data);
                /**
                 * Email de actualiza contraseña
                 */
                
                $this->session->set_flashdata('message', array('type' => 'success', 'text' => '¡Tu contraseña fue actualizada correctamente!'));
            }
            redirect('backoffice/Wallet');
            exit;
        }

        redirect('backoffice/Wallet');
        exit;
        // $this->params['page_name'] = 'CHANGE PASSWORD';
        // $this->breadcrumbs->push($this->params['page_name'], '/backoffice/settings/password');
        // $this->content_view = 'backoffice/settings/password';
    }

    public function link()
    {
        if ($this->input->post()) {
            $data = $this->input->post();
            if (empty($data['link']))
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Fill out all the fields!'));
            elseif (strlen($data['link']) < 3 || strlen($data['link']) > 15)
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'The link must be between 3 and 15 characters long!'));
            elseif (!preg_match("/^[a-z0-9-_]+$/", $data['link']))
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'You can not use special characters!'));
            elseif (User::count(array('conditions' => array('link = ?', $data['link']))) != 0)
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'This link is already in use by someone else!'));
            elseif ($this->user->link != '')
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'You have already defined your link!'));
            else {
                $update = User::find($this->user->id);
                $update->link = $data['link'];
                $update->save();
                $this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Your referral link has been updated!'));
            }
            redirect('backoffice/settings/link');
            exit;
        }
        $this->params['page_name'] = 'Display link';
        $this->breadcrumbs->push($this->params['page_name'], '/backoffice/settings/link');
        $this->content_view = 'backoffice/settings/link';
    }
    public function bitcoin()
    {
        if ($this->input->post()) {
            $data = $this->input->post();

            if ($this->session->userdata('settings_verification_code') != sha1($data['verification_code'])) {
                $this->session->set_flashdata('message', ['type' => 'error', 'text' => "Código de verificação ({$data['verification_code']}) incorreto"]);
                redirect('backoffice/settings/bitcoin');
                exit;
            }

            /** @var User $update */
            $update = User::find($this->user->id);

            if (null === $update->bitcoin_address_last_update) $update->bitcoin_address_last_update = DateTime::createFromFormat('d-m-Y', '01-01-2000');
            $update->bitcoin_address_last_update->modify('+7 days');

            if (time() < $update->bitcoin_address_last_update->getTimestamp()) {
                $this->session->set_flashdata('message', ['type' => 'error', 'text' => 'You need to wait 7 days until change your address!']);
            } else {
                $update->bitcoin_address = $this->encryption->encrypt($data['bitcoin_address']);
                $update->bitcoin_address_last_update = new DateTime();
                $update->save();
                $this->session->set_flashdata('message', ['type' => 'success', 'text' => 'Information changed successfully!']);

                redirect('backoffice/settings/bitcoin');
                exit;
            }
        }

        $this->params['page_name'] = 'wallet bitcoin';
        $this->breadcrumbs->push($this->params['page_name'], '/backoffice/settings/bitcoin');
        $this->content_view = 'backoffice/settings/bitcoin';
    }
    public function avatar()
    {
        if ($this->input->post()) {
            $data = $this->input->post();
            if (empty($data['avatar']))
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Escolha um avatar!'));
            elseif (!($avatar = Avataravaible::find_by_id($data['avatar'])))
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Este avatar não existe!'));
            elseif (($avatar->geral == 'N') and (Avatar::count(array('conditions' => array('avatar_id = ? and user_id = ?', $data['avatar'], $this->user->id))) != 1))
                $this->session->set_flashdata('message', array('type' => 'error', 'text' => 'Você não possui este avatar!'));
            else {
                $update = User::find($this->user->id);
                $update->avatar = $data['avatar'];
                $update->save();
                $this->session->set_flashdata('message', array('type' => 'success', 'text' => 'Avatar alterado com sucesso!'));
            }
            redirect('backoffice/settings/avatar');
            exit;
        }

        $this->params['avatarsavaible'] = Avataravaible::all(array('conditions' => array('geral = ?', 'Y')));
        $this->params['avatars'] = Avatar::all(array('conditions' => array('user_id = ?', $this->user->id)));
        $this->params['page_name'] = 'Avatar';
        $this->breadcrumbs->push($this->params['page_name'], '/backoffice/settings/avatar');
        $this->content_view = 'backoffice/settings/avatar';
    }

    public function print_contract()
    {
        $this->load->library('pdf');
        $this->pdf->printContract($this->user);
    }

    public function generate_verification_code()
    {
        $this->load->library('parser');

        $this->email->from($this->settings->company_email, $this->settings->company_name);
        $this->email->reply_to($this->settings->company_email, $this->settings->company_name);
        $this->email->to($this->user->email);
        $this->email->subject(__('bitcoin_address_email_verification_title'));

        $this->load->helper('string');
        $verificationCode = random_string('alnum', 30);

        $parse_data = array(
            'text_title' => __('ewallet_withdrawal_email_verification_title'),
            'text_hello' => __('ewallet_withdrawal_email_verification_hello'),
            'text_your_code' => __('ewallet_withdrawal_email_verification_your_code'),
            'text_regards' => __('ewallet_withdrawal_email_verification_regards'),

            'verification_code'    => $verificationCode,
            'logo'        => $this->settings->company_name,
            'logo_dark'    => $this->settings->company_name,
            'company'    => $this->settings->company_name
        );
        $email = read_file(APPPATH . 'views/templates/email_withdrawal_verification_code.html');
        $this->email->message($this->parser->parse_string($email, $parse_data));
        $this->email->send();

        $this->session->set_userdata('settings_verification_code', sha1($verificationCode));
        log_message('error', 'mmmty@95 => ' . $verificationCode);

        exit(json_encode(['status' => true]));
    }

    public function verify_code($code)
    {
        exit(json_encode([
            'status' => $this->session->userdata('settings_verification_code') == sha1($code)
        ]));
    }
}
