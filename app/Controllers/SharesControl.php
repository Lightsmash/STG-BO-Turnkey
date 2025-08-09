<?php

namespace App\Controllers;

class SharesControl extends BaseController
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
    * Report
    */

    /*
    * PT
    */

    public function ptAgentPlReportWithPagination()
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

        $payload = $this->SharesModel->selectAllPtAgentPlReportWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'date_from' => $from,
            'date_to' => $to,
            'desc' => true,
            'type' => 'pt',
            'username' => $raw['parent'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $h ):
                switch( strtolower($h['role']) ):
                    case 'agent':
                        $user = '<a href="javascript:void(0);" class="text-default" onclick="reload(\''.$h['id'].'+'.$h['username'].'\')">'.$h['username'].'</a>';
                        break;

                    default:
                        $user = $h['username']; // Member
                endswitch;

                $downlineExpenses = $h['downline']['payment_gateway'] + $h['downline']['total_exchange_charge'] + $h['downline']['total_convert_wallet_bonus'] + $h['downline']['total_free_chip'] + $h['downline']['total_check_in_comm'] + $h['downline']['total_vip_comm'] + $h['downline']['total_affiliate'] + $h['downline']['total_lose_turnover_bonus'] + $h['downline']['total_self_lose_turnover_bonus'] + $h['downline']['total_lucky_wheel_bonus'];
                $finalDownlineExpenses = $downlineExpenses + $h['downline']['ag_commission'];

                $selfExpenses = $h['self']['payment_gateway'] + $h['self']['total_exchange_charge'] + $h['self']['total_convert_wallet_bonus'] + $h['self']['total_free_chip'] + $h['self']['total_check_in_comm'] + $h['self']['total_vip_comm'] + $h['self']['total_affiliate'] + $h['self']['total_lose_turnover_bonus'] + $h['self']['total_self_lose_turnover_bonus'] + $h['self']['total_lucky_wheel_bonus'];
                $finalSelfExpenses = $selfExpenses + $h['self']['ag_commission'];

                $uplineExpenses = $h['upline']['payment_gateway'] + $h['upline']['total_exchange_charge'] + $h['upline']['total_convert_wallet_bonus'] + $h['upline']['total_free_chip'] + $h['upline']['total_check_in_comm'] + $h['upline']['total_vip_comm'] + $h['upline']['total_affiliate'] + $h['upline']['total_lose_turnover_bonus'] + $h['upline']['total_self_lose_turnover_bonus'] + $h['upline']['total_lucky_wheel_bonus'];
                $finalUplineExpenses = $uplineExpenses + $h['upline']['ag_commission'];

                $row = [];
                $row[] = $user;
                $row[] = $h['name'];
                $row[] = $h['downline']['total_turnover'];
                // $row[] = $h['downline']['total_win'];
                // $row[] = $h['downline']['total_winlose'] - $h['downline']['total_turnover'];;
                $row[] = $h['downline']['total_winlose'];
                $row[] = $finalDownlineExpenses;
                $row[] = $h['downline']['total_profit'];

                $row[] = $h['self']['total_turnover'];
                // $row[] = $h['self']['total_win'];
                // $row[] = $h['self']['total_winlose'] - $h['self']['total_turnover'];
                $row[] = $h['self']['total_winlose'];
                $row[] = $finalSelfExpenses;
                $row[] = $h['self']['total_profit'];

                $row[] = $h['upline']['total_turnover'];
                // $row[] = $h['upline']['total_win'];
                // $row[] = $h['upline']['total_winlose'] - $h['upline']['total_turnover'];
                $row[] = $h['upline']['total_winlose'];
                $row[] = $finalUplineExpenses;
                $row[] = $h['upline']['total_profit'];

                foreach( $h['downline']['game_provider_turnovers'] as $gameDetails ):
                    foreach( $gameDetails as $breakdown ):
                        $row[] = '<small class="badge badge-primary me-1">'.$breakdown['category_name'].'</small>'.$breakdown['provider_name'];
                        $row[] = $breakdown['total_turnover'];
                        $row[] = $breakdown['total_turnover_effective'];
                        // $row[] = $breakdown['total_win'];
                        // $row[] = $breakdown['total_winlose'] - $breakdown['total_turnover'];
                        $row[] = $breakdown['total_winlose'];
                        $row[] = $breakdown['progressive_win'];
                        $row[] = $breakdown['progressive_share'];
                    endforeach;
                endforeach;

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
    * End PT
    */

    public function agentLotteryPlReportWithPagination()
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

        $payload = $this->SharesModel->selectAllAgentLotteryPlReportWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'date_from' => $from,
            'date_to' => $to,
            'desc' => true,
            'type' => 'pf',
            'username' => $raw['parent'],
        ]);
        // echo json_encode($payload);
        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $h ):
                switch( strtolower($h['role']) ):
                    case 'agent':
                        $user = '<a href="javascript:void(0);" class="text-default" onclick="reload(\''.$h['id'].'+'.$h['username'].'\')">'.$h['username'].'</a>';
                        break;

                    default:
                        $user = $h['username']; // Member
                endswitch;

                $downlineExpenses = ($h['downline']['total_exchange_charge'] + $h['downline']['ag_commission']) - $h['downline']['total_free_chip'] - $h['downline']['payment_gateway'];
                $selfExpenses = ($h['self']['total_exchange_charge'] + $h['self']['ag_commission']) - $h['self']['total_free_chip'] - $h['self']['payment_gateway'];
                $uplineExpenses = ($h['upline']['total_exchange_charge'] + $h['upline']['ag_commission']) - $h['upline']['total_free_chip'] - $h['upline']['payment_gateway'];

                $row = [];
                $row[] = $user;
                $row[] = $h['name'];
                $row[] = $h['downline']['total_turnover'];
                $row[] = $h['downline']['total_win'];
                $row[] = $h['downline']['total_winlose'];
                $row[] = $downlineExpenses;
                $row[] = $h['downline']['total_profit'];

                $row[] = $h['self']['total_turnover'];
                $row[] = $h['self']['total_win'];
                $row[] = $h['self']['total_winlose'];
                $row[] = $selfExpenses;
                $row[] = $h['self']['total_profit'];

                $row[] = $h['upline']['total_turnover'];
                $row[] = $h['upline']['total_win'];
                $row[] = $h['upline']['total_winlose'];
                $row[] = $uplineExpenses;
                $row[] = $h['upline']['total_profit'];

                foreach( $h['downline']['game_provider_turnovers'] as $gameDetails ):
                    foreach( $gameDetails as $breakdown ):
                        $row[] = '<small class="badge badge-primary me-1">'.$breakdown['category_name'].'</small>'.$breakdown['provider_name'];
                        $row[] = $breakdown['total_turnover'];
                        $row[] = $breakdown['total_turnover_effective'];
                        $row[] = $breakdown['total_win'];
                        $row[] = $breakdown['total_winlose'];
                        $row[] = $breakdown['progressive_win'];
                        $row[] = $breakdown['progressive_share'];
                    endforeach;
                endforeach;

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

    public function agentPlReportWithPagination()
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

        $payload = $this->SharesModel->selectAllAgentPlReportWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'date_from' => $from,
            'date_to' => $to,
            'desc' => true,
            'type' => 'pf',
            'username' => $raw['parent'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $h ):
                switch( strtolower($h['role']) ):
                    case 'agent':
                        $user = '<a href="javascript:void(0);" class="text-default" onclick="reload(\''.$h['id'].'+'.$h['username'].'\')">'.$h['username'].'</a>';
                        break;

                    default:
                        $user = $h['username']; // Member
                endswitch;

                $downlineExpenses = ($h['downline']['total_exchange_charge'] + $h['downline']['ag_commission']) - $h['downline']['total_free_chip'] - $h['downline']['payment_gateway'];
                $selfExpenses = ($h['self']['total_exchange_charge'] + $h['self']['ag_commission']) - $h['self']['total_free_chip'] - $h['self']['payment_gateway'];
                $uplineExpenses = ($h['upline']['total_exchange_charge'] + $h['upline']['ag_commission']) - $h['upline']['total_free_chip'] - $h['upline']['payment_gateway'];

                $row = [];
                $row[] = $user;
                $row[] = $h['name'];
                $row[] = $h['downline']['total_turnover'];
                // $row[] = $h['downline']['total_win'];
                $row[] = $h['downline']['total_winlose'] - $h['downline']['total_turnover'];;
                $row[] = $h['downline']['total_winlose'];
                $row[] = $downlineExpenses;
                $row[] = $h['downline']['total_profit'];

                $row[] = $h['self']['total_turnover'];
                // $row[] = $h['self']['total_win'];
                $row[] = $h['self']['total_winlose'] - $h['self']['total_turnover'];
                $row[] = $h['self']['total_winlose'];
                $row[] = $selfExpenses;
                $row[] = $h['self']['total_profit'];

                $row[] = $h['upline']['total_turnover'];
                // $row[] = $h['upline']['total_win'];
                $row[] = $h['upline']['total_winlose'] - $h['upline']['total_turnover'];
                $row[] = $h['upline']['total_winlose'];
                $row[] = $uplineExpenses;
                $row[] = $h['upline']['total_profit'];

                foreach( $h['downline']['game_provider_turnovers'] as $gameDetails ):
                    foreach( $gameDetails as $breakdown ):
                        $row[] = '<small class="badge badge-primary me-1">'.$breakdown['category_name'].'</small>'.$breakdown['provider_name'];
                        $row[] = $breakdown['total_turnover'];
                        $row[] = $breakdown['total_turnover_effective'];
                        // $row[] = $breakdown['total_win'];
                        $row[] = $breakdown['total_winlose'] - $breakdown['total_turnover'];
                        $row[] = $breakdown['total_winlose'];
                        $row[] = $breakdown['progressive_win'];
                        $row[] = $breakdown['progressive_share'];
                    endforeach;
                endforeach;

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
    * End Report
    */

    public function modifyUserShares()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $user = [
            'user_id' => (int)$this->request->getpost('params')['uid'],
        ];

        $param = new \stdClass();

        if( isset($this->request->getpost('params')['slotCommRate']) ):
            $param->slot = (float)$this->request->getpost('params')['slotCommRate'];
        endif;

        if( isset($this->request->getpost('params')['casinoCommRate']) ):
            $param->live_casino = (float)$this->request->getpost('params')['casinoCommRate'];
        endif;

        if( isset($this->request->getpost('params')['sportCommRate']) ):
            $param->sport = (float)$this->request->getpost('params')['sportCommRate'];
        endif;

        if( isset($this->request->getpost('params')['arcadeCommRate']) ):
            $param->arcade = (float)$this->request->getpost('params')['arcadeCommRate'];
        endif;

        if( isset($this->request->getpost('params')['fishCommRate']) ):
            $param->fishing = (float)$this->request->getpost('params')['fishCommRate'];
        endif;

        if( isset($this->request->getpost('params')['virtualCommRate']) ):
            $param->virtual = (float)$this->request->getpost('params')['virtualCommRate'];
        endif;

        if( isset($this->request->getpost('params')['lottoCommRate']) ):
            $param->lottery = (float)$this->request->getpost('params')['lottoCommRate'];
        endif;

        if( isset($this->request->getpost('params')['casinoAgComm']) ):
            $param->livecasino_ag_comm = (float)$this->request->getpost('params')['casinoAgComm'];
        endif;

        if( isset($this->request->getpost('params')['sportAgComm']) ):
            $param->sportsbook_ag_comm = (float)$this->request->getpost('params')['sportAgComm'];
        endif;

        if( isset($this->request->getpost('params')['exchangeFeeRate']) ):
            $param->exchange = (float)$this->request->getpost('params')['exchangeFeeRate'];
        endif;

        if( isset($this->request->getpost('params')['regFreeChipRate']) ):
            $param->registration_free_chip = (float)$this->request->getpost('params')['regFreeChipRate'];
        endif;

        if( isset($this->request->getpost('params')['checkInRate']) ):
            $param->check_in_comm = (float)$this->request->getpost('params')['checkInRate'];
        endif;

        if( isset($this->request->getpost('params')['fortuneWheelRate']) ):
            $param->lucky_wheel = (float)$this->request->getpost('params')['fortuneWheelRate'];
        endif;

        if( isset($this->request->getpost('params')['vipRate']) ):
            $param->vip_comm = (float)$this->request->getpost('params')['vipRate'];
        endif;

        if( isset($this->request->getpost('params')['affiliateRate']) ):
            $param->affiliate = (float)$this->request->getpost('params')['affiliateRate'];
        endif;

        if( isset($this->request->getpost('params')['lossRebateRate']) ):
            $param->daily_lose_turnover_bonus = (float)$this->request->getpost('params')['lossRebateRate'];
        endif;

        if( isset($this->request->getpost('params')['selfLossRebateRate']) ):
            $param->daily_self_lose_turnover_bonus = (float)$this->request->getpost('params')['selfLossRebateRate'];
        endif;

        if( isset($this->request->getpost('params')['convertWalletBonusRate']) ):
            $param->convert_wallet_bonus = (float)$this->request->getpost('params')['convertWalletBonusRate'];
        endif;

        $shares['percentages'] = $param;
        $payload = array_merge($user, $shares);

        $res = $this->SharesModel->updateShares($payload);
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

    public function getUserShares()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'uid' => (int)$this->request->getpost('params')['uid'],
        ];
        $res = $this->SharesModel->selectShares($payload);
        // echo json_encode($res);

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