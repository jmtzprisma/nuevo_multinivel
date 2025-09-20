<?php
class Api extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
	}
	public function cep($cep = FALSE)
	{		
		$return = file_get_contents("http://viacep.com.br/ws/{$cep}/json");
		exit($return);
	}
	public function qrcode($value = FALSE, $amount = FALSE, $size = 8)
	{		
			error_reporting(0);
			header("Content-Type: image/png");

			$this->load->library('ciqrcode');


			$valueok = "bitcoin:".$value."?amount=".$amount."";

			$params['data'] = $valueok;
			$params['size'] = $size;
			$this->ciqrcode->generate($params);
	}

	public function updateThemeValue()
	{
		$userId = $this->input->post('userId');
		$themeId = $this->input->post('themeId');

		$user = User::find_by_id($userId);
		$user->theme = $themeId;
		$user->save();
	}
	
    public function login_post()
    {
        $email = $this->input->post('email');
        $password = $this->input->post('password');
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
            //$plan = Plan::find($user->address_district);

            $response['status'] = true;
            $response['message'] = __('welcome') . " {$user->firstname}!";

            // $auth = new \App\Libraries\AuthorizationToken();
            // // $response['token_data'] = $auth->generateToken([
            // //     'id' => $user->id,
            // //     'email' => $user->email,
            // //     'time' => time(),
            // // ]);
            // $response['user_data'] = $auth->generateToken([
            //     'id' => $user->id,
            //     'email' => $user->email,
            //     'time' => time(),
            //     'phone' => site_url('sponsor/' . (!$user->link ? $user->id : $user->link)),
            //     //'plan_id' => (int) $user->address_district,
            //     //'bonus_per_second' => ((float) $plan->value) / 86400,
            //     'name' => $user->firstname,
            //     //'initial_balance' => $user->ganhos,
            // ]);


            $token = $this->creaJWT($user->id, $user->email);
            $response['user_data'] = [
                'id' => $user->id,
                'email' => $user->email,
                'name' => $user->firstname,
            ];
            $response['access_token'] = $token;
            $response['token_type'] = 'Bearer';
            
        }

		exit(json_encode($response));
        //$this->response($response, REST_Controller::HTTP_OK);
    }

    public function get_user_by_access_token(){
        
        if(isset($_POST['access_token']))
        {
            $jwt = new JWT();
            $jwtSecretKey = "ASDA7ABND47924TY928347560Y6ASD87AS798AD";
        
            $CI =& get_instance();
            $token = $_POST['access_token'];
            if(!empty($token) AND is_string($token) AND !is_array($token))
            {
                try
                {
                    $token_decode = $jwt->decode($token, $jwtSecretKey, 'HS256');
                    
                    $user = User::find($this->encryption->decrypt($token_decode->user_id));
                    
                    
                    $response['result'] = true;
                    $response['id'] = $user->id;

                    $response['name'] = $user->lastname;
                    $response['email'] = $user->email;
                    $response['avatar'] = '';
                    $response['avatar_original'] = '';
                    $response['phone'] = '';
                    exit(json_encode($response));
                }
                catch(\Exception $e) {
                    //return ['status' => FALSE, 'message' => $e->getMessage()];
                    exit(json_encode(['status' => FALSE, 'message' => $e->getMessage()]));
                }
            } else {
                //return ['status' => FALSE, 'message' => 'Token is not defined.'];
                exit(json_encode(['status' => FALSE, 'message' => 'Token is not defined.']));
            }
        }else{
            exit(json_encode(['status' => FALSE, 'message' => 'Send a token']));
        }
    }

    public function creaJWT($user_id, $email)
    {
        //
        $jwt = new JWT();
        $jwtSecretKey = "ASDA7ABND47924TY928347560Y6ASD87AS798AD";
        $data = array(
            'user_id'   => $this->encryption->encrypt($user_id),
            'email'     => $this->encryption->encrypt($email),
            'time'      => $this->encryption->encrypt(strtotime('now')),
        );

        $token = $jwt->encode($data, $jwtSecretKey, 'HS256');
        return $token;
    }

}