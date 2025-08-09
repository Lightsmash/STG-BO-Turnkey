<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('translate/{locale}', 'LangControl::translateLocale');
$routes->get('device/check', 'General::checkDevice');

$routes->get('/', 'General::index', ['filter' => 'noauth']);
$routes->get('kiosk-credit', 'General::index_transferKioskBalance', ['filter' => 'auth']);
$routes->get('dashboard', 'General::index_dashboard', ['filter' => 'auth']);
$routes->get('shareholders', 'General::index_shareholder', ['filter' => 'auth']);
$routes->get('downline-shareholders/(:any)', 'General::index_shareholder/$1', ['filter' => 'auth']);
$routes->get('agents', 'General::index_agent', ['filter' => 'auth']);
$routes->get('downline-agents/(:any)', 'General::index_agent/$1', ['filter' => 'auth']);
$routes->get('members', 'General::index_member', ['filter' => 'auth']);
$routes->get('transaction-history', 'General::index_transactionHistory', ['filter' => 'auth']);
$routes->get('user/bank-cards/(:any)', 'General::index_userBankCard/$1', ['filter' => 'auth']);
$routes->get('promotion-categories', 'General::index_promotionCategory', ['filter' => 'auth']);
$routes->get('promotions', 'General::index_promotion', ['filter' => 'auth']);
$routes->get('add-promotion', 'General::index_addPromotion', ['filter' => 'auth']);
$routes->get('modify-promotion/(:any)', 'General::index_modifyPromotion/$1', ['filter' => 'auth']);
$routes->get('score-log/(:any)', 'General::index_scoreLog/$1', ['filter' => 'auth']);
$routes->get('bet-log/(:any)', 'General::index_betLog/$1', ['filter' => 'auth']);
$routes->get('winlose-report', 'General::index_reportWinlose', ['filter' => 'auth']);
$routes->get('user/winlose-report/(:any)', 'General::index_reportWinlose/$1', ['filter' => 'auth']);
$routes->get('games-summary', 'General::index_reportGameSummary', ['filter' => 'auth']);
$routes->get('agent/pl-report', 'General::index_reportAgentPl', ['filter' => 'auth']);
$routes->get('agent/pl-lottery-report', 'General::index_reportAgentLotteryPl', ['filter' => 'auth']);
$routes->get('history/registration-free-chip', 'General::index_reportRegFreeChip', ['filter' => 'auth']);
$routes->get('history/exchange', 'General::index_reportExchange', ['filter' => 'auth']);
$routes->get('history/agent-comm', 'General::index_reportAgentComm', ['filter' => 'auth']);
$routes->get('history/agent-comm-expenses', 'General::index_reportAgentCommExpenses', ['filter' => 'auth']);
$routes->get('settings/bank-list', 'General::index_settingsBank', ['filter' => 'auth']);
$routes->get('game-providers', 'General::index_gameProvider', ['filter' => 'auth']);
$routes->get('settings/banner-list', 'General::index_settingsBanner', ['filter' => 'auth']);
$routes->get('settings/add-banner', 'General::index_settingsAddBanner', ['filter' => 'auth']);
$routes->get('banner-details/(:any)', 'General::index_settingsBannerDetail/$1', ['filter' => 'auth']);
$routes->get('commission/user-affiliate', 'General::index_commAffiliate', ['filter' => 'auth']);
$routes->get('commission/affiliate-percentage/(:any)', 'General::index_commAffiliateDetails/$1', ['filter' => 'auth']);
$routes->get('settings/company/deposit-bank-card', 'General::index_compDepositBankCard', ['filter' => 'auth']);
$routes->get('payment/pending-deposit', 'General::index_pendingDeposit', ['filter' => 'auth']);
$routes->get('payment/pending-withdrawal', 'General::index_pendingWithdrawal', ['filter' => 'auth']);
$routes->get('downline-members/(:any)', 'General::index_member/$1', ['filter' => 'auth']);
$routes->get('user/transaction-history/(:any)', 'General::index_transactionHistory/$1', ['filter' => 'auth']);
$routes->get('affiliate-downline/(:any)', 'General::index_affiliateMember/$1', ['filter' => 'auth']);
$routes->get('game-provider/(:any)/games', 'General::index_games/$1', ['filter' => 'auth']);
$routes->get('otp-checklist', 'General::index_otpCheckList', ['filter' => 'auth']);
$routes->get('announcements', 'General::index_announcement', ['filter' => 'auth']);
$routes->get('announcement-details/(:any)', 'General::index_settingsAnnouncementDetail/$1', ['filter' => 'auth']);
$routes->get('add-announcement', 'General::index_settingsAddAnnouncement', ['filter' => 'auth']);
$routes->get('sub-accounts', 'General::index_subAccount', ['filter' => 'auth']);
$routes->get('risk-control/withdrawal-control', 'General::index_riskControlWithdrawal', ['filter' => 'auth']);
$routes->get('risk-control/banned-ip', 'General::index_riskControlBannedIp', ['filter' => 'auth']);
$routes->get('faqs', 'General::index_faq', ['filter' => 'auth']);
$routes->get('add-faq', 'General::index_addFaq', ['filter' => 'auth']);
$routes->get('faq-details/(:any)', 'General::index_faqDetail/$1', ['filter' => 'auth']);
$routes->get('supports', 'General::index_support', ['filter' => 'auth']);
$routes->get('report-affiliate', 'General::index_reportAffiliate', ['filter' => 'auth']);
$routes->get('settings-seo', 'General::index_seo', ['filter' => 'auth']);
$routes->get('seo-details/(:any)', 'General::index_seoDetails/$1', ['filter' => 'auth']);
$routes->get('add-new-seo', 'General::index_addNewSeo', ['filter' => 'auth']);
$routes->get('statistics-report', 'General::index_reportStatistics', ['filter' => 'auth']);
$routes->get('user-statistics/(:any)', 'General::index_reportStatistics/$1', ['filter' => 'auth']);
$routes->get('commission/vip-ranking', 'General::index_commVip', ['filter' => 'auth']);
$routes->get('commission/daily-check-in', 'General::index_commCheckIn', ['filter' => 'auth']);
$routes->get('commission/add-check-in-campaign', 'General::index_commAddCheckIn', ['filter' => 'auth']);
$routes->get('check-in-campaign/(:any)', 'General::index_commModifyCheckIn/$1', ['filter' => 'auth']);
$routes->get('pt-agent/pl-report', 'General::index_reportPtAgentPl', ['filter' => 'auth']);
$routes->get('commission/register-free-chip', 'General::index_commRegFreeChip', ['filter' => 'auth']);
$routes->get('chat-rooms', 'General::index_liveChat', ['filter' => 'auth']);
$routes->get('user/user-search', 'General::index_userSearch2', ['filter' => 'auth']);
// $routes->get('user/user-search-2', 'General::index_userSearch2', ['filter' => 'auth']);
$routes->get('administrator-config', 'General::index_adminConfig', ['filter' => 'auth']);
$routes->get('bank-summary', 'General::index_reportBankSummary', ['filter' => 'auth']);
$routes->get('report/user-check-in', 'General::index_reportUserCheckIn', ['filter' => 'auth']);
$routes->get('adjustment-history', 'General::index_adjustmentHistory', ['filter' => 'auth']);
$routes->get('currency-performance', 'General::index_reportCurrencyPerformance', ['filter' => 'auth']);
$routes->get('settings-otp/otp-limit', 'General::index_otpLimit', ['filter' => 'auth']);
$routes->get('settings-otp/all-sms', 'General::index_otpSms', ['filter' => 'auth']);
$routes->get('settings-otp/all-whatsapp', 'General::index_otpWhatsapp', ['filter' => 'auth']);
$routes->get('settings/company/payment-gateway', 'General::index_paymentGateway', ['filter' => 'auth']);
$routes->get('settings/currency-conversion', 'General::index_settingsCurrency', ['filter' => 'auth']);
$routes->get('member-group', 'General::index_memberGroup', ['filter' => 'auth']);
$routes->get('commission/affiliate/loss-rebate', 'General::index_commAffiliateLossRebate', ['filter' => 'auth']);
$routes->get('commission/loss-rebate-percentage/(:any)', 'General::index_commAffiliateLossRebateDetails/$1', ['filter' => 'auth']);
$routes->get('commission/self-loss-rebate', 'General::index_commSelfLossRebate', ['filter' => 'auth']);
$routes->get('report/loss-rebate', 'General::index_reportAffiliateLossRebate', ['filter' => 'auth']);
$routes->get('report/self-loss-rebate', 'General::index_reportSelfLossRebate', ['filter' => 'auth']);
$routes->get('rewards/fortune-wheel', 'General::index_fortuneWheel', ['filter' => 'auth']);
$routes->get('rewards/add-fortune-wheel-campaign', 'General::index_commAddFortuneWheel', ['filter' => 'auth']);
$routes->get('fortune-wheel-campaign/(:any)', 'General::index_commModifyFortuneWheel/$1', ['filter' => 'auth']);
$routes->get('report/fortune-wheel', 'General::index_reportFortuneWheel', ['filter' => 'auth']);
$routes->get('shareholder/my-account', 'General::index_shareholderMyAccount', ['filter' => 'auth']);

