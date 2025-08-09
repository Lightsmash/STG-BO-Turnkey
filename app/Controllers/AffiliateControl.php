<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class AffiliateControl extends BaseController
{
    /*
    * Protected
    */

    protected function setDefaultAffiliate($affiliateId,$gameCategory,$level,$percentage)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$affiliateId,
            'category' => $gameCategory,
            'level' => (int)$level,
            'percentage' => (float)$percentage,
        ];
        $res = $this->AffiliateModel->updateAffiliate($payload);
        // echo json_encode($res);
        return $res;
    }

    /*
    * End Protected
    */

    /*
    * Public
    */

    /*
    * Affiliate Downline
    */

    public function affiliateDownlineListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->AffiliateModel->selectAllAffDownlineWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'parent' => $raw['parent'],
            'status' => $raw['status'],
            'mobileNo' => $raw['mobileNo'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $u ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($u['created_at'])));
                $created = $date->toDateTimeString();

                if( $u['role']=='Agent' ):
                    // $name = '<a class="text-default" href="'.base_url('downline-agents/'.$u['username']).'">'.$u['name'].'</a>';
                    $name = '<a class="text-default" href="javascript:void(0);" onclick="reload(\''.$u['id'].'+'.$u['username'].'\')">'.$u['name'].'</a>';
                else:
                    $name = $u['name'];
                endif;

                switch( $u['status'] ):
                    case 'deactivated': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    default:
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeUserStatus(\''.$u['id'].'\',\''.$u['username'].'\',\'deactivated\');">'.lang('Label.active').'</a>';
                endswitch;

                switch( $u['type'] ):
                    case 'PT': $mode = '<small class="badge badge-success fw-light me-1">PT</small>'; break;

                    default:
                        $mode = '<small class="badge badge-primary fw-light me-1">PS</small>';
                endswitch;

                // switch( $u['mobile_verified'] ):
                //     case true: $mobileVerified = '<small class="badge badge-success text-lowercase">Verified</small>'; break;

                //     default:
                //         $mobileVerified = '<small class="badge badge-danger text-lowercase">Unverified</small>';
                // endswitch;

                $uplineAgent = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.uplineag').'" onclick="affiliateUpline(\''.$u['upline_username'].'\')">';
                $uplineAgent .= '<div class="btn-icon">';
                $uplineAgent .= '<i class="fi fi-rr-user-crown"></i>';
                $uplineAgent .= '</div>';
                $uplineAgent .= '</a>';

                $share = '<a class="btn btn-light btn-sm p-1 ms-1" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-title="'.lang('Label.refurl').'" onclick="shareQr(\''.$_ENV['affiliate'].$u['referral_code'].'\')">';
                $share .= '<div class="btn-icon">';
                $share .= '<i class="fi fi-rr-link"></i>';
                $share .= '</div>';
                $share .= '</a>';

                $lastLogin = '<div class="">';
                $lastLogin .= '<small class="btn btn-light-primary btn-sm fw-normal me-1" onclick="handleCopyIP(\''.$u['ip'].'\');">'.$u['ip'].'</small>'.$u['last_login_at'];
                $lastLogin .= '</div>';

                $vipLevel = '';
                if( $u['vip_level']>$u['vip_level_override'] )
                {
                    $vipLevel .= '<label class="d-inline-block badge text-bg-light me-1"><i class="fi fi-sr-trophy-star me-1 d-inline-block text-warning"></i>'.$u['vip_level'].'</label>';
                } 
                elseif( $u['vip_level']<$u['vip_level_override'] )
                {
                    $vipLevel .= '<label class="d-inline-block badge text-bg-light me-1"><i class="fi fi-sr-trophy-star me-1 d-inline-block text-warning"></i>'.$u['vip_level_override'].'</label>';
                }
                else {
                    $vipLevel .= '<label class="d-inline-block badge text-bg-light me-1"><i class="fi fi-sr-trophy-star me-1 d-inline-block text-warning"></i>0</label>';
                }
                
                $action = '<div class="action-group p-0">';
                $action .= '<a class="btn btn-danger btn-sm me-1" href="javascript:void(0);" onclick="checkUserTurnover(\''.$u['id'].'\');"><i class="fi fi-sr-broom"></i></a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="showUserGameProviders(\'gameProvider-list\',\''.$u['username'].'\',\''.$u['id'].'\');"><i class="fi fi-sr-gamepad"></i></a>';
                // $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="setUserScore(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setscore').'</a>';
                // $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);">'.lang('Nav.games').'</a>';

                $action .= '<div class="btn-group p-0 me-1">';
                $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.setscore').'</button>';
                $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="setUserScore(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setscore').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="setManualInOut(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.manualinout').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="setFreeScore(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setfreescore').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="javascript:void(0);" onclick="setPromotion(\''.$u['id'].'\',\''.$u['username'].'\');">'.lang('Nav.setpromo').'</a>';
                $action .= '</li>';
                $action .= '</ul>';
                $action .= '</div>';

                $action .= '<div class="btn-group p-0 me-1">';
                $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.profile').'</button>';
                $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user/bank-cards/'.$u['username']).'">'.lang('Nav.bankcard').'</a>';
                $action .= '</li>';
                $action .= '<li class="dropdown-divider"></li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('affiliate-downline/'.$u['username']).'">'.lang('Nav.affdownline').'</a>';
                $action .= '</li>';
                $action .= '</ul>';
                $action .= '</div>';

                $action .= '<div class="btn-group p-0 me-1">';
                $action .= '<button type="button" class="btn btn-light-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">'.lang('Nav.reports').'</button>';
                $action .= '<ul class="dropdown-menu dropdown-menu-end">';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user-statistics/'.$u['username']).'">'.lang('Nav.statisticsreport').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user/transaction-history/'.$u['username']).'">'.lang('Nav.tranxhistory').'</a>';
                $action .= '</li>';
                $action .= '<li class="dropdown-divider"></li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('user/winlose-report/'.$u['username']).'">'.lang('Nav.winlosereport').'</a>';
                $action .= '</li>';
                $action .= '<li class="dropdown-divider"></li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('bet-log/'.$u['username']).'">'.lang('Nav.betlog').'</a>';
                $action .= '</li>';
                $action .= '<li>';
                $action .= '<a class="dropdown-item" href="'.base_url('score-log/'.$u['username']).'">'.lang('Nav.scorelog').'</a>';
                $action .= '</li>';
                $action .= '</ul>';
                $action .= '</div>';

                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getUser(\''.$u['id'].'\');">'.lang('Nav.edit').'</a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="changeUserPass(\''.$u['id'].'\',\''.$u['username'].'\',\''.$u['role'].'\');">'.lang('Nav.password').'</a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="changeUserPin(\''.$u['id'].'\',\''.$u['username'].'\',\''.$u['role'].'\');">'.lang('Nav.pin').'</a>';
                $action .= $status;
                $action .= '</div>';

                $row = [];
                // $row[] = $u['id'];
                // $row[] = $u['role'];
                // $row[] = $u['referral_code'];
                // $row[] = $u['upline_username'];
                $row[] = $u['username'];
                $row[] = $vipLevel.$name.$uplineAgent.$share;
                $row[] = $mode.$u['mobile'];
                $row[] = $u['wallet_balance_gp']; // User Wallet
                // $row[] = $u['wallet_balance_bp']; // Profile Wallet
                $row[] = $u['total_deposit'];
                $row[] = $u['total_withdrawal'];
                $row[] = !empty($u['last_login_at']) ? $lastLogin : '---';
                // $row[] = $u['last_login_at'];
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
    * End Affiliate Downline
    */

    public function reportAffiliateWithPagination()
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
            'search_username' => $raw['username']
        ];
        $payload = $this->AffiliateModel->reportAffiliate($payload);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $r ):
                $sDate = Time::parse(date('Y-m-d H:i:s', strtotime($r['schedule_start_date'])));
                $startDate = $sDate->toDateTimeString();

                $eDate = Time::parse(date('Y-m-d H:i:s', strtotime($r['schedule_end_date'])));
                $endDate = $eDate->toDateTimeString();

                // $setDate = Time::parse(date('Y-m-d H:i:s', strtotime($r['affiliate_payouts'][0]['date'])));
                // $settleDate = $setDate->toDateTimeString();
                
                $action = '<div class="">';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="'.base_url('commission/affiliate-percentage/'.$r['schedule_id']).'">'.lang('Nav.edit').'</a>';
                $action .= '</div>';

                $row = [];
                // $row[] = $r['schedule_id'];
                // $row[] = $r['user_id'];
                $row[] = date('Y-m-d',strtotime($startDate)).'<i class="fi fi-rr-arrow-right mx-1"></i>'.date('Y-m-d',strtotime($endDate));
                // $row[] = date('Y-m-d',strtotime($settleDate));
                $row[] = $r['username'];
                $row[] = $r['name'];
                $row[] = $r['total_turnover'];
                $row[] = $r['total_affiliate_payout'];
                
                foreach( $r['affiliate_payouts'] as $b ):
                    // $row[] = $b['date'];
                    $row[] = '<span class="badge bg-primary me-1">'.$b['downline_level'].'</span>'.$b['provider_name'];
                    $row[] = $b['category_name'];
                    $row[] = $b['downline_username'];
                    $row[] = $b['downline_total_bet'];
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

    public function addAffiliateLevel()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['affiliateId'],
            'category' => $this->request->getpost('params')['gameCategory'],
            'level' => (int)$this->request->getpost('params')['level'],
            'percentage' => (float)$this->request->getpost('params')['percentage'],
        ];
        $res = $this->AffiliateModel->updateAffiliate($payload);
        echo json_encode($res);
    }

    public function setAffiliatePercentage()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['affiliateId'],
            'category' => $this->request->getpost('params')['gameCategory'],
            'level' => (int)$this->request->getpost('params')['level'],
            'percentage' => (float)$this->request->getpost('params')['percentage'],
        ];
        $res = $this->AffiliateModel->updateAffiliate($payload);
        echo json_encode($res);
    }

    public function setAffiliateEffectiveDays()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'effective_days' => (int)$this->request->getpost('params')['effectDays'],
        ];
        $res = $this->AffiliateModel->updateAffiliate($payload);
        echo json_encode($res);
    }

    public function affiliatePercentageList($affiliateId,$gameCategory)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->AffiliateModel->selectAllAffiliateListWithPagination([]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['providers'] as $p ):
                if( $p['id']==$affiliateId ):
                    // Exist
                    if( $p[$gameCategory]==[] )
                    {
                        for ($x=0; $x<=5; $x++) {
                            $this->setDefaultAffiliate($affiliateId,$gameCategory,$x,0);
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

    public function affiliateListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->AffiliateModel->selectAllAffiliateListWithPagination([]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['providers'] as $level=>$b ):
                
                $action = '<div class="">';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="'.base_url('commission/affiliate-percentage/'.$b['id']).'">'.lang('Nav.edit').'</a>';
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
                'effectDays' => $payload['results']['effective_days']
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