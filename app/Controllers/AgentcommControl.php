<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class AgentcommControl extends BaseController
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

    public function agentCommExpensesReportWithPagination()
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

        $payload = $this->AgentcommModel->selectAllAgentCommExpensesHistoryWithPagination([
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
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($h['settleDate'])));
                $settled = $date->toDateTimeString();

                switch( $h['role'] ):
                    case 'Agent':
                        $user = '<a href="javascript:void(0);" class="text-default" onclick="reload(\''.$h['id'].'+'.$h['username'].'\')">'.$h['username'].'</a>';
                        break;

                    default:
                        $user = $h['username']; // Member
                endswitch;

                $row = [];
                $row[] = $settled;
                $row[] = $user;
                $row[] = $h['name'];
                $row[] = $h['categoryName'];
                $row[] = $h['bonusData']['profit_percentage'];
                $row[] = $h['bonusData']['total_turnover'];
                $row[] = $h['bonusData']['initial_ag_comm']; // 100% agent comm
                $row[] = $h['bonusData']['total_ag_comm']; // expenses

                // foreach( $h['bonusData']['game_provider_turnovers'] as $gameDetails ):
                //     foreach( $gameDetails as $breakdown ):
                //         $row[] = '<small class="badge badge-primary me-1">'.$breakdown['category_name'].'</small>'.$breakdown['provider_name'];
                //         $row[] = $breakdown['total_turnover'];
                //         $row[] = $breakdown['total_turnover_effective'];
                //         $row[] = $breakdown['total_win'];
                //         $row[] = $breakdown['total_winlose'];
                //         $row[] = $breakdown['progressive_win'];
                //         $row[] = $breakdown['progressive_share'];
                //     endforeach;
                // endforeach;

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

    public function agentCommReportWithPagination()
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

        $payload = $this->AgentcommModel->selectAllAgentCommHistoryWithPagination([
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
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($h['settleDate'])));
                $settled = $date->toDateTimeString();

                switch( $h['role'] ):
                    case 'Agent':
                        $user = '<a href="javascript:void(0);" class="text-default" onclick="reload(\''.$h['id'].'+'.$h['username'].'\')">'.$h['username'].'</a>';
                        break;

                    default:
                        $user = $h['username']; // Member
                endswitch;

                $row = [];
                $row[] = $settled;
                $row[] = $user;
                $row[] = $h['name'];
                $row[] = $h['categoryName'];
                $row[] = $h['bonusData']['profit_percentage'];
                $row[] = $h['bonusData']['total_turnover'];
                $row[] = $h['bonusData']['total_ag_comm'];

                // foreach( $h['bonusData']['game_provider_turnovers'] as $gameDetails ):
                //     foreach( $gameDetails as $breakdown ):
                //         $row[] = '<small class="badge badge-primary me-1">'.$breakdown['category_name'].'</small>'.$breakdown['provider_name'];
                //         $row[] = $breakdown['total_turnover'];
                //         $row[] = $breakdown['total_turnover_effective'];
                //         $row[] = $breakdown['total_win'];
                //         $row[] = $breakdown['total_winlose'];
                //         $row[] = $breakdown['progressive_win'];
                //         $row[] = $breakdown['progressive_share'];
                //     endforeach;
                // endforeach;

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