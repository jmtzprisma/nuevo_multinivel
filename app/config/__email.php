<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

$config = [
    'protocol' => 'smtp',
    'smtp_host' => 'smtp.hostinger.co',
    'smtp_port' => 587,
    'smtp_user' => 'support@toeibc.com',
    'smtp_pass' => 'toe12345678',

//    'smtp_crypto' => 'ssl',
    'mailtype' => 'html',
    'smtp_timeout' => '4',
    'charset' => 'utf-8',
    'wordwrap' => true,
    'validation' => true,
    'crlf' => "\r\n",
    'newline' => "\r\n",

    'useragent' => 'CodeIgniter'
];