// Auth
$routes->resource('AuthControl');
$routes->post('user-login', 'AuthControl::userLogin', ['filter' => 'noauth']);
$routes->get('user-logout', 'AuthControl::userLogout');
$routes->post('user/change-password', 'AuthControl::changePassword', ['filter' => 'auth']);
// End Auth

// User
$routes->resource('UserControl');
$routes->get('admin/kiosk-balance', 'UserControl::getAdminBalance', ['filter' => 'auth']);
$routes->post('admin/kiosk-balance/transfer-in-out', 'UserControl::transferAdminBalance', ['filter' => 'auth']);

$routes->post('list-shareholder-pagination', 'UserControl::shareholderListWithPagination', ['filter' => 'auth']);
$routes->post('list-shareholder-pagination2', 'UserControl::shareholderListWithPagination2', ['filter' => 'auth']);
$routes->post('list-agent-pagination', 'UserControl::agentListWithPagination', ['filter' => 'auth']);
$routes->post('list-agent-pagination2', 'UserControl::agentListWithPagination2', ['filter' => 'auth']);
$routes->post('list-member-pagination', 'UserControl::memberListWithPagination', ['filter' => 'auth']);
$routes->post('list-member-pagination2', 'UserControl::memberListWithPagination2', ['filter' => 'auth']);
$routes->post('list-downline-member-pagination', 'UserControl::memberDownlineListWithPagination', ['filter' => 'auth']);

$routes->post('get-user', 'UserControl::getUserProfile', ['filter' => 'auth']);
$routes->post('user-profile/modify', 'UserControl::modifyUserProfile', ['filter' => 'auth']);
$routes->post('user-password/modify', 'UserControl::modifyUserPassword', ['filter' => 'auth']);
$routes->post('user-status/modify', 'UserControl::modifyUserStatus', ['filter' => 'auth']);
$routes->post('user-pin/modify', 'UserControl::modifyUserPin', ['filter' => 'auth']);

