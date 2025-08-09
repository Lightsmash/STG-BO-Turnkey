<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class AdminconfigControl extends BaseController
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
    * Lottery Wallet
    */

    public function modifyUplineLottoCommAndLottoWallet()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => 'LOTTERY_WALLET_CREDIT_BONUS_PERCENTAGE',
            'value' => (float)$this->request->getpost('params')['lottoComm'],
        ];
        $res = $this->AdminconfigModel->updateAdminConfig($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            // Lotto Wallet Types
            $payloadLottoWallet = [
                'code' => 'LOTTERY_WALLET_CREDIT_BONUS_WALLET_TYPE',
                'value' => $this->request->getpost('params')['commWalletTypes'],
            ];
            $resLottoWallet = $this->AdminconfigModel->updateAdminConfig($payloadLottoWallet);
            // echo json_encode($resLottoWallet);
            if( $resLottoWallet['code']==0 ):
                echo json_encode([
                    'code' => $resLottoWallet['code'],
                    'message' => $resLottoWallet['message']
                ]);
            else:
                $errMsg = '';
                if( array_key_exists('errors',$resLottoWallet) ):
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
            // End Lotto Wallet Types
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
    * End Lottery Wallet
    */

    /*
    * Wallet Settings
    */

    public function delWalletSetting()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'source_wallet' => $this->request->getpost('params')['sourceWallet'],
            'target_wallet' => $this->request->getpost('params')['targetWallet'],
        ];
        $res = $this->AdminconfigModel->delWalletSetting($payload);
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

    public function modifyWalletSetting()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'source_wallet' => $this->request->getpost('params')['sourceWallet'],
            'target_wallet' => $this->request->getpost('params')['targetWallet'],
            'charge_amount' => (float)$this->request->getpost('params')['charges'],
            'charge_type' => $this->request->getpost('params')['chargeType'],
            'charge_from' => $this->request->getpost('params')['chargeFrom'],
            'bonus_amount' => (float)$this->request->getpost('params')['bonus'],
            'bonus_type' => $this->request->getpost('params')['bonusType'],
        ];
        $res = $this->AdminconfigModel->updateWalletSetting($payload);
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

    public function walletSettingList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->AdminconfigModel->selectWalletSettingList([]);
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

    public function modifyLotteryWalletStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => 'LOTTERY_WALLET_IS_ENABLED',
            'value' => filter_var($this->request->getpost('params')['lottoWalletStatus'], FILTER_VALIDATE_BOOLEAN),
        ];
        $res = $this->AdminconfigModel->updateAdminConfig($payload);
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

    /*
    * End Wallet Settings
    */

    /*
    * System Withdrawal
    */

    public function modifySystemWithdrawalLimit()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'min' => (float)$this->request->getpost('params')['minWithdrawal'],
            'max' => (float)$this->request->getpost('params')['maxWithdrawal'],
        ];
        $res = $this->AdminconfigModel->updateSystemWithdrawal($payload);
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

    public function systemWithdrawalList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->AdminconfigModel->selectSystemWithdrawalList([]);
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
    * End System Withdrawal
    */

    public function modifyeDepNoTurnoverStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => 'DEPOSIT_WITHOUT_PROMO_REQUIRED_TURNOVER',
            'value' => filter_var($this->request->getpost('params')['depNoTurnover'], FILTER_VALIDATE_BOOLEAN),
        ];
        $res = $this->AdminconfigModel->updateAdminConfig($payload);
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

    public function modifyeWalletWithdrawalStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => 'WD_EWALLET_IS_ENABLED',
            'value' => filter_var($this->request->getpost('params')['eWalletWit'], FILTER_VALIDATE_BOOLEAN),
        ];
        $res = $this->AdminconfigModel->updateAdminConfig($payload);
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

    public function modifyBankWithdrawalStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => 'WD_BANK_TRANSFER_IS_ENABLED',
            'value' => filter_var($this->request->getpost('params')['bankWit'], FILTER_VALIDATE_BOOLEAN),
        ];
        $res = $this->AdminconfigModel->updateAdminConfig($payload);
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

    public function modifyPaymentGatewayDepositStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => 'PAYMENT_GATEWAY_IS_ENABLED',
            'value' => filter_var($this->request->getpost('params')['payGatewayDep'], FILTER_VALIDATE_BOOLEAN),
        ];
        $res = $this->AdminconfigModel->updateAdminConfig($payload);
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

    public function modifyBankDepositStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => 'BANK_TRANSFER_IS_ENABLED',
            'value' => filter_var($this->request->getpost('params')['bankDep'], FILTER_VALIDATE_BOOLEAN),
        ];
        $res = $this->AdminconfigModel->updateAdminConfig($payload);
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

    public function modifyBankBSNPayIdStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => 'BANK_BSB_PAYID_IS_REQUIRED',
            'value' => filter_var($this->request->getpost('params')['bankBsbPayId'], FILTER_VALIDATE_BOOLEAN),
        ];
        $res = $this->AdminconfigModel->updateAdminConfig($payload);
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

    public function modifyBankAccNameMatchFullNameStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => 'BANK_ACC_NAME_MATCH_FULLNAME_IS_REQUIRED',
            'value' => filter_var($this->request->getpost('params')['bankHolderMatchFullName'], FILTER_VALIDATE_BOOLEAN),
        ];
        $res = $this->AdminconfigModel->updateAdminConfig($payload);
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

    public function modifyWithdrawalPinStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => 'WITHDRAWAL_PIN_IS_REQUIRED',
            'value' => filter_var($this->request->getpost('params')['witPin'], FILTER_VALIDATE_BOOLEAN),
        ];
        $res = $this->AdminconfigModel->updateAdminConfig($payload);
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

    public function modifyForgotPassUsernameStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => 'FORGOT_PASSWORD_USERNAME_COMPULSORY',
            'value' => filter_var($this->request->getpost('params')['frgtPassUsername'], FILTER_VALIDATE_BOOLEAN),
        ];
        $res = $this->AdminconfigModel->updateAdminConfig($payload);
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

    public function modifyRegOtpRequireStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => 'REGISTER_OTP_IS_REQUIRED',
            'value' => filter_var($this->request->getpost('params')['regOtp'], FILTER_VALIDATE_BOOLEAN),
        ];
        $res = $this->AdminconfigModel->updateAdminConfig($payload);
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

    public function modifyFortuneWheelStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => 'LUCKY_WHEEL_IS_ENABLED',
            'value' => filter_var($this->request->getpost('params')['fortuneWheelStatus'], FILTER_VALIDATE_BOOLEAN),
        ];
        $res = $this->AdminconfigModel->updateAdminConfig($payload);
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

    public function modifyCryptoWalletStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => 'CRYPTO_WALLET_IS_ENABLED',
            'value' => filter_var($this->request->getpost('params')['cryptoWalletStatus'], FILTER_VALIDATE_BOOLEAN),
        ];
        $res = $this->AdminconfigModel->updateAdminConfig($payload);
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

    public function modifyForceAddBankAccountStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => 'BANK_CARD_IS_REQUIRED',
            'value' => filter_var($this->request->getpost('params')['forceBankCard'], FILTER_VALIDATE_BOOLEAN),
        ];
        $res = $this->AdminconfigModel->updateAdminConfig($payload);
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

    public function modifyDepositReceiptRequiredStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => 'DEPOSIT_BANK_SLIP_IS_REQUIRED',
            'value' => filter_var($this->request->getpost('params')['depReceipt'], FILTER_VALIDATE_BOOLEAN),
        ];
        $res = $this->AdminconfigModel->updateAdminConfig($payload);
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

    public function adminConfigList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->AdminconfigModel->selectAllAdminConfigList([]);
        // echo json_encode($res);

        if( $res['code']==0 ):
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