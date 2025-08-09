<?php

namespace App\Controllers;

class General extends BaseController
{
    /*
    * After Login
    */

    /*
    * Live Chat
    */

    public function index_liveChat()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.livechat');

        echo view('template/start');
        echo view('template/header');
        echo view('liveChat/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Live Chat
    */

    /*
    * Admin Config
    */

    public function index_adminConfig()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.adminconfig');

        echo view('template/start');
        echo view('template/header');
        echo view('adminConfig/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Admin Config
    */

    /*
    * Fortune Wheel
    */

    public function index_commModifyFortuneWheel($FortuneWheelId)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.editcampaign');
        $data['FortuneWheelId'] = $FortuneWheelId;

        // Get
        $res = $this->FortunewheelModel->selectFortuneWheel(['FortuneWheelId'=>$FortuneWheelId]);
        if( $res['code']==0 && $res['results']!=[] ):
            $spinItems = '';
            foreach( $res['results']['spin_items'] as $key=>$d ):
                $itemId = $key+1;

                $vv = number_format($d['bonus_amount'], 2, '.', '');

                $spinItems .= '<div class="mb-3">';
                $spinItems .= '<label class="form-label fw-semibold text-primary">Item#'.$itemId.'</label>';

                $spinItems .= '<div class="row gx-3">';

                $spinItems .= '<div class="col-xl-3 col-lg-3 col-md-3 col-6 mb-3">';
                $spinItems .= '<label class="form-label">'.lang('Input.itmname').'</label>';
                $spinItems .= '<input type="text" class="form-control" name="itemName" value="'.$d['name'].'" required>';
                $spinItems .= '</div>';

                $spinItems .= '<div class="col-xl-3 col-lg-3 col-md-3 col-6 mb-3">';
                $spinItems .= '<label class="form-label">'.lang('Input.types').'</label>';
                $spinItems .= '<select class="form-select form-select-sm" name="type">';
                $spinItems .= '<option value="credit">Cash</option>';
                // $spinItems .= '<option value="chip">Chip</option>';
                $spinItems .= '</select>';
                $spinItems .= '</div>';

                $spinItems .= '<div class="col-xl-3 col-lg-3 col-md-3 col-6 mb-3">';
                $spinItems .= '<label class="form-label">'.lang('Input.prize').'</label>';
                $spinItems .= '<div class="input-group">';
                $spinItems .= '<span class="input-group-text">'.$_ENV['currency'].'</span>';
                $spinItems .= '<input type="number" step="any" min="0" class="form-control" name="prize" value="'.$vv.'" required>';
                $spinItems .= '</div>';
                $spinItems .= '</div>';

                $spinItems .= '<div class="col-xl-3 col-lg-3 col-md-3 col-6 mb-3">';
                $spinItems .= '<label class="form-label">'.lang('Input.winrate').'</label>';
                $spinItems .= '<div class="input-group">';
                $spinItems .= '<input type="number" min="0" class="form-control" name="winningRate" value="'.$d['probability'].'" required>';
                $spinItems .= '<span class="input-group-text">%</span>';
                $spinItems .= '</div>';
                $spinItems .= '</div>';

                $spinItems .= '<div class="col-xl-3 col-lg-3 col-md-3 col-6 mb-3">';
                $spinItems .= '<label class="form-label">'.lang('Input.order').'</label>';
                $spinItems .= '<input type="number" min="0" class="form-control" name="order" value="'.$d['order'].'" required>';
                $spinItems .= '</div>';

                $spinItems .= '</div>';

                $spinItems .= '</div>';
            endforeach;
        endif;
        $data['spinItems'] = $spinItems;
        // End Get

        echo view('template/start');
        echo view('template/header');
        echo view('fortuneWheel/edit_fortuneWheel',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_commAddFortuneWheel()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.addcampaign');

        echo view('template/start');
        echo view('template/header');
        echo view('fortuneWheel/add_fortuneWheel',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_fortuneWheel()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.fortunewheel');

        echo view('template/start');
        echo view('template/header');
        echo view('fortuneWheel/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Fortune Wheel
    */

    /*
    * Risk Control
    */

    public function index_riskControlBannedIp()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.banip');

        echo view('template/start');
        echo view('template/header');
        echo view('riskControl/banned_ip',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_riskControlWithdrawal()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.withdrawcontrol');

        echo view('template/start');
        echo view('template/header');
        echo view('riskControl/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Risk Control
    */

    /*
    * Announcement
    */

    public function index_settingsAddAnnouncement()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.addannc');

        echo view('template/start');
        echo view('template/header');
        echo view('announcement/add_announcement',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_settingsAnnouncementDetail($announcementId)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.anncdetail');
        $data['announcementId'] = $announcementId;

        echo view('template/start');
        echo view('template/header');
        echo view('announcement/announcement_detail',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_announcement()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.announcement');

        echo view('template/start');
        echo view('template/header');
        echo view('announcement/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Announcement
    */

    /*
    * OTP
    */

    public function index_otpWhatsapp()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = 'Whatsapp';

        echo view('template/start');
        echo view('template/header');
        echo view('otp/whatsapp',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_otpSms()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = 'SMS';

        echo view('template/start');
        echo view('template/header');
        echo view('otp/sms',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_otpLimit()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.settingotplimit');

        echo view('template/start');
        echo view('template/header');
        echo view('otp/otp_limit',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_otpCheckList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.otpchecklist');

        echo view('template/start');
        echo view('template/header');
        echo view('otp/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End OTP
    */

    /*
    * User Search
    */

    public function index_userSearch2($parent = FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.usearch');

        if( $_SESSION['role']=='admin' ):
            // $defaultParent = $_ENV['adminUsername'
            $defaultParent = '';
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('user_search2',$data);
        echo view('template/express_search',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_userSearch()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.usearch');

        echo view('template/start');
        echo view('template/header');
        echo view('user_search',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End User Search
    */

    /*
    * Register Free Chip
    */

    public function index_commRegFreeChip()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.regfreechip');

        echo view('template/start');
        echo view('template/header');
        echo view('regFreeChip/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Register Free Chip
    */

    /*
    * Check-In
    */

    public function index_commModifyCheckIn($checkInId)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.editcampaign');
        $data['checkInId'] = $checkInId;

        // Get
        $res = $this->CheckinModel->selectCheckIn(['checkInId'=>$checkInId]);
        if( $res['code']==0 && $res['results']!=[] ):
            $days = '';
            foreach( $res['results']['prize_setting'] as $lvl=>$d ):
                $level = $lvl+1;

                $days .= '<div class="mb-3">';
                $days .= '<label class="form-label fw-semibold text-primary">Day '.$level.'</label>';

                $days .= '<div class="row gx-3">';

                $days .= '<div class="col-xl-3 col-lg-3 col-md-3 col-6 mb-3">';
                $days .= '<label class="form-label">'.lang('Input.types').'</label>';
                $days .= '<select class="form-select form-select-sm" name="type">';
                $days .= '<option value="credit">Cash</option>';
                // $days .= '<option value="chip">Chip</option>';
                $days .= '</select>';
                $days .= '</div>';

                $days .= '<div class="col-xl-3 col-lg-3 col-md-3 col-6 mb-3">';
                $days .= '<label class="form-label">'.lang('Input.amount').'</label>';
                $days .= '<div class="input-group">';
                $days .= '<span class="input-group-text">'.$_ENV['currency'].'</span>';
                $days .= '<input type="number" step="any" min="0" class="form-control" name="amount" value="'.$d['amount'].'" required>';
                $days .= '</div>';
                $days .= '</div>';

                $days .= '<div class="col-xl-3 col-lg-3 col-md-3 col-6 mb-3">';
                $days .= '<label class="form-label">'.lang('Input.rollover').'</label>';
                $days .= '<input type="number" min="0" class="form-control" name="rollover" value="'.$d['rollover'].'" required>';
                $days .= '</div>';

                $days .= '<div class="col-xl-3 col-lg-3 col-md-3 col-6 mb-3">';
                $days .= '<label class="form-label">'.lang('Input.minrstturnover').'</label>';
                $days .= '<input type="number" min="0" class="form-control" name="minReset" value="'.$d['close_min_balance'].'" required>';
                $days .= '</div>';

                $days .= '</div>';

                $days .= '</div>';
            endforeach;
        endif;
        $data['checkInDays'] = $days;
        // End Get

        echo view('template/start');
        echo view('template/header');
        echo view('checkIn/edit_checkin',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_commAddCheckIn()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.addcampaign');

        echo view('template/start');
        echo view('template/header');
        echo view('checkIn/add_checkin',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_commCheckIn()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.dailycheckin');

        echo view('template/start');
        echo view('template/header');
        echo view('checkIn/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Check-In
    */

    /*
    * VIP
    */

    public function index_commVip()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.viprank');

        echo view('template/start');
        echo view('template/header');
        echo view('vip/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End VIP
    */

    /*
    * Commission
    */

    public function index_commSelfLossRebate()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.commselflossrebate');

        echo view('template/start');
        echo view('template/header');
        echo view('selfLossRebate/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_commAffiliateLossRebateDetails($lossRebateId)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.afflossrebatepercent');
        $data['lossRebateId'] = $lossRebateId;

        echo view('template/start');
        echo view('template/header');
        echo view('lossRebate/lossrebate_detail',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_commAffiliateLossRebate()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.commafflossrebate');

        echo view('template/start');
        echo view('template/header');
        echo view('lossRebate/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_commAffiliateDetails($affiliateId)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.affpercent');
        $data['affiliateId'] = $affiliateId;

        echo view('template/start');
        echo view('template/header');
        echo view('commission/affiliate_detail',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_commAffiliate()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.affiliatesetting');

        echo view('template/start');
        echo view('template/header');
        echo view('commission/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Commission
    */

    /*
    * Game Provider
    */

    public function index_games($gameProviderId)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.games');
        $data['gameProviderId'] = $gameProviderId;

        echo view('template/start');
        echo view('template/header');
        echo view('gameProvider/games',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_gameProvider()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.gprovider');

        echo view('template/start');
        echo view('template/header');
        echo view('gameProvider/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Game Provider
    */

    /*
    * Settings
    */

    public function index_settingsBannerDetail($bannerId)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.bannerdetail');
        $data['bannerId'] = $bannerId;

        echo view('template/start');
        echo view('template/header');
        echo view('settings/banner_detail',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_settingsAddBanner()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.addbanner');

        echo view('template/start');
        echo view('template/header');
        echo view('settings/add_banner',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_settingsBanner()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.banner');

        echo view('template/start');
        echo view('template/header');
        echo view('settings/banner',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_settingsBank()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.settingbank');

        echo view('template/start');
        echo view('template/header');
        echo view('settings/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_settingsCurrency()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.settingcurrency');

        echo view('template/start');
        echo view('template/header');
        echo view('settings/currency',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Settings
    */

    /*
    * Report
    */

    public function index_reportCurrencyPerformance()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.currencyperformance');

        echo view('template/start');
        echo view('template/header');
        echo view('report/currency_performance',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_reportUserCheckIn()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.usercheckin');

        echo view('template/start');
        echo view('template/header');
        echo view('checkIn/user_checkin',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_reportBankSummary()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.banksummary');

        echo view('template/start');
        echo view('template/header');
        echo view('report/bank_summary',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_reportStatistics($parent=FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.statisticsreport');

        // Define Role
        if( $_SESSION['role']=='admin' ):
            // $defaultParent = $_ENV['adminUsername'];
            $defaultParent = '';
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('report/statistics',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_reportFortuneWheel($parent=FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.reportfw');

        // Define Role
        if( $_SESSION['role']=='admin' ):
            $defaultParent = $_ENV['adminUsername'];
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('report/fortune_wheel',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_reportSelfLossRebate($parent=FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.reportselflb');

        // Define Role
        if( $_SESSION['role']=='admin' ):
            $defaultParent = $_ENV['adminUsername'];
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('report/selfLossRebate',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_reportAffiliateLossRebate($parent=FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.reportlb');

        // Define Role
        if( $_SESSION['role']=='admin' ):
            $defaultParent = $_ENV['adminUsername'];
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('report/lossRebate',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_reportAffiliate($parent=FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.affreport');

        // Define Role
        if( $_SESSION['role']=='admin' ):
            $defaultParent = $_ENV['adminUsername'];
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('report/affiliate',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_reportAgentCommExpenses($parent=FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.agcommexpreport');

        // Define Role
        if( $_SESSION['role']=='admin' ):
            $defaultParent = $_ENV['adminUsername'];
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('report/agent_comm_expenses',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_reportAgentComm($parent=FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.agcommreport');

        // Define Role
        if( $_SESSION['role']=='admin' ):
            $defaultParent = $_ENV['adminUsername'];
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('report/agent_comm',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_reportExchange($parent=FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.exhghistory');

        // Define Role
        if( $_SESSION['role']=='admin' ):
            $defaultParent = $_ENV['adminUsername'];
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('report/exchange',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_reportRegFreeChip($parent=FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.freechiphistory');

        // Define Role
        if( $_SESSION['role']=='admin' ):
            $defaultParent = $_ENV['adminUsername'];
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('report/reg_freechip',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_reportAgentLotteryPl($parent=FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.aglottoplreport');

        // Define Role
        if( $_SESSION['role']=='admin' ):
            $defaultParent = $_ENV['adminUsername'];
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('report/agent_lottery_pl',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_reportPtAgentPl($parent=FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.agplreport');

        // Define Role
        if( $_SESSION['role']=='admin' ):
            $defaultParent = $_ENV['adminUsername'];
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('report/agentpt_pl',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_reportAgentPl($parent=FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.agplreport');

        // Define Role
        if( $_SESSION['role']=='admin' ):
            $defaultParent = $_ENV['adminUsername'];
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('report/agent_pl',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_reportGameSummary()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.gamesummary');

        echo view('template/start');
        echo view('template/header');
        echo view('report/games_summary',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_reportWinlose($parent=FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.winlosereport');

        // Define Role
        if( $_SESSION['role']=='admin' ):
            $defaultParent = $_ENV['adminUsername'];
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('report/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Report
    */

    /*
    * Promotion
    */

    public function index_modifyPromotion($promoId)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.editpromo');
        $data['promoId'] = $promoId;

        echo view('template/start');
        echo view('template/header');
        echo view('promotion/modify_promo',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_addPromotion()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.addpromo');

        echo view('template/start');
        echo view('template/header');
        echo view('promotion/add_promo',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_promotion()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.promo');

        echo view('template/start');
        echo view('template/header');
        echo view('promotion/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_promotionCategory()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.promocate');

        echo view('template/start');
        echo view('template/header');
        echo view('promotion/promo_category',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Promotion
    */

    /*
    * Transaction
    */

    public function index_betLog($parent = FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.betlog');

        if( $_SESSION['role']=='admin' ):
            $defaultParent = $_ENV['adminUsername'];
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('transaction/bet_log',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_scoreLog($parent = FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.scorelog');

        if( $_SESSION['role']=='admin' ):
            $defaultParent = $_ENV['adminUsername'];
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('transaction/score_log',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_adjustmentHistory($parent = FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.adjustmenthistory');

        if( $_SESSION['role']=='admin' ):
            // $defaultParent = $_ENV['adminUsername'
            $defaultParent = '';
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('transaction/adjustment',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_transactionHistory($parent = FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.tranxhistory');

        if( $_SESSION['role']=='admin' ):
            // $defaultParent = $_ENV['adminUsername'
            $defaultParent = '';
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('transaction/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_pendingWithdrawal()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        if( $_SESSION['role']!='admin' ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['parent'] = '';
        
        $data['pageTitle'] = lang('Nav.pendingwit');

        echo view('template/start');
        echo view('template/header');
        echo view('transaction/pending_withdrawal',$data);
        echo view('template/express_search',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_pendingDeposit()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        if( $_SESSION['role']!='admin' ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['parent'] = '';

        $data['pageTitle'] = lang('Nav.pendingdep');

        echo view('template/start');
        echo view('template/header');
        echo view('transaction/pending_deposit',$data);
        echo view('template/express_search',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Transaction
    */

    /*
    * Payment Gateway
    */

    /*
    * End Payment Gateway
    */

    public function index_paymentGateway()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.settingpg');

        echo view('template/start');
        echo view('template/header');
        echo view('payment_gateway/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * BankCard
    */

    public function index_compDepositBankCard($parent = FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.bankcard');

        $data['parent'] = $parent ? $parent : $_SESSION['username'];

        echo view('template/start');
        echo view('template/header');
        echo view('bankcard/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_userBankCard($parent = FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.bankcard');

        $data['parent'] = $parent ? $parent : $_SESSION['username'];

        echo view('template/start');
        echo view('template/header');
        echo view('bankcard/user_bankcard',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End BankCard
    */

    /*
    * Member Group
    */

    public function index_memberGroup($parent = FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.membergroup');

        echo view('template/start');
        echo view('template/header');
        echo view('member/member_group',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Member Group
    */

    /*
    * Sub-Account
    */

    public function index_subAccount($parent = FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.subacc');

        if( $_SESSION['role']=='admin' ):
            $defaultParent = $_ENV['adminUsername'];
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('subacc/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Sub-Account
    */

    /*
    * Member
    */

    public function index_affiliateMember($parent = FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.affdownline');

        if( $_SESSION['role']=='admin' ):
            $defaultParent = $_ENV['adminUsername'];
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('member/affiliate_downline',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_member($parent = FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.member');

        if( $_SESSION['role']=='admin' ):
            $defaultParent = $_ENV['adminUsername'];
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('member/index',$data);
        echo view('template/express_search',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Member
    */

    /*
    * Agent
    */

    public function index_agent($parent = FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.agent');

        // Define Role
        if( $_SESSION['role']=='admin' ):
            $defaultParent = $_ENV['adminUsername'];
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('agent/index',$data);
        echo view('template/express_search',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Agent
    */

    /*
    * Shareholder
    */

    public function index_shareholderMyAccount()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.myaccount');

        echo view('template/start');
        echo view('template/header');
        echo view('shareholder/my_account',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_shareholder($parent = FALSE)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        // $data['pageTitle'] = lang('Nav.shareholder');
        $data['pageTitle'] = lang('Nav.agent');
        // $data['pageTitle'] = !isset($parent) ? lang('Nav.agent') : lang('Nav.dwag');

        // Define Role
        if( $_SESSION['role']=='admin' ):
            $defaultParent = $_ENV['adminUsername'];
        elseif( $_SESSION['role']=='shareholder' ):
            $defaultParent = $_SESSION['username'];
        endif;
        $data['parent'] = $parent ? $parent : $defaultParent;

        echo view('template/start');
        echo view('template/header');
        echo view('shareholder/index',$data);
        echo view('template/express_search',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Shareholder
    */

    /*
    * SEO
    */

    public function index_seoDetails($seoId)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.seodetials');
        $data['seoId'] = $seoId;

        echo view('template/start');
        echo view('template/header');
        echo view('seo/modify_seo',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_addNewSeo()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.addseo');

        echo view('template/start');
        echo view('template/header');
        echo view('seo/add_seo',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_seo()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.settingseo');

        echo view('template/start');
        echo view('template/header');
        echo view('seo/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End SEO
    */

    /*
    * FAQ
    */

    public function index_faqDetail($faqId)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.faqinfo');
        $data['faqId'] = $faqId;

        echo view('template/start');
        echo view('template/header');
        echo view('faq/faq_detail',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_addFaq()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.addfaq');

        echo view('template/start');
        echo view('template/header');
        echo view('faq/add_faq',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    public function index_faq()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.managefaq');

        echo view('template/start');
        echo view('template/header');
        echo view('faq/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End FAQ
    */

    /*
    * Support
    */

    public function index_support()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.support');

        echo view('template/start');
        echo view('template/header');
        echo view('support/index',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Support
    */

    public function index_dashboard()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = lang('Nav.dashboard');

        echo view('template/start');
        echo view('template/header');
        echo view('dashboard',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End After Login
    */

    /*
    * Before Login
    */

    public function index()
    {
        if( session()->get('isLoggedIn') ): return redirect()->to(base_url()); endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        echo view('template/start');
        echo view('index',$data);
        echo view('template/end',$data);
    }

    /*
    * End Before Login
    */

    /*
    * Adjust Kiosk Balance
    */

    public function index_transferKioskBalance()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;
        $data['session'] = session()->get('isLoggedIn') ? true : false;

        $data['pageTitle'] = 'Kiosk Balance';

        echo view('template/start');
        echo view('template/header');
        echo view('adminConfig/kioskBalance',$data);
        echo view('template/footer');
        echo view('template/end',$data);
    }

    /*
    * End Adjust Kiosk Balance
    */
}