$routes->post('user/add-member', 'UserControl::addMember', ['filter' => 'auth']);
$routes->post('user/add-agent', 'UserControl::addAgent', ['filter' => 'auth']);
$routes->post('user/add-shareholder', 'UserControl::addShareholder', ['filter' => 'auth']);

$routes->post('list/user-search', 'UserControl::userSearch', ['filter' => 'auth']);
$routes->post('list/user-search-2', 'UserControl::userSearch2', ['filter' => 'auth']);

$routes->post('list-sub-account-pagination', 'UserControl::subAccountListWithPagination', ['filter' => 'auth']);
$routes->post('get-subacc', 'UserControl::getSubAccount', ['filter' => 'auth']);
$routes->post('add-sub-account', 'UserControl::addSubAccount', ['filter' => 'auth']);
$routes->post('sub-account/update-status', 'UserControl::modifySubAccStatus', ['filter' => 'auth']);
$routes->post('sub-account/modify-profile', 'UserControl::modifySubAcc', ['filter' => 'auth']);

$routes->post('user/modify-permission', 'UserControl::modifyUserPermission', ['filter' => 'auth']);

$routes->post('get-user-settings', 'UserControl::getUserSettings', ['filter' => 'auth']);
$routes->post('user-settings/modify-deposit-minmax', 'UserControl::modifyUserMinMaxDeposit', ['filter' => 'auth']);
$routes->post('user-settings/modify-withdrawal-minmax', 'UserControl::modifyUserMinMaxWithdrawal', ['filter' => 'auth']);
$routes->post('user-settings/modify-allow-deposit', 'UserControl::modifyUserSettingsDeposit', ['filter' => 'auth']);
$routes->post('user-settings/modify-allow-withdrawal', 'UserControl::modifyUserSettingsWithdrawal', ['filter' => 'auth']);
$routes->post('user-settings/modify-allow-transfer', 'UserControl::modifyUserSettingsTransfer', ['filter' => 'auth']);
$routes->post('user-settings/modify-allow-convert', 'UserControl::modifyUserSettingsConvert', ['filter' => 'auth']);
$routes->post('user-settings/modify-allow-commission', 'UserControl::modifyUserSettingsCommission', ['filter' => 'auth']);
$routes->post('user-settings/modify-allow-game-provider', 'UserControl::modifyUserSettingsGameProvider', ['filter' => 'auth']);

$routes->post('user-settings/modify-shop-mode', 'UserControl::modifyUserSettingsShopMode', ['filter' => 'auth']);
$routes->post('user-settings/modify-off-announcement', 'UserControl::modifyUserSettingsAnnouncement', ['filter' => 'auth']);
// End User

// Balance
$routes->resource('BalanceControl');
$routes->get('notification/pending-transactions', 'BalanceControl::newOrderNotification', ['filter' => 'auth']);

$routes->post('list-transaction-history', 'BalanceControl::historyWithPagination', ['filter' => 'auth']);
$routes->post('list-adjustment-history', 'BalanceControl::adjustmentListWithPagination', ['filter' => 'auth']);
$routes->post('set-score', 'BalanceControl::setScore', ['filter' => 'auth']);

$routes->post('list/pending-deposits', 'BalanceControl::pendingDepositWithPagination', ['filter' => 'auth']);
$routes->post('pending-deposits/audit', 'BalanceControl::auditDeposit', ['filter' => 'auth']);
$routes->post('pending-deposit/audit-promotion', 'BalanceControl::auditDepositPromotion', ['filter' => 'auth']);

$routes->post('list/pending-withdrawals', 'BalanceControl::pendingWithdrawalWithPagination', ['filter' => 'auth']);
$routes->post('pending-withdrawals/audit', 'BalanceControl::auditWithdrawal', ['filter' => 'auth']);

$routes->post('user-turnover/reset', 'BalanceControl::resetUserTurnoverByUserId', ['filter' => 'auth']);

$routes->post('user/game-provider/game-deposit', 'BalanceControl::gameBalanceDeposit', ['filter' => 'auth']);
$routes->post('user/game-provider/game-withdrawal', 'BalanceControl::gameBalanceWithdrawal', ['filter' => 'auth']);

$routes->post('set-manual-deposit', 'BalanceControl::setManualDeposit', ['filter' => 'auth']);
$routes->post('set-manual-withdrawal', 'BalanceControl::setManualWithdrawal', ['filter' => 'auth']);

$routes->post('set-free-score', 'BalanceControl::setFreeScore', ['filter' => 'auth']);
$routes->post('set-promotion', 'BalanceControl::setPromotion', ['filter' => 'auth']);

$routes->post('handle-deposit', 'BalanceControl::handleDeposit', ['filter' => 'auth']);
$routes->post('handle-withdrawal', 'BalanceControl::handleWithdrawal', ['filter' => 'auth']);

$routes->post('list-report/currrency-performance', 'BalanceControl::reportCurrencyPerformance', ['filter' => 'auth']);
$routes->post('list-report/user-performance', 'BalanceControl::reportUserPerformance', ['filter' => 'auth']);
// End Balance

// Shares
$routes->resource('SharesControl');
$routes->post('get-shares', 'SharesControl::getUserShares', ['filter' => 'auth']);
$routes->post('user-shares/modify', 'SharesControl::modifyUserShares', ['filter' => 'auth']);
$routes->post('list-report/agent-pl', 'SharesControl::agentPlReportWithPagination', ['filter' => 'auth']);
$routes->post('list-report/agent-lottery-pl', 'SharesControl::agentLotteryPlReportWithPagination', ['filter' => 'auth']);

$routes->post('list-report/pt-agent-pl', 'SharesControl::ptAgentPlReportWithPagination', ['filter' => 'auth']);
// End Shares

