<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class BankcardControl extends BaseController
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
    * Bank Summary
    */

    public function setStartBalance()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'bank_id' => (int)$this->request->getpost('params')['bankId'],
            'acc_no' => $this->request->getpost('params')['accNo'],
            'acc_name' => $this->request->getpost('params')['accHolder'],
            'start_balance' => $this->request->getpost('params')['startBalance'],
        ];
        $res = $this->BankcardModel->updateStartBalance($payload);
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

    public function customBankSummaryWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        if( !empty($raw['start']) && !empty($raw['end']) ):
            $from = date('Y-m-d',strtotime($raw['start']));
            $to = date('Y-m-d',strtotime($raw['end']));
        else:
            $from = date('Y-m-d');
            $to = date('Y-m-d');
        endif;

        $payload = $this->BankcardModel->selectAllDateRangeBankSummaryWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'desc' => true,
            'date_from' => $from,
            'date_to' => $to,
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $b ):
                $row = [];
                $row[] = $b['bank_name'];
                $row[] = $b['acc_no'];
                $row[] = $b['acc_name'];
                $row[] = $b['total_fund'];
                $row[] = $b['total_payout'];
                $row[] = $b['net'];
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


    public function bankSummaryWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->BankcardModel->selectAllBankSummaryWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'desc' => true
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $b ):
                // Including Starting Balance
                $finalNet = $b['start_balance'] + $b['net'];
                // End Including Starting Balance

                $action = '<div class="">';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="setStartBalance(\''.$b['bank_id'].'\',\''.$b['bank_name'].'\',\''.$b['acc_no'].'\',\''.$b['acc_name'].'\');"><i class="fi fi-br-plus me-1"></i><i class="fi fi-rs-coins"></i></a>';
                $action .= '</div>';

                $row = [];
                $row[] = $b['bank_name'];
                $row[] = $b['acc_no'];
                $row[] = $b['acc_name'];
                $row[] = $b['start_balance'];
                $row[] = $b['total_fund'];
                $row[] = $b['total_payout'];
                // $row[] = $b['net'];
                $row[] = $finalNet;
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
    * End Bank Summary
    */

    /*
    * Company - Withdrawal Crypto
    */

    public function modifyCompWithdrawalWalletStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            '_method' => 'PUT',
            'id' => (int)$this->request->getpost('params')['bankCardId'],
            'type' => $this->request->getpost('params')['type'],
            'coin' => $this->request->getpost('params')['currencyCode'],
            'status' => $this->request->getpost('params')['status']
        ];
        $res = $this->BankcardModel->updateCompWithdrawBankCard($payload);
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

    public function modifyCompWithdrawalCryptoWallet()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'type' => 'crypto',
            'id' => (int)$this->request->getpost('params')['bankCardId'],
            'network' => $this->request->getpost('params')['networkTypes'],
            'coin' => $this->request->getpost('params')['cryptoCoin'],
            'address' => $this->request->getpost('params')['walletAddr'],
            'remark' => $this->request->getpost('params')['remark'],
        ];
        $res = $this->BankcardModel->insertCompWithdrawBankCard($payload);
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

    public function addCompWithdrawalCryptoWallet()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'type' => 'crypto',
            'network' => $this->request->getpost('params')['networkTypes'],
            'coin' => $this->request->getpost('params')['cryptoCoin'],
            'address' => $this->request->getpost('params')['walletAddr'],
            'remark' => $this->request->getpost('params')['remark'],
        ];
        $res = $this->BankcardModel->insertCompWithdrawBankCard($payload);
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

    public function compWithdrawalCryptoWalletList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->BankcardModel->selectCompAllWithdrawBankCards([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'status' => $raw['status'],
            'currency' => '',
            'type' => 'crypto',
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
                    case 'deactivated': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeCompWitCryptoWalletStatus(\''.$b['id'].'\',\''.$b['type'].'\',\''.$b['coin'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    case 'active': 
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeCompWitCryptoWalletStatus(\''.$b['id'].'\',\''.$b['type'].'\',\''.$b['coin'].'\',\'deactivated\');">'.lang('Label.active').'</a>';
                        break;

                    default:
                        $status = '---';
                endswitch;

                $action = '<div class="">';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getCompWitCrypto(\''.$b['id'].'\');">'.lang('Nav.edit').'</a>';
                $action .= $status;
                $action .= '</div>';

                $row = [];
                $row[] = $created;
                $row[] = $b['network'];
                $row[] = $b['coin'];
                $row[] = $b['address'];
                // $row[] = $b['bank_remark'];
                $row[] = !empty($b['remark']) ? $b['remark'] : '---';
                $row[] = !empty($b['updated_at']) ? '<span class="badge text-bg-light me-1">'.$modified.'</span>'.$b['updated_by'] : '---';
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
    * End Company - Withdrawal Crypto
    */

    /*
    * Company - Withdrawal
    */

    public function modifyCompWithdrawalBankCardStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['bankCardId'],
            'type' => $this->request->getpost('params')['type'],
            'status' => $this->request->getpost('params')['status']
        ];
        $res = $this->BankcardModel->updateCompWithdrawBankCard($payload);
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

    public function modifyCompWithdrawalBankCard()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'type' => 'bank',
            'currency' => $this->request->getpost('params')['currencyCode'],
            'id' => (int)$this->request->getpost('params')['bankCardId'],
            'acc_name' => $this->request->getpost('params')['accHolder'],
            'acc_no' => $this->request->getpost('params')['accNo'],
            'bsb' => isset($this->request->getpost('params')['bsb']) ? $this->request->getpost('params')['bsb'] : '',
            'pay_id' => isset($this->request->getpost('params')['payId']) ? $this->request->getpost('params')['payId'] : '',
            'remark' => $this->request->getpost('params')['remark'],
        ];
        $res = $this->BankcardModel->updateCompWithdrawBankCard($payload);
        echo json_encode($res);
    }

    public function addCompWithdrawalBankCard()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'type' => 'bank',
            'currency' => $this->request->getpost('params')['currencyCode'],
            'bank_id' => (int)$this->request->getpost('params')['bankId'],
            'acc_name' => $this->request->getpost('params')['accHolder'],
            'acc_no' => $this->request->getpost('params')['accNo'],
            'status' => 'active',
            'bsb' => isset($this->request->getpost('params')['bsb']) ? $this->request->getpost('params')['bsb'] : '',
            'pay_id' => isset($this->request->getpost('params')['payId']) ? $this->request->getpost('params')['payId'] : '',
            'remark' => $this->request->getpost('params')['remark'],
        ];
        $res = $this->BankcardModel->insertCompWithdrawBankCard($payload);
        echo json_encode($res);
    }

    public function getCompWithdrawalBankCard()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'bankCardId' => (int)$this->request->getpost('params')['bankCardId'],
        ];
        $res = $this->BankcardModel->selectCompWithdrawBankCard($payload);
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

    public function compWithdrawalBankCardList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->BankcardModel->selectCompAllWithdrawBankCards([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'status' => $raw['status'],
            'currency' => '',
            'type' => 'bank',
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
                    case 'deactivated': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeCompWitBcStatus(\''.$b['id'].'\',\''.$b['type'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    case 'active': 
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeCompWitBcStatus(\''.$b['id'].'\',\''.$b['type'].'\',\'deactivated\');">'.lang('Label.active').'</a>';
                        break;

                    default:
                        $status = '---';
                endswitch;

                $action = '<div class="">';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getCompWitBankCard(\''.$b['id'].'\');">'.lang('Nav.edit').'</a>';
                $action .= $status;
                $action .= '</div>';

                $row = [];
                $row[] = $created;
                $row[] = '<span class="badge bg-primary fw-normal me-1">'.$b['currency'].'</span>'.$b['bank']['name'];
                $row[] = $b['acc_name'];
                $row[] = $b['acc_no'];
                $row[] = $b['bsb'];
                $row[] = $b['pay_id'];
                // $row[] = $b['bank_remark'];
                $row[] = !empty($b['remark']) ? $b['remark'] : '---';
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

    public function rawCompWithdrawalBankCardList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->BankcardModel->selectCompAllWithdrawBankCards([
            'page' => 1,
            'limit' => 100,
            'status' => 'active',
            'currency' => '',
            'type' => '',
        ]);
        // echo json_encode($payload);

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
    * End Company - Withdrawal
    */

    /*
    * Company - Deposit Crypto
    */

    public function modifyCompDepositCryptoWallet()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'type' => 'crypto',
            'id' => (int)$this->request->getpost('params')['bankCardId'],
            'network' => $this->request->getpost('params')['networkTypes'],
            'coin' => $this->request->getpost('params')['cryptoCoin'],
            'address' => $this->request->getpost('params')['walletAddr'],
            'min_deposit' => (float)$this->request->getpost('params')['minDeposit'],
            'max_deposit' => (float)$this->request->getpost('params')['maxDeposit'],
            'daily_max_deposit' => (float)$this->request->getpost('params')['dailyMaxDeposit'],
            'remark' => $this->request->getpost('params')['remark'],
        ];
        $res = $this->BankcardModel->updateCompDepositBankCard($payload);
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

    public function addCompDepositCryptoWallet()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'type' => 'crypto',
            'network' => $this->request->getpost('params')['networkTypes'],
            'coin' => $this->request->getpost('params')['cryptoCoin'],
            'address' => $this->request->getpost('params')['walletAddr'],
            'min_deposit' => (float)$this->request->getpost('params')['minDeposit'],
            'max_deposit' => (float)$this->request->getpost('params')['maxDeposit'],
            'daily_max_deposit' => (float)$this->request->getpost('params')['dailyMaxDeposit'],
            'remark' => $this->request->getpost('params')['remark'],
        ];
        $res = $this->BankcardModel->insertCompDepositBankCard($payload);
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

    public function compDepositCryptoWalletList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->BankcardModel->selectCompAllDepositBankCards([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'currency' => '',
            'type' => 'crypto',
            'status' => $raw['status'],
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
                    case 'deactivated': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeCompCryptoWalletStatus(\''.$b['id'].'\',\''.$b['type'].'\',\''.$b['coin'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    case 'active': 
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeCompCryptoWalletStatus(\''.$b['id'].'\',\''.$b['type'].'\',\''.$b['coin'].'\',\'deactivated\');">'.lang('Label.active').'</a>';
                        break;

                    default:
                        $status = '---';
                endswitch;

                $bankName = !empty($b['bank']) ? $b['bank']['name'] : '---';

                $action = '<div class="">';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getCompDepCrypto(\''.$b['id'].'\');">'.lang('Nav.edit').'</a>';
                $action .= $status;
                $action .= '</div>';

                $row = [];
                $row[] = $created;
                $row[] = $b['network'];
                $row[] = $b['coin'];
                $row[] = $b['address'];
                $row[] = $b['min_deposit'];
                $row[] = $b['max_deposit'];
                $row[] = $b['daily_max_deposit'];
                // $row[] = $b['bank_remark'];
                $row[] = !empty($b['remark']) ? $b['remark'] : '---';
                $row[] = !empty($b['updated_at']) ? '<span class="badge text-bg-light me-1">'.$modified.'</span>'.$b['updated_by'] : '---';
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
    * End Company - Deposit Crypto
    */

    /*
    * Company - Deposit
    */

    public function removeCompDepositBankCardQr()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            '_method' => 'PUT',
            'id' => (int)$this->request->getpost('params')['bankCardId'],
            'delete_qr' => filter_var($this->request->getpost('params')['delQr'], FILTER_VALIDATE_BOOLEAN)
        ];
        $res = $this->BankcardModel->updateCompDepositBankCard($payload);
        echo json_encode($res);
    }

    public function modifyCompDepositBankCardStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            '_method' => 'PUT',
            'type' => $this->request->getpost('params')['type'],
            'currency' => $this->request->getpost('params')['currencyCode'],
            'id' => (int)$this->request->getpost('params')['bankCardId'],
            'status' => $this->request->getpost('params')['status']
        ];
        $res = $this->BankcardModel->updateCompDepositBankCard($payload);
        echo json_encode($res);
    }

    public function modifyCompDepositBankCard()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            '_method' => 'PUT',
            'type' => 'bank',
            'currency' => $this->request->getpost('params')['currencyCode'],
            'id' => (int)$this->request->getpost('params')['bankCardId'],
            'acc_name' => $this->request->getpost('params')['accHolder'],
            'acc_no' => $this->request->getpost('params')['accNo'],
            'bsb' => isset($this->request->getpost('params')['bsb']) ? $this->request->getpost('params')['bsb'] : '',
            'pay_id' => isset($this->request->getpost('params')['payId']) ? $this->request->getpost('params')['payId'] : '',
            'min_deposit' => (float)$this->request->getpost('params')['minDeposit'],
            'max_deposit' => (float)$this->request->getpost('params')['maxDeposit'],
            'daily_max_deposit' => (float)$this->request->getpost('params')['dailyMaxDeposit'],
            'remark' => $this->request->getpost('params')['remark'],
        ];
        $res = $this->BankcardModel->updateCompDepositBankCard($payload);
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

    public function addCompDepositBankCard()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'type' => 'bank',
            'currency' => $this->request->getpost('params')['currencyCode'],
            'bank_id' => (int)$this->request->getpost('params')['bankId'],
            'acc_name' => $this->request->getpost('params')['accHolder'],
            'acc_no' => $this->request->getpost('params')['accNo'],
            'status' => 'active',
            'min_deposit' => (float)$this->request->getpost('params')['minDeposit'],
            'max_deposit' => (float)$this->request->getpost('params')['maxDeposit'],
            'daily_max_deposit' => (float)$this->request->getpost('params')['dailyMaxDeposit'],
            'bsb' => isset($this->request->getpost('params')['bsb']) ? $this->request->getpost('params')['bsb'] : '',
            'pay_id' => isset($this->request->getpost('params')['payId']) ? $this->request->getpost('params')['payId'] : '',
            'remark' => $this->request->getpost('params')['remark'],
        ];
        $res = $this->BankcardModel->insertCompDepositBankCard($payload);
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

    public function getCompDepositBankCard()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'bankCardId' => (int)$this->request->getpost('params')['bankCardId'],
        ];
        $res = $this->BankcardModel->selectCompDepositBankCard($payload);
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

    public function compDepositBankCardList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->BankcardModel->selectCompAllDepositBankCards([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'currency' => '',
            'type' => 'bank',
            'status' => $raw['status'],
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
                    case 'deactivated': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeCompBcStatus(\''.$b['id'].'\',\''.$b['type'].'\',\''.$b['currency'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    case 'active': 
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeCompBcStatus(\''.$b['id'].'\',\''.$b['type'].'\',\''.$b['currency'].'\',\'deactivated\');">'.lang('Label.active').'</a>';
                        break;

                    default:
                        $status = '---';
                endswitch;

                $bankName = !empty($b['bank']) ? $b['bank']['name'] : '---';

                $action = '<div class="">';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getCompDepBankCard(\''.$b['id'].'\');">'.lang('Nav.edit').'</a>';
                // $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="modifyDepQr(\''.$b['id'].'\');"><i class="fi fi-rr-qr-scan"></i></a>';
                $action .= $status;
                $action .= '</div>';

                $row = [];
                $row[] = $created;
                $row[] = '<span class="badge bg-primary fw-normal me-1">'.$b['currency'].'</span>'.$bankName;
                $row[] = $b['acc_name'];
                $row[] = $b['acc_no'];
                $row[] = $b['bsb'];
                $row[] = $b['pay_id'];
                // $row[] = !empty($b['qr']) ? '<figure class="m-0 p-0" style="max-width:100px;"><img class="w-100" src="'.$b['qr'].'"></figure>' : '---';
                $row[] = $b['min_deposit'];
                $row[] = $b['max_deposit'];
                $row[] = $b['daily_max_deposit'];
                // $row[] = $b['bank_remark'];
                $row[] = !empty($b['remark']) ? $b['remark'] : '---';
                $row[] = !empty($b['updated_at']) ? '<span class="badge text-bg-light me-1">'.$modified.'</span>'.$b['updated_by'] : '---';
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

    public function rawCompDepositBankCardList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->BankcardModel->selectCompAllDepositBankCards([
            'page' => 1,
            'limit' => 100,
            'currency' => '',
            'type' => 'bank',
            'status' => 'active'
        ]);
        // echo json_encode($payload);

        $resCrypto = $this->BankcardModel->selectCompAllDepositBankCards([
            'page' => 1,
            'limit' => 100,
            'currency' => '',
            'type' => 'crypto',
            'status' => 'active',
        ]);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'company_deposit_bank' => $res['results']['data'],
                'company_deposit_crypto' => $resCrypto['results']['data'],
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
    * End Company - Deposit
    */

    public function modifyBankCardStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['bankCardId'],
            'status' => $this->request->getpost('params')['status']
        ];

        $res = $this->BankcardModel->updateUserBankCard($payload);
        echo json_encode($res);
    }

    public function getUserAllBankCards()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->BankcardModel->selectUserAllBankCards([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'username' => $raw['parent'],
            'types' => '', // bank or crypto
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $bc ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($bc['created_at'])));
                $created = $date->toDateTimeString();

                $date2 = Time::parse(date('Y-m-d H:i:s', strtotime($bc['updated_at'])));
                $modified = $date2->toDateTimeString();

                switch( $bc['status'] ):
                    case 'inactive': $status = '<label class="badge badge-danger">'.lang('Label.inactive').'</label>'; break;
                    case 'freeze': $status = '<label class="badge text-bg-light">'.lang('Label.freeze').'</label>'; break;

                    default:
                        $status = '<label class="badge badge-success">'.lang('Label.active').'</label>';
                endswitch;

                // $action = $status;
                // $action .= '<button type="button" class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="changeBankCardStatus(\''.$bc['id'].'\',\'freeze\');">'.lang('Label.freeze').'</button>';

                $action = '<div class="btn-group p-0 me-1">';
                $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Input.status').'</button>';
                $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="changeBankCardStatus(\''.$bc['id'].'\',\'active\');">'.lang('Label.active').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="changeBankCardStatus(\''.$bc['id'].'\',\'inactive\');">'.lang('Label.inactive').'</a>';
                $action .= '</li>';
                $action .= '<li class="dropdown-divider"></li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="changeBankCardStatus(\''.$bc['id'].'\',\'freeze\');">'.lang('Label.freeze').'</a>';
                $action .= '</li>';
                $action .= '</ul>';
                $action .= '</div>';

                if( $bc['type']=='bank' )
                {
                    $type = lang('Label.bankdep');
                    $bank = $bc['bank_name'];
                    $accNo = $bc['acc_no'];
                    $accHolder = $bc['acc_name'];
                }
                else if( $bc['type']=='crypto' )
                {
                    $type = lang('Label.cryptodep');
                    $bank = $bc['network'];
                    $accNo = $bc['address'];
                    $accHolder = $bc['coin'];
                }

                $row = [];
                // $row[] = $bc['id'];
                // $row[] = $bc['currency'];
                // $row[] = $bc['status'];
                $row[] = $status;
                $row[] = '<span class="badge bg-primary fw-normal me-1">'.$bc['currency'].'</span>'.$bank;
                $row[] = '<span class="badge bg-primary fw-normal me-1">'.$type.'</span>'.$accNo;
                $row[] = $accHolder;
                $row[] = $bc['bsb'];
                $row[] = $bc['pay_id'];
                // $row[] = $bc['currency'];
                $row[] = !empty($bc['remark']) ? $bc['remark'] : '---';
                $row[] = $modified;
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
            $errMsg = '';
            if( array_key_exists('errors',$payload) ):
                if( $payload['errors']!=[] ):
                    foreach( $payload['errors'] as $err ):
                        $errMsg .= '- '.array_values($err)[0].'<br>';
                    endforeach;
                else:
                    $errMsg = $payload['message'];
                endif;
            else:
                $errMsg = $payload['message'];
            endif;

            echo json_encode([
                'code' => $payload['code'],
                'message' => $errMsg
            ]);
        endif;
    }

    public function rawUserWithdrawalBankCardList($parent)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->BankcardModel->selectUserAllBankCards([
            'page' => 1,
            'limit' => 100,
            'username' => $parent,
        ]);
        // echo json_encode($payload);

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