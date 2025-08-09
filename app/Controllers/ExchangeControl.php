<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class ExchangeControl extends BaseController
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

    public function exchangeReportWithPagination()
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

        $payload = $this->ExchangeModel->selectAllExchangeHistoryWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'date_from' => $from,
            'date_to' => $to,
            'desc' => true,
            'username' => $raw['parent'],
        ]);
        // echo json_encode($payload);
        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $h ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($h['created_at'])));
                $created = $date->toDateTimeString();

                switch( $h['role'] ):
                    case 'Agent':
                        $user = '<a href="javascript:void(0);" class="text-default" onclick="reload(\''.$h['id'].'+'.$h['username'].'\')">'.$h['username'].'</a>';
                        break;

                    default:
                        $user = $h['username']; // Member
                endswitch;

                $row = [];
                $row[] = $created;
                $row[] = $user;
                $row[] = $h['name'];
                $row[] = $h['referral_percentage']; // Self Actual Percentage
                // $row[] = $h['profit_percentage']; // Earning Percentage
                // $row[] = $h['total_exchange_amount']; // User Exchange Amount
                // $row[] = $h['total_exchange_charge']; // Charge User Exchange Fee
                $row[] = $h['total_profit']; // Profit Exchange Fee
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
    * End Public
    */
}