// Bank Card
$routes->resource('BankcardControl');
$routes->get('user/list-raw-withdrawal-bank-card/(:any)', 'BankcardControl::rawUserWithdrawalBankCardList/$1', ['filter' => 'auth']);
$routes->post('user/list-bank-card-pagination', 'BankcardControl::getUserAllBankCards', ['filter' => 'auth']);
$routes->post('user/bank-card/modify-status', 'BankcardControl::modifyBankCardStatus', ['filter' => 'auth']);

$routes->get('company/list-raw-deposit-bank-card', 'BankcardControl::rawCompDepositBankCardList', ['filter' => 'auth']);
$routes->post('company/list-deposit-bank-card', 'BankcardControl::compDepositBankCardList', ['filter' => 'auth']);
$routes->post('company/get-deposit-bank-card', 'BankcardControl::getCompDepositBankCard', ['filter' => 'auth']);
$routes->post('company/deposit-bank-card/modify-status', 'BankcardControl::modifyCompDepositBankCardStatus', ['filter' => 'auth']);
$routes->post('company/deposit-bank-card/modify', 'BankcardControl::modifyCompDepositBankCard', ['filter' => 'auth']);
$routes->post('company/new-deposit-bank-card', 'BankcardControl::addCompDepositBankCard', ['filter' => 'auth']);
$routes->post('company/deposit-bank-card/remove-qr', 'BankcardControl::removeCompDepositBankCardQr', ['filter' => 'auth']);

$routes->get('company/list-raw-withdrawal-bank-card', 'BankcardControl::rawCompWithdrawalBankCardList', ['filter' => 'auth']);
$routes->post('company/list-withdrawal-bank-card', 'BankcardControl::compWithdrawalBankCardList', ['filter' => 'auth']);
$routes->post('company/get-withdrawal-bank-card', 'BankcardControl::getCompWithdrawalBankCard', ['filter' => 'auth']);
$routes->post('company/withdrawal-bank-card/modify-status', 'BankcardControl::modifyCompWithdrawalBankCardStatus', ['filter' => 'auth']);
$routes->post('company/withdrawal-bank-card/modify', 'BankcardControl::modifyCompWithdrawalBankCard', ['filter' => 'auth']);
$routes->post('company/new-withdrawal-bank-card', 'BankcardControl::addCompWithdrawalBankCard', ['filter' => 'auth']);

$routes->post('company/list-deposit-crypto-wallet', 'BankcardControl::compDepositCryptoWalletList', ['filter' => 'auth']);
$routes->post('company/new-deposit-crypto-wallet', 'BankcardControl::addCompDepositCryptoWallet', ['filter' => 'auth']);
$routes->post('company/deposit-crypto-wallet/modify', 'BankcardControl::modifyCompDepositCryptoWallet', ['filter' => 'auth']);

$routes->post('company/list-withdrawal-crypto-wallet', 'BankcardControl::compWithdrawalCryptoWalletList', ['filter' => 'auth']);
$routes->post('company/new-withdrawal-crypto-wallet', 'BankcardControl::addCompWithdrawalCryptoWallet', ['filter' => 'auth']);
$routes->post('company/withdrawal-crypto-wallet/modify-status', 'BankcardControl::modifyCompWithdrawalWalletStatus', ['filter' => 'auth']);
$routes->post('company/withdrawal-crypto-wallet/modify', 'BankcardControl::modifyCompWithdrawalCryptoWallet', ['filter' => 'auth']);

$routes->post('company/list-bank-summary', 'BankcardControl::bankSummaryWithPagination', ['filter' => 'auth']);
$routes->post('company/list-custom-bank-summary', 'BankcardControl::customBankSummaryWithPagination', ['filter' => 'auth']);
$routes->post('company/bank-summary/set-start-balance', 'BankcardControl::setStartBalance', ['filter' => 'auth']);
// End Bank Card

// Promotion
$routes->resource('PromotionControl');
$routes->get('list-promotion-category', 'PromotionControl::promotionCategoryListInRaw', ['filter' => 'auth']);
$routes->post('list-promotion-category-pagination', 'PromotionControl::promotionCategoryListWithPagination', ['filter' => 'auth']);
$routes->post('get-promotion-category', 'PromotionControl::getPromotionCategory', ['filter' => 'auth']);
$routes->post('promotion-category/add', 'PromotionControl::addPromotionCategory', ['filter' => 'auth']);
$routes->post('promotion-category/modify', 'PromotionControl::modifyPromotionCategory', ['filter' => 'auth']);
$routes->post('promotion-category/modify-status', 'PromotionControl::modifyPromotionCategoryStatus', ['filter' => 'auth']);

$routes->get('list-raw/promotions', 'PromotionControl::rawPromotionList', ['filter' => 'auth']);
$routes->post('list-promotion-pagination', 'PromotionControl::promotionListWithPagination', ['filter' => 'auth']);
$routes->post('get-promotion', 'PromotionControl::getPromotion', ['filter' => 'auth']);
$routes->post('add-promotion', 'PromotionControl::addPromotion', ['filter' => 'auth']);
$routes->post('promotion/modify', 'PromotionControl::modifyPromotion', ['filter' => 'auth']);
$routes->post('promotion/modify-banner', 'PromotionControl::modifyPromotionBanner', ['filter' => 'auth']);
$routes->post('promotion/modify-status', 'PromotionControl::modifyPromoStatus', ['filter' => 'auth']);

$routes->post('list/user-promotion', 'PromotionControl::userClaimedPromotions', ['filter' => 'auth']);
// End Promotion

