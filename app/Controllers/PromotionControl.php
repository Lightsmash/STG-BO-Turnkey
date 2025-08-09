<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class PromotionControl extends BaseController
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
    * Promotion
    */

    public function userClaimedPromotions()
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

        $payload = $this->PromotionModel->selectAllUserClaimedPromotions([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            // 'start' => $from,
            // 'end' => $to,
            'promotionId' => $raw['promotionId'],
            'username' => $raw['username'],
            'status' => $raw['status'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $p ):
                if( $p['status']!='hide' )
                {
                    $date = Time::parse(date('Y-m-d H:i:s', strtotime($p['created_at'])));
                    $created = $date->toDateTimeString();

                    switch( $p['status'] ):
                        case 'active': $status = '<small class="badge text-bg-success">'.lang('Label.active').'</small>'; break;
                        case 'completed': $status = '<small class="badge text-bg-primary">'.lang('Label.success').'</small>'; break;
                        case 'pending': 
                            // $status = '<small class="badge text-bg-warning">'.lang('Label.pending').'</small>'; 
                            $status = '<a class="badge text-bg-warning me-1" href="javascript:void(0);" onclick="getPromotion(\''.$p['id'].'\',\''.$p['title'].'\');">'.lang('Label.pending').'</a>';
                            break;
                        case 'cancelled': $status = '<small class="badge text-bg-danger">'.lang('Label.fail').'</small>'; break;
                        default:
                            $status = $p['status'];
                    endswitch;

                    $row = [];
                    // $row[] = $p['id'];
                    // $row[] = $p['user_id'];
                    $row[] = $created;
                    $row[] = $p['username'];
                    $row[] = $status;
                    $row[] = $p['title'];
                    $row[] = $p['deposit_amount'];
                    $row[] = $p['bonus_amount'];
                    $row[] = $p['current_turnover'];
                    $row[] = $p['turnover_target'];
                    $data[] = $row;
                }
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

    public function modifyPromoStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['promoId'],
            'status' => $this->request->getpost('params')['status'],
        ];
        $res = $this->PromotionModel->updatePromotion($payload);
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

    public function modifyPromotionBanner()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $data = [
            'id' => (int)$this->request->getpost('params')['promoId'],
        ];

        $param = new \stdClass();
        $param->en = isset($this->request->getpost('params')['bannerEn']) ? $this->request->getpost('params')['bannerEn'] : '';
        $param->zh = isset($this->request->getpost('params')['bannerCn']) ? $this->request->getpost('params')['bannerCn'] : '';
        $param->ms = isset($this->request->getpost('params')['bannerMs']) ? $this->request->getpost('params')['bannerMs'] : '';
        $param->zh_hant = isset($this->request->getpost('params')['bannerZh']) ? $this->request->getpost('params')['bannerZh'] : '';
        $param->ko = isset($this->request->getpost('params')['bannerKo']) ? $this->request->getpost('params')['bannerKo'] : '';
        $param->ne = isset($this->request->getpost('params')['bannerNe']) ? $this->request->getpost('params')['bannerNe'] : '';
        $param->bn = isset($this->request->getpost('params')['bannerBn']) ? $this->request->getpost('params')['bannerBn'] : '';
        $param->my = isset($this->request->getpost('params')['bannerMy']) ? $this->request->getpost('params')['bannerMy'] : '';
        $param->vi = isset($this->request->getpost('params')['bannerVi']) ? $this->request->getpost('params')['bannerVi'] : '';
        $banner['banner'] = $param;

        $payload = array_merge($data, $banner);
        $res = $this->PromotionModel->updatePromotionBanner($payload);
        echo json_encode($res);
    }

    public function modifyPromotion()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $memberGroupList = isset($this->request->getpost('params')['memberGroupId']) ? array_map('intval', $this->request->getpost('params')['memberGroupId']) : [];

        $exlucdeType = $this->request->getpost('params')['excludeTypes'];
        switch( $exlucdeType ):
            case 'provider':
                $excludeList = isset($this->request->getpost('params')['gameProviderCode']) ? array_map('intval', $this->request->getpost('params')['gameProviderCode']) : [];
                break;
            case 'category':
                $excludeList = isset($this->request->getpost('params')['gameCategoryId']) ? array_map('intval', $this->request->getpost('params')['gameCategoryId']) : [];
                break;

            default:
                $excludeList = [];
        endswitch;

        $paramTitle = new \stdClass();
        $paramTitle->en = !empty($this->request->getpost('params')['titleEn']) ? $this->request->getpost('params')['titleEn'] : ' ';
        $paramTitle->zh = !empty($this->request->getpost('params')['titleCn']) ? $this->request->getpost('params')['titleCn'] : ' ';
        $paramTitle->ms = !empty($this->request->getpost('params')['titleMs']) ? $this->request->getpost('params')['titleMs'] : ' ';
        $paramTitle->zh_hant = !empty($this->request->getpost('params')['titleZh']) ? $this->request->getpost('params')['titleZh'] : ' ';
        $paramTitle->ko = isset($this->request->getpost('params')['titleKo']) ? $this->request->getpost('params')['titleKo'] : '';
        $paramTitle->ne = isset($this->request->getpost('params')['titleNe']) ? $this->request->getpost('params')['titleNe'] : '';
        $paramTitle->bn = isset($this->request->getpost('params')['titleBn']) ? $this->request->getpost('params')['titleBn'] : '';
        $paramTitle->my = isset($this->request->getpost('params')['titleMy']) ? $this->request->getpost('params')['titleMy'] : '';
        $paramTitle->vi = isset($this->request->getpost('params')['titleVi']) ? $this->request->getpost('params')['titleVi'] : '';
        $title['title'] = $paramTitle;
        
        $paramContent = new \stdClass();
        $paramContent->en = !empty($this->request->getpost('params')['contentEn']) ? $this->request->getpost('params')['contentEn'] : ' ';
        $paramContent->zh = !empty($this->request->getpost('params')['contentCn']) ? $this->request->getpost('params')['contentCn'] : ' ';
        $paramContent->ms = !empty($this->request->getpost('params')['contentMs']) ? $this->request->getpost('params')['contentMs'] : ' ';
        $paramContent->zh_hant = !empty($this->request->getpost('params')['contentZh']) ? $this->request->getpost('params')['contentZh'] : ' ';
        $paramContent->ko = isset($this->request->getpost('params')['contentKo']) ? $this->request->getpost('params')['contentKo'] : '';
        $paramContent->ne = isset($this->request->getpost('params')['contentNe']) ? $this->request->getpost('params')['contentNe'] : '';
        $paramContent->bn = isset($this->request->getpost('params')['contentBn']) ? $this->request->getpost('params')['contentBn'] : '';
        $paramContent->my = isset($this->request->getpost('params')['contentMy']) ? $this->request->getpost('params')['contentMy'] : '';
        $paramContent->vi = isset($this->request->getpost('params')['contentVi']) ? $this->request->getpost('params')['contentVi'] : '';
        $content['sub_content'] = $paramContent;

        $data = [
            'id' => (int)$this->request->getpost('params')['promoId'],
            'claim_type' => $this->request->getpost('params')['claimType'],
            'start_date' => $this->request->getpost('params')['startdate'],
            'end_date' => $this->request->getpost('params')['enddate'],
            'promotion_category_id' => (int)$this->request->getpost('params')['promoCateId'],
            'min_deposit' => (float)$this->request->getpost('params')['minDeposit'],
            'max_deposit' => (float)$this->request->getpost('params')['maxDeposit'],
            'claim_limit' => (int)$this->request->getpost('params')['numClaim'],
            'bonus_type' => $this->request->getpost('params')['bonusTypes'],
            'bonus_amount' => (float)$this->request->getpost('params')['bonusAmount'],
            'rollover' => (int)$this->request->getpost('params')['rollover'],
            'max_bonus_per_promo' => (float)$this->request->getpost('params')['maxBonusPromo'],
            'max_bonus_per_user' => (float)$this->request->getpost('params')['maxBonusUser'],
            'claim_reset_type' => $this->request->getpost('params')['resetTypes'],
            'claim_reset_day' => (int)$this->request->getpost('params')['resetDay'],
            'exclude_type' => $exlucdeType,
            'exclude_list' => $excludeList,
            'sort' => (int)$this->request->getpost('params')['order'],
            'close_min_balance' => (float)$this->request->getpost('params')['minReset'],
            'max_withdrawal' => (float)$this->request->getpost('params')['maxWithdrawal'],
            'wallet_type' => $this->request->getpost('params')['depWalletTypes'],
            'user_groups_list' => $memberGroupList,
        ];

        $payload = array_merge($data, $title, $content);
        $res = $this->PromotionModel->updatePromotion($payload);
        echo json_encode($res);
    }

    public function addPromotion()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $memberGroupList = isset($this->request->getpost('params')['memberGroupId']) ? array_map('intval', $this->request->getpost('params')['memberGroupId']) : [];

        $exlucdeType = $this->request->getpost('params')['excludeTypes'];
        switch( $exlucdeType ):
            case 'provider':
                $excludeList = isset($this->request->getpost('params')['gameProviderCode']) ? array_map('intval', $this->request->getpost('params')['gameProviderCode']) : [];
                break;
            case 'category':
                $excludeList = isset($this->request->getpost('params')['gameCategoryId']) ? array_map('intval', $this->request->getpost('params')['gameCategoryId']) : [];
                break;

            default:
                $excludeList = [];
        endswitch;

        $paramTitle = new \stdClass();
        $paramTitle->en = !empty($this->request->getpost('params')['titleEn']) ? $this->request->getpost('params')['titleEn'] : ' ';
        $paramTitle->zh = !empty($this->request->getpost('params')['titleCn']) ? $this->request->getpost('params')['titleCn'] : ' ';
        $paramTitle->ms = !empty($this->request->getpost('params')['titleMs']) ? $this->request->getpost('params')['titleMs'] : ' ';
        $paramTitle->zh_hant = !empty($this->request->getpost('params')['titleZh']) ? $this->request->getpost('params')['titleZh'] : ' ';
        $paramTitle->ko = isset($this->request->getpost('params')['titleKo']) ? $this->request->getpost('params')['titleKo'] : '';
        $paramTitle->ne = isset($this->request->getpost('params')['titleNe']) ? $this->request->getpost('params')['titleNe'] : '';
        $paramTitle->bn = isset($this->request->getpost('params')['titleBn']) ? $this->request->getpost('params')['titleBn'] : '';
        $paramTitle->my = isset($this->request->getpost('params')['titleMy']) ? $this->request->getpost('params')['titleMy'] : '';
        $paramTitle->vi = isset($this->request->getpost('params')['titleVi']) ? $this->request->getpost('params')['titleVi'] : '';
        $title['title'] = $paramTitle;
        
        $paramContent = new \stdClass();
        $paramContent->en = !empty($this->request->getpost('params')['contentEn']) ? $this->request->getpost('params')['contentEn'] : ' ';
        $paramContent->zh = !empty($this->request->getpost('params')['contentCn']) ? $this->request->getpost('params')['contentCn'] : ' ';
        $paramContent->ms = !empty($this->request->getpost('params')['contentMs']) ? $this->request->getpost('params')['contentMs'] : ' ';
        $paramContent->zh_hant = !empty($this->request->getpost('params')['contentZh']) ? $this->request->getpost('params')['contentZh'] : ' ';
        $paramContent->ko = isset($this->request->getpost('params')['contentKo']) ? $this->request->getpost('params')['contentKo'] : '';
        $paramContent->ne = isset($this->request->getpost('params')['contentNe']) ? $this->request->getpost('params')['contentNe'] : '';
        $paramContent->bn = isset($this->request->getpost('params')['contentBn']) ? $this->request->getpost('params')['contentBn'] : '';
        $paramContent->my = isset($this->request->getpost('params')['contentMy']) ? $this->request->getpost('params')['contentMy'] : '';
        $paramContent->vi = isset($this->request->getpost('params')['contentVi']) ? $this->request->getpost('params')['contentVi'] : '';
        $content['sub_content'] = $paramContent;

        // $paramBanner = new \stdClass();
        // $paramBanner->en = json_decode($base64decodedString);
        // $paramBanner->cn = $this->request->getpost('params')['bannerCn'];
        // $paramBanner->ms = $this->request->getpost('params')['bannerMy'];
        // $banner['banner'] = $paramBanner;

        $data = [
            'claim_type' => $this->request->getpost('params')['claimType'],
            'start_date' => $this->request->getpost('params')['startdate'],
            'end_date' => $this->request->getpost('params')['enddate'],
            'promotion_category_id' => (int)$this->request->getpost('params')['promoCateId'],
            'min_deposit' => (float)$this->request->getpost('params')['minDeposit'],
            'max_deposit' => (float)$this->request->getpost('params')['maxDeposit'],
            'claim_limit' => (int)$this->request->getpost('params')['numClaim'],
            'bonus_type' => $this->request->getpost('params')['bonusTypes'],
            'bonus_amount' => (float)$this->request->getpost('params')['bonusAmount'],
            'rollover' => (int)$this->request->getpost('params')['rollover'],
            'max_bonus_per_promo' => (float)$this->request->getpost('params')['maxBonusPromo'],
            'max_bonus_per_user' => (float)$this->request->getpost('params')['maxBonusUser'],
            'claim_reset_type' => $this->request->getpost('params')['resetTypes'],
            'claim_reset_day' => (int)$this->request->getpost('params')['resetDay'],
            'exclude_type' => $exlucdeType,
            'exclude_list' => $excludeList,
            'close_min_balance' => (float)$this->request->getpost('params')['minReset'],
            'max_withdrawal' => (float)$this->request->getpost('params')['maxWithdrawal'],
            'wallet_type' => $this->request->getpost('params')['depWalletTypes'],
            'user_groups_list' => $memberGroupList,
        ];

        $payload = array_merge($data, $title, $content);
        $res = $this->PromotionModel->insertPromotion($payload);
        echo json_encode($res);
    }

    public function getPromotion()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'promoId' => (int)$this->request->getpost('params')['promoId'],
        ];
        $res = $this->PromotionModel->selectPromotion($payload);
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

    public function promotionListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $lng = strtolower($_SESSION['lang']);

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->PromotionModel->selectAllPromotionsWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'showHide' => false,
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $p ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($p['created_at'])));
                $created = $date->toDateTimeString();

                $date2 = Time::parse(date('Y-m-d H:i:s', strtotime($p['updated_at'])));
                $modified = $date2->toDateTimeString();

                switch( $p['status'] ):
                    case 'inactive': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changePromoStatus(\''.$p['id'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    case 'active': 
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changePromoStatus(\''.$p['id'].'\',\'inactive\');">'.lang('Label.active').'</a>';
                        break;

                    default:
                        $status = '---';
                endswitch;

                switch( $p['claim_type'] ):
                    case 'none':
                        $claimType = '<span class="badge bg-light rounded-pill text-uppercase text-dark">'.$p['claim_type'].'</span>';
                        break;

                    case 'deposit':
                        $claimType = '<span class="badge badge-success rounded-pill text-uppercase">'.$p['claim_type'].'</span>';
                        break;

                    default:
                        $claimType = '';
                endswitch;

                $action = '<div class="">';
                $action .= $status;
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="'.base_url('modify-promotion/'.$p['id']).'">'.lang('Nav.edit').'</a>';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="modifyPromoBanner(\''.$p['id'].'\');">'.lang('Nav.banner').'</a>';
                $action .= '</div>';

                $row = [];
                $row[] = $claimType;
                $row[] = isset($p['title'][$lng]) ? $p['title'][$lng] : $p['title']['en'];
                $row[] = $p['rollover'];
                $row[] = $p['close_min_balance'];
                $row[] = $p['max_withdrawal'];
                $row[] = $p['sort'];
                $row[] = $created;
                $row[] = $modified;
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

    public function rawPromotionList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->PromotionModel->selectAllPromotionsWithPagination([
            'page' => 1,
            'limit' => 100,
        ]);
        // echo json_encode($payload);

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
    * End Promotion
    */

    /*
    * Promotion Category
    */

    public function modifyPromotionCategoryStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['promoCateId'],
            'status' => $this->request->getpost('params')['status']
        ];

        $res = $this->PromotionModel->updatePromotionCategory($payload);
        echo json_encode($res);
    }

    public function modifyPromotionCategory()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $category = [
            'id' => (int)$this->request->getpost('params')['promoCateId'],
        ];

        $param = new \stdClass();
        $param->en = isset($this->request->getpost('params')['titleEn']) ? $this->request->getpost('params')['titleEn'] : '';
        $param->ms = isset($this->request->getpost('params')['titleMs']) ? $this->request->getpost('params')['titleMs'] : '';
        $param->zh = isset($this->request->getpost('params')['titleCn']) ? $this->request->getpost('params')['titleCn'] : '';
        $param->zh_hant = isset($this->request->getpost('params')['titleZh']) ? $this->request->getpost('params')['titleZh'] : '';
        $param->ko = isset($this->request->getpost('params')['titleKo']) ? $this->request->getpost('params')['titleKo'] : '';
        $param->ne = isset($this->request->getpost('params')['titleNe']) ? $this->request->getpost('params')['titleNe'] : '';
        $param->bn = isset($this->request->getpost('params')['titleBn']) ? $this->request->getpost('params')['titleBn'] : '';
        $param->my = isset($this->request->getpost('params')['titleMy']) ? $this->request->getpost('params')['titleMy'] : '';
        $param->vi = isset($this->request->getpost('params')['titleVi']) ? $this->request->getpost('params')['titleVi'] : '';
        $title['name'] = $param;
        $payload = array_merge($category, $title);

        $res = $this->PromotionModel->updatePromotionCategory($payload);
        echo json_encode($res);
    }

    public function addPromotionCategory()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $category = [
            'status' => 'active',
        ];

        $param = new \stdClass();
        $param->en = isset($this->request->getpost('params')['titleEn']) ? $this->request->getpost('params')['titleEn'] : '';
        $param->ms = isset($this->request->getpost('params')['titleMs']) ? $this->request->getpost('params')['titleMs'] : '';
        $param->zh = isset($this->request->getpost('params')['titleCn']) ? $this->request->getpost('params')['titleCn'] : '';
        $param->zh_hant = isset($this->request->getpost('params')['titleZh']) ? $this->request->getpost('params')['titleZh'] : '';
        $param->ko = isset($this->request->getpost('params')['titleKo']) ? $this->request->getpost('params')['titleKo'] : '';
        $param->ne = isset($this->request->getpost('params')['titleNe']) ? $this->request->getpost('params')['titleNe'] : '';
        $param->bn = isset($this->request->getpost('params')['titleBn']) ? $this->request->getpost('params')['titleBn'] : '';
        $param->my = isset($this->request->getpost('params')['titleMy']) ? $this->request->getpost('params')['titleMy'] : '';
        $param->vi = isset($this->request->getpost('params')['titleVi']) ? $this->request->getpost('params')['titleVi'] : '';
        $title['name'] = $param;
        $payload = array_merge($category, $title);

        $res = $this->PromotionModel->insertPromotionCategory($payload);
        echo json_encode($res);
    }

    public function getPromotionCategory()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['promoCateId'],
        ];
        $res = $this->PromotionModel->selectPromotionCategory($payload);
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

    public function promotionCategoryListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $lng = strtolower($_SESSION['lang']);

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->PromotionModel->selectAllPromotionCategoriesWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $p ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($p['created_at'])));
                $created = $date->toDateTimeString();

                $date2 = Time::parse(date('Y-m-d H:i:s', strtotime($p['updated_at'])));
                $modified = $date2->toDateTimeString();

                switch( $p['status'] ):
                    case 'inactive': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changePromoCateStatus(\''.$p['id'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    default:
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changePromoCateStatus(\''.$p['id'].'\',\'inactive\');">'.lang('Label.active').'</a>';
                endswitch;

                $action = '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getPromoCategory(\''.$p['id'].'\');">'.lang('Nav.edit').'</a>';
                $action .= $status;

                $row = [];
                // $row[] = $p['id'];
                $row[] = isset($p['name'][$lng]) ? $p['name'][$lng] : $p['name']['en'];
                $row[] = $modified;
                $row[] = !empty($p['updated_by']) ? $p['updated_by'] : '---';
                $row[] = $created;
                $row[] = $p['created_by'];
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

    public function promotionCategoryListInRaw()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $lng = $_SESSION['lang'];

        $payload = [
            'page' => 1,
            'limit' => 50,
        ];
        $res = $this->PromotionModel->selectAllPromotionCategoriesWithPagination($payload);
        // echo json_encode($payload);

        if( $res['code']==0 && $res['results']!=[] ):
            $data = [];
            foreach( $res['results']['data'] as $pc ):
                if( $pc['status']=='active' ):
                    $row = [];
                    $row['id'] = $pc['id'];
                    $row['name'] = isset($pc['name'][$lng]) ? $pc['name'][$lng] : $pc['name']['en'];
                    $data[] = $row;
                endif;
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
    * End Promotion Category
    */

    /*
    * End Public
    */
}