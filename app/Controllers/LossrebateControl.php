<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class LossrebateControl extends BaseController
{
    /*
    * Protected
    */

    protected function setDefaultAffiliateLossRebate($lossRebateId,$gameCategory,$level,$percentage)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$lossRebateId,
            'category' => $gameCategory,
            'level' => (int)$level,
            'percentage' => (float)$percentage,
        ];
        $res = $this->LossrebateModel->updateLossRebate($payload);
        // echo json_encode($res);
        return $res;
    }

    /*
    * End Protected
    */

    /*
    * Report
    */

    public function reportAffiliateLossRebateWithPagination()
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
        $payload = $this->LossrebateModel->selectLossRebateReportWithPagination($payload);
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
                    $row[] = '<span class="badge text-bg-primary me-1">'.$b['downline_level'].'</span>'.$b['provider_name'];
                    $row[] = $b['category_name'];
                    $row[] = $b['downline_username'];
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

    public function addAffiliateLossRebateLevel()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['lossRebateId'],
            'category' => $this->request->getpost('params')['gameCategory'],
            'level' => (int)$this->request->getpost('params')['level'],
            'percentage' => (float)$this->request->getpost('params')['percentage'],
        ];
        $res = $this->LossrebateModel->updateLossRebate($payload);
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

    public function setAffiliateLossRebatePercentage()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['lossRebateId'],
            'category' => $this->request->getpost('params')['gameCategory'],
            'level' => (int)$this->request->getpost('params')['level'],
            'percentage' => (float)$this->request->getpost('params')['percentage'],
        ];
        $res = $this->LossrebateModel->updateLossRebate($payload);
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

    public function setAffiliateLossRebateSettings()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $status = isset($this->request->getpost('params')['activeLossRebate']) ? filter_var($this->request->getpost('params')['activeLossRebate'], FILTER_VALIDATE_BOOLEAN) : false;

        $levelGroup = isset($this->request->getpost('params')['levelGroup']) ? filter_var($this->request->getpost('params')['levelGroup'], FILTER_VALIDATE_BOOLEAN) : false;

        $payload = [
            'on' => $status,
            'level_grouping' => $levelGroup,
            'effective_days' => (int)$this->request->getpost('params')['effectDays'],
            'max_payout' => (float)$this->request->getpost('params')['maxRebate'],
        ];
        $res = $this->LossrebateModel->updateLossRebate($payload);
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

    public function affiliateLossRebatePercentageList($lossRebateId,$gameCategory)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->LossrebateModel->selectAllLossRebateListWithPagination([]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['providers'] as $p ):
                if( $p['id']==$lossRebateId ):
                    // Exist
                    if( $p[$gameCategory]==[] )
                    {
                        for ($x=0; $x<=5; $x++) {
                            $this->setDefaultAffiliateLossRebate($lossRebateId,$gameCategory,$x,0);
                            // $payload['code'] = 88;
                            $payload['code'] = $p['code'];
                        }
                    } else {
                        foreach( $p[$gameCategory] as $level=>$b ):
                            $lb = '';
                            if( $level==0 ) {
                                $lb = '<span class="badge bg-primary fw-normal ms-1">'.lang('Label.self').'</span>';
                            } else {
                                $lb = '';
                            }
    
                            $action = '<div class="">';
                            $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getAffiliateProvider(\''.$p['id'].'\',\''.$level.'\',\''.$gameCategory.'\',\''.$b.'\');">'.lang('Nav.edit').'</a>';
                            $action .= '</div>';
    
                            $row = [];
                            $row[] = $level.$lb;
                            $row[] = '<span class="badge bg-primary fw-normal me-1">'.$gameCategory.'</span>'.$p['name'];
                            $row[] = $b;
                            $row[] = $action;
                            $data[] = $row;
                        endforeach;
                    }
                    // End Exist
                endif;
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

    public function lossRebateListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->LossrebateModel->selectAllLossRebateListWithPagination([]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['providers'] as $level=>$b ):
                
                $action = '<div class="">';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="'.base_url('commission/loss-rebate-percentage/'.$b['id']).'">'.lang('Nav.edit').'</a>';
                $action .= '</div>';

                $row = [];
                // $row[] = $level;
                $row[] = $b['name'];
                $row[] = $action;
                $data[] = $row;
            endforeach;

            echo json_encode([
                'code' => $payload['code'], 
                'message' => $payload['message'],
                'data' => $data, 
                'status' => $payload['results']['on'],
                'effectDays' => $payload['results']['effective_days'],
                'level_group' => $payload['results']['level_grouping'],
                'max_payout' => $payload['results']['max_payout'],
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