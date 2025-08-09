<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class UserControl extends BaseController
{
    /*
    * Protected
    */

    protected function setUpUserShares($uid,$casinoAgComm,$sportAgComm)
    {
        $user = [
            'user_id' => (int)$uid,
        ];

        $param = new \stdClass();
        $param->livecasino_ag_comm = (float)$casinoAgComm;
        $param->sportsbook_ag_comm = (float)$sportAgComm;
        $shares['percentages'] = $param;
        $payload = array_merge($user, $shares);

        $res = $this->SharesModel->updateShares($payload);
        return $res;
    }

    /*
    * End Protected
    */

    /*
    * Public
    */

    /*
    * User Settings
    */

    public function modifyUserSettingsAnnouncement()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'user_id' => (int)$this->request->getpost('params')['uid'],
            'enabled' => $this->request->getpost('params')['offAnnouncement'],
        ];
        $res = $this->UserModel->updateUserSettingsOffAnnouncement($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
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

    public function modifyUserSettingsShopMode()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'user_id' => (int)$this->request->getpost('params')['uid'],
            'enabled' => $this->request->getpost('params')['activeShopMode'],
        ];
        $res = $this->UserModel->updateUserSettingsShopMode($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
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

    public function modifyUserSettingsGameProvider()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        // affiliate, vip, check-in, regFreeChip

        $payload = [
            'user_id' => (int)$this->request->getpost('params')['uid'],
            'enabled' => $this->request->getpost('params')['allowVendor'],
            'provider_code' => $this->request->getpost('params')['gameProviderCode'],
        ];
        $res = $this->UserModel->updateUserSettingsGameProvider($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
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

    public function modifyUserSettingsCommission()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        // affiliate, vip, check-in, regFreeChip

        $payload = [
            'user_id' => (int)$this->request->getpost('params')['uid'],
            // 'enabled' => filter_var($this->request->getpost('params')['allowComm'], FILTER_VALIDATE_BOOLEAN),
            'enabled' => $this->request->getpost('params')['allowComm'],
            'code' => $this->request->getpost('params')['commCode'],
        ];
        $res = $this->UserModel->updateUserSettingsCommission($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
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

    public function modifyUserSettingsConvert()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'user_id' => (int)$this->request->getpost('params')['uid'],
            'enabled' => $this->request->getpost('params')['allowConvert'],
        ];
        $res = $this->UserModel->updateUserSettingsConvert($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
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

    public function modifyUserSettingsTransfer()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'user_id' => (int)$this->request->getpost('params')['uid'],
            'enabled' => $this->request->getpost('params')['allowTransfer'],
        ];
        $res = $this->UserModel->updateUserSettingsTransfer($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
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

    public function modifyUserSettingsWithdrawal()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'user_id' => (int)$this->request->getpost('params')['uid'],
            'enabled' => $this->request->getpost('params')['allowWithdrawal'],
        ];
        $res = $this->UserModel->updateUserSettingsWithdrawal($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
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

    public function modifyUserSettingsDeposit()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'user_id' => (int)$this->request->getpost('params')['uid'],
            'enabled' => $this->request->getpost('params')['allowDeposit'],
        ];
        $res = $this->UserModel->updateUserSettingsDeposit($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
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

    public function modifyUserMinMaxWithdrawal()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'user_id' => (int)$this->request->getpost('params')['uid'],
            'min' => (float)$this->request->getpost('params')['minWithdrawal'],
            'max' => (float)$this->request->getpost('params')['maxWithdrawal'],
        ];
        $res = $this->UserModel->updateUserWithdrawalMinMax($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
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

    public function modifyUserMinMaxDeposit()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'user_id' => (int)$this->request->getpost('params')['uid'],
            'min' => (float)$this->request->getpost('params')['minDeposit'],
            'max' => (float)$this->request->getpost('params')['maxDeposit'],
        ];
        $res = $this->UserModel->updateUserDepositMinMax($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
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

    public function getUserSettings()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'uid' => (int)$this->request->getpost('params')['uid'],
        ];
        $res = $this->UserModel->selectUserSettings($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $res['results']['data'][0]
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
    * End User Settings
    */

    /*
    * User Search
    */
   
    public function modifyUserPermission()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $role = $this->request->getpost('params')['role'];

        $paramPf = new \stdClass();
        $paramPf->pf_settlement = isset($this->request->getpost('params')['pfSettlement']) ? (int)$this->request->getpost('params')['pfSettlement'] : 0;
        $permission['profit_sharing'] = $paramPf;

        $paramUser = new \stdClass();
        $paramUser->agent = isset($this->request->getpost('params')['userAgent']) ? (int)$this->request->getpost('params')['userAgent'] : 0;
        $paramUser->member = isset($this->request->getpost('params')['userMember']) ? (int)$this->request->getpost('params')['userMember'] : 0;
        $paramUser->member_group = isset($this->request->getpost('params')['userMemberGroup']) ? (int)$this->request->getpost('params')['userMemberGroup'] : 0;
        $permission['user'] = $paramUser;

        $paramGp = new \stdClass();
        $paramGp->game_provider = isset($this->request->getpost('params')['gpProvider']) ? (int)$this->request->getpost('params')['gpProvider'] : 0;
        $permission['game_provider'] = $paramGp;

        $paramPayment = new \stdClass();
        $paramPayment->payment_pending = isset($this->request->getpost('params')['paymentPending']) ? (int)$this->request->getpost('params')['paymentPending'] : 0;
        $paramPayment->payment_history = isset($this->request->getpost('params')['paymentHistory']) ? (int)$this->request->getpost('params')['paymentHistory'] : 0;
        $permission['payment'] = $paramPayment;

        $paramPromo = new \stdClass();
        $paramPromo->promo_list = isset($this->request->getpost('params')['promoList']) ? (int)$this->request->getpost('params')['promoList'] : 0;
        $paramPromo->promo_category = isset($this->request->getpost('params')['promoCate']) ? (int)$this->request->getpost('params')['promoCate'] : 0;
        $permission['promotion'] = $paramPromo;

        $paramComm = new \stdClass();
        $paramComm->comm_settings = isset($this->request->getpost('params')['commSettings']) ? (int)$this->request->getpost('params')['commSettings'] : 0;
        $permission['commission'] = $paramComm;

        $paramRisk = new \stdClass();
        $paramRisk->risk_withdrawal = isset($this->request->getpost('params')['riskWithdrawal']) ? (int)$this->request->getpost('params')['riskWithdrawal'] : 0;
        $paramRisk->risk_banned_ip = isset($this->request->getpost('params')['riskBanip']) ? (int)$this->request->getpost('params')['riskBanip'] : 0;
        $permission['risk_control'] = $paramRisk;

        $paramReport = new \stdClass();
        $paramReport->winlose_report = isset($this->request->getpost('params')['reportWinlose']) ? (int)$this->request->getpost('params')['reportWinlose'] : 0;
        $paramReport->game_summary = isset($this->request->getpost('params')['reportGameSummary']) ? (int)$this->request->getpost('params')['reportGameSummary'] : 0;
        $paramReport->agent_comm = isset($this->request->getpost('params')['reportAgComm']) ? (int)$this->request->getpost('params')['reportAgComm'] : 0;
        $paramReport->agent_comm_expenses = isset($this->request->getpost('params')['reportAgCommExp']) ? (int)$this->request->getpost('params')['reportAgCommExp'] : 0;
        $paramReport->affiliate_report = isset($this->request->getpost('params')['reportAffiliate']) ? (int)$this->request->getpost('params')['reportAffiliate'] : 0;
        $paramReport->loss_rebate_report = isset($this->request->getpost('params')['reportLossRebate']) ? (int)$this->request->getpost('params')['reportLossRebate'] : 0;
        $paramReport->self_loss_rebate_report = isset($this->request->getpost('params')['reportSelfLossRebate']) ? (int)$this->request->getpost('params')['reportSelfLossRebate'] : 0;
        $paramReport->fortune_wheel_report = isset($this->request->getpost('params')['reportFortuneWheel']) ? (int)$this->request->getpost('params')['reportFortuneWheel'] : 0;
        $permission['report'] = $paramReport;

        $paramSetting = new \stdClass();
        $paramSetting->bank_card = isset($this->request->getpost('params')['settingBankCard']) ? (int)$this->request->getpost('params')['settingBankCard'] : 0;
        $paramSetting->payment_gateway = isset($this->request->getpost('params')['settingPaymentGateway']) ? (int)$this->request->getpost('params')['settingPaymentGateway'] : 0;
        $paramSetting->banner = isset($this->request->getpost('params')['settingBanner']) ? (int)$this->request->getpost('params')['settingBanner'] : 0;
        $paramSetting->bank = isset($this->request->getpost('params')['settingBank']) ? (int)$this->request->getpost('params')['settingBank'] : 0;
        $paramSetting->currency = isset($this->request->getpost('params')['settingCurrency']) ? (int)$this->request->getpost('params')['settingCurrency'] : 0;
        $paramSetting->seo = isset($this->request->getpost('params')['settingSeo']) ? (int)$this->request->getpost('params')['settingSeo'] : 0;
        $permission['settings'] = $paramSetting;

        $paramOtp = new \stdClass();
        $paramOtp->otp_list = isset($this->request->getpost('params')['otpList']) ? (int)$this->request->getpost('params')['otpList'] : 0;
        $paramOtp->otp_limit = isset($this->request->getpost('params')['settingOtpLimit']) ? (int)$this->request->getpost('params')['settingOtpLimit'] : 0;
        $paramOtp->sms = isset($this->request->getpost('params')['settingSms']) ? (int)$this->request->getpost('params')['settingSms'] : 0;
        $permission['otp'] = $paramOtp;

        $paramSupport = new \stdClass();
        $paramSupport->support = isset($this->request->getpost('params')['support']) ? (int)$this->request->getpost('params')['support'] : 0;
        $permission['support'] = $paramSupport;

        $paramAnnouncement = new \stdClass();
        $paramAnnouncement->announcement_list = isset($this->request->getpost('params')['anncList']) ? (int)$this->request->getpost('params')['anncList'] : 0;
        $paramAnnouncement->add_announcement = isset($this->request->getpost('params')['addAnnc']) ? (int)$this->request->getpost('params')['addAnnc'] : 0;
        $paramAnnouncement->edit_announcement = isset($this->request->getpost('params')['editAnnc']) ? (int)$this->request->getpost('params')['editAnnc'] : 0;
        $permission['announcement'] = $paramAnnouncement;

        $paramFaq = new \stdClass();
        $paramFaq->faq = isset($this->request->getpost('params')['faq']) ? (int)$this->request->getpost('params')['faq'] : 0;
        $permission['faq'] = $paramFaq;

        if( $role=='admin' ):
            $payload = [
                'subAccId' => (int)$this->request->getpost('params')['subAccId'],
                'permissions' => $permission,
            ];
            $res = $this->UserModel->updateSubAccount($payload);
        elseif( $role=='shareholder' || $role=='agent' ):
            $payload = [
                'user_id' => (int)$this->request->getpost('params')['uid'],
                'permissions' => $permission,
            ];
            $res = $this->UserModel->updateUser($payload);
        endif;

        echo json_encode($res);
    }

    public function userSearch2()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->UserModel->selectUserSearch([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'username' => strtolower($raw['username']),
            'status' => $raw['status'],
            'fname' => $raw['fname'],
            'mobileNo' => trim($raw['mobileNo']),
            'roleMode' => 'PT',
            'role' => $raw['role'],
            // 'userId' => (int)$raw['userId'],
            'createDate' => $raw['createDate'],
            'loginIp' => $raw['loginIp'],
            'todayNoDeposit' => isset($raw['todayNoDep']) ? filter_var($raw['todayNoDep'], FILTER_VALIDATE_BOOLEAN) : false,
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $u ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($u['created_at'])));
                $created = $date->toDateTimeString();

                if( $u['role']=='Agent' ):
                    $username = '<a class="text-default me-1" href="'.base_url('downline-shareholders/'.$u['username']).'">'.$u['username'].'</a>';
                    $username .= '<a href="javascript:void(0);" class="user-select-all" onclick="copy(\''.$u['username'].'\');"><i class="fi fi-sr-copy-alt"></i></a>';
                    // $name = '<a class="text-default" href="javascript:void(0);" onclick="reload(\''.$u['id'].'+'.$u['username'].'\')">'.$u['name'].'</a>';
                else:
                    $username = '<a href="javascript:void(0);" class="user-select-all" onclick="copy(\''.$u['username'].'\');">'.$u['username'].'</a>';
                endif;

                switch( $u['status'] ):
                    case 'deactivated': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    case 'active': 
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'deactivated\');">'.lang('Label.active').'</a>';
                        break;

                    default:
                        $status = '---';
                endswitch;

                switch( $u['type'] ):
                    case 'PT': $mode = '<small class="badge badge-success fw-light me-1">PT</small>'; break;
                    case 'PS': $mode = '<small class="badge badge-primary fw-light me-1">PS</small>'; break;

                    default:
                        $mode = '---';
                endswitch;

                switch( $u['mobile_verified'] ):
                    case true: $mobileVerified = '<small class="badge badge-success text-lowercase">Verified</small>'; break;
                    case false: $mobileVerified = '<small class="badge badge-danger text-lowercase">Unverified</small>'; break;

                    default:
                        $mobileVerified = '---';
                endswitch;

                $uplineAgent = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.uplineag').'" onclick="affiliateUpline(\''.$u['upline_username'].'\')">';
                $uplineAgent .= '<div class="btn-icon">';
                $uplineAgent .= '<i class="fi fi-rr-user-crown"></i>';
                $uplineAgent .= '</div>';
                $uplineAgent .= '</a>';

                $share = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.refurl').'" onclick="shareQr(\''.$_ENV['affiliate'].$u['referral_code'].'\')">';
                $share .= '<div class="btn-icon">';
                $share .= '<i class="fi fi-rr-link"></i>';
                $share .= '</div>';
                $share .= '</a>';

                if( $u['role']=='Agent' ):
                    $resetOTP = '';
                else:
                    $resetOTP = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.resetotp').'" onclick="resetUserOTP(\''.$u['username'].'\')">';
                    $resetOTP .= '<div class="btn-icon">';
                    $resetOTP .= '<i class="fi fi-rr-otp"></i>';
                    $resetOTP .= '</div>';
                    $resetOTP .= '</a>';
                endif;

                $lastLogin = '<div class="">';
                $lastLogin .= '<small class="btn btn-light-primary btn-sm fw-normal me-1" onclick="handleCopyIP(\''.$u['ip'].'\');">'.$u['ip'].'</small>'.$u['last_login_at'];
                $lastLogin .= '</div>';

                $vipLevel = '';
                if( $u['role']=='Agent' )
                {
                    $action = '<div class="action-group p-0">';
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="setUserScore(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setscore').'</a>';
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getShares(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.pt').'</a>';
                    // $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);">'.lang('Nav.games').'</a>';
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="'.base_url('downline-members/'.$u['username']).'">'.lang('Nav.member').'</a>';

                    // $action .= '<div class="btn-group p-0 me-1">';
                    // $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.profile').'</button>';
                    // $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                    // $action .= '<li>';
                    // $action .= '<a class="dropdown-item" href="'.base_url('user/bank-cards/'.$u['username']).'">'.lang('Nav.bankcard').'</a>';
                    // $action .= '</li>';
                    // $action .= '<li class="dropdown-divider"></li>';
                    // $action .= '<li>';
                    // $action .= '<a class="dropdown-item" href="'.base_url('user/transaction-history/'.$u['username']).'">'.lang('Nav.tranxhistory').'</a>';
                    // $action .= '</li>';
                    // $action .= '</ul>';
                    // $action .= '</div>';

                    $action .= '<div class="btn-group p-0 me-1">';
                    $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.reports').'</button>';
                    $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('user-statistics/'.$u['username']).'">'.lang('Nav.statisticsreport').'</a>';
                    $action .= '</li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('user/transaction-history/'.$u['username']).'">'.lang('Nav.tranxhistory').'</a>';
                    $action .= '</li>';
                    $action .= '<li class="dropdown-divider"></li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('user/winlose-report/'.$u['username']).'">'.lang('Nav.winlosereport').'</a>';
                    $action .= '</li>';
                    $action .= '<li class="dropdown-divider"></li>';
                    // $action .= '<li>';
                    // $action .= '<a class="dropdown-item" href="">'.lang('Nav.agplreport').'</a>';
                    // $action .= '</li>';
                    // $action .= '<li>';
                    // $action .= '<a class="dropdown-item" href="">'.lang('Nav.aglottoplreport').'</a>';
                    // $action .= '</li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="">'.lang('Nav.agcommreport').'</a>';
                    $action .= '</li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="">'.lang('Nav.agcommexpreport').'</a>';
                    $action .= '</li>';
                    $action .= '</ul>';
                    $action .= '</div>';

                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getUser(\''.$u['id'].'\');">'.lang('Nav.edit').'</a>';
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="changeUserPass(\''.$u['id'].'\',\''.$u['username'].'\',\''.$u['role'].'\');">'.lang('Nav.password').'</a>';
                    $action .= $status;
                    $action .= '</div>';
                }
                elseif( $u['role']=='Member' )
                {
                    if( $u['vip_level_override']>=$u['vip_level'] )
                    {
                        $vipLevel .= '<label class="d-inline-block badge text-bg-light m-0 me-1"><i class="fi fi-sr-trophy-star me-1 d-inline-block text-warning"></i>'.$u['vip_level_override'].'</label>';
                    }
                    else if( $u['vip_level_override']<$u['vip_level'] )
                    {
                        $vipLevel .= '<label class="d-inline-block badge text-bg-light m-0 me-1"><i class="fi fi-sr-trophy-star me-1 d-inline-block text-warning"></i>'.$u['vip_level'].'</label>';
                    }
                    else {
                        $vipLevel .= '<label class="d-inline-block badge text-bg-light m-0 me-1"><i class="fi fi-sr-trophy-star me-1 d-inline-block text-warning"></i>0</label>';
                    }

                    $action = '<div class="action-group p-0">';
                    $action .= '<a class="btn btn-danger btn-sm me-1" href="javascript:void(0);" onclick="checkUserTurnover(\''.$u['id'].'\');"><i class="fi fi-sr-broom"></i></a>';
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="showUserGameProviders(\'gameProvider-list\',\''.$u['username'].'\',\''.$u['id'].'\');"><i class="fi fi-sr-gamepad"></i></a>';
                    // $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="setUserScore(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setscore').'</a>';
                    // $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);">'.lang('Nav.games').'</a>';

                    $action .= '<div class="btn-group p-0 me-1">';
                    $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.setscore').'</button>';
                    $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="setUserScore(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setscore').'</a>';
                    $action .= '</li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="setManualInOut(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.manualinout').'</a>';
                    $action .= '</li>';
                    $action .= '</ul>';
                    $action .= '</div>';

                    $action .= '<div class="btn-group p-0 me-1">';
                    $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.profile').'</button>';
                    $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('user/bank-cards/'.$u['username']).'">'.lang('Nav.bankcard').'</a>';
                    $action .= '</li>';
                    $action .= '<li class="dropdown-divider"></li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('affiliate-downline/'.$u['username']).'">'.lang('Nav.affdownline').'</a>';
                    $action .= '</li>';
                    $action .= '</ul>';
                    $action .= '</div>';

                    $action .= '<div class="btn-group p-0 me-1">';
                    $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.reports').'</button>';
                    $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('user-statistics/'.$u['username']).'">'.lang('Nav.statisticsreport').'</a>';
                    $action .= '</li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('user/transaction-history/'.$u['username']).'">'.lang('Nav.tranxhistory').'</a>';
                    $action .= '</li>';
                    $action .= '<li class="dropdown-divider"></li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('user/winlose-report/'.$u['username']).'">'.lang('Nav.winlosereport').'</a>';
                    $action .= '</li>';
                    $action .= '<li class="dropdown-divider"></li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('bet-log/'.$u['username']).'">'.lang('Nav.betlog').'</a>';
                    $action .= '</li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('score-log/'.$u['username']).'">'.lang('Nav.scorelog').'</a>';
                    $action .= '</li>';
                    $action .= '</ul>';
                    $action .= '</div>';

                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getUser(\''.$u['id'].'\');">'.lang('Nav.edit').'</a>';
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="changeUserPass(\''.$u['id'].'\',\''.$u['username'].'\',\''.$u['role'].'\');">'.lang('Nav.password').'</a>';
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="changeUserPin(\''.$u['id'].'\',\''.$u['username'].'\',\''.$u['role'].'\');">'.lang('Nav.pin').'</a>';
                    $action .= $status;
                    $action .= '</div>';
                }

                $action = '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="openUser(\''.$u['id'].'\',\''.$u['username'].'\',\''.$u['role'].'\');">'.lang('Nav.view').'</a>';
                $action .= $status;

                $row = [];
                $row[] = $created;
                // $row[] = $u['id'];
                // $row[] = $u['role'];
                // $row[] = $u['referral_code'];
                // $row[] = $u['upline_username'];
                $row[] = $vipLevel.$username;
                // $row[] = $name.$uplineAgent.$share;
                $row[] = '<span class="badge text-bg-primary me-1">'.$u['mobile_code'].'</span>'.$u['mobile'].$uplineAgent.$share.$resetOTP;
                $row[] = $u['wallet_balance_gp']; // User Wallet
                // $row[] = $u['wallet_balance_bp']; // Profile Wallet
                $row[] = $u['free_chip_balance'];
                // $row[] = $u['free_score'];
                // $row[] = $u['reg_free_chip'];
                $row[] = $action;
                $row[] = $u['total_deposit'];
                $row[] = $u['total_withdrawal'];
                $row[] = $u['total_personal'];
                $row[] = $u['total_promotion'];
                $row[] = $u['total_adjustments'];
                $row[] = $u['total_free_scores'] + $u['total_reg_free_chips'];
                $row[] = $u['total_converted_free_chip'];
                $row[] = $u['total_rebate'];
                $row[] = !empty($u['last_login_at']) ? $lastLogin : '---';
                // $row[] = $u['last_login_at'];
                
                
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

    public function userSearch()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->UserModel->selectUserSearch([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'username' => strtolower($raw['username']),
            'status' => $raw['status'],
            'fname' => $raw['fname'],
            'mobileNo' => trim($raw['mobileNo']),
            'roleMode' => 'PT',
            'role' => $raw['role'],
            // 'userId' => (int)$raw['userId'],
            'createDate' => $raw['createDate'],
            'loginIp' => $raw['loginIp'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $u ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($u['created_at'])));
                $created = $date->toDateTimeString();

                if( $u['role']=='Agent' ):
                    $name = '<a class="text-default" href="'.base_url('downline-shareholders/'.$u['username']).'">'.$u['name'].'</a>';
                    // $name = '<a class="text-default" href="javascript:void(0);" onclick="reload(\''.$u['id'].'+'.$u['username'].'\')">'.$u['name'].'</a>';
                else:
                    $name = $u['name'];
                endif;

                switch( $u['status'] ):
                    case 'deactivated': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    case 'active': 
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'deactivated\');">'.lang('Label.active').'</a>';
                        break;

                    default:
                        $status = '---';
                endswitch;

                switch( $u['type'] ):
                    case 'PT': $mode = '<small class="badge badge-success fw-light me-1">PT</small>'; break;
                    case 'PS': $mode = '<small class="badge badge-primary fw-light me-1">PS</small>'; break;

                    default:
                        $mode = '---';
                endswitch;

                switch( $u['mobile_verified'] ):
                    case true: $mobileVerified = '<small class="badge badge-success text-lowercase">Verified</small>'; break;
                    case false: $mobileVerified = '<small class="badge badge-danger text-lowercase">Unverified</small>'; break;

                    default:
                        $mobileVerified = '---';
                endswitch;

                $uplineAgent = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.uplineag').'" onclick="affiliateUpline(\''.$u['upline_username'].'\')">';
                $uplineAgent .= '<div class="btn-icon">';
                $uplineAgent .= '<i class="fi fi-rr-user-crown"></i>';
                $uplineAgent .= '</div>';
                $uplineAgent .= '</a>';

                $share = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.refurl').'" onclick="shareQr(\''.$_ENV['affiliate'].$u['referral_code'].'\')">';
                $share .= '<div class="btn-icon">';
                $share .= '<i class="fi fi-rr-link"></i>';
                $share .= '</div>';
                $share .= '</a>';

                $lastLogin = '<div class="">';
                $lastLogin .= '<small class="btn btn-light-primary btn-sm fw-normal me-1" onclick="handleCopyIP(\''.$u['ip'].'\');">'.$u['ip'].'</small>'.$u['last_login_at'];
                $lastLogin .= '</div>';

                $vipLevel = '';

                if( $u['role']=='Agent' )
                {
                    $action = '<div class="action-group p-0">';
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="setUserScore(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setscore').'</a>';
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getShares(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.pt').'</a>';
                    // $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);">'.lang('Nav.games').'</a>';
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="'.base_url('downline-members/'.$u['username']).'">'.lang('Nav.member').'</a>';

                    // $action .= '<div class="btn-group p-0 me-1">';
                    // $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.profile').'</button>';
                    // $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                    // $action .= '<li>';
                    // $action .= '<a class="dropdown-item" href="'.base_url('user/bank-cards/'.$u['username']).'">'.lang('Nav.bankcard').'</a>';
                    // $action .= '</li>';
                    // $action .= '<li class="dropdown-divider"></li>';
                    // $action .= '<li>';
                    // $action .= '<a class="dropdown-item" href="'.base_url('user/transaction-history/'.$u['username']).'">'.lang('Nav.tranxhistory').'</a>';
                    // $action .= '</li>';
                    // $action .= '</ul>';
                    // $action .= '</div>';

                    $action .= '<div class="btn-group p-0 me-1">';
                    $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.reports').'</button>';
                    $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('user-statistics/'.$u['username']).'">'.lang('Nav.statisticsreport').'</a>';
                    $action .= '</li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('user/transaction-history/'.$u['username']).'">'.lang('Nav.tranxhistory').'</a>';
                    $action .= '</li>';
                    $action .= '<li class="dropdown-divider"></li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('user/winlose-report/'.$u['username']).'">'.lang('Nav.winlosereport').'</a>';
                    $action .= '</li>';
                    $action .= '<li class="dropdown-divider"></li>';
                    // $action .= '<li>';
                    // $action .= '<a class="dropdown-item" href="">'.lang('Nav.agplreport').'</a>';
                    // $action .= '</li>';
                    // $action .= '<li>';
                    // $action .= '<a class="dropdown-item" href="">'.lang('Nav.aglottoplreport').'</a>';
                    // $action .= '</li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="">'.lang('Nav.agcommreport').'</a>';
                    $action .= '</li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="">'.lang('Nav.agcommexpreport').'</a>';
                    $action .= '</li>';
                    $action .= '</ul>';
                    $action .= '</div>';

                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getUser(\''.$u['id'].'\');">'.lang('Nav.edit').'</a>';
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="changeUserPass(\''.$u['id'].'\',\''.$u['username'].'\',\''.$u['role'].'\');">'.lang('Nav.password').'</a>';
                    $action .= $status;
                    $action .= '</div>';
                }
                elseif( $u['role']=='Member' )
                {
                    if( $u['vip_level']>$u['vip_level_override'] )
                    {
                        $vipLevel .= '<label class="d-inline-block badge text-bg-light m-0 me-1"><i class="fi fi-sr-trophy-star me-1 d-inline-block text-warning"></i>'.$u['vip_level'].'</label>';
                    } 
                    elseif( $u['vip_level']<$u['vip_level_override'] )
                    {
                        $vipLevel .= '<label class="d-inline-block badge text-bg-light m-0 me-1"><i class="fi fi-sr-trophy-star me-1 d-inline-block text-warning"></i>'.$u['vip_level_override'].'</label>';
                    }
                    else {
                        $vipLevel .= '<label class="d-inline-block badge text-bg-light m-0 me-1"><i class="fi fi-sr-trophy-star me-1 d-inline-block text-warning"></i>0</label>';
                    }

                    $action = '<div class="action-group p-0">';
                    $action .= '<a class="btn btn-danger btn-sm me-1" href="javascript:void(0);" onclick="checkUserTurnover(\''.$u['id'].'\');"><i class="fi fi-sr-broom"></i></a>';
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="showUserGameProviders(\'gameProvider-list\',\''.$u['username'].'\',\''.$u['id'].'\');"><i class="fi fi-sr-gamepad"></i></a>';
                    // $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="setUserScore(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setscore').'</a>';
                    // $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);">'.lang('Nav.games').'</a>';

                    $action .= '<div class="btn-group p-0 me-1">';
                    $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.setscore').'</button>';
                    $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="setUserScore(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setscore').'</a>';
                    $action .= '</li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="setManualInOut(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.manualinout').'</a>';
                    $action .= '</li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="setFreeScore(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setfreescore').'</a>';
                    $action .= '</li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="setPromotion(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setpromo').'</a>';
                    $action .= '</li>';
                    $action .= '</ul>';
                    $action .= '</div>';

                    $action .= '<div class="btn-group p-0 me-1">';
                    $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.profile').'</button>';
                    $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('user/bank-cards/'.$u['username']).'">'.lang('Nav.bankcard').'</a>';
                    $action .= '</li>';
                    $action .= '<li class="dropdown-divider"></li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('affiliate-downline/'.$u['username']).'">'.lang('Nav.affdownline').'</a>';
                    $action .= '</li>';
                    $action .= '</ul>';
                    $action .= '</div>';

                    $action .= '<div class="btn-group p-0 me-1">';
                    $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.reports').'</button>';
                    $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('user-statistics/'.$u['username']).'">'.lang('Nav.statisticsreport').'</a>';
                    $action .= '</li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('user/transaction-history/'.$u['username']).'">'.lang('Nav.tranxhistory').'</a>';
                    $action .= '</li>';
                    $action .= '<li class="dropdown-divider"></li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('user/winlose-report/'.$u['username']).'">'.lang('Nav.winlosereport').'</a>';
                    $action .= '</li>';
                    $action .= '<li class="dropdown-divider"></li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('bet-log/'.$u['username']).'">'.lang('Nav.betlog').'</a>';
                    $action .= '</li>';
                    $action .= '<li>';
                    $action .= '<a class="dropdown-item" href="'.base_url('score-log/'.$u['username']).'">'.lang('Nav.scorelog').'</a>';
                    $action .= '</li>';
                    $action .= '</ul>';
                    $action .= '</div>';

                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getUser(\''.$u['id'].'\');">'.lang('Nav.edit').'</a>';
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="changeUserPass(\''.$u['id'].'\',\''.$u['username'].'\',\''.$u['role'].'\');">'.lang('Nav.password').'</a>';
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="changeUserPin(\''.$u['id'].'\',\''.$u['username'].'\',\''.$u['role'].'\');">'.lang('Nav.pin').'</a>';
                    $action .= $status;
                    $action .= '</div>';
                }

                $row = [];
                // $row[] = $u['id'];
                // $row[] = $u['role'];
                // $row[] = $u['referral_code'];
                // $row[] = $u['upline_username'];
                $row[] = $u['username'];
                $row[] = $vipLevel.$name.$uplineAgent.$share;
                $row[] = $u['mobile'];
                $row[] = $u['wallet_balance_gp']; // User Wallet
                // $row[] = $u['wallet_balance_bp']; // Profile Wallet
                $row[] = $u['role']=='Member' ? number_format($u['total_deposit'],2,'.',',') : 'N/A';
                $row[] = $u['role']=='Member' ? number_format($u['total_withdrawal'],2,'.',',') : 'N/A';

                $row[] = !empty($u['last_login_at']) ? $lastLogin : '---';
                // $row[] = $u['last_login_at'];
                $row[] = $created;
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

    /*
    * End User Search
    */

    /*
    * Admin & Sub-Account
    */

    public function modifySubAccStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'subAccId' => (int)$this->request->getpost('params')['subAccId'],
            'status' => $this->request->getpost('params')['status']
        ];
        $res = $this->UserModel->updateSubAccount($payload);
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

    public function modifySubAcc()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'subAccId' => (int)$this->request->getpost('params')['subAccId'],
            'password' => $this->request->getpost('params')['newPassSubAcc'],
            'remark' => $this->request->getpost('params')['remark']
        ];
        $res = $this->UserModel->updateSubAccount($payload);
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

    public function addSubAccount()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $permission = '{"profit_sharing":{"pf_settlement":1},"user":{"agent":1,"member":1,"member_group":1},"game_provider":{"game_provider":1},"payment":{"payment_pending":1,"payment_history":1},"promotion":{"promo_list":1,"promo_category":1},"commission":{"comm_settings":1},"risk_control":{"risk_withdrawal":1,"risk_banned_ip":1},"report":{"winlose_report":1,"game_summary":1,"agent_comm":1,"agent_comm_expenses":1,"affiliate_report":1,"loss_rebate_report":1,"self_loss_rebate_report":1,"fortune_wheel_report":1},"settings":{"bank_card":1,"payment_gateway":1,"banner":1,"bank":1,"currency":1,"seo":1},"otp":{"otp_list":1,"otp_limit":1,"sms":1},"support":{"support":1},"announcement":{"announcement_list":1,"add_announcement":1,"edit_announcement":1},"faq":{"faq":1}}';

        $payload = [
            'username' => strtoupper($this->request->getpost('params')['username']),
            'password' => $this->request->getpost('params')['newPassSubAcc'],
            'remark' => $this->request->getpost('params')['remark'],
            'permission' => $permission
        ];
        $res = $this->UserModel->insertSubAcc($payload);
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

    public function getSubAccount()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $subAccId = isset($this->request->getpost('params')['subAccId']) ? $this->request->getpost('params')['subAccId'] : $this->request->getpost('subAccId');

        $payload = [
            'subAccId' => (int)$subAccId,
        ];
        $res = $this->UserModel->selectSubAccount($payload);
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

    public function subAccountListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->UserModel->selectAllSubAccountsWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $u ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($u['created_at'])));
                $created = $date->toDateTimeString();

                switch( $u['status'] ):
                    case 'inactive': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeSubAccStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    case 'active': 
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeSubAccStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'inactive\');">'.lang('Label.active').'</a>';
                        break;

                    default:
                        $status = '---';
                endswitch;

                $action = '<div class="action-group p-0">';
                $action .= $status;
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getSubAcc(\''.$u['id'].'\');">'.lang('Nav.edit').'</a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getSubAccPermission(\''.$u['id'].'\',\''.$_SESSION['role'].'\');">'.lang('Nav.permission').'</a>';
                $action .= '</div>';

                $row = [];
                $row[] = $created;
                $row[] = $u['username'];
                $row[] = !empty($u['remark']) ? $u['remark'] : '---';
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

    /*
    * End Admin & Sub-Account
    */

    /*
    * Member
    */

    public function addMember()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        if( $_SESSION['role']=='admin' ):
            $referral = $_ENV['companyReferral'];
        else:
            $referral = $_SESSION['referralCode'];
        endif;

        $payload = [
            'username' => strtolower($this->request->getpost('params')['username']),
            'password' => $this->request->getpost('params')['password'],
            // 'type' => strtolower($this->request->getpost('params')['userType']),
            'type' => 'PT',
            'name' => $this->request->getpost('params')['fname'],
            'country' => $this->request->getpost('params')['countryCode'],
            'phone_country_code' => $this->request->getpost('params')['phoneCountryCode'],
            'phone_number' => $this->request->getpost('params')['mobileNo'],
            'referral' => $referral,
        ];
        $res = $this->UserModel->insertUser($payload);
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

    public function memberDownlineListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->UserModel->selectAllUsersWithPagination([
            'role' => 'member',
            'parent' => $raw['parent'],
            // 'roleMode' => $raw['roleMode'],
            'roleMode' => 'PT',
            'username' => $raw['username'],
            'mobileNo' => $raw['mobileNo'],
            'status' => $raw['status'],
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
        ]);
        // echo json_encode($payload);
        
        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $u ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($u['created_at'])));
                $created = $date->toDateTimeString();

                if( $u['role']=='Agent' ):
                    // $name = '<a class="text-default" href="'.base_url('downline-agents/'.$u['username']).'">'.$u['name'].'</a>';
                    $name = '<a class="text-default" href="javascript:void(0);" onclick="reload(\''.$u['id'].'+'.$u['username'].'\')">'.$u['name'].'</a>';
                else:
                    $name = $u['name'];
                endif;

                switch( $u['status'] ):
                    case 'deactivated': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    default:
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'deactivated\');">'.lang('Label.active').'</a>';
                endswitch;

                switch( $u['type'] ):
                    case 'PT': $mode = '<small class="badge badge-success fw-light me-1">PT</small>'; break;

                    default:
                        $mode = '<small class="badge badge-primary fw-light me-1">PS</small>';
                endswitch;

                // switch( $u['mobile_verified'] ):
                //     case true: $mobileVerified = '<small class="badge badge-success text-lowercase">Verified</small>'; break;

                //     default:
                //         $mobileVerified = '<small class="badge badge-danger text-lowercase">Unverified</small>';
                // endswitch;

                $uplineAgent = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.uplineag').'" onclick="affiliateUpline(\''.$u['upline_username'].'\')">';
                $uplineAgent .= '<div class="btn-icon">';
                $uplineAgent .= '<i class="fi fi-rr-user-crown"></i>';
                $uplineAgent .= '</div>';
                $uplineAgent .= '</a>';

                $share = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.refurl').'" onclick="shareQr(\''.$_ENV['affiliate'].$u['referral_code'].'\')">';
                $share .= '<div class="btn-icon">';
                $share .= '<i class="fi fi-rr-link"></i>';
                $share .= '</div>';
                $share .= '</a>';

                $lastLogin = '<div class="">';
                $lastLogin .= '<small class="btn btn-light-primary btn-sm fw-normal me-1" onclick="handleCopyIP(\''.$u['ip'].'\');">'.$u['ip'].'</small>'.$u['last_login_at'];
                $lastLogin .= '</div>';

                $vipLevel = '';
                if( $u['vip_level']>$u['vip_level_override'] )
                {
                    $vipLevel .= '<label class="d-inline-block badge text-bg-light me-1"><i class="fi fi-sr-trophy-star me-1 d-inline-block text-warning"></i>'.$u['vip_level'].'</label>';
                } 
                elseif( $u['vip_level']<$u['vip_level_override'] )
                {
                    $vipLevel .= '<label class="d-inline-block badge text-bg-light me-1"><i class="fi fi-sr-trophy-star me-1 d-inline-block text-warning"></i>'.$u['vip_level_override'].'</label>';
                }
                else {
                    $vipLevel .= '<label class="d-inline-block badge text-bg-light me-1"><i class="fi fi-sr-trophy-star me-1 d-inline-block text-warning"></i>0</label>';
                }
                
                $action = '<div class="action-group p-0">';
                $action .= '<a class="btn btn-danger btn-sm me-1" href="javascript:void(0);" onclick="checkUserTurnover(\''.$u['id'].'\');"><i class="fi fi-sr-broom"></i></a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="showUserGameProviders(\'gameProvider-list\',\''.$u['username'].'\',\''.$u['id'].'\');"><i class="fi fi-sr-gamepad"></i></a>';
                // $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="setUserScore(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setscore').'</a>';
                // $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);">'.lang('Nav.games').'</a>';

                $action .= '<div class="btn-group p-0 me-1">';
                $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.setscore').'</button>';
                $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="setUserScore(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setscore').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="setManualInOut(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.manualinout').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="setFreeScore(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setfreescore').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="setPromotion(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setpromo').'</a>';
                $action .= '</li>';
                $action .= '</ul>';
                $action .= '</div>';

                $action .= '<div class="btn-group p-0 me-1">';
                $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.profile').'</button>';
                $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user/bank-cards/'.$u['username']).'">'.lang('Nav.bankcard').'</a>';
                $action .= '</li>';
                $action .= '<li class="dropdown-divider"></li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('affiliate-downline/'.$u['username']).'">'.lang('Nav.affdownline').'</a>';
                $action .= '</li>';
                $action .= '</ul>';
                $action .= '</div>';

                $action .= '<div class="btn-group p-0 me-1">';
                $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.reports').'</button>';
                $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user-statistics/'.$u['username']).'">'.lang('Nav.statisticsreport').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user/transaction-history/'.$u['username']).'">'.lang('Nav.tranxhistory').'</a>';
                $action .= '</li>';
                $action .= '<li class="dropdown-divider"></li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user/winlose-report/'.$u['username']).'">'.lang('Nav.winlosereport').'</a>';
                $action .= '</li>';
                $action .= '<li class="dropdown-divider"></li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('bet-log/'.$u['username']).'">'.lang('Nav.betlog').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('score-log/'.$u['username']).'">'.lang('Nav.scorelog').'</a>';
                $action .= '</li>';
                $action .= '</ul>';
                $action .= '</div>';

                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getUser(\''.$u['id'].'\');">'.lang('Nav.edit').'</a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="changeUserPass(\''.$u['id'].'\',\''.$u['username'].'\',\''.$u['role'].'\');">'.lang('Nav.password').'</a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="changeUserPin(\''.$u['id'].'\',\''.$u['username'].'\',\''.$u['role'].'\');">'.lang('Nav.pin').'</a>';
                $action .= $status;
                $action .= '</div>';

                $row = [];
                // $row[] = $u['id'];
                // $row[] = $u['role'];
                // $row[] = $u['referral_code'];
                // $row[] = $u['upline_username'];
                $row[] = $u['username'];
                $row[] = $vipLevel.$name.$uplineAgent.$share;
                $row[] = $mode.$u['mobile'];
                $row[] = $u['wallet_balance_gp']; // User Wallet
                // $row[] = $u['wallet_balance_bp']; // Profile Wallet
                $row[] = $u['total_deposit'];
                $row[] = $u['total_withdrawal'];
                $row[] = !empty($u['last_login_at']) ? $lastLogin : '---';
                // $row[] = $u['last_login_at'];
                $row[] = $created;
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

    public function memberListWithPagination2()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->UserModel->selectAllUsersWithPagination([
            'role' => 'member',
            'parent' => $raw['parent'],
            // 'roleMode' => $raw['roleMode'],
            'roleMode' => 'PT',
            'username' => $raw['username'],
            'mobileNo' => $raw['mobileNo'],
            'status' => $raw['status'],
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
        ]);
        // echo json_encode($payload);
        
        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $u ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($u['created_at'])));
                $created = $date->toDateTimeString();

                if( $u['role']=='Agent' ):
                    // $name = '<a class="text-default" href="'.base_url('downline-agents/'.$u['username']).'">'.$u['name'].'</a>';
                    $name = '<a class="text-default" href="javascript:void(0);" onclick="reload(\''.$u['id'].'+'.$u['username'].'\')">'.$u['name'].'</a>';
                else:
                    $name = $u['name'];
                endif;

                switch( $u['status'] ):
                    case 'deactivated': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    default:
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'deactivated\');">'.lang('Label.active').'</a>';
                endswitch;

                switch( $u['type'] ):
                    case 'PT': $mode = '<small class="badge badge-success fw-light me-1">PT</small>'; break;

                    default:
                        $mode = '<small class="badge badge-primary fw-light me-1">PS</small>';
                endswitch;

                // switch( $u['mobile_verified'] ):
                //     case true: $mobileVerified = '<small class="badge badge-success text-lowercase">Verified</small>'; break;

                //     default:
                //         $mobileVerified = '<small class="badge badge-danger text-lowercase">Unverified</small>';
                // endswitch;

                $uplineAgent = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.uplineag').'" onclick="affiliateUpline(\''.$u['upline_username'].'\')">';
                $uplineAgent .= '<div class="btn-icon">';
                $uplineAgent .= '<i class="fi fi-rr-user-crown"></i>';
                $uplineAgent .= '</div>';
                $uplineAgent .= '</a>';

                $share = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.refurl').'" onclick="shareQr(\''.$_ENV['affiliate'].$u['referral_code'].'\')">';
                $share .= '<div class="btn-icon">';
                $share .= '<i class="fi fi-rr-link"></i>';
                $share .= '</div>';
                $share .= '</a>';

                $lastLogin = '<div class="">';
                $lastLogin .= '<small class="btn btn-light-primary btn-sm fw-normal me-1" onclick="handleCopyIP(\''.$u['ip'].'\');">'.$u['ip'].'</small>'.$u['last_login_at'];
                $lastLogin .= '</div>';

                $vipLevel = '';
                if( $u['vip_level']>=$u['vip_level_override'] )
                {
                    $vipLevel .= '<label class="d-inline-block badge text-bg-light m-0 me-1"><i class="fi fi-sr-trophy-star me-1 d-inline-block text-warning"></i>'.$u['vip_level'].'</label>';
                } 
                // elseif( $u['vip_level']<=$u['vip_level_override'] )
                // {
                //     $vipLevel .= '<label class="d-inline-block badge text-bg-light m-0 me-1"><i class="fi fi-sr-trophy-star me-1 d-inline-block text-warning"></i>'.$u['vip_level_override'].'</label>';
                // }
                else {
                    $vipLevel .= '<label class="d-inline-block badge text-bg-light m-0 me-1"><i class="fi fi-sr-trophy-star me-1 d-inline-block text-warning"></i>0</label>';
                }

                $action = '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="openUser(\''.$u['id'].'\',\''.$u['username'].'\',\''.$u['role'].'\');">'.lang('Nav.view').'</a>';
                $action .= $status;

                $row = [];
                $row[] = $created;
                // $row[] = $u['id'];
                // $row[] = $u['role'];
                // $row[] = $u['referral_code'];
                // $row[] = $u['upline_username'];
                $row[] = $vipLevel.'<a href="javascript:void(0);" class="user-select-all" onclick="copy(\''.$u['username'].'\');">'.$u['username'].'</a>';
                // $row[] = $name.$uplineAgent.$share;
                $row[] = '<span class="badge text-bg-primary me-1">'.$u['mobile_code'].'</span>'.$u['mobile'].$uplineAgent.$share;
                $row[] = $u['wallet_balance_gp']; // User Wallet
                // $row[] = $u['wallet_balance_bp']; // Profile Wallet
                $row[] = $u['free_chip_balance'];
                // $row[] = $u['free_score'];
                // $row[] = $u['reg_free_chip'];
                $row[] = $action;
                $row[] = $u['total_deposit'];
                $row[] = $u['total_withdrawal'];
                $row[] = $u['total_personal'];
                $row[] = $u['total_promotion'];
                $row[] = $u['total_adjustments'];
                $row[] = $u['total_free_scores'] + $u['total_reg_free_chips'];
                $row[] = $u['total_converted_free_chip'];
                $row[] = $u['total_rebate'];
                $row[] = !empty($u['last_login_at']) ? $lastLogin : '---';
                // $row[] = $u['last_login_at'];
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

    public function memberListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->UserModel->selectAllUsersWithPagination([
            'role' => 'member',
            'parent' => $raw['parent'],
            // 'roleMode' => $raw['roleMode'],
            'roleMode' => 'PT',
            'username' => $raw['username'],
            'mobileNo' => $raw['mobileNo'],
            'status' => $raw['status'],
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
        ]);
        // echo json_encode($payload);
        
        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $u ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($u['created_at'])));
                $created = $date->toDateTimeString();

                if( $u['role']=='Agent' ):
                    // $name = '<a class="text-default" href="'.base_url('downline-agents/'.$u['username']).'">'.$u['name'].'</a>';
                    $name = '<a class="text-default" href="javascript:void(0);" onclick="reload(\''.$u['id'].'+'.$u['username'].'\')">'.$u['name'].'</a>';
                else:
                    $name = $u['name'];
                endif;

                switch( $u['status'] ):
                    case 'deactivated': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    default:
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'deactivated\');">'.lang('Label.active').'</a>';
                endswitch;

                switch( $u['type'] ):
                    case 'PT': $mode = '<small class="badge badge-success fw-light me-1">PT</small>'; break;

                    default:
                        $mode = '<small class="badge badge-primary fw-light me-1">PS</small>';
                endswitch;

                // switch( $u['mobile_verified'] ):
                //     case true: $mobileVerified = '<small class="badge badge-success text-lowercase">Verified</small>'; break;

                //     default:
                //         $mobileVerified = '<small class="badge badge-danger text-lowercase">Unverified</small>';
                // endswitch;

                $uplineAgent = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.uplineag').'" onclick="affiliateUpline(\''.$u['upline_username'].'\')">';
                $uplineAgent .= '<div class="btn-icon">';
                $uplineAgent .= '<i class="fi fi-rr-user-crown"></i>';
                $uplineAgent .= '</div>';
                $uplineAgent .= '</a>';

                $share = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.refurl').'" onclick="shareQr(\''.$_ENV['affiliate'].$u['referral_code'].'\')">';
                $share .= '<div class="btn-icon">';
                $share .= '<i class="fi fi-rr-link"></i>';
                $share .= '</div>';
                $share .= '</a>';

                $lastLogin = '<div class="">';
                $lastLogin .= '<small class="btn btn-light-primary btn-sm fw-normal me-1" onclick="handleCopyIP(\''.$u['ip'].'\');">'.$u['ip'].'</small>'.$u['last_login_at'];
                $lastLogin .= '</div>';

                $vipLevel = '';
                if( $u['vip_level']>$u['vip_level_override'] )
                {
                    $vipLevel .= '<label class="d-inline-block badge text-bg-light m-0 me-1"><i class="fi fi-sr-trophy-star me-1 d-inline-block text-warning"></i>'.$u['vip_level'].'</label>';
                } 
                elseif( $u['vip_level']<$u['vip_level_override'] )
                {
                    $vipLevel .= '<label class="d-inline-block badge text-bg-light m-0 me-1"><i class="fi fi-sr-trophy-star me-1 d-inline-block text-warning"></i>'.$u['vip_level_override'].'</label>';
                }
                else {
                    $vipLevel .= '<label class="d-inline-block badge text-bg-light m-0 me-1"><i class="fi fi-sr-trophy-star me-1 d-inline-block text-warning"></i>0</label>';
                }
                
                $action = '<div class="action-group p-0">';
                $action .= '<a class="btn btn-danger btn-sm me-1" href="javascript:void(0);" onclick="checkUserTurnover(\''.$u['id'].'\');"><i class="fi fi-sr-broom"></i></a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="showUserGameProviders(\'gameProvider-list\',\''.$u['username'].'\',\''.$u['id'].'\');"><i class="fi fi-sr-gamepad"></i></a>';
                // $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="setUserScore(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setscore').'</a>';
                // $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);">'.lang('Nav.games').'</a>';

                $action .= '<div class="btn-group p-0 me-1">';
                $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.setscore').'</button>';
                $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="setUserScore(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setscore').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="setManualInOut(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.manualinout').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="setFreeScore(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setfreescore').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="setPromotion(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setpromo').'</a>';
                $action .= '</li>';
                $action .= '</ul>';
                $action .= '</div>';

                $action .= '<div class="btn-group p-0 me-1">';
                $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.profile').'</button>';
                $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user/bank-cards/'.$u['username']).'">'.lang('Nav.bankcard').'</a>';
                $action .= '</li>';
                $action .= '<li class="dropdown-divider"></li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('affiliate-downline/'.$u['username']).'">'.lang('Nav.affdownline').'</a>';
                $action .= '</li>';
                $action .= '</ul>';
                $action .= '</div>';

                $action .= '<div class="btn-group p-0 me-1">';
                $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.reports').'</button>';
                $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user-statistics/'.$u['username']).'">'.lang('Nav.statisticsreport').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user/transaction-history/'.$u['username']).'">'.lang('Nav.tranxhistory').'</a>';
                $action .= '</li>';
                $action .= '<li class="dropdown-divider"></li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user/winlose-report/'.$u['username']).'">'.lang('Nav.winlosereport').'</a>';
                $action .= '</li>';
                $action .= '<li class="dropdown-divider"></li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('bet-log/'.$u['username']).'">'.lang('Nav.betlog').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('score-log/'.$u['username']).'">'.lang('Nav.scorelog').'</a>';
                $action .= '</li>';
                $action .= '</ul>';
                $action .= '</div>';

                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getUser(\''.$u['id'].'\');">'.lang('Nav.edit').'</a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="changeUserPass(\''.$u['id'].'\',\''.$u['username'].'\',\''.$u['role'].'\');">'.lang('Nav.password').'</a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="changeUserPin(\''.$u['id'].'\',\''.$u['username'].'\',\''.$u['role'].'\');">'.lang('Nav.pin').'</a>';
                $action .= $status;
                $action .= '</div>';

                $row = [];
                // $row[] = $u['id'];
                // $row[] = $u['role'];
                // $row[] = $u['referral_code'];
                // $row[] = $u['upline_username'];
                $row[] = $u['username'];
                $row[] = $vipLevel.$name.$uplineAgent.$share;
                $row[] = $u['mobile'];
                $row[] = $u['wallet_balance_gp']; // User Wallet
                // $row[] = $u['wallet_balance_bp']; // Profile Wallet
                $row[] = $u['total_deposit'];
                $row[] = $u['total_withdrawal'];
                $row[] = !empty($u['last_login_at']) ? $lastLogin : '---';
                // $row[] = $u['last_login_at'];
                $row[] = $created;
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

    /*
    * End Member
    */

    /*
    * Agent
    */

    public function addAgent()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        if( $_SESSION['role']=='admin' ):
            $referral = $_ENV['companyReferral'];
        else:
            $referral = $_SESSION['referralCode'];
        endif;

        $payload = [
            'username' => strtoupper($this->request->getpost('params')['username']),
            'password' => $this->request->getpost('params')['password'],
            'type' => 'PT',
            'name' => $this->request->getpost('params')['fname'],
            'country' => $this->request->getpost('params')['countryCode'],
            'phone_country_code' => $this->request->getpost('params')['phoneCountryCode'],
            'phone_number' => $this->request->getpost('params')['mobileNo'],
            'referral' => $referral,
        ];
        $res = $this->UserModel->insertUser($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            // Setup Shares
            // $setupShares = $this->setUpUserShares($uid,$casinoAgComm,$sportAgComm);
            // End Setup Shares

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

    public function agentListWithPagination2()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->UserModel->selectAllUsersWithPagination([
            'role' => 'agent',
            'parent' => $raw['parent'],
            // 'roleMode' => $raw['roleMode'],
            'roleMode' => 'PT',
            'username' => $raw['username'],
            'mobileNo' => $raw['mobileNo'],
            'status' => $raw['status'],
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
        ]);
        // echo json_encode($payload);
        
        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $u ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($u['created_at'])));
                $created = $date->toDateTimeString();

                if( $u['role']=='Agent' ):
                    // $name = '<a class="text-default" href="'.base_url('downline-agents/'.$u['username']).'">'.$u['name'].'</a>';
                    $name = '<a class="text-default" href="javascript:void(0);" onclick="reload(\''.$u['id'].'+'.$u['username'].'\')">'.$u['name'].'</a>';
                else:
                    $name = $u['name'];
                endif;

                switch( $u['status'] ):
                    case 'deactivated': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    default:
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'deactivated\');">'.lang('Label.active').'</a>';
                endswitch;

                switch( $u['type'] ):
                    case 'PT': $mode = '<small class="badge badge-success fw-light me-1">PT</small>'; break;

                    default:
                        $mode = '<small class="badge badge-primary fw-light me-1">PS</small>';
                endswitch;

                // switch( $u['mobile_verified'] ):
                //     case true: $mobileVerified = '<small class="badge badge-success text-lowercase">Verified</small>'; break;

                //     default:
                //         $mobileVerified = '<small class="badge badge-danger text-lowercase">Unverified</small>';
                // endswitch;

                $uplineAgent = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.uplineag').'" onclick="affiliateUpline(\''.$u['upline_username'].'\')">';
                $uplineAgent .= '<div class="btn-icon">';
                $uplineAgent .= '<i class="fi fi-rr-user-crown"></i>';
                $uplineAgent .= '</div>';
                $uplineAgent .= '</a>';

                $share = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.refurl').'" onclick="shareQr(\''.$_ENV['affiliate'].$u['referral_code'].'\')">';
                $share .= '<div class="btn-icon">';
                $share .= '<i class="fi fi-rr-link"></i>';
                $share .= '</div>';
                $share .= '</a>';

                $lastLogin = '<div class="">';
                $lastLogin .= '<small class="btn btn-light-primary btn-sm fw-normal me-1" onclick="handleCopyIP(\''.$u['ip'].'\');">'.$u['ip'].'</small>'.$u['last_login_at'];
                $lastLogin .= '</div>';

                $action = '<div class="action-group p-0">';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="setUserScore(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setscore').'</a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getShares(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.shares').'</a>';
                // $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);">'.lang('Nav.games').'</a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="'.base_url('downline-members/'.$u['username']).'">'.lang('Nav.member').'</a>';

                // $action .= '<div class="btn-group p-0 me-1">';
                // $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.profile').'</button>';
                // $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                // $action .= '<li>';
                // $action .= '<a class="dropdown-item" href="'.base_url('user/bank-cards/'.$u['username']).'">'.lang('Nav.bankcard').'</a>';
                // $action .= '</li>';
                // $action .= '<li class="dropdown-divider"></li>';
                // $action .= '<li>';
                // $action .= '<a class="dropdown-item" href="'.base_url('user/transaction-history/'.$u['username']).'">'.lang('Nav.tranxhistory').'</a>';
                // $action .= '</li>';
                // $action .= '</ul>';
                // $action .= '</div>';

                $action .= '<div class="btn-group p-0 me-1">';
                $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.reports').'</button>';
                $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user-statistics/'.$u['username']).'">'.lang('Nav.statisticsreport').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user/transaction-history/'.$u['username']).'">'.lang('Nav.tranxhistory').'</a>';
                $action .= '</li>';
                $action .= '<li class="dropdown-divider"></li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user/winlose-report/'.$u['username']).'">'.lang('Nav.winlosereport').'</a>';
                $action .= '</li>';
                $action .= '<li class="dropdown-divider"></li>';
                // $action .= '<li>';
                // $action .= '<a class="dropdown-item" href="">'.lang('Nav.agplreport').'</a>';
                // $action .= '</li>';
                // $action .= '<li>';
                // $action .= '<a class="dropdown-item" href="">'.lang('Nav.aglottoplreport').'</a>';
                // $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="">'.lang('Nav.agcommreport').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="">'.lang('Nav.agcommexpreport').'</a>';
                $action .= '</li>';
                $action .= '</ul>';
                $action .= '</div>';

                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getUser(\''.$u['id'].'\');">'.lang('Nav.view').'</a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="changeUserPass(\''.$u['id'].'\',\''.$u['username'].'\',\''.$u['role'].'\');">'.lang('Nav.password').'</a>';
                $action .= $status;
                $action .= '</div>';

                $row = [];
                // $row[] = $u['id'];
                // $row[] = $u['role'];
                // $row[] = $u['referral_code'];
                // $row[] = $u['upline_username'];
                $row[] = '<a href="javascript:void(0);" class="user-select-all" onclick="copy(\''.$u['username'].'\');">'.$u['username'].'</a>';
                $row[] = $name.$uplineAgent.$share;
                $row[] = '<span class="badge text-bg-primary me-1">'.$u['mobile_code'].'</span>'.$u['mobile'];
                $row[] = $u['wallet_balance_gp']; // User Wallet
                // $row[] = $u['wallet_balance_bp']; // Profile Wallet
                $row[] = !empty($u['last_login_at']) ? $lastLogin : '---';
                // $row[] = $u['last_login_at'];
                $row[] = $created;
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

    public function agentListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->UserModel->selectAllUsersWithPagination([
            'role' => 'agent',
            'parent' => $raw['parent'],
            // 'roleMode' => $raw['roleMode'],
            'roleMode' => 'PT',
            'username' => $raw['username'],
            'mobileNo' => $raw['mobileNo'],
            'status' => $raw['status'],
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
        ]);
        // echo json_encode($payload);
        
        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $u ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($u['created_at'])));
                $created = $date->toDateTimeString();

                if( $u['role']=='Agent' ):
                    // $name = '<a class="text-default" href="'.base_url('downline-agents/'.$u['username']).'">'.$u['name'].'</a>';
                    $name = '<a class="text-default" href="javascript:void(0);" onclick="reload(\''.$u['id'].'+'.$u['username'].'\')">'.$u['name'].'</a>';
                else:
                    $name = $u['name'];
                endif;

                switch( $u['status'] ):
                    case 'deactivated': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    default:
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'deactivated\');">'.lang('Label.active').'</a>';
                endswitch;

                switch( $u['type'] ):
                    case 'PT': $mode = '<small class="badge badge-success fw-light me-1">PT</small>'; break;

                    default:
                        $mode = '<small class="badge badge-primary fw-light me-1">PS</small>';
                endswitch;

                // switch( $u['mobile_verified'] ):
                //     case true: $mobileVerified = '<small class="badge badge-success text-lowercase">Verified</small>'; break;

                //     default:
                //         $mobileVerified = '<small class="badge badge-danger text-lowercase">Unverified</small>';
                // endswitch;

                $uplineAgent = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.uplineag').'" onclick="affiliateUpline(\''.$u['upline_username'].'\')">';
                $uplineAgent .= '<div class="btn-icon">';
                $uplineAgent .= '<i class="fi fi-rr-user-crown"></i>';
                $uplineAgent .= '</div>';
                $uplineAgent .= '</a>';

                $share = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.refurl').'" onclick="shareQr(\''.$_ENV['affiliate'].$u['referral_code'].'\')">';
                $share .= '<div class="btn-icon">';
                $share .= '<i class="fi fi-rr-link"></i>';
                $share .= '</div>';
                $share .= '</a>';

                $lastLogin = '<div class="">';
                $lastLogin .= '<small class="btn btn-light-primary btn-sm fw-normal me-1" onclick="handleCopyIP(\''.$u['ip'].'\');">'.$u['ip'].'</small>'.$u['last_login_at'];
                $lastLogin .= '</div>';

                $action = '<div class="action-group p-0">';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="setUserScore(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setscore').'</a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getShares(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.shares').'</a>';
                // $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);">'.lang('Nav.games').'</a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="'.base_url('downline-members/'.$u['username']).'">'.lang('Nav.member').'</a>';

                // $action .= '<div class="btn-group p-0 me-1">';
                // $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.profile').'</button>';
                // $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                // $action .= '<li>';
                // $action .= '<a class="dropdown-item" href="'.base_url('user/bank-cards/'.$u['username']).'">'.lang('Nav.bankcard').'</a>';
                // $action .= '</li>';
                // $action .= '<li class="dropdown-divider"></li>';
                // $action .= '<li>';
                // $action .= '<a class="dropdown-item" href="'.base_url('user/transaction-history/'.$u['username']).'">'.lang('Nav.tranxhistory').'</a>';
                // $action .= '</li>';
                // $action .= '</ul>';
                // $action .= '</div>';

                $action .= '<div class="btn-group p-0 me-1">';
                $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.reports').'</button>';
                $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user-statistics/'.$u['username']).'">'.lang('Nav.statisticsreport').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user/transaction-history/'.$u['username']).'">'.lang('Nav.tranxhistory').'</a>';
                $action .= '</li>';
                $action .= '<li class="dropdown-divider"></li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user/winlose-report/'.$u['username']).'">'.lang('Nav.winlosereport').'</a>';
                $action .= '</li>';
                $action .= '<li class="dropdown-divider"></li>';
                // $action .= '<li>';
                // $action .= '<a class="dropdown-item" href="">'.lang('Nav.agplreport').'</a>';
                // $action .= '</li>';
                // $action .= '<li>';
                // $action .= '<a class="dropdown-item" href="">'.lang('Nav.aglottoplreport').'</a>';
                // $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="">'.lang('Nav.agcommreport').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="">'.lang('Nav.agcommexpreport').'</a>';
                $action .= '</li>';
                $action .= '</ul>';
                $action .= '</div>';

                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getUser(\''.$u['id'].'\');">'.lang('Nav.edit').'</a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="changeUserPass(\''.$u['id'].'\',\''.$u['username'].'\',\''.$u['role'].'\');">'.lang('Nav.password').'</a>';
                $action .= $status;
                $action .= '</div>';

                $row = [];
                // $row[] = $u['id'];
                // $row[] = $u['role'];
                // $row[] = $u['referral_code'];
                // $row[] = $u['upline_username'];
                $row[] = $u['username'];
                $row[] = $name.$uplineAgent.$share;
                $row[] = $u['mobile'];
                $row[] = $u['wallet_balance_gp']; // User Wallet
                // $row[] = $u['wallet_balance_bp']; // Profile Wallet
                $row[] = !empty($u['last_login_at']) ? $lastLogin : '---';
                // $row[] = $u['last_login_at'];
                $row[] = $created;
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

    /*
    * End Agent
    */

    /*
    * Shareholder
    */

    public function addShareholder()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $permission = '{"profit_sharing":{"pf_settlement":1},"user":{"agent":1,"member":1,"member_group":1},"game_provider":{"game_provider":1},"payment":{"payment_pending":1,"payment_history":1},"promotion":{"promo_list":1,"promo_category":1},"commission":{"comm_settings":1},"risk_control":{"risk_withdrawal":1,"risk_banned_ip":1},"report":{"winlose_report":1,"game_summary":1,"agent_comm":1,"agent_comm_expenses":1,"affiliate_report":1},"settings":{"bank_card":1,"payment_gateway":1,"banner":1,"bank":1,"currency":1,"seo":1},"otp":{"otp_list":1,"otp_limit":1,"sms":1},"support":{"support":1},"announcement":{"announcement_list":1,"add_announcement":1,"edit_announcement":1},"faq":{"faq":1}}';

        if( $_SESSION['role']=='admin' ):
            $referral = $_ENV['companyReferral'];
        else:
            $referral = $_SESSION['username'];
        endif;

        $payload = [
            'username' => strtoupper($this->request->getpost('params')['username']),
            'password' => $this->request->getpost('params')['password'],
            // 'type' => strtolower($this->request->getpost('params')['userType']),
            'type' => 'PT',
            'name' => $this->request->getpost('params')['fname'],
            'country' => $this->request->getpost('params')['countryCode'],
            'phone_country_code' => $this->request->getpost('params')['phoneCountryCode'],
            'phone_number' => $this->request->getpost('params')['mobileNo'],
            'permission' => $permission
        ];
        $res = $this->UserModel->insertShareholder($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            // Setup Shares
            // $setupShares = $this->setUpUserShares($uid,$casinoAgComm,$sportAgComm);
            // End Setup Shares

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

    public function shareholderListWithPagination2()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->UserModel->selectAllUsersWithPagination([
            'role' => 'agent',
            'parent' => $raw['parent'],
            // 'roleMode' => $raw['roleMode'],
            'roleMode' => 'PT',
            'username' => $raw['username'],
            'mobileNo' => $raw['mobileNo'],
            'status' => $raw['status'],
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $u ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($u['created_at'])));
                $created = $date->toDateTimeString();

                if( $u['role']=='Agent' ):
                    $name = '<a class="text-default" href="'.base_url('downline-shareholders/'.$u['username']).'">'.$u['name'].'</a>';
                    // $name = '<a class="text-default" href="javascript:void(0);" onclick="reload(\''.$u['id'].'+'.$u['username'].'\')">'.$u['name'].'</a>';
                else:
                    $name = $u['name'];
                endif;

                switch( $u['status'] ):
                    case 'deactivated': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    default:
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'deactivated\');">'.lang('Label.active').'</a>';
                endswitch;

                switch( $u['type'] ):
                    case 'PT': $mode = '<small class="badge badge-success fw-light me-1">PT</small>'; break;

                    default:
                        $mode = '<small class="badge badge-primary fw-light me-1">PS</small>';
                endswitch;

                $uplineAgent = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.uplineag').'" onclick="affiliateUpline(\''.$u['upline_username'].'\')">';
                $uplineAgent .= '<div class="btn-icon">';
                $uplineAgent .= '<i class="fi fi-rr-user-crown"></i>';
                $uplineAgent .= '</div>';
                $uplineAgent .= '</a>';

                $share = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.refurl').'" onclick="shareQr(\''.$_ENV['affiliate'].$u['referral_code'].'\')">';
                $share .= '<div class="btn-icon">';
                $share .= '<i class="fi fi-rr-link"></i>';
                $share .= '</div>';
                $share .= '</a>';

                $lastLogin = '<div class="">';
                $lastLogin .= '<small class="btn btn-light-primary btn-sm fw-normal me-1" onclick="handleCopyIP(\''.$u['ip'].'\');">'.$u['ip'].'</small>'.$u['last_login_at'];
                $lastLogin .= '</div>';

                $action = '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="openUser(\''.$u['id'].'\',\''.$u['username'].'\',\''.$u['role'].'\');">'.lang('Nav.view').'</a>';
                $action .= $status;

                $row = [];
                $row[] = $created;
                // $row[] = $u['id'];
                // $row[] = $u['role'];
                // $row[] = $u['referral_code'];
                // $row[] = $u['upline_username'];
                $row[] = '<a href="javascript:void(0);" class="user-select-all" onclick="copy(\''.$u['username'].'\');">'.$u['username'].'</a>';
                // $row[] = $name.$uplineAgent.$share;
                $row[] = $name;
                $row[] = '<span class="badge text-bg-primary me-1">'.$u['mobile_code'].'</span>'.$u['mobile'].$uplineAgent.$share;
                $row[] = $u['wallet_balance_gp']; // User Wallet
                // $row[] = $u['wallet_balance_bp']; // Profile Wallet
                $row[] = $action;
                $row[] = !empty($u['last_login_at']) ? $lastLogin : '---';
                // $row[] = $u['last_login_at'];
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

    public function shareholderListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->UserModel->selectAllUsersWithPagination([
            'role' => 'agent',
            'parent' => $raw['parent'],
            // 'roleMode' => $raw['roleMode'],
            'roleMode' => 'PT',
            'username' => $raw['username'],
            'mobileNo' => $raw['mobileNo'],
            'status' => $raw['status'],
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $u ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($u['created_at'])));
                $created = $date->toDateTimeString();

                if( $u['role']=='Agent' ):
                    // $name = '<a class="text-default" href="'.base_url('downline-agents/'.$u['username']).'">'.$u['name'].'</a>';
                    $name = '<a class="text-default" href="javascript:void(0);" onclick="reload(\''.$u['id'].'+'.$u['username'].'\')">'.$u['name'].'</a>';
                else:
                    $name = $u['name'];
                endif;

                switch( $u['status'] ):
                    case 'deactivated': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    default:
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'deactivated\');">'.lang('Label.active').'</a>';
                endswitch;

                switch( $u['type'] ):
                    case 'PT': $mode = '<small class="badge badge-success fw-light me-1">PT</small>'; break;

                    default:
                        $mode = '<small class="badge badge-primary fw-light me-1">PS</small>';
                endswitch;

                $uplineAgent = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.uplineag').'" onclick="affiliateUpline(\''.$u['upline_username'].'\')">';
                $uplineAgent .= '<div class="btn-icon">';
                $uplineAgent .= '<i class="fi fi-rr-user-crown"></i>';
                $uplineAgent .= '</div>';
                $uplineAgent .= '</a>';

                $share = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.refurl').'" onclick="shareQr(\''.$_ENV['affiliate'].$u['referral_code'].'\')">';
                $share .= '<div class="btn-icon">';
                $share .= '<i class="fi fi-rr-link"></i>';
                $share .= '</div>';
                $share .= '</a>';

                $lastLogin = '<div class="">';
                $lastLogin .= '<small class="btn btn-light-primary btn-sm fw-normal me-1" onclick="handleCopyIP(\''.$u['ip'].'\');">'.$u['ip'].'</small>'.$u['last_login_at'];
                $lastLogin .= '</div>';

                $action = '<div class="action-group p-0">';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="setUserScore(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setscore').'</a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getShares(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.pt').'</a>';
                // $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);">'.lang('Nav.games').'</a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="'.base_url('downline-members/'.$u['username']).'">'.lang('Nav.member').'</a>';

                // $action .= '<div class="btn-group p-0 me-1">';
                // $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.profile').'</button>';
                // $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                // $action .= '<li>';
                // $action .= '<a class="dropdown-item" href="'.base_url('user/bank-cards/'.$u['username']).'">'.lang('Nav.bankcard').'</a>';
                // $action .= '</li>';
                // $action .= '<li class="dropdown-divider"></li>';
                // $action .= '<li>';
                // $action .= '<a class="dropdown-item" href="'.base_url('user/transaction-history/'.$u['username']).'">'.lang('Nav.tranxhistory').'</a>';
                // $action .= '</li>';
                // $action .= '</ul>';
                // $action .= '</div>';

                $action .= '<div class="btn-group p-0 me-1">';
                $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.reports').'</button>';
                $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user-statistics/'.$u['username']).'">'.lang('Nav.statisticsreport').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user/transaction-history/'.$u['username']).'">'.lang('Nav.tranxhistory').'</a>';
                $action .= '</li>';
                $action .= '<li class="dropdown-divider"></li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user/winlose-report/'.$u['username']).'">'.lang('Nav.winlosereport').'</a>';
                $action .= '</li>';
                $action .= '<li class="dropdown-divider"></li>';
                // $action .= '<li>';
                // $action .= '<a class="dropdown-item" href="">'.lang('Nav.agplreport').'</a>';
                // $action .= '</li>';
                // $action .= '<li>';
                // $action .= '<a class="dropdown-item" href="">'.lang('Nav.aglottoplreport').'</a>';
                // $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="">'.lang('Nav.agcommreport').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="">'.lang('Nav.agcommexpreport').'</a>';
                $action .= '</li>';
                $action .= '</ul>';
                $action .= '</div>';

                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getUser(\''.$u['id'].'\');">'.lang('Nav.edit').'</a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="changeUserPass(\''.$u['id'].'\',\''.$u['username'].'\',\''.$u['role'].'\');">'.lang('Nav.password').'</a>';
                $action .= $status;
                $action .= '</div>';

                $row = [];
                // $row[] = $u['id'];
                // $row[] = $u['role'];
                // $row[] = $u['referral_code'];
                // $row[] = $u['upline_username'];
                $row[] = $u['username'];
                $row[] = $name.$uplineAgent.$share;
                $row[] = $u['mobile'];
                $row[] = $u['wallet_balance_gp']; // User Wallet
                // $row[] = $u['wallet_balance_bp']; // Profile Wallet
                $row[] = !empty($u['last_login_at']) ? $lastLogin : '---';
                // $row[] = $u['last_login_at'];
                $row[] = $created;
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

    /*
    * End Shareholder
    */

    public function modifyUserStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'user_id' => (int)$this->request->getpost('params')['uid'],
            'status' => $this->request->getpost('params')['status']
        ];
        $res = $this->UserModel->updateUser($payload);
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

    public function modifyUserPin()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'user_id' => (int)$this->request->getpost('params')['uid'],
            'pin' => $this->request->getpost('params')['newPin'],
        ];
        $res = $this->UserModel->updateUser($payload);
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

    public function modifyUserPassword()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'user_id' => (int)$this->request->getpost('params')['uid'],
            'password' => $this->request->getpost('params')['newPass'],
        ];
        $res = $this->UserModel->updateUser($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            $role = strtolower($this->request->getpost('params')['role']);
            if( $role=='agent' ):
                // For BO Login Password
                $payloadBoPass = [
                    'username' => $this->request->getpost('params')['username'],
                    'password' => $this->request->getpost('params')['newPass'],
                ];
                $resBoPass = $this->AuthModel->updateAuthBackOfficePassword($payloadBoPass);
                echo json_encode($resBoPass);
                // End For BO Login Password
            else:
                // Frontend Password
                echo json_encode([
                    'code' => $res['code'],
                    'message' => $res['message'],
                    // 'data' => $res['results']
                ]);
                // End Frontend Password
            endif;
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

    public function modifyUserProfile()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $vipLevel = isset($this->request->getpost('params')['vipLevel']) ? (int)$this->request->getpost('params')['vipLevel'] : 0;

        $payload = [
            'user_id' => (int)$this->request->getpost('params')['uid'],
            'name' => $this->request->getpost('params')['fname'],
            'mobile' => $this->request->getpost('params')['mobileNo'],
            'email' => $this->request->getpost('params')['email'],
            'dob' => $this->request->getpost('params')['dob'],
            'vip_level_override' => $vipLevel,
            'remark' => $this->request->getpost('params')['remark'],
        ];
        $res = $this->UserModel->updateUser($payload);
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

    public function getUserProfile()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $uid = isset($this->request->getpost('params')['uid']) ? $this->request->getpost('params')['uid'] : $_SESSION['user_id'];

        $payload = [
            'uid' => $uid,
        ];
        $res = $this->UserModel->selectUser($payload);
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

    public function transferAdminBalance()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        // credit, debit

        $inputAmount = (float)$this->request->getpost('params')['amount'];
        
        if( $inputAmount>0 )
        {
            $type = 'credit';
            $finalAmount = $inputAmount;
        } else {
            $type = 'debit';
            $finalAmount = ltrim($inputAmount, '-');
        }
        
        $payload = [
            'type' => $type,
            'amount' => (float)$finalAmount,
        ];
        $res = $this->UserModel->updateAdminBalance($payload);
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

    public function getAdminBalance()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        
        $res = $this->UserModel->selectAdminBalance([]);
        // echo json_encode($res);

        if( $res['code']==0 ):
            $kioskBalance = floor($res['results']['balance'] * 10000)/10000;

            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'balance' => $kioskBalance
                // 'data' => number_format($kioskBalance,2,'.',',')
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