<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class OverviewControl extends BaseController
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

    public function getStatistic()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $startDate = !empty($raw['start']) ? $raw['start'] : date('Y-m-d');
        $endDate = !empty($raw['end']) ? $raw['end'] : date('Y-m-d');

        $payload = [
            'start' => $startDate,
            'end' => $endDate,
            'username' => $raw['parent']
        ];
        $res = $this->OverviewModel->selectStatistic($payload);
        // echo json_encode($res);

        if( $res!=[] && $res['results']!=[] ):
            $d = $res['results'];

            $dataTopCategory = [];
            foreach( $d['top_categories'] as $t ):
                $rowTopCategory = [];
                $rowTopCategory[] = '<b class="text-primary">'.$t['provider_name'].'</b>';
                $rowTopCategory[] = $t['bet_count'];
                $rowTopCategory[] = $t['total_bet'];
                $rowTopCategory[] = $t['total_turnover'];
                $rowTopCategory[] = $t['total_payout'];
                $rowTopCategory[] = floor($t['total_winlose'] * 10000)/10000;
                $dataTopCategory['top_category'][] = $rowTopCategory;
            endforeach;

            $dataTopProvider = [];
            foreach( $d['top_providers'] as $i ):
                $rowTopProvider = [];
                $rowTopProvider[] = '<b class="text-primary">'.$i['provider_name'].'</b>';
                $rowTopProvider[] = $i['bet_count'];
                $rowTopProvider[] = $i['total_bet'];
                $rowTopProvider[] = $i['total_turnover'];
                $rowTopProvider[] = $i['total_payout'];
                $rowTopProvider[] = floor($i['total_winlose'] * 10000)/10000;
                $dataTopProvider['top_provider'][] = $rowTopProvider;
            endforeach;

            $user['user'] = [
                'direct_agents' => $d['total_direct_agents'],
                'direct_members' => $d['total_direct_members'],
                'downline_agents' => $d['total_downline_agents'],
                'downline_members' => $d['total_downline_members'],
            ];

            $payment['payment'] = [
                'direct_users_deposit' => $d['total_direct_deposits'],
                'direct_users_withdrawal' => $d['total_direct_withdrawals'],
                'downline_users_deposit' => $d['total_downline_deposits'],
                'downline_users_withdrawal' => $d['total_downline_withdrawals'],
            ];

            $data = array_merge($dataTopCategory,$dataTopProvider,$user,$payment);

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

    public function getDashboard()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $startDate = !empty($this->request->getpost('params')['start']) ? $this->request->getpost('params')['start'] : date('Y-m-d');
        $endDate = !empty($this->request->getpost('params')['end']) ? $this->request->getpost('params')['end'] : date('Y-m-d');
        // $setDate = !empty($this->request->getpost('params')['setDate']) ? $this->request->getpost('params')['setDate'] : date('Y-m-d');

        if( !empty($startDate) && !empty($endDate) ):
            $from = date('c', strtotime(date('Y-m-d', strtotime($startDate))));
            $to = date('c', strtotime(date('Y-m-d', strtotime($endDate))));
        else:
            $from = date('c', strtotime(date('Y-m-d')));
            $to = date('c', strtotime(date('Y-m-d')));
        endif;

        $payload = [
            'date_from' => $startDate,
            'date_to' => $endDate,
            // 'date' => $setDate,
            // 'date' => '',
            'team' => true,
            // 'username' => '',
        ];
        $res = $this->OverviewModel->selectOverview($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            $d = $res['results'];

            $totalDeposit = floor($d['total_total_deposit'] * 10000)/10000;
            $totalWithdrawal = floor($d['total_total_withdrawal'] * 10000)/10000;
            $totalTurnover = floor($d['total_total_turnover'] * 10000)/10000;

            $totalFilterDeposit = floor($d['filtered_total_deposit']['data'] * 10000)/10000;
            $totalFilterWithdrawal = floor($d['filtered_total_withdrawal']['data'] * 10000)/10000;
            $totalFilterTurnover = floor($d['filtered_total_turnover']['data'] * 10000)/10000;

            $weeklyDeposit = [];
            foreach( $d['last_7_days_total_deposit'] as $wDeposit ):
                $weeklyDeposit[] = $wDeposit['data'];
            endforeach;

            $weeklyWithdrawal = [];
            foreach( $d['last_7_days_total_withdrawal'] as $wWithdrawal ):
                $weeklyWithdrawal[] = $wWithdrawal['data'];
            endforeach;

            $weeklyTurnover = [];
            foreach( $d['last_7_days_total_turnover'] as $wTurnover ):
                $weeklyTurnover[] = $wTurnover['data'];
            endforeach;

            $weeklyAgent = [];
            foreach( $d['last_7_days_users'] as $wAgent ):
                $weeklyAgent[] = $wAgent['data']['agent'];
            endforeach;

            $weeklyMember = [];
            foreach( $d['last_7_days_users'] as $wMember ):
                $weeklyMember[] = $wMember['data']['member'];
            endforeach;

            $filterData = [
                'today_activeMember' => $d['today_active_users']['total'],
                'today_depositCount' => $d['today_deposit_count']['total'],
                'today_numDepositUser' => $d['today_deposit_user_count']['total'],
                'today_withdrawalCount' => $d['today_withdraw_count']['total'],
                'today_numWithdrawalUser' => $d['today_withdraw_user_count']['total'],

                'total_deposit' => number_format($totalDeposit,2,'.',','),
                'total_withdrawal' => number_format($totalWithdrawal,2,'.',','),
                'total_turnover' => number_format($totalTurnover,2,'.',','),
                'total_agent' => $d['total_users']['agent'],
                'total_member' => $d['total_users']['member'],

                'totalFilter_deposit' => number_format($totalFilterDeposit,2,'.',','),
                'totalFilter_withdrawal' => number_format($totalFilterWithdrawal,2,'.',','),
                'totalFilter_turnover' => number_format($totalFilterTurnover,2,'.',','),
                'totalFilter_agent' => $d['filtered_users']['data']['agent'],
                'totalFilter_member' => $d['filtered_users']['data']['member'],

                'totalFilter_depositCount' => $d['filtered_total_deposit_count']['total'],
                'totalFilter_numDepositUser' => $d['filtered_total_deposit_user_count']['total'],
                'totalFilter_withdrawalCount' => $d['filtered_total_withdraw_count']['total'],
                'totalFilter_numWithdrawalUser' => $d['filtered_total_withdraw_user_count']['total'],

                'weeklyDeposit' => array_map('floatval', $weeklyDeposit),
                'weeklyWithdrawal' => array_map('floatval', $weeklyWithdrawal),
                'weeklyTurnover' => array_map('floatval', $weeklyTurnover),
                'weeklyAgent' => array_map('floatval', $weeklyAgent),
                'weeklyMember' => array_map('floatval', $weeklyMember),
            ];

            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $filterData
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