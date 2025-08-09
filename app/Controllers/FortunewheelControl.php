<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class FortunewheelControl extends BaseController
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

    public function reportFortuneWheelWithPagination()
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

        $payload = [
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'campaignId' => $raw['campaignId'],
            'username' => $raw['username'],
        ];
        $payload = $this->FortunewheelModel->selectFortuneWheelReportWithPagination($payload);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $r ):
                $cDate = Time::parse(date('Y-m-d H:i:s', strtotime($r['created_at'])));
                $createDate = $cDate->toDateTimeString();

                // $eDate = Time::parse(date('Y-m-d H:i:s', strtotime($r['schedule_end_date'])));
                // $endDate = $eDate->toDateTimeString();

                switch( $r['bonus_wallet_type'] ):
                    case 'GP': $walletType = lang('Label.uwallet'); break;
                    case 'PW': $walletType = lang('Label.pwallet'); break;
                    case 'LT': $walletType = lang('Label.lottowallet'); break;

                    default:
                        $walletType = '';
                endswitch;

                switch( $r['bonus_type'] ):
                    case 'credit': $bonusType = lang('Label.cash'); break;
                    case 'chip': $bonusType = lang('Label.chip'); break;

                    default:
                        $bonusType = '';
                endswitch;

                if( !empty($r['item_name']) ):
                    if( array_key_exists($lng,$r['item_name']) ):
                        $itemName = $r['item_name'][$lng];
                    else:
                        $itemName = $r['item_name']['en'];
                    endif;
                else:
                    $itemName = '---';
                endif;

                $row = [];
                // $row[] = $r['id'];
                // $row[] = $r['setting_id'];
                // $row[] = $r['user_id'];
                // $row[] = $r['item_id'];
                // $row[] = $r['used'];
                $row[] = $createDate;
                $row[] = $r['username'];
                $row[] = $r['name'];
                $row[] = '<span class="badge text-bg-primary me-1">#'.$r['setting_id'].'</span>'.$r['setting_title'][$lng];
                $row[] = '<span class="badge text-bg-primary me-1">'.$bonusType.'</span>'.$itemName;
                $row[] = $walletType;
                $row[] = $r['bonus_amount'];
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

    public function modifyFortuneWheel()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $itemName = $this->request->getpost('params')['itemNames'];
        $type = $this->request->getpost('params')['types'];
        $prize = $this->request->getpost('params')['prizes'];
        $winningRate = $this->request->getpost('params')['winningRates'];
        $order = $this->request->getpost('params')['orders'];
        
        $items = [];
        foreach( $itemName as $key=>$val )
        {
            $val2 = $type[$key];
            $val3 = $prize[$key];
            $val4 = $winningRate[$key];
            $val5 = $order[$key];
            // $plans[$key] = $val.'/'.$val2;
            $items[$key] = [
                'bonus_wallet_type' => 'GP',
                'name' => $val,
                'bonus_type' => $val2,
                'bonus_amount' => $val3,
                'probability' => $val4,
                'order' => $val5,
            ];
        }
        $spinItem['spin_items'] = $items;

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
            'id' => (int)$this->request->getpost('params')['FortuneWheelId'],
            'start_date' => date('Y-m-d',strtotime(date('Y-01-01'))),
            'end_date' => date('Y-m-d', strtotime('last day of december')),
            'claim_limit' => (int)$this->request->getpost('params')['numTokenPerson'],
            'claim_limit_per_day' => (int)$this->request->getpost('params')['numDailyTokenPerson'],
            'default' => 1,
            'status' => 'active',
            'claim_deposit' => true,
            'claim_deposit_amount' => (float)$this->request->getpost('params')['depAmount'],
            'claim_turnover' => false,
        ];
        $payload = array_merge($data, $title, $spinItem);

        $res = $this->FortunewheelModel->updateFortuneWheel($payload);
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

    public function addNewFortuneWheel()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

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

        $spinItem = [];
        for ($x=1; $x<=8; $x++)
        {
            $param2 = new \stdClass();
            $param2->en = 'Item-'.$x;
            $param2->zh = 'Item-'.$x;
            $param2->zh_hant = 'Item-'.$x;
            $param2->ms = 'Item-'.$x;
            $param2->ko = 'Item-'.$x;
            $param2->ne = 'Item-'.$x;
            $param2->bn = 'Item-'.$x;
            $param2->my = 'Item-'.$x;
            $param2->vi = 'Item-'.$x;

            $spinItem['spin_items'][] = [
                'name' => $param2,
                'bonus_type' => 'credit', // cash
                'bonus_wallet_type' => 'GP',
                'bonus_amount' => 0,
                'probability' => 0,
                'order' => 0,
            ];
        }

        $data = [
            // 'start_date' => $this->request->getpost('params')['start'],
            // 'end_date' => $this->request->getpost('params')['end'],
            'start_date' => date('Y-m-d',strtotime(date('Y-01-01'))),
            'end_date' => date('Y-m-d', strtotime('last day of december')),
            'claim_limit' => (int)$this->request->getpost('params')['numTokenPerson'],
            'claim_limit_per_day' => (int)$this->request->getpost('params')['numDailyTokenPerson'],
            'default' => 1,
            'status' => 'active',
            // 'claim_deposit' => filter_var($this->request->getpost('params')['requireDep'], FILTER_VALIDATE_BOOLEAN),
            'claim_deposit' => true,
            'claim_deposit_amount' => (float)$this->request->getpost('params')['depAmount'],
            'claim_turnover' => false,
            // 'claim_turnover_amount' => (float)$this->request->getpost('params')['turnAmount'],
        ];
        $payload = array_merge($data, $title, $spinItem);

        $res = $this->FortunewheelModel->insertItem($payload);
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

    public function modifyFortuneWheelStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $default = $this->request->getpost('params')['FortuneWheelStatus']=='active' ? 1 : 0;

        $payload = [
            'id' => (int)$this->request->getpost('params')['FortuneWheelId'],
            'status' => $this->request->getpost('params')['FortuneWheelStatus'],
            'default' => (int)$default,
        ];
        $res = $this->FortunewheelModel->updateFortuneWheel($payload);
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

    public function getFortuneWheel()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'FortuneWheelId' => (int)$this->request->getpost('params')['FortuneWheelId'],
        ];
        $res = $this->FortunewheelModel->selectFortuneWheel($payload);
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

    public function fortuneWheelListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $lng = strtolower($_SESSION['lang']);

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->FortunewheelModel->selectAllFortuneWheel([]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $key=>$h ):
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
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeFortuneWheelStatus(\''.$h['id'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    case 'active': 
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeFortuneWheelStatus(\''.$h['id'].'\',\'inactive\');">'.lang('Label.active').'</a>';
                        break;

                    default:
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeFortuneWheelStatus(\''.$h['id'].'\',\'inactive\');">'.lang('Label.active').'</a>';
                endswitch;
                
                // $title = json_decode($h['title']);
                $title = $h['title'];

                $action = '<div class="">';
                $action .= $default;
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="'.base_url('fortune-wheel-campaign/'.$h['id']).'">'.lang('Nav.edit').'</a>';
                $action .= $status;
                $action .= '</div>';

                $row = [];
                // $row[] = $h['default'];
                $row[] = date('Y-m-d',strtotime($startDate)).'<i class="fi fi-rr-arrow-right mx-1 text-primary"></i>'.date('Y-m-d',strtotime($endDate));
                $row[] = isset($title[$lng]) ? $title[$lng] : $title['en'];
                $row[] = $created;
                $row[] = $action;
                $data[] = $row;
            endforeach;

            echo json_encode([
                'code' => $payload['code'], 
                'message' => $payload['message'],
                'data' => $data, 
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