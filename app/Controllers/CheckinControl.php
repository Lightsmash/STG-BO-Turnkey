<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class CheckinControl extends BaseController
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
    * Log
    */

    public function userCheckInListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $lng = strtolower($_SESSION['lang']);

        $payload = $this->CheckinModel->userCheckInList([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'checkInId' => $raw['checkInId'],
            'username' => $raw['username'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $h ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($h['created_at'])));
                $created = $date->toDateTimeString();

                $row = [];
                // $row[] = $h['check_in_id'];
                // $row[] = $h['user_id'];
                $row[] = $created;
                $row[] = $h['username'];
                $row[] = $h['title'];
                $row[] = $h['max_step'];
                $row[] = $h['max_iteration']; // 轮回
                $data[] = $row;
            endforeach;
            echo json_encode([
                'data' => $data, 
                'code' => $payload['code'], 
                'pageIndex' => $payload['results']['page'], 
                'rowPerPage' => $payload['results']['limit'], 
                'totalPage' => $payload['results']['totalPage'],
                'totalRecord' => $payload['results']['totalRecord'],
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
    * End Log
    */

    public function modifyCheckIn()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $type = $this->request->getpost('params')['types'];
        $amount = $this->request->getpost('params')['amounts'];
        $rollover = $this->request->getpost('params')['rollovers'];
        $minreset = $this->request->getpost('params')['minresets'];
        
        $days = [];
        foreach( $type as $key=>$val )
        {
            $val2 = $amount[$key];
            $val3 = $rollover[$key];
            $val4 = $minreset[$key];
            // $plans[$key] = $val.'/'.$val2;
            $days[$key] = [
                'type' => $val,
                'amount' => $val2,
                'rollover' => $val3,
                'close_min_balance' => $val4,
            ];
        }
        $prizeDays['prize_setting'] = $days;

        $param = new \stdClass();
        $param->en = $this->request->getpost('params')['titleEn'];
        $param->zh = $this->request->getpost('params')['titleCn'];
        $param->zh_hant = $this->request->getpost('params')['titleZh'];
        $param->ms = $this->request->getpost('params')['titleMs'];
        $param->ko = $this->request->getpost('params')['titleKo'];
        $param->ne = $this->request->getpost('params')['titleNe'];
        $param->bn = $this->request->getpost('params')['titleBn'];
        $param->my = $this->request->getpost('params')['titleMy'];
        $param->vi = $this->request->getpost('params')['titleVi'];
        $title['title'] = $param;

        $data = [
            'id' => (int)$this->request->getpost('params')['checkInId'],
            'start_date' => date('Y-m-d',strtotime(date('Y-01-01'))),
            'end_date' => date('Y-m-d', strtotime('last day of december')),
            'no_of_days' => (int)$this->request->getpost('params')['days'],
            'reset_limit' => 0,
            'continuous' => filter_var($this->request->getpost('params')['continuous'], FILTER_VALIDATE_BOOLEAN),
            'default' => 1,
            'status' => 'active',
            'required_deposit' => filter_var($this->request->getpost('params')['requireDep'], FILTER_VALIDATE_BOOLEAN),
            'required_deposit_amount' => (float)$this->request->getpost('params')['depAmount'],
            'required_turnover' => filter_var($this->request->getpost('params')['requireTurnover'], FILTER_VALIDATE_BOOLEAN),
            'required_turnover_amount' => (float)$this->request->getpost('params')['turnAmount'],
        ];
        $payload = array_merge($data, $title, $prizeDays);

        $res = $this->CheckinModel->updateCheckIn($payload);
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

    public function addNewCheckIn()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        // $days = $this->request->getpost('params')['days'];
        $days = 7;

        $param = new \stdClass();
        $param->en = $this->request->getpost('params')['titleEn'];
        $param->zh = $this->request->getpost('params')['titleCn'];
        $param->zh_hant = $this->request->getpost('params')['titleZh'];
        $param->ms = $this->request->getpost('params')['titleMs'];
        $param->ko = $this->request->getpost('params')['titleKo'];
        $param->ne = $this->request->getpost('params')['titleNe'];
        $param->bn = $this->request->getpost('params')['titleBn'];
        $param->my = $this->request->getpost('params')['titleMy'];
        $param->vi = $this->request->getpost('params')['titleVi'];
        $title['title'] = $param;

        $prize = [];
        for ($x=1; $x<=$days; $x++)
        {
            $prize['prize_setting'][] = [
                'type' => 'credit', // cash
                'amount' => '0',
                'rollover' => '0',
                'close_min_balance' => '0',
            ];
        }

        $data = [
            // 'start_date' => $this->request->getpost('params')['start'],
            // 'end_date' => $this->request->getpost('params')['end'],
            'start_date' => date('Y-m-d',strtotime(date('Y-01-01'))),
            'end_date' => date('Y-m-d', strtotime('last day of december')),
            'no_of_days' => 7,
            'reset_limit' => 0,
            'continuous' => filter_var($this->request->getpost('params')['continuous'], FILTER_VALIDATE_BOOLEAN),
            'default' => 1,
            'status' => 'active',
            'required_deposit' => filter_var($this->request->getpost('params')['requireDep'], FILTER_VALIDATE_BOOLEAN),
            'required_deposit_amount' => (float)$this->request->getpost('params')['depAmount'],
            'required_turnover' => filter_var($this->request->getpost('params')['requireTurnover'], FILTER_VALIDATE_BOOLEAN),
            'required_turnover_amount' => (float)$this->request->getpost('params')['turnAmount'],
        ];
        $payload = array_merge($data, $title, $prize);

        $res = $this->CheckinModel->insertCheckIn($payload);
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

    public function modifyCheckInStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $default = $this->request->getpost('params')['checkInStatus']=='active' ? 1 : 0;

        $payload = [
            'id' => (int)$this->request->getpost('params')['checkInId'],
            'status' => $this->request->getpost('params')['checkInStatus'],
            'default' => (int)$default,
        ];
        $res = $this->CheckinModel->updateCheckIn($payload);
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

    public function getCheckIn()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'checkInId' => (int)$this->request->getpost('params')['checkInId'],
        ];
        $res = $this->CheckinModel->selectCheckIn($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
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

    public function checkInListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        switch( $_SESSION['lang'] ):
            case 'cn': $lng = 'zh'; break;
            case 'my': $lng = 'ms'; break;
            default:
                $lng = $_SESSION['lang'];
        endswitch;

        $payload = $this->CheckinModel->selectAllCheckInList([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $h ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($h['created_at'])));
                $created = $date->toDateTimeString();

                $dateStart = Time::parse(date('Y-m-d H:i:s', strtotime($h['start_date'])));
                $startDate = $dateStart->toDateTimeString();

                $dateEnd = Time::parse(date('Y-m-d H:i:s', strtotime($h['end_date'])));
                $endDate = $dateEnd->toDateTimeString();

                switch( $h['default'] ):
                    case true:
                        $default = '<label class="badge text-bg-light me-1"><i class="fi fi-ss-shield-check text-success"></i></label>';
                        break;

                    case false:
                        $default = '<label class="badge text-bg-light me-1"><i class="fi fi-ss-shield-xmark"></i></label>';
                        break;

                    default:
                        $default = '';
                endswitch;

                switch( $h['status'] ):
                    case 'inactive': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeCheckInStatus(\''.$h['id'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    case 'active': 
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeCheckInStatus(\''.$h['id'].'\',\'inactive\');">'.lang('Label.active').'</a>';
                        break;

                    default:
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeCheckInStatus(\''.$h['id'].'\',\'inactive\');">'.lang('Label.active').'</a>';
                endswitch;

                $title = json_decode($h['title']);

                $action = '<div class="">';
                $action .= $default;
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="'.base_url('check-in-campaign/'.$h['id']).'">'.lang('Nav.edit').'</a>';
                $action .= $status;
                $action .= '</div>';

                $row = [];
                // $row[] = $h['default'];
                $row[] = date('Y-m-d',strtotime($startDate)).'<i class="fi fi-rr-arrow-right mx-1 text-primary"></i>'.date('Y-m-d',strtotime($endDate));
                $row[] = isset($title->$lng) ? $title->$lng : '';
                $row[] = $h['no_of_days'];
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
                'totalRecord' => $payload['results']['totalRecord'],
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