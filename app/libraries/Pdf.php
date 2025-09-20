<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

use Dompdf\Dompdf;

class Pdf extends Dompdf
{
    public function __construct()
    {
        parent::__construct();
    }

    public function printContract(User $user)
    {
        $data = [
            'investor' => (object)[
                'name' => $user->firstname,
                'country' => Countrie::find_by_code($user->country)->name,
                'civil_status' => '',
                'profession' => '',
                'address' => $user->address_district,
                'address_num' => $user->address_number,
                'address_complemento' => $user->address_complement,
                'address_bairro' => $user->address_street,
                'city' => $user->address_city,
                'region' => $user->address_state,
                'bitcoin_address' => $user->getBitcoinAddressDecrypt(),
                'pacote' => Plan::find_by_id($user->address_district)->name,
                'cedula_identidade' => $user->cpf,
                'cnpj' => '',
            ],
            'founder_a' => (object)[
                'name' => '',
                'country' => '',
                'civil_status' => '',
                'profession' => '',
                'address' => '',
                'address_num' => '',
                'address_complemento' => '',
                'address_bairro' => '',
                'city' => '',
                'region' => '',
                'cedula_identidade' => '',
                'cnpj' => '',
            ],
            'founder_b' => (object)[
                'name' => '',
                'country' => '',
                'civil_status' => '',
                'profession' => '',
                'address' => '',
                'address_num' => '',
                'address_complemento' => '',
                'address_bairro' => '',
                'city' => '',
                'region' => '',
                'cedula_identidade' => '',
                'cnpj' => '',
            ],
            'founder_c' => (object)[
                'name' => '',
                'country' => '',
                'civil_status' => '',
                'profession' => '',
                'address' => '',
                'address_num' => '',
                'address_complemento' => '',
                'address_bairro' => '',
                'city' => '',
                'region' => '',
                'cedula_identidade' => '',
                'cnpj' => '',
            ],
        ];

        $this->loadHtml(get_instance()->load->view('backoffice/settings/contract_sample', $data, true));
        $this->render();
        $this->stream("contract_{$user->id}.pdf", ['Attachment' => 0]);
    }
}