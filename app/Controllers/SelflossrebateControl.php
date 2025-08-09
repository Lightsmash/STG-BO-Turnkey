<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class SelflossrebateControl extends BaseController
{
    /*
    * Protected
    */

    /*
    * End Protected
    */

    /*
    * Report
    */

    public function reportSelfLossRebateWithPagination()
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

        $payload = [
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'date_from' => $from,
            'date_to' => $to,
            'desc' => true,
        ];
        $payload = $this->SelflossrebateModel->selectSelfLossRebateReportWithPagination($payload);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $r ):
                $sDate = Time::parse(date('Y-m-d H:i:s', strtotime($r['settled_at'])));
                $settleDate = $sDate->toDateTimeString();

                // $eDate = Time::parse(date('Y-m-d H:i:s', strtotime($r['schedule_end_date'])));
                // $endDate = $eDate->toDateTimeString();

                $row = [];
                $row[] = $settleDate;
                $row[] = $r['username'];
                $row[] = $r['name'];
                $row[] = $r['total_bet'];
                $row[] = $r['total_winlose'];
                $row[] = $r['total_payout'];
                $row[] = $r['max_payout'];
                $row[] = $r['settled_by'];
                
                foreach( $r['payouts'] as $b ):
                    $row[] = $b['date'];
                    $row[] = '<span class="badge text-bg-primary me-1">'.$b['downline_level'].'</span>'.$b['downline_username'];
                    $row[] = $b['downline_total_bet'];
                    $row[] = $b['downline_total_winlose'];
                    $row[] = $b['bonus_percentage'];
                    $row[] = $b['affiliate_payout'];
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

    /*
    * Public
    */

    public function modifySelfLossRebate()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $status = isset($this->request->getpost('params')['activeSelfLossRebate']) ? filter_var($this->request->getpost('params')['activeSelfLossRebate'], FILTER_VALIDATE_BOOLEAN) : false;

        $payload = [
            'on' => $status,
            'percentage' => (float)$this->request->getpost('params')['rebatePercentage'],
            'effective_days' => (int)$this->request->getpost('params')['effectDays'],
            'max_payout' => (float)$this->request->getpost('params')['maxRebate'],
        ];

        $res = $this->SelflossrebateModel->updateSelfLossRebate($payload);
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

    public function selfLossRebateList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->SelflossrebateModel->selectSelfLossRebateList([]);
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
    * End Public
    */
}