// Affiliate
$routes->resource('AffiliateControl');
$routes->get('list/user-affiliate', 'AffiliateControl::affiliateListWithPagination', ['filter' => 'auth']);
$routes->get('list/affiliate-percentage/(:any)/(:any)', 'AffiliateControl::affiliatePercentageList/$1/$2', ['filter' => 'auth']);
$routes->post('user-affiliate/set-effective-days', 'AffiliateControl::setAffiliateEffectiveDays', ['filter' => 'auth']);
$routes->post('user-affiliate/set-percentage', 'AffiliateControl::setAffiliatePercentage', ['filter' => 'auth']);
$routes->post('user-affiliate/add-level', 'AffiliateControl::addAffiliateLevel', ['filter' => 'auth']);

$routes->post('list/affiliate-downline', 'AffiliateControl::affiliateDownlineListWithPagination', ['filter' => 'auth']);

$routes->post('list/report-affiliate', 'AffiliateControl::reportAffiliateWithPagination', ['filter' => 'auth']);
// End Affiliate

// Vip
$routes->resource('VipControl');
$routes->get('list/vip-ranking', 'VipControl::vipListWithPagination', ['filter' => 'auth']);
$routes->post('vip-ranking/modify-vip', 'VipControl::setVipSettings', ['filter' => 'auth']);
$routes->post('vip-ranking/add-vip-level', 'VipControl::addVipLevel', ['filter' => 'auth']);

$routes->get('list/vip-level', 'VipControl::rawVipLevelList', ['filter' => 'auth']);
// End Vip

// Daily Check-In
$routes->resource('CheckinControl');
$routes->post('list/daily-check-in', 'CheckinControl::checkInListWithPagination', ['filter' => 'auth']);
$routes->post('get-checkin-campaign', 'CheckinControl::getCheckIn', ['filter' => 'auth']);
$routes->post('check-in/modify-status', 'CheckinControl::modifyCheckInStatus', ['filter' => 'auth']);
$routes->post('check-in/add-new', 'CheckinControl::addNewCheckIn', ['filter' => 'auth']);
$routes->post('check-in/modify-campaign', 'CheckinControl::modifyCheckIn', ['filter' => 'auth']);

$routes->post('list/user-check-in', 'CheckinControl::userCheckInListWithPagination', ['filter' => 'auth']);
// End Daily Check-In

// Loss Rebate
$routes->resource('LossrebateControl');
$routes->get('list/affiliate-loss-rebate', 'LossrebateControl::lossRebateListWithPagination', ['filter' => 'auth']);
$routes->get('list/affiliate-loss-rebate-percentage/(:any)/(:any)', 'LossrebateControl::affiliateLossRebatePercentageList/$1/$2', ['filter' => 'auth']);
$routes->post('affiliate-loss-rebate/set-settings', 'LossrebateControl::setAffiliateLossRebateSettings', ['filter' => 'auth']);
$routes->post('affiliate-loss-rebate/add-level', 'LossrebateControl::addAffiliateLossRebateLevel', ['filter' => 'auth']);
$routes->post('affiliate-loss-rebate/set-percentage', 'LossrebateControl::setAffiliateLossRebatePercentage', ['filter' => 'auth']);

$routes->post('list/report-loss-rebate', 'LossrebateControl::reportAffiliateLossRebateWithPagination', ['filter' => 'auth']);
// End Loss Rebate

// Self Loss Rebate
$routes->resource('SelflossrebateControl');
$routes->get('list/self-loss-rebate', 'SelflossrebateControl::selfLossRebateList', ['filter' => 'auth']);
$routes->post('self-loss-rebate/set-settings', 'SelflossrebateControl::modifySelfLossRebate', ['filter' => 'auth']);

$routes->post('list/report-self-loss-rebate', 'SelflossrebateControl::reportSelfLossRebateWithPagination', ['filter' => 'auth']);
// End Self Loss Rebate

// Game Provider
$routes->resource('GameproviderControl');
$routes->post('list/game-providers', 'GameproviderControl::gameProviderListWithPagination', ['filter' => 'auth']);
$routes->post('game-provider/update-status', 'GameproviderControl::modifyGameProviderStatus', ['filter' => 'auth']);
$routes->post('game-provider/modify', 'GameproviderControl::modifyGameProvider', ['filter' => 'auth']);

$routes->post('list-log/game-score', 'GameproviderControl::scoreLogWithPagination', ['filter' => 'auth']);
$routes->post('list-log/betting', 'GameproviderControl::betLogWithPagination', ['filter' => 'auth']);
$routes->post('list-report/winlose', 'GameproviderControl::winloseReportWithPagination', ['filter' => 'auth']);
$routes->post('list-report/games-summary', 'GameproviderControl::gamesSummaryWithPagination', ['filter' => 'auth']);

$routes->post('list-user/game-accounts', 'GameproviderControl::userGameAccounts', ['filter' => 'auth']);
$routes->post('user-game/check-balance', 'GameproviderControl::checkUserGameAccountBalance', ['filter' => 'auth']);
// End Game Provider

// Game
$routes->resource('GameControl');
$routes->post('list-provider/games', 'GameControl::gameListWithPagination', ['filter' => 'auth']);
$routes->post('get-game', 'GameControl::getGame', ['filter' => 'auth']);
$routes->post('games/update-status', 'GameControl::modifyGameStatus', ['filter' => 'auth']);
$routes->post('games/modify', 'GameControl::modifyGame', ['filter' => 'auth']);
// End Game

// Registration FeeChip
$routes->resource('RegfreechipControl');
$routes->post('list-history/registration-freechip', 'RegfreechipControl::regFreeChipReportWithPagination', ['filter' => 'auth']);

