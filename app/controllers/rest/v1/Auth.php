<?php
/**
 * Created by PhpStorm.
 * User: kawaii
 * Date: 14/09/2019
 * Time: 11:38 PM
 */

class Auth extends \App\Core\RestController
{
    /** @var Setting $settings  */
    protected $settings;

    public function __construct()
    {
        parent::__construct();

        $this->settings = Setting::first();
    }

    public function login_post()
    {
        $email = $this->post('email');
        $password = $this->post('password');
        $response = ['status' => false];

        if (empty($email) || empty($password))
            $response['message'] = __('auth_fill_all_fields');
        elseif ($this->settings->lock_login == 'Y')
            $response['message'] = __('auth_access_closed');
        elseif ($this->settings->maintenance == 'Y')
            $response['message'] = __('auth_under_maintenance');
        elseif (!($user = User::find(['conditions' => ['email = ?', $email]])))
            $response['message'] = __('auth_invalid_fields_1');
        elseif (!password_verify($password, $user->password))
            $response['message'] = __('auth_invalid_fields_2');
        elseif ($user->banned == 'Y')
            $response['message'] = __('auth_account_locked');
        else
        {
            /** @var User $user*/
            $user->last_login = date("Y-m-d H:i:s");
            $user->save();
            /** @var Plan $plan */
            $plan = Plan::find($user->address_district);

            $response['status'] = true;
            $response['message'] = __('welcome') . " {$user->firstname}!";

            $auth = new \App\Libraries\AuthorizationToken();
            $response['token_data'] = $auth->generateToken([
                'id' => $user->id,
                'email' => $user->email,
                'time' => time(),
            ]);
            $response['user_data'] = [
                'id' => $user->id,
                'plan_id' => (int) $user->address_district,
                'bonus_per_second' => ((float) $plan->value) / 86400,
                'name' => $user->firstname,
                'initial_balance' => $user->ganhos,
            ];
        }

        $this->response($response, REST_Controller::HTTP_OK);
    }

    public function test_get()
    {
        $this->response(['data' => 'bb'], REST_Controller::HTTP_OK);
    }
}