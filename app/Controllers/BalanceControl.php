<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class BalanceControl extends BaseController
{
    /*
    * Protected
    */

    protected function approveManualWithdrawal($payId,$compWitBankId)
    {
        $payload = [
            'id' => $payId,
            'payout_account_id' => (int)$compWitBankId
        ];
        $res = $this->BalanceModel->approveManualWithdrawal($payload);
        return $res;
    }

    protected function approveManualDeposit($payId)
    {
        $payload = [
            'id' => $payId,
        ];
        $res = $this->BalanceModel->approveManualDeposit($payload);
        return $res;
    }

    protected function approve($payId)
    {
        $payload = [
            'id' => $payId,
        ];
        $res = $this->BalanceModel->approveAdjustment($payload);
        return $res;
    }

    protected function checkNewWithdrawal()
    {
        $payload = $this->BalanceModel->selectAllPendingWithdrawal([
            'page' => 1,
            'limit' => 50,
            // 'start' => $from,
            // 'end' => $to,
            'status' => 'pending',
            'walletType' => 'GP',
            'payMethod' => 'bank_deposit',
            'username' => '',
            'payId' => '',
            'merchantRef' => '',
        ]);

        $num = 0;
        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            foreach( $payload['results']['data'] as $n ):
                if( $n['status']=="Pending" ):
                    $num += 1;
                endif;
            endforeach;
            $available = $num>0 ? true : false;
        else:
            $available = false;
        endif;

        return [
            'code' => $payload['code'],
            'available' => $available,
            'numNewWithdrawal' => $num,
        ];
    }

    protected function checkNewDeposit()
    {
        $payload = $this->BalanceModel->selectAllPendingDeposit([
            'page' => 1,
            'limit' => 50,
            // 'start' => $from,
            // 'end' => $to,
            'status' => 'pending',
            'walletType' => '',
            'payMethod' => 'bank_deposit',
            'username' => '',
            'payId' => '',
            'merchantRef' => '',
        ]);

        $num = 0;
        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            foreach( $payload['results']['data'] as $n ):
                if( $n['status']=="Pending" ):
                    $num += 1;
                endif;
            endforeach;
            $available = $num>0 ? true : false;
        else:
            $available = false;
        endif;

        return [
            'code' => $payload['code'],
            'available' => $available,
            'numNewDeposit' => $num,
        ];
    }

    /*
    * End Protected
    */

    /*
    * Public
    */

    /*
    * New Notification
    */
   
    public function newOrderNotification()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payloadDep = $this->checkNewDeposit();
        $payloadWit = $this->checkNewWithdrawal();

        if( $payloadDep['code']==0 || $payloadWit['code']==0 ):
            echo json_encode([
                'code' => $payloadDep['code'],
                'deposit' => $payloadDep['available'],
                'numNewDeposit' => (int)$payloadDep['numNewDeposit'],

                'withdrawal' => $payloadWit['available'],
                'numNewWithdrawal' => (int)$payloadWit['numNewWithdrawal'],
            ]);
        else:
            echo json_encode([
                'code' => $payloadDep['code'],
                'deposit' => false,
                'numNewDeposit' => 0,

                'withdrawal' => false,
                'numNewWithdrawal' => 0,
            ]);
        endif;
    }

    /*
    * End New Notification
    */

    /*
    * Performance Report
    */

    public function reportUserPerformance()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'start' => $this->request->getPost('start'),
            'end' => $this->request->getPost('end'),
            'uid' => (int)$this->request->getPost('uid'),
        ];

        $res = $this->BalanceModel->selectReportUserPerformance($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            $data = [];
            $b = $res['results'];

            $row = [];
            $row[] = $b['username'];

            $row[] = $b['first_deposit_datetime'];
            $row[] = $b['first_withdrawal_datetime'];
            $row[] = $b['last_deposit_datetime'];
            $row[] = $b['last_withdrawal_datetime'];

            $row[] = !empty($b['today_first_deposit_datetime']) ? $b['today_first_deposit_datetime'] : '---';
            $row[] = $b['today_deposits_count'];
            $row[] = $b['today_deposits'];
            $row[] = $b['total_deposits_count'];
            $row[] = $b['total_deposits'];

            $row[] = !empty($b['today_first_withdrawal_datetime']) ? $b['today_first_withdrawal_datetime'] : '---';
            $row[] = $b['today_withdrawals_count'];
            $row[] = $b['today_withdrawals'];
            $row[] = $b['total_withdrawals_count'];
            $row[] = $b['total_withdrawals'];

            $row[] = $b['today_bonus_promotion_count'];
            $row[] = $b['today_bonus_promotion'];
            $row[] = $b['total_bonus_promotion_count'];
            $row[] = $b['total_bonus_promotion'];

            $row[] = $b['today_adjustments_count'];
            $row[] = $b['today_adjustments'];
            $row[] = $b['total_adjustments_count'];
            $row[] = $b['total_adjustments'];

            $row[] = $b['today_bonus_convert_free_chip_count'];
            $row[] = $b['today_bonus_convert_free_chip'];
            $row[] = $b['total_bonus_convert_free_chip_count'];
            $row[] = $b['total_bonus_convert_free_chip'];

            $row[] = $b['today_free_chips_free_score_count'];
            $row[] = $b['today_free_chips_free_score'];
            $row[] = $b['total_free_chips_free_score_count'];
            $row[] = $b['total_free_chips_free_score'];

            $row[] = $b['today_free_chips_reg_free_chip_count'];
            $row[] = $b['today_free_chips_reg_free_chip'];
            $row[] = $b['total_free_chips_reg_free_chip_count'];
            $row[] = $b['total_free_chips_reg_free_chip'];

            $row[] = $b['today_net'];
            $row[] = $b['total_net'];
            $data[] = $row;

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

    public function reportCurrencyPerformance()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        if( !empty($this->request->getPost('start')) && !empty($this->request->getPost('end')) ):
            $from = date('Y-m-d',strtotime($this->request->getPost('start')));
            $to = date('Y-m-d',strtotime($this->request->getPost('end')));
        else:
            $from = date('Y-m-d');
            $to = date('Y-m-d');
        endif;

        $payload = [
            'start' => $from,
            'end' => $to,
        ];

        $res = $this->BalanceModel->selectReportCurrencyPerformance($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            $data = [];
            $b = $res['results']['data'];

            $row = [];
            $row[] = '<b class="text-primary">'.$_ENV['currencyCode'].'</b>';

            $row[] = $b['users']['today_register'];
            $row[] = $b['users']['today_login'];
            $row[] = $b['users']['total_register'];
            $row[] = $b['users']['total_login'];

            $row[] = $b['users']['today_deposit_user'];
            $row[] = $b['deposits']['today_count'];
            $row[] = $b['deposits']['today'];
            $row[] = $b['users']['total_deposit_user'];
            $row[] = $b['deposits']['total_count'];
            $row[] = $b['deposits']['total'];

            $row[] = $b['users']['today_withdraw_user'];
            $row[] = $b['withdrawals']['today_count'];
            $row[] = $b['withdrawals']['today'];
            $row[] = $b['users']['total_withdraw_user'];
            $row[] = $b['withdrawals']['total_count'];
            $row[] = $b['withdrawals']['total'];

            $row[] = $b['promotion']['today_count'];
            $row[] = $b['promotion']['today'];
            $row[] = $b['promotion']['total_count'];
            $row[] = $b['promotion']['total'];

            $row[] = $b['adjustments']['today_count'];
            $row[] = $b['adjustments']['today'];
            $row[] = $b['adjustments']['total_count'];
            $row[] = $b['adjustments']['total'];
            
            $row[] = $b['converted_free_chip']['today_count'];
            $row[] = $b['converted_free_chip']['today'];
            $row[] = $b['converted_free_chip']['total_count'];
            $row[] = $b['converted_free_chip']['total'];

            $row[] = $b['free_score']['today_count'] + $b['reg_free_chip']['today_count'];
            $row[] = $b['free_score']['today'] + $b['reg_free_chip']['today'];
            $row[] = $b['free_score']['total_count'] + $b['reg_free_chip']['total_count'];
            $row[] = $b['free_score']['total'] + $b['reg_free_chip']['total'];
            $data[] = $row;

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
    * End Performance Report
    */

    /*
    * Game Balance Transfer In-Out
    */

    public function gameBalanceWithdrawal()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'username' => $this->request->getpost('params')['username'],
            'provider_id' => (int)$this->request->getpost('params')['gameProviderId'],
        ];
        $res = $this->BalanceModel->gameBalanceTransferOut($payload);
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

    public function gameBalanceDeposit()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'username' => $this->request->getpost('params')['username'],
            'provider_id' => (int)$this->request->getpost('params')['gameProviderId'],
            'amount' => (float)$this->request->getpost('params')['amount']
        ];
        $res = $this->BalanceModel->gameBalanceTransferIn($payload);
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

    /*
    * End Game Balance Transfer In-Out
    */

    /*
    * Adjustment
    */

    public function adjustmentListWithPagination()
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

        $payload = $this->BalanceModel->selectAllAdjustmentListWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'start' => $from,
            'end' => $to,
            // 'parent' => $raw['parent'],
            'username' => $raw['username'],
            'walletTypes' => isset($raw['walletTypes']) ? $raw['walletTypes'] : '',
            'adjustTypes' => isset($raw['adjustTypes']) ? $raw['adjustTypes'] : '',
            'status' => $raw['status'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $h ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($h['created_at'])));
                $created = $date->toDateTimeString();

                $date2 = Time::parse(date('Y-m-d H:i:s', strtotime($h['updated_at'])));
                $modified = $date2->toDateTimeString();

                switch( $h['status'] ):
                    case "Approved": $status = '<a class="badge badge-success">'.lang('Label.success').'</a>'; break;
                    case "Rejected": $status = '<span class="badge badge-danger">'.lang('Label.fail').'</a>'; break;
                    case "Pending": $status = '<span class="badge badge-warning">'.lang('Label.pending').'</a>'; break;
                    default:
                        $status = '---';
                endswitch;

                $row = [];
                // $row[] = $h['id'];
                // $row[] = $h['user']['id'];
                // $row[] = $h['wallet'];
                $row[] = $created;
                $row[] = $h['ref_id'];
                $row[] = $status;
                $row[] = $h['user']['username'];
                $row[] = $h['user']['name'];
                $row[] = '<span class="badge text-bg-primary fw-normal me-1">'.$h['wallet'].'</span>'.$h['category_name'];
                $row[] = $h['amount'];
                $row[] = '<span class="badge text-bg-primary fw-normal me-1">'.$h['rollover'].'x</span>'.number_format($h['turnover_target'],2,'.',',');
                $row[] = $h['close_min_balance'];
                $row[] = $h['max_withdrawal'];
                $row[] = $h['created_by'];
                $row[] = $modified;
                $data[] = $row;
            endforeach;

            $totalAdjustment = floor($payload['results']['total_amount'] * 10000)/10000;
            $totalApproved = floor($payload['results']['total_approve_amount'] * 10000)/10000;

            echo json_encode([
                'data' => $data, 
                'code' => $payload['code'], 
                'pageIndex' => $payload['results']['page'], 
                'rowPerPage' => $payload['results']['limit'], 
                'totalPage' => $payload['results']['totalPage'],
                'totalRecord' => $payload['results']['totalRecord'],
                'totalAdjustment' => $totalAdjustment, 
                'totalApproved' => $totalApproved, 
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
    * End Adjustment
    */

    /*
    * Pending Withdrawal
    */

    public function auditWithdrawal()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        if( $_SESSION['role']!='admin' ): return false; endif;

        $decision = $this->request->getpost('params')['decision'];

        if( $decision=='approve' ):
            $payload = [
                'id' => (int)$this->request->getpost('params')['transactionId'],
                'payout_account_id' => (int)$this->request->getpost('params')['payoutAccountId'],
                'remark' => $this->request->getpost('params')['remark']
            ];
            $res = $this->BalanceModel->approveWithdrawal($payload);
        else:
            $payload = [
                'id' => (int)$this->request->getpost('params')['transactionId'],
                'remark' => $this->request->getpost('params')['remark']
            ];
            $res = $this->BalanceModel->rejectWithdrawal($payload);
        endif;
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

    public function handleWithdrawal()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        if( $_SESSION['role']!='admin' ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['transactionId'],
        ];
        $res = $this->BalanceModel->handleWithdrawal($payload);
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

    public function pendingWithdrawalWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        if( $_SESSION['role']!='admin' ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->BalanceModel->selectAllPendingWithdrawalWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'status' => 'pending',
            'walletType' => '', // bank or crypto
            'username' => $raw['username'],
            'payId' => $raw['payId'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $h ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($h['created_at'])));
                $created = $date->toDateTimeString();

                $date2 = Time::parse(date('Y-m-d H:i:s', strtotime($h['updated_at'])));
                $modified = $date2->toDateTimeString();

                switch( $h['type'] ):
                    case 'bank': $depTypes = lang('Label.bankdep'); break;
                    case 'crypto': $depTypes = lang('Label.cryptodep'); break;

                    default:
                        $depTypes = '---';
                endswitch;

                $action = '<div class="">';
                
                if( $h['status']=='Processing' ):
                    // $action .= '<a class="btn btn-light-danger btn-sm me-1" href="javascript:void(0);" onclick="auditWithdrawal(\''.$h['id'].'\',\'reject\');">'.lang('Nav.reject').'</a>';
                    // $action .= '<a class="btn btn-light-success btn-sm me-1" href="javascript:void(0);" onclick="auditWithdrawal(\''.$h['id'].'\',\'approve\');">'.lang('Nav.approve').'</a>';
                    $action .= '<a class="btn btn-light-danger btn-sm me-1" href="javascript:void(0);" onclick="auditWithdrawal(\''.$h['id'].'\');">'.lang('Nav.process').'</a>';
                else:
                    $action .= '<a class="btn btn-warning btn-sm me-1" href="javascript:void(0);" onclick="handleWithdrawal(\''.$h['id'].'\');">'.lang('Label.pending').'</a>';
                endif;

                $action .= '</div>';

                $username = '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="openUser(\''.$h['user']['id'].'\',\''.$h['user']['username'].'\',\'Member\');">'.$h['user']['username'].'</a>';

                if( $h['type']=='bank' ):
                    $bankName = $h['bank_name'];
                    $accHolder = $h['acc_name'];

                    $accNo = '<button class="btn btn-primary btn-sm" onclick="copy(\''.$h['acc_no'].'\')">';
                    $accNo .= '<i class="fi fi-sr-copy-alt me-1"></i>';
                    $accNo .= $h['acc_no'];
                    $accNo .= '</button>';
                elseif( $h['type']=='crypto' ):
                    $bankName = $h['network'];
                    $accHolder = $h['coin'];

                    $accNo = '<button class="btn btn-primary btn-sm" onclick="copy(\''.$h['address'].'\')">';
                    $accNo .= '<i class="fi fi-sr-copy-alt me-1"></i>';
                    $accNo .= $h['address'];
                    $accNo .= '</button>';
                endif;

                $row = [];
                $row[] = $created;
                $row[] = '<span class="badge text-bg-primary me-1">'.$depTypes.'</span>'.'<a href="javascript:void(0);" class="user-select-all" onclick="copy(\''.$h['ref_id'].'\');">'.$h['ref_id'].'</a>';
                $row[] = $username;
                $row[] = $h['user']['name'];
                $row[] = $h['currency'].' > '.$h['currency_converted'];
                $row[] = $h['amount'];
                $row[] = $h['charge'];
                $row[] = $h['amount_converted'];
                // $row[] = $h['payout_amount'];
                // $row[] = $modified;
                // $row[] = !empty($h['updated_by']) ? $h['updated_by'] : '---';
                $row[] = $bankName;
                $row[] = $accHolder;
                $row[] = $accNo;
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
    * End Pending Withdrawal
    */

    /*
    * Pending Deposit
    */

    public function resetUserTurnoverByUserId()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'user_id' => (int)$this->request->getpost('params')['uid'],
        ];
        $res = $this->BalanceModel->resetUserPromoTurnoverByUserId($payload);
        echo json_encode($res);
    }

    public function auditDepositPromotion()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        if( $_SESSION['role']!='admin' ): return false; endif;

        $payload = [
            'user_promo_id' => (int)$this->request->getpost('params')['userPromoId'],
        ];
        $res = $this->BalanceModel->rejectDepositPromotion($payload);
        echo json_encode($res);
    }

    public function auditDeposit()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        if( $_SESSION['role']!='admin' ): return false; endif;

        $decision = $this->request->getpost('params')['decision'];

        $payload = [
            'id' => (int)$this->request->getpost('params')['transactionId'],
            'remark' => $this->request->getpost('params')['remark']
        ];

        if( $decision=='approve' ):
            $res = $this->BalanceModel->approveDeposit($payload);
        else:
            $res = $this->BalanceModel->rejectDeposit($payload);
        endif;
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

    public function handleDeposit()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        if( $_SESSION['role']!='admin' ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['transactionId'],
        ];
        $res = $this->BalanceModel->handleDeposit($payload);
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

    public function pendingDepositWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        if( $_SESSION['role']!='admin' ): return false; endif;

        switch( $_SESSION['lang'] ):
            case 'cn': $lng = 'zh'; break;
            case 'my': $lng = 'ms'; break;
            default:
                $lng = $_SESSION['lang'];
        endswitch;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->BalanceModel->selectAllPendingDepositWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'status' => 'pending',
            // 'walletType' => 'GP',
            'walletType' => '',
            'payMethod' => 'bank_deposit',
            'username' => $raw['username'],
            'payId' => $raw['payId'],
            'merchantRef' => $raw['merchantRef'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $h ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($h['created_at'])));
                $created = $date->toDateTimeString();

                $date2 = Time::parse(date('Y-m-d H:i:s', strtotime($h['updated_at'])));
                $modified = $date2->toDateTimeString();

                switch( $h['payment_method'] ):
                    case 'bank_deposit': $payMethod = lang('Label.banktransfer'); break;
                    case 'payment_gateway': $payMethod = lang('Label.paygateway'); break;

                    default:
                        $payMethod = '---';
                endswitch;

                switch( $h['deposit_type'] ):
                    case 'internet_banking': $depTypes = lang('Label.bankdep'); break;
                    case 'crypto_deposit': $depTypes = lang('Label.cryptodep'); break;

                    default:
                        $depTypes = '---';
                endswitch;

                $action = '<div class="">';

                if( $h['status']=='Processing' ):
                    // $action .= '<a class="btn btn-light-danger btn-sm me-1" href="javascript:void(0);" onclick="auditDeposit(\''.$h['id'].'\',\'reject\');">'.lang('Nav.reject').'</a>';
                    // $action .= '<a class="btn btn-light-success btn-sm me-1" href="javascript:void(0);" onclick="auditDeposit(\''.$h['id'].'\',\'approve\');">'.lang('Nav.approve').'</a>';
                    $action .= '<a class="btn btn-light-danger btn-sm me-1" href="javascript:void(0);" onclick="auditDeposit(\''.$h['id'].'\');">'.lang('Nav.process').'</a>';
                else:
                    $action .= '<a class="btn btn-warning btn-sm me-1" href="javascript:void(0);" onclick="handleDeposit(\''.$h['id'].'\');">'.lang('Label.pending').'</a>';
                endif;

                if( isset($h['promo_data']['status']) && $h['promo_data']['status']=='pending' ):
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getPromotion(\''.$h['promo_data']['user_promo_id'].'\',\''.$h['promo_data']['title'].'\');">'.lang('Nav.promo').'</a>';
                endif;

                $action .= '</div>';

                $username = '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="openUser(\''.$h['user']['id'].'\',\''.$h['user']['username'].'\',\'Member\');">'.$h['user']['username'].'</a>';

                if( $h['deposit_type']=='internet_banking' ):
                    // $bankName = $h['fund_account_data']['id'];
                    $bankName = $h['fund_account_data']['name'];
                    $accHolder = $h['fund_account_data']['acc_name'];

                    $accNo = '<button class="btn btn-primary btn-sm" onclick="copy(\''.$h['fund_account_data']['acc_no'].'\')">';
                    $accNo .= '<i class="fi fi-sr-copy-alt me-1"></i>';
                    $accNo .= $h['fund_account_data']['acc_no'];
                    $accNo .= '</button>';
                elseif( $h['deposit_type']=='crypto_deposit' ):
                    // $bankName = $h['fund_account_data']['id'];
                    $bankName = $h['fund_account_data']['name'];
                    $accHolder = $h['fund_account_data']['acc_name'];

                    $accNo = '<button class="btn btn-primary btn-sm" onclick="copy(\''.$h['fund_account_data']['acc_no'].'\')">';
                    $accNo .= '<i class="fi fi-sr-copy-alt me-1"></i>';
                    $accNo .= $h['fund_account_data']['acc_no'];
                    $accNo .= '</button>';
                endif;

                $receipt = !empty($h['receipt_url']) ? '<a target="_blank" class="text-decoration-none text-primary ms-1" href="'.$h['receipt_url'].'"><i class="fi fi-br-picture"></i></a>' : '';

                $row = [];
                $row[] = $created;
                $row[] = '<a href="javascript:void(0);" class="user-select-all" onclick="copy(\''.$h['ref_id'].'\');">'.$h['ref_id'].'</a>'.$receipt;
                $row[] = $username;
                $row[] = $h['user']['name'];
                $row[] = '<span class="badge badge-primary me-1">'.$depTypes.'</span>'.$payMethod;
                $row[] = $h['currency'].' > '.$h['currency_converted'];
                $row[] = $h['amount'];
                $row[] = $h['amount_converted'];
                $row[] = $h['promo_data']!=[] ? $h['promo_data']['title'] : '---';
                $row[] = $bankName;
                $row[] = $accHolder;
                $row[] = $accNo;
                // $row[] = $modified;
                // $row[] = !empty($h['updated_by']) ? $h['updated_by'] : '---';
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
    * End Pending Deposit
    */

    public function setPromotion()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'user_id' => (int)$this->request->getpost('params')['uid'],
            'claim_type' => 'none',
            'amount' => (float)$this->request->getpost('params')['amount'],
            'promo_id' => (int)$this->request->getpost('params')['promotionId'],
        ];
        $res = $this->BalanceModel->insertUserSetFreeScorePromotion($payload);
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

    public function setFreeScore()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $exlucdeType = $this->request->getpost('params')['excludeTypes'];
        switch( $exlucdeType ):
            case 'provider':
                // $excludeList = isset($this->request->getpost('params')['gameProviderCode']) ? array_map('intval', $this->request->getpost('params')['gameProviderCode']) : [];
                $excludeList = array_map('intval', $this->request->getpost('params')['gameProviderCode']);
                break;
            case 'category':
                // $excludeList = isset($this->request->getpost('params')['gameCategoryId']) ? array_map('intval', $this->request->getpost('params')['gameCategoryId']) : [];
                $excludeList = array_map('intval', $this->request->getpost('params')['gameCategoryId']);
                break;

            default:
                $excludeList = [];
        endswitch;

        $payload = [
            'user_id' => (int)$this->request->getpost('params')['uid'],
            'claim_type' => 'system',
            'amount' => (float)$this->request->getpost('params')['amount'],
            'rollover' => (int)$this->request->getpost('params')['rollover'],
            'close_min_balance' => (float)$this->request->getpost('params')['minReset'],
            'max_withdrawal' => (float)$this->request->getpost('params')['maxWithdrawal'],
            'exclude_type' => $exlucdeType,
            'exclude_list' => $excludeList,
        ];
        $res = $this->BalanceModel->insertUserSetFreeScorePromotion($payload);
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

    public function setManualWithdrawal()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'username' => strtolower($this->request->getpost('params')['username']),
            'bank_id' => (int)$this->request->getpost('params')['userWitBankId'],
            'acc_name' => $this->request->getpost('params')['accHolder'],
            'acc_no' => $this->request->getpost('params')['accNo'],
            'amount' => (float)$this->request->getpost('params')['amount'],
            'remark' => isset($this->request->getpost('params')['remark']) ? $this->request->getpost('params')['remark'] : '',
        ];
        $res = $this->BalanceModel->insertManualWithdrawal($payload);
        // echo json_encode($res);
        
        if( $res['code']==0 && $res['results']!=[] ):
            // Approve
            $payId = $res['results'];
            $setApprove = $this->approveManualWithdrawal($payId['id'],$this->request->getpost('params')['compWitBankId']);
            echo json_encode($setApprove);
            // End Approve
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

    public function setManualDeposit()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'username' => strtolower($this->request->getpost('params')['username']),
            'payment_method' => 'bank_deposit',
            'deposit_type' => 'internet_banking',
            'bank_id' => (int)$this->request->getpost('params')['compDepBankId'],
            'amount' => (float)$this->request->getpost('params')['amount'],
            'remark' => isset($this->request->getpost('params')['remark']) ? $this->request->getpost('params')['remark'] : '',
            'reference_no' => 'MDEP'.date('YmdHis'),
            'deposit_datetime' => date('Y-m-d H:i'),
        ];
        $res = $this->BalanceModel->insertManualDeposit($payload);
        // echo json_encode($res);
        
        if( $res['code']==0 && $res['results']!=[] ):
            // Approve
            $payId = $res['results'];
            $setApprove = $this->approveManualDeposit($payId['id']);
            echo json_encode($setApprove);
            // End Approve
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

    public function setScore()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $types = $this->request->getpost('params')['scoreTypes'];

        if( $types=='cash' )
        {
            // Cash
            $payload = [
                'username' => $this->request->getpost('params')['username'],
                // 'wallet' => $this->request->getpost('params')['walletTypes'],
                'wallet' => 'GP',
                'adjustment_category_id' => (int)$this->request->getpost('params')['adjustTypes'],
                'amount' => (float)$this->request->getpost('params')['amount'],
                'remark' => $this->request->getpost('params')['remark'],
            ];
            $res = $this->BalanceModel->insertAdjustment($payload);
            // echo json_encode($res);
            
            if( $res['code']==0 && $res['results']!=[] ):
                // Approve
                $payId = $res['results'];
                $setApprove = $this->approve($payId['id']);
                echo json_encode($setApprove);
                // End Approve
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
            // End Cash
        }
        elseif( $types=='chip' )
        {
            // Chip
            $payload = [
                'user_id' => (int)$this->request->getpost('params')['uid'],
                'amount' => (float)$this->request->getpost('params')['amount'],
            ];
            $res = $this->BalanceModel->insertUserFreeChip($payload);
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
            // End Chip
        }
    }

    public function historyWithPagination()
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

        $payload = $this->BalanceModel->selectAllTransactionsWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'start' => $from,
            'end' => $to,
            // 'parent' => $raw['parent'],
            'payId' => $raw['payId'],
            'username' => $raw['username'],
            'transactionType' => isset($raw['transactionType']) ? $raw['transactionType'] : '',
            'walletType' => isset($raw['walletType']) ? $raw['walletType'] : '',
            'status' => $raw['status'],
            'merchantRef' => $raw['merchantRef'],
            'payMethod' => $raw['payMethod'],
            'approvedBy' => $raw['approvedBy'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $h ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($h['created_at'])));
                $created = $date->toDateTimeString();

                switch( $h['status'] ):
                    case "Approved": 
                        $status = '<a class="badge badge-success">'.lang('Label.success').'</a>'; 
                        break;

                    case "Rejected": 
                        $status = '<span class="badge badge-danger">'.lang('Label.fail').'</a>'; 
                        break;

                    default:
                        $status = '<a class="badge badge-warning">'.lang('Label.pending').'</a>';
                endswitch;

                switch( $h['payment_method'] ):
                    case 'payment_gateway': $payMethod = lang('Label.paygateway'); break;
                    default:
                        $payMethod = lang('Label.banktransfer');
                endswitch;

                $receipt = '';
                if( isset($h['receipt_url']) && !empty($h['receipt_url']) ):
                    $receipt = '<a target="_blank" class="text-decoration-none text-primary ms-1" href="'.$h['receipt_url'].'"><i class="fi fi-br-picture"></i></a>';
                else:
                    $receipt = '';
                endif;

                $promoTitle = '';
                if( $h['type']=='Promotion' ):
                    $pm = json_decode($h['promo_data']['title']);
                    $promoTitle = '<br>'.$pm->en;
                else:
                    $promoTitle = $payMethod;
                endif;

                $payMethodName = '';
                if( $h['payment_method']=='payment_gateway' && isset($h['payment_method_name']) ):
                    $payMethodName = '<span class="badge badge-primary me-1">'.$h['payment_method_name'].'</span>';
                endif;

                $currencyFlow = '';
                if( !empty($h['currency']) && !empty($h['currency_converted']) ):
                    $currencyFlow = $h['currency'].' > '.$h['currency_converted'];
                else:
                    $currencyFlow = $h['currency_converted'].' > '.$h['currency_converted'];
                endif;

                // exclude_list: ["Live Casino","Slots","Lottery","Arcade","Fishing","Virtual"]
                // $h['exclude_type']

                $excludeItem = '';
                if( isset($h['exclude_list']) ):
                    foreach( $h['exclude_list'] as $key=>$ex ):
                        $excludeItem .= $ex != end($h['exclude_list']) ? $ex.', ' : $ex;
                    endforeach;
                endif;

                $exclude = '';
                if( isset($h['exclude_type']) ):
                    // $exclude = '<button type="button" class="btn btn-secondary" data-bs-container="body" data-bs-toggle="popover" data-bs-trigger="focus" data-bs-placement="top" data-bs-html="true" data-bs-title="Exclude List - '.$h['exclude_type'].'" data-bs-content="'.$excludeItem.'">@</button>';
                    
                    $exclude .= '<span class="badge text-bg-primary me-1">'.$h['exclude_type'].'</span>'.$excludeItem;
                endif;

                $row = [];
                $row[] = $created;
                // $row[] = $h['id'];
                // $row[] = $h['payment_id'];
                $row[] = '<a href="javascript:void(0);" class="user-select-all" onclick="copy(\''.$h['ref_id'].'\');">'.$h['ref_id'].'</a>'.$receipt;
                $row[] = !empty($h['external_ref_id']) ? '<a href="javascript:void(0);" class="user-select-all" onclick="copy(\''.$h['external_ref_id'].'\');">'.$h['external_ref_id'].'</a>' : '---';
                // $row[] = !empty($h['payment_reference_id']) ? $h['payment_reference_id'] : '---';
                // $row[] = $h['payment_method'];
                // $row[] = $h['type'];
                $row[] = $status;
                $row[] = '<a href="javascript:void(0);" class="user-select-all" onclick="copy(\''.$h['user']['username'].'\');">'.$h['user']['username'].'</a>';
                $row[] = $h['user']['name'];
                $row[] = '<span class="badge badge-primary me-1">'.$h['type'].'</span>'.$payMethodName.$promoTitle;
                $row[] = $currencyFlow;
                $row[] = $h['before_balance'];
                $row[] = $h['amount'];
                $row[] = $h['charges'];
                $row[] = $h['actual_amount'];
                $row[] = $h['amount_converted'];
                $row[] = $h['after_balance'];
                $row[] = !empty($exclude) ? $exclude : '---';
                $row[] = !empty($h['remark']) ? $h['remark'] : '---';
                $row[] = $h['approved_by'];
                $row[] = $h['approved_at'];
                // $row[] = $h['updated_by'];
                // $row[] = $h['updated_at'];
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