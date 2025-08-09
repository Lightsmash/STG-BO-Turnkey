<?php

namespace App\Controllers;

class CommonControl extends BaseController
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

    public function getAvailableCurrencies()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'commonType' => 'availabelcurrency'
        ];
        $res = $this->CommonModel->selectCommonTypes($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $res['results']['available-currencies']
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

    public function getGlobalCurrencies()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'commonType' => 'globalcurrency'
        ];
        $res = $this->CommonModel->selectCommonTypes($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $res['results']['currencies']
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

    public function getNetworkCoins()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'commonType' => 'networkcoin'
        ];
        $res = $this->CommonModel->selectCommonTypes($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $res['results']['network-coins']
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

    public function getBanks()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'commonType' => 'banks'
        ];
        $res = $this->CommonModel->selectCommonTypes($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            $data = [];
            foreach( $res['results']['banks'] as $t ):
                $row = [];
                $row['id'] = $t['id'];
                $row['name'] = $t['name'];
                $data[] = $row;
            endforeach;

            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $data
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

    public function getGameProviders()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'commonType' => 'gameprovider'
        ];
        $res = $this->CommonModel->selectCommonTypes($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            $data = [];
            foreach( $res['results']['game-providers'] as $t ):
                $row = [];
                $row['id'] = $t['id'];
                $row['code'] = $t['code'];
                $row['name'] = $t['name'];
                $row['currency'] = $t['currency'];
                $data[] = $row;
            endforeach;

            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $data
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

    public function getGameCategories()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'commonType' => 'gamecate'
        ];
        $res = $this->CommonModel->selectCommonTypes($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            $data = [];
            foreach( $res['results']['game-categories'] as $t ):
                $row = [];
                $row['id'] = $t['id'];
                $row['name'] = $t['name'];
                $data[] = $row;
            endforeach;

            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $data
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

    public function getWalletTypes()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'commonType' => 'wallettype'
        ];
        $res = $this->CommonModel->selectCommonTypes($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            $data = [];
            foreach( $res['results']['wallet-types'] as $t ):
                $row = [];
                $row['id'] = $t['id'];
                $row['code'] = $t['code'];
                $row['name'] = $t['name'];
                $row['sort'] = $t['sort'];
                $row['transfer'] = $t['transfer'];
                $row['withdraw'] = $t['withdraw'];
                $data[] = $row;
            endforeach;

            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $data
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

    public function getAdjustmentTypes()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'commonType' => 'adjusttype'
        ];
        $res = $this->CommonModel->selectCommonTypes($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            $data = [];
            foreach( $res['results']['adjustment-types'] as $t ):
                if( $t['module_code']=='ADJUSTMENT' ):
                    foreach( $t['categories'] as $a ):
                        if( 
                            $a['code']!='WITHDRAWAL_MAX_NO_DEPOSIT' && $a['code']!='WITHDRAWAL_MAX_PROMO' && $a['code']!='WRONG_RESULT' && 
                            $a['code']!='MISSING_TRANSFER'
                        )
                        {
                            switch( $a['code'] ):
                                // case 'WITHDRAWAL_MAX_NO_DEPOSIT': $aj = ''; break;
                                // case 'WITHDRAWAL_MAX_PROMO': $aj = ''; break;
                                // case 'WRONG_RESULT': $aj = ''; break;
                                // case 'MISSING_TRANSFER': $aj = ''; break;

                                case 'REPLENISHMENT': $aj = lang('Label.replenishment'); break;
                                case 'SOCIAL_MEDIA': $aj = lang('Label.socialmedia'); break;
                                case 'SETTLEMENT': $aj = lang('Label.settleerr'); break;
                                case 'TEST_CREDIT': $aj = lang('Label.testcredit'); break;
                                case 'FREE_CREDIT': $aj = lang('Label.freecredit'); break;
                                case 'WITHDRAWAL_OVER_LIMIT_CHARGES': $aj = lang('Label.ovrchrgwit'); break;
                                case 'DEPOSIT_BANK_CHARGES': $aj = lang('Label.depbankchrg'); break;
                                case 'MISSING_GAME_BALANCE': $aj = lang('Label.gamecrediterr'); break;
                                case 'ERROR_DEPOSIT': $aj = lang('Label.deperr'); break;
                                case 'ERROR_WITHDRAWAL': $aj = lang('Label.witerr'); break;
                                case 'MISSING_BALANCE': $aj = lang('Label.ubalanceerr'); break;
                                case 'ZERORIZE': $aj = lang('Label.blnreset'); break;
                                case 'OTHERS': $aj = lang('Label.others'); break;
                                
                                default:
                                    $aj = $a['code'];
                            endswitch;

                            $row = [];
                            $row['id'] = $a['id'];
                            $row['code'] = $a['code'];
                            // $row['name'] = $a['name'];
                            $row['name'] = $aj;
                            $data[] = $row;
                        }
                    endforeach;
                endif;
            endforeach;

            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $data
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

    public function getPaymentTypes()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'commonType' => 'paytype'
        ];
        $res = $this->CommonModel->selectCommonTypes($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            $data = [];
            foreach( $res['results']['transaction-types'] as $t ):
                $row = [];
                $row['id'] = $t['id'];
                $row['code'] = $t['code'];
                $row['name'] = $t['name'];
                $data[] = $row;
            endforeach;

            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $data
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

    public function getTransactionTypes()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'commonType' => 'transtype'
        ];
        $res = $this->CommonModel->selectCommonTypes($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            $data = [];
            foreach( $res['results']['transaction-types'] as $t ):
                $row = [];
                $row['id'] = $t['id'];
                $row['code'] = $t['code'];
                $row['name'] = $t['name'];
                $data[] = $row;
            endforeach;

            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $data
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

    public function getCountryCode()
    {
        $countries = [
            ['code' => 'MY', 'name'  => 'Malaysia', 'phoneCode' => '+60', 'minLength'=>10, 'maxLength'=>11],
            ['code' => 'SG', 'name'  => 'Singapore', 'phoneCode' => '+65', 'minLength'=>8, 'maxLength'=>10],
            ['code' => 'ID', 'name'  => 'Indonesia', 'phoneCode' => '+62', 'minLength'=>8, 'maxLength'=>10],
            ['code' => 'TH', 'name'  => 'Thailand', 'phoneCode' => '+66', 'minLength'=>8, 'maxLength'=>10],
            ['code' => 'VN', 'name'  => 'Vietnam', 'phoneCode' => '+84', 'minLength'=>8, 'maxLength'=>10],
            ['code' => 'MM', 'name'  => 'Myanmar', 'phoneCode' => '+95', 'minLength'=>8, 'maxLength'=>10],
            ['code' => 'LA', 'name'  => 'Laos', 'phoneCode' => '+856', 'minLength'=>8, 'maxLength'=>10],
            ['code' => 'KH', 'name'  => 'Cambodia', 'phoneCode' => '+855', 'minLength'=>8, 'maxLength'=>10],
            ['code' => 'HK', 'name'  => 'Hong Kong', 'phoneCode' => '+852', 'minLength'=>8, 'maxLength'=>10],
            ['code' => 'CN', 'name'  => 'China', 'phoneCode' => '+86', 'minLength'=>11, 'maxLength'=>12],
            ['code' => 'US', 'name'  => 'USA', 'phoneCode' => '+1', 'minLength'=>10, 'maxLength'=>11],
            ['code' => 'AU', 'name'  => 'Australia', 'phoneCode' => '+61', 'minLength'=>9, 'maxLength'=>10],
            ['code' => 'BD', 'name'  => 'Bangladesh', 'phoneCode' => '+880', 'minLength'=>8, 'maxLength'=>10],
            ['code' => 'NP', 'name'  => 'Nepal', 'phoneCode' => '+977', 'minLength'=>8, 'maxLength'=>10],
            ['code' => 'IN', 'name'  => 'India', 'phoneCode' => '+91', 'minLength'=>8, 'maxLength'=>10],
            ['code' => 'LK', 'name'  => 'Sri Lanka', 'phoneCode' => '+94', 'minLength'=>8, 'maxLength'=>10],
            ['code' => 'JP', 'name'  => 'Japan', 'phoneCode' => '+81', 'minLength'=>8, 'maxLength'=>10],
            ['code' => 'KR', 'name'  => 'Korea', 'phoneCode' => '+82', 'minLength'=>8, 'maxLength'=>10],
            ['code' => 'TR', 'name'  => 'Turkey', 'phoneCode' => '+90', 'minLength'=>8, 'maxLength'=>10],
            ['code' => 'BR', 'name'  => 'Brazil', 'phoneCode' => '+55', 'minLength'=>8, 'maxLength'=>10],
        ];

        echo json_encode([
            'code' => 0,
            'message' => lang('Label.success'),
            'data' => $countries
        ]);
    }

    /*
    * End Public
    */
}