$routes->get('list-providers/registration-free-chip', 'RegfreechipControl::regFreeChipProviderList', ['filter' => 'auth']);
$routes->post('register-free-chip/modify-chip', 'RegfreechipControl::modifyRegFreeChipAmount', ['filter' => 'auth']);
$routes->post('register-free-chip/modify-max-withdrawal', 'RegfreechipControl::modifyRegFreeChipMaxWithdrawal', ['filter' => 'auth']);
$routes->post('register-free-chip/modify-providers', 'RegfreechipControl::modifyRegFreeChipProviders', ['filter' => 'auth']);
// End Registration FeeChip

// Exchange
$routes->resource('ExchangeControl');
$routes->post('list-history/exchange', 'ExchangeControl::exchangeReportWithPagination', ['filter' => 'auth']);
// End Exchange

// Agent Comm
$routes->resource('AgentcommControl');
$routes->post('list-history/agent-commission', 'AgentcommControl::agentCommReportWithPagination', ['filter' => 'auth']);
$routes->post('list-history/agent-commission-expenses', 'AgentcommControl::agentCommExpensesReportWithPagination', ['filter' => 'auth']);
// End Agent Comm

// Payment Provider
$routes->resource('PaymentproviderControl');
$routes->get('list-raw/all-banks', 'PaymentproviderControl::rawBankList', ['filter' => 'auth']);
$routes->post('list/all-banks', 'PaymentproviderControl::bankListWithPagination', ['filter' => 'auth']);
$routes->post('get-bank', 'PaymentproviderControl::getBank', ['filter' => 'auth']);
$routes->post('bank/modify-status', 'PaymentproviderControl::modifyBankStatus', ['filter' => 'auth']);
$routes->post('bank/modify', 'PaymentproviderControl::modifyBank', ['filter' => 'auth']);
$routes->post('add-bank', 'PaymentproviderControl::addBank', ['filter' => 'auth']);

$routes->get('list/all-payment-gateway', 'PaymentproviderControl::paymentGatewayListWithPagination', ['filter' => 'auth']);
$routes->post('get-payment-gateway', 'PaymentproviderControl::getPaymentGateway', ['filter' => 'auth']);
$routes->post('payment-gateway/modify-status', 'PaymentproviderControl::modifyPaymentGatewayStatus', ['filter' => 'auth']);
$routes->post('payment-gateway/modify', 'PaymentproviderControl::modifyPaymentGateway', ['filter' => 'auth']);

$routes->post('payment-gateway/modify-paygpt', 'PaymentproviderControl::modifyPayGPT', ['filter' => 'auth']);
$routes->post('payment-gateway/modify-directpay', 'PaymentproviderControl::modifyDirectPay', ['filter' => 'auth']);
$routes->post('payment-gateway/modify-tngpin', 'PaymentproviderControl::modifyTngPin', ['filter' => 'auth']);
$routes->post('payment-gateway/modify-pe', 'PaymentproviderControl::modifyPe', ['filter' => 'auth']);
$routes->post('payment-gateway/modify-vpay', 'PaymentproviderControl::modifyVPay', ['filter' => 'auth']);
$routes->post('payment-gateway/modify-superpay', 'PaymentproviderControl::modifySuperPay', ['filter' => 'auth']);
$routes->post('payment-gateway/modify-paybyte', 'PaymentproviderControl::modifyPayByte', ['filter' => 'auth']);
$routes->post('payment-gateway/modify-agxgpay', 'PaymentproviderControl::modifyAgxgPay', ['filter' => 'auth']);
$routes->post('payment-gateway/modify-slpay', 'PaymentproviderControl::modifySLPay', ['filter' => 'auth']);
$routes->post('payment-gateway/modify-ecpay', 'PaymentproviderControl::modifyECPay', ['filter' => 'auth']);
$routes->post('payment-gateway/modify-direpay', 'PaymentproviderControl::modifyDirePay', ['filter' => 'auth']);
// End Payment Provider

// Risk Control
$routes->resource('RiskControl');
$routes->get('list/risk-withdrawal', 'RiskControl::withdrawalList', ['filter' => 'auth']);
$routes->post('risk/withdrawal-limit/modify', 'RiskControl::modifyWithdrawalLimit', ['filter' => 'auth']);

$routes->post('list/risk-bannedip', 'RiskControl::bannedIpListWithPagination', ['filter' => 'auth']);
$routes->post('risk/get-banned_ip', 'RiskControl::getBannedIp', ['filter' => 'auth']);
$routes->post('risk/banned_ip/add', 'RiskControl::addBannedIp', ['filter' => 'auth']);
$routes->post('risk/banned_ip/modify', 'RiskControl::modifyBannedIp', ['filter' => 'auth']);
// End Risk Control

// Banner
$routes->resource('BannerControl');
$routes->post('list/all-banners', 'BannerControl::bannerListWithPagination', ['filter' => 'auth']);
$routes->post('get-banner', 'BannerControl::getBanner', ['filter' => 'auth']);
$routes->post('banner/modify-status', 'BannerControl::modifyBannerStatus', ['filter' => 'auth']);
// End Banner

// Announcement
$routes->resource('AnnouncementControl');
$routes->post('list/all-announcements', 'AnnouncementControl::announcementListWithPagination', ['filter' => 'auth']);
$routes->post('get-announcement', 'AnnouncementControl::getAnnouncement', ['filter' => 'auth']);
$routes->post('announcement/modify-status', 'AnnouncementControl::modifyAnnouncementStatus', ['filter' => 'auth']);

$routes->post('announcement/add-popup-announcement', 'AnnouncementControl::addPopUpAnnouncement', ['filter' => 'auth']);
$routes->post('announcement/modify-popup-announcement', 'AnnouncementControl::modifyPopUpAnnouncement', ['filter' => 'auth']);
// End Announcement

// OTP
$routes->resource('OtpControl');
$routes->post('list/otp-checklist', 'OtpControl::otpListWithPagination', ['filter' => 'auth']);

