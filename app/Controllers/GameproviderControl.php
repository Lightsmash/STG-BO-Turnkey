<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class GameproviderControl extends BaseController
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
    * User Game Accounts
    */

    public function checkUserGameAccountBalance()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'user_id' => (int)$this->request->getpost('params')['uid'],
            'provider_id' => (int)$this->request->getpost('params')['gameProviderId'],
        ];
        $res = $this->GameproviderModel->selectUserGameAccountBalance($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'balance' => (float)$res['results']['balance'],
                'username' => $res['results']['username'],
                'password' => $res['results']['password'],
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

    public function userGameAccounts()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'userId' => (int)$this->request->getpost('params')['uid'],
        ];
        $res = $this->GameproviderModel->selectAllUserGameAccounts($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            $data = [];
            foreach( $res['results'] as $a ):
                $row = [];
                $row['userId'] = $a['user_id'];
                $row['gameProviderId'] = $a['game_provider_id'];
                $row['gameName'] = json_decode($a['game_provider_name']);
                $row['gameUsername'] = $a['username'];
                $row['gamePassword'] = $a['password']; 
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

    /*
    * End User Game Accounts
    */

    /*
    * Logs
    */

    public function betLogWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $lng = strtolower($_SESSION['lang']);

        $raw = json_decode(file_get_contents('php://input'),1);

        if( !empty($raw['start']) && !empty($raw['end']) ):
            $from = date('Y-m-d',strtotime($raw['start']));
            $to = date('Y-m-d',strtotime($raw['end']));
        else:
            $from = date('Y-m-d');
            $to = date('Y-m-d');
        endif;

        $payload = $this->GameproviderModel->selectAllBetLogsWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'start' => $from,
            'end' => $to,
            'username' => $raw['parent'],
            // 'username' => [],
            'gameUsername' => $raw['gameUsername'],
            'gameCategoryId' => isset($raw['gameCategoryId'])?$raw['gameCategoryId']:'',
            'gameProviderId' => isset($raw['gameProviderId'])?$raw['gameProviderId']:'',
        ]);
        // echo json_encode($payload);
        
        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $h ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($h['created_at'])));
                $created = $date->toDateTimeString();

                $provider = '<small class="badge badge-primary me-1">'.$h['provider'].'</small>';
                // $gameName = !empty($h['game_name']) ? $h['game_name'][$lng] : $h['gameocode'];

                if( !empty($h['game_name']) && !isset($h['gameocode']) ):
                    $gameName = $h['game_name']['en'];
                elseif( empty($h['game_name']) && isset($h['gameocode']) ):
                    $gameName = $h['gameocode'];
                else:
                    $gameName = $h['provider'];
                endif;

                $resultImg = '';
                if( isset($h['bet_details_url']) && !empty($h['bet_details_url']['image']) ):
                    $resultImg .= '<a target="_blank" class="ms-1" href="'.$h['bet_details_url']['image'].'"><i class="fi fi-br-picture"></i></a>';
                endif;

                $resultVideo = '';
                if( isset($h['bet_details_url']) && !empty($h['bet_details_url']['video']) ):
                    $resultVideo .= '<a target="_blank" class="ms-1" href="'.$h['bet_details_url']['video'].'"><i class="fi fi-rr-film"></i></a>';
                endif;

                $row = [];
                // $row[] = $u['gid'];
                // $row[] = $u['uniqleid'];
                // $row[] = $u['ref_id'];
                // $row[] = $u['upline_username'];
                // $row[] = $created;
                // $row[] = $u['bet_details_url']['image'];
                // $row[] = $u['bet_details_url']['video'];
                $row[] = $h['bet_time'];
                $row[] = $h['username'];
                $row[] = $provider.$gameName;
                $row[] = $h['game_username'];
                $row[] = $h['round_id'].$resultImg.$resultVideo;
                $row[] = $h['bet'];
                $row[] = $h['turnover'];
                $row[] = $h['prize'];
                $row[] = $h['winlose'];
                $row[] = $h['progressive_win'];
                $row[] = $h['progressive_share'];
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

    public function scoreLogWithPagination()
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

        $payload = $this->GameproviderModel->selectAllScoreLogsWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'start' => $from,
            'end' => $to,
            'username' => $raw['parent'],
            'status' => $raw['status'],
        ]);
        // echo json_encode($payload);
        
        if( $payload['code']==0 && $payload['results']['data']!=[] ):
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

                switch( $h['type_code'] ):
                    case 'CREDIT_TO_GAME': $balance = '-'.$h['amount']; break;
                    case 'TRANSFER_FROM_GAME': $balance = $h['amount']; break;

                    default:
                        $balance = '---';
                endswitch;

                $row = [];
                // $row[] = $h['user']['id'];
                // $row[] = $h['id'];
                // $row[] = $h['provider_id'];
                $row[] = $created;
                $row[] = $status;
                $row[] = $h['user']['username'];
                $row[] = $h['source_wallet'];
                $row[] = $h['target_wallet'];
                $row[] = $balance;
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
    * End Logs
    */

    /*
    * Reports
    */

    public function winloseReportWithPagination()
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

        $payload = $this->GameproviderModel->selectAllWinloseReportWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'date_from' => $from,
            'date_to' => $to,
            'desc' => true,
            'type' => 'pt',
            // 'is_own' => 0,
            'username' => $raw['parent'],
        ]);
        // echo json_encode($payload);
        
        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $h ):
                switch( strtolower($h['role']) ):
                    case 'agent':
                        if( $h['username']!=$raw['parent'] ):
                            $user = '<a href="javascript:void(0);" class="text-default" onclick="reload(\''.$h['id'].'+'.$h['username'].'\')">'.$h['username'].'</a>';
                        else:
                            $user = $h['username'];
                        endif;
                        break;

                    default:
                        $user = $h['username']; // Member
                endswitch;

                $row = [];
                $row[] = $user;
                $row[] = $h['name'];
                $row[] = $h['self']['total_turnover'];
                $row[] = $h['self']['total_win'];
                // $row[] = $h['self']['total_winlose'] - $h['self']['total_turnover'];
                $row[] = $h['self']['total_winlose'];
                $row[] = $h['self']['progressive_win'];
                $row[] = $h['self']['progressive_share'];

                foreach( $h['self']['game_provider_turnovers'] as $gameDetails ):
                    foreach( $gameDetails as $breakdown ):
                        $row[] = '<small class="badge badge-primary me-1">'.$breakdown['category_name'].'</small>'.$breakdown['provider_name'];
                        $row[] = $breakdown['total_turnover'];
                        $row[] = $breakdown['total_turnover_effective'];
                        $row[] = $breakdown['total_win'];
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

    public function gamesSummaryWithPagination()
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

        $payload = $this->GameproviderModel->selectAllGamesSummaryWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'start' => $from,
            'end' => $to,
            'gameProviderId' => isset($raw['gameProviderId']) ? $raw['gameProviderId'] : '',
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $h ):
                $row = [];
                $row[] = '<span class="text-default">'.$h['provider_name'].'</span>';
                $row[] = $h['total_user_count'];
                $row[] = $h['total_bet_count'];
                $row[] = $h['total_bet_amount'];
                $row[] = $h['total_win_amount'];
                $row[] = $h['total_winloss_amount'];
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
    * End Reports
    */

    public function modifyGameProvider()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['gameProviderId'],
            'order' => (int)$this->request->getpost('params')['order']
        ];
        $res = $this->GameproviderModel->updateGameProviderOrder($payload);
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

    public function modifyGameProviderStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['gameProviderId'],
            'status' => $this->request->getpost('params')['status']
        ];
        $res = $this->GameproviderModel->updateGameProvider($payload);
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

    public function gameProviderListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->GameproviderModel->selectAllGameProvidersWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'gameProviderName' => $raw['gameProviderName'],
            'status' => $raw['status'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $g ):
                // Category
                $category = '';
                $providerGameList = '';
                foreach( $g['categories'] as $key=>$gc ):
                    $category .= '<span class="badge text-bg-primary fw-normal me-1">'.$gc.'</span>';

                    if( $gc=='Sports' ):
                        $providerGameList .= '<b>'.$g['name'].'</b>';
                    else:
                        $providerGameList .= '<a class="text-primary fw-bold" href="'.base_url('game-provider/'.$g['id'].'/games').'">'.$g['name'].'</a>';
                    endif;
                endforeach;
                // End Category

                $action = '<div class="action-group p-0">';

                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="modifyGameProvider(\''.$g['id'].'\',\''.$g['name'].'\',\''.$g['order'].'\');">'.lang('Nav.edit').'</a>';

                $action .= '<div class="dropdown w-auto d-inline-block">';

                switch( $g['status'] ):
                    case 'active':
                        $status = '<button type="button" class="btn badge-success btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Label.active').'</button>';
                        break;
                    
                    case 'inactive':
                        $status = '<button type="button" class="btn badge-danger btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Label.inactive').'</button>';
                        break;

                    case 'freeze':
                        $status = '<button type="button" class="btn badge-dark btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Label.freeze').'</button>';
                        break;

                    default:
                        $status = '---';
                endswitch;

                $action .= $status;
                $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="changeProviderStatus(\''.$g['id'].'\',\'active\');">'.lang('Label.active').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="changeProviderStatus(\''.$g['id'].'\',\'inactive\');">'.lang('Label.inactive').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="changeProviderStatus(\''.$g['id'].'\',\'freeze\');">'.lang('Label.freeze').'</a>';
                $action .= '</li>';
                $action .= '</ul>';
                $action .= '</div>';

                $action .= '</div>';

                $row = [];
                // $row[] = '<span class="badge bg-primary fw-normal me-1">'.$g['id'].'</span><a class="text-primary" href="'.base_url('game-provider/'.$g['id'].'/games').'">'.$g['name'].'</a>';
                $row[] = $providerGameList;
                $row[] = $category;
                $row[] = $g['order'];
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
    * End Public
    */
}