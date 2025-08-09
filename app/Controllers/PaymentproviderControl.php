<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class PaymentproviderControl extends BaseController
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

    /*
    * Payment Gateway
    */

    public function modifyPaymentGatewayStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => $this->request->getpost('params')['payGatewayCode'],
            'on' => filter_var($this->request->getpost('params')['status'], FILTER_VALIDATE_BOOLEAN),
        ];
        $res = $this->PaymentproviderModel->updatePaymentGateway($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message']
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

    public function modifyECPay()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => $this->request->getpost('params')['payGatewayCode'],
            'display_name' => $this->request->getpost('params')['payGatewayName'],
            'min_deposit' => (float)$this->request->getpost('params')['minDep'],
            'max_deposit' => (float)$this->request->getpost('params')['maxDep'],
            'min_withdraw' => (float)$this->request->getpost('params')['minWit'],
            'max_withdraw' => (float)$this->request->getpost('params')['maxWit'],
            'callback_url' => $this->request->getpost('params')['callbackUrl'],
            'redirect_url' => $this->request->getpost('params')['redirectUrl'],

            'host' => $this->request->getpost('params')['host'],
            'api_key' => $this->request->getpost('params')['apiKey'],
            'secret_key' => $this->request->getpost('params')['secretKey'],
            'iframe_username' => $this->request->getpost('params')['iframeUsername'],
        ];
        $res = $this->PaymentproviderModel->updatePaymentGateway($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message']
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

    public function modifySLPay()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => $this->request->getpost('params')['payGatewayCode'],
            'display_name' => $this->request->getpost('params')['payGatewayName'],
            'min_deposit' => (float)$this->request->getpost('params')['minDep'],
            'max_deposit' => (float)$this->request->getpost('params')['maxDep'],
            'min_withdraw' => (float)$this->request->getpost('params')['minWit'],
            'max_withdraw' => (float)$this->request->getpost('params')['maxWit'],
            'callback_url' => $this->request->getpost('params')['callbackUrl'],
            'redirect_url' => $this->request->getpost('params')['redirectUrl'],

            'host' => $this->request->getpost('params')['host'],
            'merchant_code' => $this->request->getpost('params')['merchantCode'],
            'secret_key' => $this->request->getpost('params')['secretKey'],
        ];
        $res = $this->PaymentproviderModel->updatePaymentGateway($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message']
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

    public function modifyDirePay()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => $this->request->getpost('params')['payGatewayCode'],
            'display_name' => $this->request->getpost('params')['payGatewayName'],
            'min_deposit' => (float)$this->request->getpost('params')['minDep'],
            'max_deposit' => (float)$this->request->getpost('params')['maxDep'],
            'min_withdraw' => (float)$this->request->getpost('params')['minWit'],
            'max_withdraw' => (float)$this->request->getpost('params')['maxWit'],
            'callback_url' => $this->request->getpost('params')['callbackUrl'],
            'redirect_url' => $this->request->getpost('params')['redirectUrl'],

            'host' => $this->request->getpost('params')['host'],
            'email' => $this->request->getpost('params')['email'],
            'password' => $this->request->getpost('params')['password'],
            'secret' => $this->request->getpost('params')['secret'],
            'platform' => $this->request->getpost('params')['platform'],
            'checkout_url' => $this->request->getpost('params')['checkoutUrl'],
        ];
        $res = $this->PaymentproviderModel->updatePaymentGateway($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message']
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

    public function modifyAgxgPay()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => $this->request->getpost('params')['payGatewayCode'],
            'display_name' => $this->request->getpost('params')['payGatewayName'],
            'min_deposit' => (float)$this->request->getpost('params')['minDep'],
            'max_deposit' => (float)$this->request->getpost('params')['maxDep'],
            'min_withdraw' => (float)$this->request->getpost('params')['minWit'],
            'max_withdraw' => (float)$this->request->getpost('params')['maxWit'],
            'callback_url' => $this->request->getpost('params')['callbackUrl'],
            'redirect_url' => $this->request->getpost('params')['redirectUrl'],

            'host' => $this->request->getpost('params')['host'],
            'merchant_code' => $this->request->getpost('params')['merchantCode'],
            'private_key' => $this->request->getpost('params')['privateKey'],
        ];
        $res = $this->PaymentproviderModel->updatePaymentGateway($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message']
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

    public function modifyPayByte()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => $this->request->getpost('params')['payGatewayCode'],
            'display_name' => $this->request->getpost('params')['payGatewayName'],
            'min_deposit' => (float)$this->request->getpost('params')['minDep'],
            'max_deposit' => (float)$this->request->getpost('params')['maxDep'],
            'min_withdraw' => (float)$this->request->getpost('params')['minWit'],
            'max_withdraw' => (float)$this->request->getpost('params')['maxWit'],
            'callback_url' => $this->request->getpost('params')['callbackUrl'],
            'redirect_url' => $this->request->getpost('params')['redirectUrl'],

            'host' => $this->request->getpost('params')['host'],
            'api_key' => $this->request->getpost('params')['apiKey'],
        ];
        $res = $this->PaymentproviderModel->updatePaymentGateway($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message']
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

    public function modifySuperPay()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => $this->request->getpost('params')['payGatewayCode'],
            'display_name' => $this->request->getpost('params')['payGatewayName'],
            'min_deposit' => (float)$this->request->getpost('params')['minDep'],
            'max_deposit' => (float)$this->request->getpost('params')['maxDep'],
            'min_withdraw' => (float)$this->request->getpost('params')['minWit'],
            'max_withdraw' => (float)$this->request->getpost('params')['maxWit'],
            'callback_url' => $this->request->getpost('params')['callbackUrl'],
            'redirect_url' => $this->request->getpost('params')['redirectUrl'],

            'host' => $this->request->getpost('params')['host'],
            'client_id' => $this->request->getpost('params')['clientId'],
            'client_symmetric_key' => $this->request->getpost('params')['clientSymmetricKey'],
            'client_secret' => $this->request->getpost('params')['clientSecret'],
            'private_key' => $this->request->getpost('params')['privateKey'],
            'public_key' => $this->request->getpost('params')['publicKey'],
        ];
        $res = $this->PaymentproviderModel->updatePaymentGateway($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message']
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

    public function modifyVPay()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => $this->request->getpost('params')['payGatewayCode'],
            'display_name' => $this->request->getpost('params')['payGatewayName'],
            'min_deposit' => (float)$this->request->getpost('params')['minDep'],
            'max_deposit' => (float)$this->request->getpost('params')['maxDep'],
            'min_withdraw' => (float)$this->request->getpost('params')['minWit'],
            'max_withdraw' => (float)$this->request->getpost('params')['maxWit'],
            'callback_url' => $this->request->getpost('params')['callbackUrl'],
            'redirect_url' => $this->request->getpost('params')['redirectUrl'],
            'token' => $this->request->getpost('params')['token'],
        ];
        $res = $this->PaymentproviderModel->updatePaymentGateway($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message']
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

    public function modifyPe()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => $this->request->getpost('params')['payGatewayCode'],
            'display_name' => $this->request->getpost('params')['payGatewayName'],
            'min_deposit' => (float)$this->request->getpost('params')['minDep'],
            'max_deposit' => (float)$this->request->getpost('params')['maxDep'],
            'min_withdraw' => (float)$this->request->getpost('params')['minWit'],
            'max_withdraw' => (float)$this->request->getpost('params')['maxWit'],
            'callback_url' => $this->request->getpost('params')['callbackUrl'],
            'redirect_url' => $this->request->getpost('params')['redirectUrl'],

            'merchant_code' => $this->request->getpost('params')['merchantCode'],
            'secret_key' => $this->request->getpost('params')['secretKey'],
            'deposit_url' => $this->request->getpost('params')['depositUrl'],
            'check_status_url' => $this->request->getpost('params')['checkStatusUrl'],
        ];
        $res = $this->PaymentproviderModel->updatePaymentGateway($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message']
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

    public function modifyTngPin()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => $this->request->getpost('params')['payGatewayCode'],
            'display_name' => $this->request->getpost('params')['payGatewayName'],
            'min_deposit' => (float)$this->request->getpost('params')['minDep'],
            'max_deposit' => (float)$this->request->getpost('params')['maxDep'],
            'min_withdraw' => (float)$this->request->getpost('params')['minWit'],
            'max_withdraw' => (float)$this->request->getpost('params')['maxWit'],
            'callback_url' => $this->request->getpost('params')['callbackUrl'],
            'redirect_url' => $this->request->getpost('params')['redirectUrl'],

            'host' => $this->request->getpost('params')['host'],
            'key' => $this->request->getpost('params')['key'],
            'pass' => $this->request->getpost('params')['pass'],
        ];
        $res = $this->PaymentproviderModel->updatePaymentGateway($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message']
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

    public function modifyDirectPay()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => $this->request->getpost('params')['payGatewayCode'],
            'display_name' => $this->request->getpost('params')['payGatewayName'],
            'min_deposit' => (float)$this->request->getpost('params')['minDep'],
            'max_deposit' => (float)$this->request->getpost('params')['maxDep'],
            'min_withdraw' => (float)$this->request->getpost('params')['minWit'],
            'max_withdraw' => (float)$this->request->getpost('params')['maxWit'],
            'callback_url' => $this->request->getpost('params')['callbackUrl'],
            'redirect_url' => $this->request->getpost('params')['redirectUrl'],

            'host' => $this->request->getpost('params')['host'],
            'client_id' => $this->request->getpost('params')['clientId'],
            'client_symmetric_key' => $this->request->getpost('params')['clientSymmetricKey'],
            'client_secret' => $this->request->getpost('params')['clientSecret'],
            'private_key' => $this->request->getpost('params')['privateKey'],
            'public_key' => $this->request->getpost('params')['publicKey'],
        ];
        $res = $this->PaymentproviderModel->updatePaymentGateway($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message']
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

    public function modifyPayGPT()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => $this->request->getpost('params')['payGatewayCode'],
            'display_name' => $this->request->getpost('params')['payGatewayName'],
            'min_deposit' => (float)$this->request->getpost('params')['minDep'],
            'max_deposit' => (float)$this->request->getpost('params')['maxDep'],
            'min_withdraw' => (float)$this->request->getpost('params')['minWit'],
            'max_withdraw' => (float)$this->request->getpost('params')['maxWit'],
            'callback_url' => $this->request->getpost('params')['callbackUrl'],
            'redirect_url' => $this->request->getpost('params')['redirectUrl'],
            'token' => $this->request->getpost('params')['token'],
        ];
        $res = $this->PaymentproviderModel->updatePaymentGateway($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message']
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

    public function modifyPaymentGateway()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => $this->request->getpost('params')['payGatewayCode'],
            'display_name' => $this->request->getpost('params')['payGatewayName'],
            'min_deposit' => (float)$this->request->getpost('params')['minDep'],
            'max_deposit' => (float)$this->request->getpost('params')['maxDep'],
            'min_withdraw' => (float)$this->request->getpost('params')['minWit'],
            'max_withdraw' => (float)$this->request->getpost('params')['maxWit'],
            'callback_url' => $this->request->getpost('params')['callbackUrl'],
            'redirect_url' => $this->request->getpost('params')['redirectUrl'],
            // 'token' => $this->request->getpost('params')['apiKey'],
        ];
        $res = $this->PaymentproviderModel->updatePaymentGateway($payload);
        echo json_encode($res);

        // if( $res['code']==0 ):
        //     echo json_encode([
        //         'code' => $res['code'],
        //         'message' => $res['message']
        //     ]);
        // else:
        //     $errMsg = '';
        //     if( array_key_exists('errors',$res) ):
        //         if( $res['errors']!=[] ):
        //             foreach( $res['errors'] as $err ):
        //                 $errMsg .= '- '.array_values($err)[0].'<br>';
        //             endforeach;
        //         else:
        //             $errMsg = $res['message'];
        //         endif;
        //     else:
        //         $errMsg = $res['message'];
        //     endif;

        //     echo json_encode([
        //         'code' => $res['code'],
        //         'message' => $errMsg
        //     ]);
        // endif;
    }

    public function getPaymentGateway()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'payGatewayCode' => $this->request->getpost('params')['payGatewayCode']
        ];
        $res = $this->PaymentproviderModel->selectPaymentGateway($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $res['results']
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

    public function paymentGatewayListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->PaymentproviderModel->selectAllPaymentGatewayWithPagination([]);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            $data = [];
            foreach( $res['results'] as $b ):
                switch( $b['is_on'] ):
                    case false: 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changePgStatus(\''.$b['code'].'\',\'true\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    case true: 
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changePgStatus(\''.$b['code'].'\',\'false\');">'.lang('Label.active').'</a>';
                        break;

                    default:
                        $status = '---';
                endswitch;

                $gatewayName = !empty($b['display_name']) ? $b['display_name'] : $b['name'];

                $action = '<div class="">';

                if( $b['code']=='pay_gpt' ):
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getPayGPT(\''.$b['code'].'\')">'.lang('Nav.edit').'</a>';
                elseif( $b['code']=='amo_pay_usdt' ):
                elseif( $b['code']=='pay_essence' ):
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getPayEssence(\''.$b['code'].'\')">'.lang('Nav.edit').'</a>';
                elseif( $b['code']=='tngpin' ):
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getTngPin(\''.$b['code'].'\')">'.lang('Nav.edit').'</a>';
                elseif( $b['code']=='direct_pay' ):
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getDirectPay(\''.$b['code'].'\')">'.lang('Nav.edit').'</a>';
                elseif( $b['code']=='v_pay' ):
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getVPay(\''.$b['code'].'\')">'.lang('Nav.edit').'</a>';
                elseif( $b['code']=='super_pay' ):
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getSuperPay(\''.$b['code'].'\')">'.lang('Nav.edit').'</a>';
                elseif( $b['code']=='pay_byte' ):
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getPayByte(\''.$b['code'].'\')">'.lang('Nav.edit').'</a>';
                elseif( $b['code']=='agxg_pay' ):
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getAgxgPay(\''.$b['code'].'\')">'.lang('Nav.edit').'</a>';
                elseif( $b['code']=='dire_pay' ):
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getDirePay(\''.$b['code'].'\')">'.lang('Nav.edit').'</a>';
                elseif( $b['code']=='sl_pay' ):
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getSLPay(\''.$b['code'].'\')">'.lang('Nav.edit').'</a>';
                elseif( $b['code']=='ec_pay' ):
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getECPay(\''.$b['code'].'\')">'.lang('Nav.edit').'</a>';
                endif;

                $action .= $status;
                $action .= '</div>';

                $row = [];
                // $row[] = $b['is_on'];
                // $row[] = $b['is_ready'];
                // $row[] = $b['code'];
                // $row[] = '<span class="badge text-bg-primary fw-normal me-1">'.$b['code'].'</span>'.$gatewayName;
                $row[] = $gatewayName;
                $row[] = !empty($b['min_deposit']) ? $b['min_deposit'] : 0;
                $row[] = !empty($b['max_deposit']) ? $b['max_deposit'] : 0;
                $row[] = !empty($b['min_withdraw']) ? $b['min_withdraw'] : 0;
                $row[] = !empty($b['max_withdraw']) ? $b['max_withdraw'] : 0;
                $row[] = !empty($b['callback_url']) ? $b['callback_url'] : '---';
                $row[] = !empty($b['redirect_url']) ? $b['redirect_url'] : '---';

                $merchantCode = '';
                $apiUrl = '';
                $apiKey = '';
                foreach( $b['credentials'] as $e ):
                    if( $e['code']=="merchant_code" )
                    {
                        $merchantCode = !empty($e['value']) ? $e['value'] : $e['default'];
                    }

                    if( $e['code']=="host" )
                    {
                        $apiUrl = !empty($e['value']) ? $e['value'] : $e['default'];
                    }

                    if( $e['code']=="token" || $e['code']=="api_key" || $e['code']=="client_secret" || $e['code']=="key" || $e['code']=="secret_key" )
                    {
                        $apiKey = !empty($e['value']) ? $e['value'] : $e['default'];
                    }
                endforeach;

                $row[] = !empty($merchantCode) ? $merchantCode : '---';
                $row[] = !empty($apiUrl) ? $apiUrl : '---';
                $row[] = !empty($apiKey) ? $apiKey : '---';
                $row[] = $action;
                $data[] = $row;
            endforeach;

            echo json_encode([
                'data' => $data, 
                'code' => $res['code'], 
            ]);
        else:
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => 'no data'
            ]);
        endif;
    }

    /*
    * End Payment Gateway
    */

    public function modifyBankStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'bankId' => (int)$this->request->getpost('params')['bankId'],
            'status' => $this->request->getpost('params')['status']
        ];

        $res = $this->PaymentproviderModel->updateBank($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message']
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

    public function modifyBank()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $currencies = isset($this->request->getpost('params')['currency']) ? $this->request->getpost('params')['currency'] : [];

        $data = [
            'bankId' => (int)$this->request->getpost('params')['bankId'],
            'available_currencies' => $currencies
        ];

        $param = new \stdClass();
        $param->en = $this->request->getpost('params')['bankName'];
        $param->zh = $this->request->getpost('params')['bankName'];
        $param->zh_hant = $this->request->getpost('params')['bankName'];
        $param->ms = $this->request->getpost('params')['bankName'];
        $param->ko = $this->request->getpost('params')['bankName'];
        $param->ne = $this->request->getpost('params')['bankName'];
        $param->bn = $this->request->getpost('params')['bankName'];
        $param->my = $this->request->getpost('params')['bankName'];
        $param->vi = $this->request->getpost('params')['bankName'];
        $bankName['name'] = $param;

        $payload = array_merge($data, $bankName);
        $res = $this->PaymentproviderModel->updateBank($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message']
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

    public function addBank()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $currencies = isset($this->request->getpost('params')['currency']) ? $this->request->getpost('params')['currency'] : [];

        $data = [
            'available_currencies' => $currencies
        ];

        $param = new \stdClass();
        $param->en = $this->request->getpost('params')['bankName'];
        $param->zh = $this->request->getpost('params')['bankName'];
        $param->zh_hant = $this->request->getpost('params')['bankName'];
        $param->ms = $this->request->getpost('params')['bankName'];
        $param->ko = $this->request->getpost('params')['bankName'];
        $param->ne = $this->request->getpost('params')['bankName'];
        $param->bn = $this->request->getpost('params')['bankName'];
        $param->my = $this->request->getpost('params')['bankName'];
        $param->vi = $this->request->getpost('params')['bankName'];
        $bankName['name'] = $param;

        $payload = array_merge($data, $bankName);
        $res = $this->PaymentproviderModel->insertBank($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message']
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

    public function getBank()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'bankId' => (int)$this->request->getpost('params')['bankId']
        ];
        $res = $this->PaymentproviderModel->selectBank($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $res['results']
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

    public function bankListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->PaymentproviderModel->selectAllBanksWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $b ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($b['created_at'])));
                $created = $date->toDateTimeString();

                $date2 = Time::parse(date('Y-m-d H:i:s', strtotime($b['updated_at'])));
                $modified = $date2->toDateTimeString();

                switch( $b['status'] ):
                    case 'inactive': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeBankStatus(\''.$b['id'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    case 'active': 
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeBankStatus(\''.$b['id'].'\',\'inactive\');">'.lang('Label.active').'</a>';
                        break;

                    default:
                        $status = '---';
                endswitch;

                $currency = '';
                foreach( $b['available_currencies'] as $c ):
                    $currency .= $c!=end($b['available_currencies']) ? $c.', ' : $c;
                endforeach;

                $action = '<div class="">';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getBank(\''.$b['id'].'\')">'.lang('Nav.edit').'</a>';
                $action .= $status;
                $action .= '</div>';

                $row = [];
                $row[] = $created;
                $row[] = $b['name']['en'];
                $row[] = $currency;
                $row[] = !empty($b['updated_at']) ? $modified : '---';
                $row[] = $action;
                $data[] = $row;
            endforeach;

            echo json_encode([
                'data' => $data, 
                'code' => $payload['code'], 
                'pageIndex' => $payload['results']['page'], 
                'rowPerPage' => $payload['results']['limit'], 
                'totalPage' => $payload['results']['totalPage'],
                'totalRecord' => $payload['results']['totalRecord']
            ]);
        else:
            echo json_encode([
                'code' => $payload['code'],
                'message' => $payload['message'],
                'data' => 'no data'
            ]);
        endif;
    }

    public function rawBankList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->PaymentproviderModel->selectAllBanksWithPagination([
            'page' => 1,
            'limit' => 100,
        ]);
        // echo json_encode($payload);

        if( $res['code']==0 && $res['results']!=[] ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $res['results']['data']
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

    /*
    * End Public
    */
}