<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class OtpControl extends BaseController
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
    * User OTP
    */

    public function resetUserOtpLimit()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'username' => $this->request->getpost('params')['username'],
            'attempts' => 0,
        ];
        $res = $this->OtpModel->resetUserOTPLimit($payload);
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

    public function modifyUserOtpLimit()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'amount' => (int)$this->request->getpost('params')['userNumLimit'],
        ];
        $res = $this->OtpModel->updateUserOtpLimit($payload);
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

    public function userOtpLimit()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->OtpModel->selectUserOtpLimit([]);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $res['results'],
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
    * End User OTP
    */

    /*
    * OTP Config
    */

    public function modifySystemOtpLimit()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $data[] = [
            'action' => $this->request->getpost('params')['otpTypes'],
            'amount' => (int)$this->request->getpost('params')['numLimit'],
        ];
        $payload = [
            'action' => $data
        ];
        $res = $this->OtpModel->updateOtpLimit($payload);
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

    public function systemOtpLimitList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->OtpModel->selectOtpLimitList([]);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            $data = [];
            $b = $res['results'];

            $action = '<div class="">';
            $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="modifyLimit(\'Forgot Password\',\'forgot_pw\',\''.$b['forgot_pw'].'\');">'.lang('Nav.edit').'</a>';
            $action .= '</div>';

            $action2 = '<div class="">';
            $action2 .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="modifyLimit(\'Sign Up\',\'signup\',\''.$b['signup'].'\');">'.lang('Nav.edit').'</a>';
            $action2 .= '</div>';

            $action3 = '<div class="">';
            $action3 .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="modifyLimit(\'Update Mobile.No\',\'update_mobile\',\''.$b['update_mobile'].'\');">'.lang('Nav.edit').'</a>';
            $action3 .= '</div>';

            $row = [];
            $row[] = lang('Label.forgot_pw');
            $row[] = $b['forgot_pw'];
            $row[] = $action;
            $data[] = $row;

            $row = [];
            $row[] = lang('Label.signup');
            $row[] = $b['signup'];
            $row[] = $action2;
            $data[] = $row;

            $row = [];
            $row[] = lang('Label.update_mobile');
            $row[] = $b['update_mobile'];
            $row[] = $action3;
            $data[] = $row;

            echo json_encode([
                'data' => $data, 
                'code' => $res['code'], 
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

    public function systemOtpTypesList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->OtpModel->selectOtpTypesList([]);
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

    /*
    * End OTP Config
    */

    public function otpListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->OtpModel->selectAllOtpList([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'username' => $raw['username'],
            'otpTypes' => $raw['otpTypes'],
            'mobileNo' => $raw['mobileNo'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $b ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($b['created_at'])));
                $created = $date->toDateTimeString();

                $date2 = Time::parse(date('Y-m-d H:i:s', strtotime($b['updated_at'])));
                $modified = $date2->toDateTimeString();

                switch( $b['used'] ):
                    case true: $status = '<small class="badge badge-danger me-1">'.lang('Label.inactive').'</small>'; break;
                    case false: $status = '<small class="badge badge-danger me-1">'.lang('Label.inactive').'</small>'; break;

                    default:
                        $status = '---';
                endswitch;

                switch( $b['type'] ):
                    case 'signup': $otpTypes = lang('Label.signup'); break;
                    case 'forgot_pw': $otpTypes = lang('Label.frgtpass'); break;

                    default:
                        $otpTypes = '---';
                endswitch;

                $resetOTP = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.resetotp').'" onclick="resetUserOTP(\''.$b['key'].'\')">';
                $resetOTP .= '<div class="btn-icon">';
                $resetOTP .= '<i class="fi fi-rr-otp"></i>';
                $resetOTP .= '</div>';
                $resetOTP .= '</a>';

                $row = [];
                $row[] = $created;
                $row[] = $b['key'].$resetOTP;
                $row[] = $b['recipient'];
                $row[] = '<b class="text-primary">'.$b['otp'].'</b>';
                $row[] = $otpTypes;
                $row[] = !empty($b['updated_at']) ? $modified : '---';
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

    /*
    * End Public
    */
}