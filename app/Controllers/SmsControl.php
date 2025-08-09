<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class SmsControl extends BaseController
{
    public function getSmsBalance()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->SmsModel->selectSmsBalance([]);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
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

    public function modifyDefaultChannel()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'sms_type_code' => $this->request->getpost('params')['channelCode'],
        ];
        $res = $this->SmsModel->updateDefaultChannel($payload);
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

    public function modifyChannel()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'app_id' => $this->request->getpost('params')['appId'],
            'api_key' => $this->request->getpost('params')['apiKey'],
            'secret_key' => $this->request->getpost('params')['secretKey'],
            'msg_prefix' => $this->request->getpost('params')['msgPrefix'],
            'name' => $this->request->getpost('params')['name'],
            'sms_type' => $this->request->getpost('params')['channelCode'],
        ];
        $res = $this->SmsModel->updateSmsCredential($payload);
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

    public function getSmsChannel()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'type' => $this->request->getpost('params')['channelCode'],
        ];
        $res = $this->SmsModel->selectSmsCredential($payload);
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

    public function smsList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->SmsModel->selectAllSmsList([]);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            $data = [];
            foreach( $res['results'] as $key=>$s ):
                switch( $key ):
                    case 'esms': $appId = 'n/a'; break;
                    case 'laaffic': $appId = $s['app_id']; break;

                    default:
                        $appId = '---';
                endswitch;

                $action = '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getChannel(\''.$s['code'].'\');">'.lang('Nav.edit').'</a>';

                if( $s['used'] ):
                    $action .= '<a class="btn badge-success btn-sm me-1" href="javascript:void(0);" onclick="setDefaultSmsChannel(\''.$s['code'].'\')">'.lang('Label.active').'</a>';
                else:
                    $action .= '<a class="btn badge-danger btn-sm me-1" href="javascript:void(0);" onclick="setDefaultSmsChannel(\''.$s['code'].'\')">'.lang('Label.inactive').'</a>';
                endif;

                $row = [];
                $row[] = '<span class="badge text-bg-primary fw-normal me-1">'.$s['code'].'</span>'.$s['name'];
                $row[] = $appId;
                $row[] = $s['api_key'];
                $row[] = $s['secret_key'];
                $row[] = $s['msg_prefix'];
                $row[] = $action;
                $data[] = $row;
            endforeach;
 
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $data
            ]);
        else:
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => 'no data'
            ]);
        endif;
    }

    public function addChannel()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'app_id' => $this->request->getpost('params')['appId'],
            'api_key' => $this->request->getpost('params')['apiKey'],
            'secret_key' => $this->request->getpost('params')['secretKey'],
            'msg_prefix' => $this->request->getpost('params')['msgPrefix'],
            'name' => $this->request->getpost('params')['name'],
            'sms_type' => $this->request->getpost('params')['smsTypes'],
        ];
        $res = $this->SmsModel->updateSmsCredential($payload);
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

    public function smsTypesList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->SmsModel->selectAllSmsTypesList([]);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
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
}