$routes->get('system-config/get-otp-types', 'OtpControl::systemOtpTypesList', ['filter' => 'auth']);
$routes->get('system-config/list/get-otp-limit', 'OtpControl::systemOtpLimitList', ['filter' => 'auth']);
$routes->post('system-config/modify-otp-limit', 'OtpControl::modifySystemOtpLimit', ['filter' => 'auth']);

$routes->get('user-otp/get-limit', 'OtpControl::userOtpLimit', ['filter' => 'auth']);
$routes->post('user-otp/modify-limit', 'OtpControl::modifyUserOtpLimit', ['filter' => 'auth']);

$routes->post('user-otp/reset-limit', 'OtpControl::resetUserOtpLimit', ['filter' => 'auth']);
// End OTP

// FAQ
$routes->resource('FaqControl');
$routes->post('list-faqs', 'FaqControl::faqListWithPagination', ['filter' => 'auth']);
$routes->post('get-faq', 'FaqControl::getFaq', ['filter' => 'auth']);
$routes->post('faq/add-new', 'FaqControl::addFaq', ['filter' => 'auth']);
$routes->post('faq/modify-status', 'FaqControl::modifyFaqStatus', ['filter' => 'auth']);
$routes->post('modify-faq', 'FaqControl::modifyFaq', ['filter' => 'auth']);
$routes->post('delete-faq', 'FaqControl::deleteFaq', ['filter' => 'auth']);
// End FAQ

// Support
$routes->resource('SupportControl');
$routes->get('list/social-links', 'SupportControl::socialList', ['filter' => 'auth']);
$routes->post('support/set-social-channel', 'SupportControl::setSocialLink', ['filter' => 'auth']);
// End Support

// Common
$routes->resource('CommonControl');
$routes->get('list-types/banks', 'CommonControl::getBanks', ['filter' => 'auth']);
$routes->get('list-types/transaction', 'CommonControl::getTransactionTypes', ['filter' => 'auth']);
$routes->get('list-types/payment', 'CommonControl::getPaymentTypes', ['filter' => 'auth']);
$routes->get('list-types/adjustment', 'CommonControl::getAdjustmentTypes', ['filter' => 'auth']);
$routes->get('list-types/wallet', 'CommonControl::getWalletTypes', ['filter' => 'auth']);
$routes->get('list-types/game-category', 'CommonControl::getGameCategories', ['filter' => 'auth']);
$routes->get('list-types/game-providers', 'CommonControl::getGameProviders', ['filter' => 'auth']);
$routes->get('list-types/network-coins', 'CommonControl::getNetworkCoins', ['filter' => 'auth']);
$routes->get('list-types/global-currencies', 'CommonControl::getGlobalCurrencies', ['filter' => 'auth']);
$routes->get('list-types/available-currencies', 'CommonControl::getAvailableCurrencies', ['filter' => 'auth']);

$routes->get('list-types/country-code', 'CommonControl::getCountryCode', ['filter' => 'auth']);
// End Common

// Overview
$routes->resource('OverviewControl');
$routes->post('list/dashboard-overview', 'OverviewControl::getDashboard', ['filter' => 'auth']);
$routes->post('list/statistic', 'OverviewControl::getStatistic', ['filter' => 'auth']);
// End Overview

// SEO
$routes->resource('SeoControl');
$routes->post('list-seo', 'SeoControl::seoListWithPagination', ['filter' => 'auth']);
$routes->post('get-seo', 'SeoControl::getSeo', ['filter' => 'auth']);
$routes->post('seo/add-new', 'SeoControl::addSeo', ['filter' => 'auth']);
$routes->post('seo/modify-status', 'SeoControl::modifySeoStatus', ['filter' => 'auth']);
$routes->post('seo/modify', 'SeoControl::modifySeo', ['filter' => 'auth']);

$routes->post('seo-trace-code/modify-google', 'SeoControl::modifyGoogleTraceCode', ['filter' => 'auth']);
$routes->post('seo-trace-code/modify-pixel', 'SeoControl::modifyPixelTraceCode', ['filter' => 'auth']);
// End SEO

// Settlement
$routes->resource('SettlementControl');
$routes->post('settlement/run-pf-profit', 'SettlementControl::createSettlement', ['filter' => 'auth']);
// End Settlement

// Admin Config
$routes->resource('AdminconfigControl');
$routes->get('get-admin-config', 'AdminconfigControl::adminConfigList', ['filter' => 'auth']);
$routes->post('admin-config/deposit-receipt-required/modify-status', 'AdminconfigControl::modifyDepositReceiptRequiredStatus', ['filter' => 'auth']);
$routes->post('admin-config/force-add-bank-account/modify-status', 'AdminconfigControl::modifyForceAddBankAccountStatus', ['filter' => 'auth']);
$routes->post('admin-config/use-crypto-wallet/modify-status', 'AdminconfigControl::modifyCryptoWalletStatus', ['filter' => 'auth']);
$routes->post('admin-config/use-fortune-wheel/modify-status', 'AdminconfigControl::modifyFortuneWheelStatus', ['filter' => 'auth']);
$routes->post('admin-config/register-otp-required/modify-status', 'AdminconfigControl::modifyRegOtpRequireStatus', ['filter' => 'auth']);
$routes->post('admin-config/forgot-password-username/modify-status', 'AdminconfigControl::modifyForgotPassUsernameStatus', ['filter' => 'auth']);
$routes->post('admin-config/withdrawal-pin/modify-status', 'AdminconfigControl::modifyWithdrawalPinStatus', ['filter' => 'auth']);
$routes->post('admin-config/bank-holder-match-full-name/modify-status', 'AdminconfigControl::modifyBankAccNameMatchFullNameStatus', ['filter' => 'auth']);
$routes->post('admin-config/bank-bsb-payid/modify-status', 'AdminconfigControl::modifyBankBSNPayIdStatus', ['filter' => 'auth']);
$routes->post('admin-config/bank-transfer-deposit/modify-status', 'AdminconfigControl::modifyBankDepositStatus', ['filter' => 'auth']);
$routes->post('admin-config/payment-gateway-deposit/modify-status', 'AdminconfigControl::modifyPaymentGatewayDepositStatus', ['filter' => 'auth']);
$routes->post('admin-config/bank-transfer-withdrawal/modify-status', 'AdminconfigControl::modifyBankWithdrawalStatus', ['filter' => 'auth']);
$routes->post('admin-config/ewallet-withdrawal/modify-status', 'AdminconfigControl::modifyeWalletWithdrawalStatus', ['filter' => 'auth']);
$routes->post('admin-config/deposit-without-turnover/modify-status', 'AdminconfigControl::modifyeDepNoTurnoverStatus', ['filter' => 'auth']);

