<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use App\Models\AuthModel;
use App\Models\UserModel;
use App\Models\CommonModel;
use App\Models\BalanceModel;
use App\Models\SharesModel;
use App\Models\BankcardModel;
use App\Models\PromotionModel;
use App\Models\GameproviderModel;
use App\Models\RegfreechipModel;
use App\Models\ExchangeModel;
use App\Models\AgentcommModel;
use App\Models\PaymentproviderModel;
use App\Models\BannerModel;
use App\Models\AffiliateModel;
use App\Models\GameModel;
use App\Models\OtpModel;
use App\Models\AnnouncementModel;
use App\Models\RiskModel;
use App\Models\FaqModel;
use App\Models\SupportModel;
use App\Models\OverviewModel;
use App\Models\SeoModel;
use App\Models\VipModel;
use App\Models\CheckinModel;
use App\Models\SettlementModel;
use App\Models\LivechatModel;
use App\Models\AdminconfigModel;
use App\Models\SmsModel;
use App\Models\CurrencyModel;
use App\Models\MembergroupModel;
use App\Models\LossrebateModel;
use App\Models\SelflossrebateModel;
use App\Models\FortunewheelModel;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = ['cookie','url','form','text','filesystem','date','array','email','language','security','number','captcha'];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    protected $session;
    protected $language;
    protected $validation;
    protected $AuthModel;
    protected $UserModel;
    protected $CommonModel;
    protected $BalanceModel;
    protected $SharesModel;
    protected $BankcardModel;
    protected $PromotionModel;
    protected $GameproviderModel;
    protected $RegfreechipModel;
    protected $ExchangeModel;
    protected $AgentcommModel;
    protected $PaymentproviderModel;
    protected $BannerModel;
    protected $AffiliateModel;
    protected $GameModel;
    protected $OtpModel;
    protected $AnnouncementModel;
    protected $RiskModel;
    protected $FaqModel;
    protected $SupportModel;
    protected $OverviewModel;
    protected $SeoModel;
    protected $VipModel;
    protected $CheckinModel;
    protected $SettlementModel;
    protected $LivechatModel;
    protected $AdminconfigModel;
    protected $SmsModel;
    protected $CurrencyModel;
    protected $MembergroupModel;
    protected $LossrebateModel;
    protected $SelflossrebateModel;
    protected $FortunewheelModel;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.

        // E.g.: $this->session = \Config\Services::session();

        // Libraries
        $this->session = \Config\Services::session();
		$this->language = \Config\Services::language();
		$security = \Config\Services::security();
		$this->validation = \Config\Services::validation();

        if( !$this->session->lang && !isset($_COOKIE["lang"]) ):
            $this->session->set('lang', 'en');
            set_cookie("lang", 'en');
        elseif( !$this->session->lang && isset($_COOKIE["lang"]) ):
            $this->session->set('lang', $_COOKIE["lang"]);
            set_cookie("lang", 'en');
        else:
            // $_COOKIE["lang"];
        endif;
		$this->language->setLocale($this->session->lang);
        // End Libraries

        /*
        * Model
        */

        $this->AuthModel = new AuthModel();
        $this->UserModel = new UserModel();
        $this->CommonModel = new CommonModel();
        $this->BalanceModel = new BalanceModel();
        $this->SharesModel = new SharesModel();
        $this->BankcardModel = new BankcardModel();
        $this->PromotionModel = new PromotionModel();
        $this->GameproviderModel = new GameproviderModel();
        $this->RegfreechipModel = new RegfreechipModel();
        $this->ExchangeModel = new ExchangeModel();
        $this->AgentcommModel = new AgentcommModel();
        $this->PaymentproviderModel = new PaymentproviderModel();
        $this->BannerModel = new BannerModel();
        $this->AffiliateModel = new AffiliateModel();
        $this->GameModel = new GameModel();
        $this->OtpModel = new OtpModel();
        $this->AnnouncementModel = new AnnouncementModel();
        $this->RiskModel = new RiskModel();
        $this->FaqModel = new FaqModel();
        $this->SupportModel = new SupportModel();
        $this->OverviewModel = new OverviewModel();
        $this->SeoModel = new SeoModel();
        $this->VipModel = new VipModel();
        $this->CheckinModel = new CheckinModel();
        $this->SettlementModel = new SettlementModel();
        $this->LivechatModel = new LivechatModel();
        $this->AdminconfigModel = new AdminconfigModel();
        $this->SmsModel = new SmsModel();
        $this->CurrencyModel = new CurrencyModel();
        $this->MembergroupModel = new MembergroupModel();
        $this->LossrebateModel = new LossrebateModel();
        $this->SelflossrebateModel = new SelflossrebateModel();
        $this->FortunewheelModel = new FortunewheelModel();

        /*
        * End Model
        */

        /*
        * Global
        */

        $client  = @$_SERVER['HTTP_CLIENT_IP'];
		$forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
		$remote  = $_SERVER['REMOTE_ADDR'];

		if(filter_var($client, FILTER_VALIDATE_IP)) {
			$ip = $client;
		} elseif(filter_var($forward, FILTER_VALIDATE_IP)) {
			$ip = $forward;
		} else {
			$ip = $remote;
		}
		$this->session->set('ip', $ip);

        // Check Permission
		if( isset($_SESSION['role']) && $_SESSION['role']=='admin' && $_SESSION['username']!=$_ENV['masterAdmin'] ):
            $user = $this->UserModel->selectSubAccount(['subAccId'=>$_SESSION['user_id']]);
            // echo json_encode($user);

            if( $user['code']==0 && $user['results']!=[] ):
                $permission = $user['results']['permissions'];

                $pfSettlement = !isset($permission['profit_sharing']['pf_settlement']) ? 0 : (int)$permission['profit_sharing']['pf_settlement'];
                $agent = !isset($permission['user']['agent']) ? 0 : (int)$permission['user']['agent'];
                $member = !isset($permission['user']['member']) ? 0 : (int)$permission['user']['member'];
                $memberGroup = !isset($permission['user']['member_group']) ? 0 : (int)$permission['user']['member_group'];
                $gameProvider = !isset($permission['game_provider']['game_provider']) ? 0 : (int)$permission['game_provider']['game_provider'];
                $promoList = !isset($permission['promotion']['promo_list']) ? 0 : (int)$permission['promotion']['promo_list'];
                $promoCate = !isset($permission['promotion']['promo_category']) ? 0 : (int)$permission['promotion']['promo_category'];
                $commission = !isset($permission['commission']['comm_settings']) ? 0 : (int)$permission['commission']['comm_settings'];
                $riskWithdrawal = !isset($permission['risk_control']['risk_withdrawal']) ? 0 : (int)$permission['risk_control']['risk_withdrawal'];
                $riskBannedIp = !isset($permission['risk_control']['risk_banned_ip']) ? 0 : (int)$permission['risk_control']['risk_banned_ip'];
                $payPending = !isset($permission['payment']['payment_pending']) ? 0 : (int)$permission['payment']['payment_pending'];
                $payHistory = !isset($permission['payment']['payment_history']) ? 0 : (int)$permission['payment']['payment_history'];

                $reportWinlose = !isset($permission['report']['winlose_report']) ? 0 : (int)$permission['report']['winlose_report'];
                $reportGameSummary = !isset($permission['report']['game_summary']) ? 0 : (int)$permission['report']['game_summary'];
                $reportAgComm = !isset($permission['report']['agent_comm']) ? 0 : (int)$permission['report']['agent_comm'];
                $reportAgCommExp = !isset($permission['report']['agent_comm_expenses']) ? 0 : (int)$permission['report']['agent_comm_expenses'];
                $reportAffiliate = !isset($permission['report']['affiliate_report']) ? 0 : (int)$permission['report']['affiliate_report'];
                $reportLossRebate = !isset($permission['report']['loss_rebate_report']) ? 0 : (int)$permission['report']['loss_rebate_report'];
                $reportSelfLossRebate = !isset($permission['report']['self_loss_rebate_report']) ? 0 : (int)$permission['report']['self_loss_rebate_report'];
                $reportFortuneWheel = !isset($permission['report']['fortune_wheel_report']) ? 0 : (int)$permission['report']['fortune_wheel_report'];

                $settingBankCard = !isset($permission['settings']['bank_card']) ? 0 : (int)$permission['settings']['bank_card'];
                $settingPaymentGateway = !isset($permission['settings']['payment_gateway']) ? 0 : (int)$permission['settings']['payment_gateway'];
                $settingBanner = !isset($permission['settings']['banner']) ? 0 : (int)$permission['settings']['banner'];
                $settingBank = !isset($permission['settings']['bank']) ? 0 : (int)$permission['settings']['bank'];
                $settingCurrency = !isset($permission['settings']['currency']) ? 0 : (int)$permission['settings']['currency'];
                $settingSeo = !isset($permission['settings']['seo']) ? 0 : (int)$permission['settings']['seo'];

                $otpList = !isset($permission['otp']['otp_list']) ? 0 : (int)$permission['otp']['otp_list'];
                $settingOtpLimit = !isset($permission['otp']['otp_limit']) ? 0 : (int)$permission['otp']['otp_limit'];
                $settingSms = !isset($permission['otp']['sms']) ? 0 : (int)$permission['otp']['sms'];

                $support = !isset($permission['support']['support']) ? 0 : (int)$permission['support']['support'];
                $anncList = !isset($permission['announcement']['announcement_list']) ? 0 : (int)$permission['announcement']['announcement_list'];
                $addAnnc = !isset($permission['announcement']['add_announcement']) ? 0 : (int)$permission['announcement']['add_announcement'];
                $editAnnc = !isset($permission['announcement']['edit_announcement']) ? 0 : (int)$permission['announcement']['edit_announcement'];
                $faq = !isset($permission['faq']['faq']) ? 0 : (int)$permission['faq']['faq'];

                $session = session();
                $user_data = [
                    'pfSettlement' => $pfSettlement,
                    'agent' => $agent,
                    'member' => $member,
                    'memberGroup' => $memberGroup,
                    'gameProvider' => $gameProvider,
                    'promoList' => $promoList,
                    'promoCate' => $promoCate,
                    'commission' => $commission,
                    'riskWithdrawal' => $riskWithdrawal,
                    'riskBannedIp' => $riskBannedIp,
                    'payPending' => $payPending,
                    'payHistory' => $payHistory,
                    'reportWinlose' => $reportWinlose,
                    'reportGameSummary' => $reportGameSummary,
                    'reportAgComm' => $reportAgComm,
                    'reportAgCommExp' => $reportAgCommExp,
                    'reportAffiliate' => $reportAffiliate,
                    'reportLossRebate' => $reportLossRebate,
                    'reportSelfLossRebate' => $reportSelfLossRebate,
                    'reportFortuneWheel' => $reportFortuneWheel,
                    'settingBankCard' => $settingBankCard,
                    'settingPaymentGateway' => $settingPaymentGateway,
                    'settingBanner' => $settingBanner,
                    'settingBank' => $settingBank,
                    'settingCurrency' => $settingCurrency,
                    'settingSeo' => $settingSeo,
                    'otpList' => $otpList,
                    'settingOtpLimit' => $settingOtpLimit,
                    'settingSms' => $settingSms,
                    'support' => $support,
                    'anncList' => $anncList,
                    'addAnnc' => $addAnnc,
                    'editAnnc' => $editAnnc,
                    'faq' => $faq,
                ];
                $session->set($user_data);
            else:
                $session = session();
                $res = $this->AuthModel->updateUserLogout([]);
                $session->destroy();
                clearstatcache();
                return redirect()->to(base_url());
            endif;
		endif;
        // End Check Permission

        /*
        * End Global
        */
    }

    public function checkDevice()
    {
        $device = $this->request->getUserAgent();
        $isMobile = $device->isMobile();
        $isBrowser = $device->isBrowser();
        $currentMobile = $device->getMobile();
		$currentPlatform = $device->getPlatform();
		$result = [
            'code' => 0,
			'isMobile' => $isMobile,
            'isBrowser' => $isBrowser,
            'mobile' => $currentMobile,
			'platform' => $currentPlatform
		];
        echo json_encode($result);
    }
}
