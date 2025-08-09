<?php

namespace App\Controllers;

class AuthControl extends BaseController
{
    /*
    * Protected
    */

    /*
    * End Protected
    */

    /*
    * Public
    */

    public function changePassword()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'username' => $this->request->getpost('params')['username'],
            'password' => $this->request->getpost('params')['newBoPass'],
        ];
        $res = $this->AuthModel->updateAuthBackOfficePassword($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
            ]);
        else:
            $errMsg = '';
            if( array_key_exists('errors',$res) ):
                if( $res['errors']!=[] ):
                    foreach( $res['errors'] as $err ):
                        $errMsg .= '- '.array_values($err)[0].'<br>';
                    endforeach;
                else:
                    $errMsg = $res['message'];
                endif;
            else:
                $errMsg = $res['message'];
            endif;

            echo json_encode([
                'code' => $res['code'],
                'message' => $errMsg
            ]);
        endif;
    }

    public function userLogin()
    {
        if( session()->get('isLoggedIn') ): return false; endif;

        $this->validation->setRuleGroup('loginUser');
        $checkValidate = $this->validation->run($this->request->getpost());

        $username = strtoupper($this->request->getpost('params')['loginUsername']);
        $password = $this->request->getpost('params')['loginPass'];

        if( $checkValidate ):
            // User Login
            $payload  = [
                'username' => $username,
                'password' => $password,
                'ip' => $_SESSION['ip']
            ];
            $res = $this->AuthModel->uploadUserLogin($payload);
            // echo json_encode($res);
            if( isset($res['access_token']) && !empty($res['access_token']) ):
                $authInfo = $this->AuthModel->selectAuth(['token'=>$res['access_token']]);
                // echo json_encode($authInfo);
                if( $authInfo['code']==0 && $authInfo['results']!=[] ):
                    $uid = $authInfo['results']['id'];
                    $role = $authInfo['results']['role'];
                    $mode = $authInfo['results']['type'];
                else:
                    $role = '';
                endif;

                // User Session
                $user_data = [
                    'isLoggedIn' => TRUE,
                    'token' => $res['access_token'],
                    'refresh_token' => $res['refresh_token'],
                    'username' => $username,
                    'role' => $role,
                    'user_id' => $uid,
                    'mode' => $mode,
                ];
                $this->session->set($user_data);
                // End User Session

                if( isset($_SESSION['role']) && $_SESSION['role']=='shareholder' ):
                    $selfProfile = $this->UserModel->selectUser(['uid'=>$authInfo['results']['id']]);
                    // echo json_encode($selfProfile);
                    if( $selfProfile['code']==0 && $selfProfile['results']!=[] ):
                        // Referral Session
                        $referral_data = [
                            'referralCode' => $selfProfile['results']['referral_code']
                        ];
                        $this->session->set($referral_data);
                        // End Referral Session
                    endif;
                endif;

                echo json_encode([
                    'code' => 0,
                    'message' => lang('Response.success'),
                    'role' => $role
                ]);
            else:
                echo json_encode($res);
            endif;
            // End User Login
        else:
            if( $this->validation->hasError('params.loginUsername') ):
                $err = $this->validation->getError('params.loginUsername');
            elseif( $this->validation->hasError('params.loginPass') ):
                $err = $this->validation->getError('params.loginPass');
            endif;

            echo json_encode([
                'code' => -1,
                'message' => $err,
            ]);
        endif;
    }

    public function userLogout()
    {
        $res = $this->AuthModel->updateUserLogout([]);

        $this->session->destroy();
        clearstatcache();

        // echo json_encode($res);
        echo json_encode([
            'code' => $res['code'],
            'message' => $res['message']
        ]);
    }

    /*
    * End Public
    */
}