$routes->get('system-config/get-withdrawal-limit', 'AdminconfigControl::systemWithdrawalList', ['filter' => 'auth']);
$routes->post('system-config/modify-withdrawal-limit', 'AdminconfigControl::modifySystemWithdrawalLimit', ['filter' => 'auth']);

$routes->post('system-config/modify-wallet-settings-status', 'AdminconfigControl::modifyLotteryWalletStatus', ['filter' => 'auth']);
$routes->get('system-config/get-wallet-settings', 'AdminconfigControl::walletSettingList', ['filter' => 'auth']);
$routes->post('system-config/wallet-settings/update', 'AdminconfigControl::modifyWalletSetting', ['filter' => 'auth']);
$routes->post('system-config/wallet-settings/delete', 'AdminconfigControl::delWalletSetting', ['filter' => 'auth']);

$routes->post('system-config/upline-commission/modify-lottery-commission', 'AdminconfigControl::modifyUplineLottoCommAndLottoWallet', ['filter' => 'auth']);
// End Admin Config

// SMS
$routes->resource('SmsControl');
$routes->get('list-sms-types', 'SmsControl::smsTypesList', ['filter' => 'auth']);
$routes->get('list-sms', 'SmsControl::smsList', ['filter' => 'auth']);
$routes->post('sms/add-channel', 'SmsControl::addChannel', ['filter' => 'auth']);
$routes->post('sms/get-channel', 'SmsControl::getSmsChannel', ['filter' => 'auth']);
$routes->post('sms/modify-channel', 'SmsControl::modifyChannel', ['filter' => 'auth']);
$routes->post('sms/set-default-channel', 'SmsControl::modifyDefaultChannel', ['filter' => 'auth']);

$routes->get('sms/check-balance', 'SmsControl::getSmsBalance', ['filter' => 'auth']);
// End SMS

// Currency
$routes->resource('CurrencyControl');
$routes->post('list-currency-conversion', 'CurrencyControl::currencyWithPagination', ['filter' => 'auth']);
$routes->post('currency-conversion/get-currency', 'CurrencyControl::getCurrency', ['filter' => 'auth']);
$routes->post('currency-conversion/add-currency', 'CurrencyControl::addCurrency', ['filter' => 'auth']);
$routes->post('currency-conversion/modify-currency', 'CurrencyControl::modifyCurrency', ['filter' => 'auth']);
// End Currency

// Member Group
$routes->resource('MembergroupControl');
$routes->get('list-raw/member-group', 'MembergroupControl::rawMemberGroupList', ['filter' => 'auth']);
$routes->post('list-member-group', 'MembergroupControl::memberGroupListWithPagination', ['filter' => 'auth']);
$routes->post('get-member-group', 'MembergroupControl::getMemberGroup', ['filter' => 'auth']);
$routes->post('user/member-group/add', 'MembergroupControl::addMemberGroup', ['filter' => 'auth']);
$routes->post('user/member-group/modify', 'MembergroupControl::modifyMemberGroup', ['filter' => 'auth']);

$routes->post('user/member-group/join-group', 'MembergroupControl::joinMemberGroup', ['filter' => 'auth']);
$routes->post('user/member-group/leave-group', 'MembergroupControl::leaveMemberGroup', ['filter' => 'auth']);
// End Member Group

// LiveChat
$routes->resource('LivechatControl');
$routes->post('list/all-chats', 'LivechatControl::chatListWithPagination', ['filter' => 'auth']);
$routes->post('get-chat', 'LivechatControl::getChat', ['filter' => 'auth']);
$routes->post('live-chat/send-message', 'LivechatControl::sendNewMessage', ['filter' => 'auth']);
// End LiveChat

// Fortune Wheel
$routes->resource('FortunewheelControl');
$routes->post('list/fortune-wheel', 'FortunewheelControl::fortuneWheelListWithPagination', ['filter' => 'auth']);
$routes->post('get-fortune-wheel-campaign', 'FortunewheelControl::getFortuneWheel', ['filter' => 'auth']);
$routes->post('fortune-wheel/modify-status', 'FortunewheelControl::modifyFortuneWheelStatus', ['filter' => 'auth']);
$routes->post('fortune-wheel/add-new', 'FortunewheelControl::addNewFortuneWheel', ['filter' => 'auth']);
$routes->post('fortune-wheel/modify-campaign', 'FortunewheelControl::modifyFortuneWheel', ['filter' => 'auth']);

$routes->post('list/report-fortune-wheel', 'FortunewheelControl::reportFortuneWheelWithPagination', ['filter' => 'auth']);
// End Fortune Wheel