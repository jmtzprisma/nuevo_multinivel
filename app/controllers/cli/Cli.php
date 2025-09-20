<?php

class Cli extends CI_Controller
{
    public function update_invoice($invoiceId, $status = 'open')
    {
        echo 'xd';
//        $this->db->update('invoices', ['status' => $status], ['id' => $invoiceId]);
    }

    public function update_passwords()
    {
        $this->load->helper('string');
        $this->load->database();

        $users = $this->db
            ->where('id =', '4')
//            ->where('id >=', '1')
            ->get('users')
            ->result();

        foreach ($users as $user)
        {
            $str = strtolower(random_string('alnum', 16));
//            $str = '12345';
            $password = password_hash($str, PASSWORD_BCRYPT);
            echo "{$user->email} -> {$str} | {$password}<br>";

            $this->db->where('id', $user->id)->update('users', ['password' => $password]);
        }
    }
}