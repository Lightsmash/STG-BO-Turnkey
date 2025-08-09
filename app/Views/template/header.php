<header class="navbar sticky-top navbar-expand-lg bg-white flex-md-nowrap p-0 shadow-sm">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('dashboard');?>';"><?=$_ENV['company'];?></a>

    <ul class="navbar-nav flex-row me-auto">
        <li class="nav-item">
            <a class="d-block text-decoration-none text-uppercase ms-xl-3 ms-lg-3 ms-md-3 ms-1 me-2 d-flex align-items-center" href="javascript:void(0);" onclick="kioskBalance();">
                <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" data-name="Layer 1" viewBox="0 0 24 24" fill="#299a0b" width="16" height="16" class="me-1"><path d="M12,0C5.383,0,0,5.383,0,12c.603,15.898,23.4,15.894,24,0,0-6.617-5.383-12-12-12Zm1,17v1c-.005,1.308-1.995,1.307-2,0v-1h-.268c-1.067,0-2.063-.574-2.598-1.499-.277-.479-.113-1.09,.364-1.366,.479-.279,1.091-.113,1.366,.364,.179,.31,.511,.501,.867,.501h2.268c.997,.065,1.443-1.55,.356-1.76l-3.041-.507c-3.502-.649-2.748-5.753,.685-5.733v-1c.006-1.308,1.995-1.307,2,0v1h.268c1.067,0,2.063,.575,2.598,1.5,.277,.478,.113,1.089-.364,1.366-.48,.277-1.091,.113-1.366-.365-.179-.309-.511-.5-.867-.5h-2.268c-.997-.065-1.442,1.55-.356,1.76l3.041,.507c3.502,.649,2.748,5.753-.685,5.733Z"/></svg>
                <span class="text-dark userBalance">0.00</span>
            </a>
        </li>
    </ul>

    <ul class="navbar-nav flex-row ms-auto">
        <li class="nav-item dropdown nav-profile d-flex align-items-center me-xl-2 me-lg-2 me-md-2 me-0 nav-lang">
            <a class="nav-link dropdown-toggle" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false">
                <img class="d-block rounded-circle" src="<?=base_url('assets/img/flags/'.$_SESSION['lang'].'.webp');?>" width="20" height="20" alt="<?=$_ENV['company'];?>">
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><h6 class="dropdown-header"><?=lang('Label.language');?></h6></li>
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="javascript:void(0);" onclick="translation('en');">
                        <i class="en me-1"></i>English
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="javascript:void(0);" onclick="translation('zh');">
                        <i class="zh me-1"></i>简体中文
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="javascript:void(0);" onclick="translation('zh_hant');">
                        <i class="zh_hant me-1"></i>繁体中文
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="javascript:void(0);" onclick="translation('ms');">
                        <i class="ms me-1"></i>Bahasa
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item dropdown nav-profile d-flex align-items-center me-xl-2 me-lg-2 me-md-2 me-0">
            <a class="nav-link dropdown-toggle" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false">
                <img class="d-block rounded-circle" src="<?=base_url('assets/img/avatar.svg');?>" width="32" alt="<?=$_ENV['company'];?>">
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><h6 class="dropdown-header badge-primary mb-2"><?=$_SESSION['username'];?></h6></li>
                <!---
                <li><a class="dropdown-item" href=""><i class="fi fi-rr-password-smartphone me-1"></i><?//=lang('Nav.chgpin');?></a></li>
                --->
                <li>
                    <a class="dropdown-item" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target=".modal-modifyUserBoPass">
                        <i class="fi fi-rr-otp me-1"></i><?=lang('Nav.chgpass');?>
                    </a>
                </li>
                <!---
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href=""><i class="fi fi-rr-user-pen me-1"></i><?//=lang('Nav.chgprofile');?></a></li>
                --->
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="userLogOut();">
                        <i class="fi fi-rr-power me-1"></i><?=lang('Nav.signout');?>
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item text-nowrap d-md-none">
            <button class="nav-link px-2 text-white" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
                <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" data-name="Layer 1" viewBox="0 0 24 24" fill="#000" class="" width="20" height="32"><path d="M0,4c0-.55,.45-1,1-1H18c.55,0,1,.45,1,1s-.45,1-1,1H1c-.55,0-1-.45-1-1Zm18,15H1c-.55,0-1,.45-1,1s.45,1,1,1H18c.55,0,1-.45,1-1s-.45-1-1-1Zm5-8H6c-.55,0-1,.45-1,1s.45,1,1,1H23c.55,0,1-.45,1-1s-.45-1-1-1Z"/></svg>
            </button>
        </li>
    </ul>

    <div id="navbarSearch" class="navbar-search w-100 collapse">
        <input class="form-control w-100 rounded-0 border-0" type="text" placeholder="Search" aria-label="Search">
    </div>
</header>

<div class="container-fluid h-100">
    <div class="row h-100">
        <div class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary">
            <div class="offcanvas-md offcanvas-end bg-body-tertiary" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">

                <section class="offcanvas-header">
                    <h5 class="offcanvas-title" id="sidebarMenuLabel"><?=$_ENV['company'];?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Close"></button>
                </section>

                <menu class="offcanvas-body d-md-flex flex-column m-0 p-0 pt-lg-3 overflow-y-auto">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="usearch" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('user/user-search');?>';">
                                <i class="fi fi-br-search"></i><?=lang('Nav.usearch');?>
                            </a>
                        </li>
                        <!---
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="usearch2" href="<?//=base_url('user/user-search-2');?>">
                                <i class="fi fi-br-search"></i><?//=lang('Nav.usearch');?> 2
                            </a>
                        </li>
                        --->
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="dashboard" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('dashboard');?>';">
                                <i class="fi fi-rr-dashboard-monitor"></i><?=lang('Nav.dashboard');?>
                            </a>
                        </li>
                        <?php if( $_SESSION['role']=='shareholder' ): ?>
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="myaccount" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('shareholder/my-account');?>';">
                                <i class="fi fi-rr-member-list"></i><?=lang('Nav.myaccount');?>
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item" data-page="users">
                            <a class="sidebar-link d-flex align-items-center gap-2 collapsed" data-bs-target="#users" data-bs-toggle="collapse" aria-expanded="false">
                                <i class="fi fi-rr-users"></i><?=lang('Nav.Users');?>
                            </a>
                            <ul id="users" class="sidebar-dropdown list-unstyled collapse multi-collapse" data-bs-parent="#users">

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['agent']) && $_SESSION['agent']==1) ) || 
                                    $_SESSION['role']=='shareholder'
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="shareholder" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('shareholders');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.agent');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <!---
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="agent" href="<?//=base_url('agents');?>">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?//=lang('Nav.agent');?>
                                    </a>
                                </li>
                                --->

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['member']) && $_SESSION['member']==1) ) || 
                                    $_SESSION['role']=='shareholder'
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="member" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('members');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.member');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['memberGroup']) && $_SESSION['memberGroup']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="member-group" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('member-group');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.membergroup');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                            </ul>
                        </li>

                        <?php if( $_SESSION['role']=='admin' ): ?>

                        <?php 
                        if( 
                            $_SESSION['username']==$_ENV['masterAdmin'] || 
                            ( $_SESSION['role']=='admin' && (isset($_SESSION['gameProvider']) && $_SESSION['gameProvider']==1) )
                        ): 
                        ?>
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="gprovider" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('game-providers');?>';">
                                <i class="fi fi-rr-puzzle-alt"></i><?=lang('Nav.gprovider');?>
                            </a>
                        </li>
                        <?php endif; ?>

                        <?php 
                        if( 
                            $_SESSION['username']==$_ENV['masterAdmin'] || 
                            ( $_SESSION['role']=='admin' && (isset($_SESSION['promoList']) && $_SESSION['promoList']==1) )
                        ): 
                        ?>
                        <li class="nav-item" data-page="promotion">
                            <a class="sidebar-link d-flex align-items-center gap-2 collapsed" data-bs-target="#promotion" data-bs-toggle="collapse" aria-expanded="false">
                                <i class="fi fi-sr-gift"></i><?=lang('Nav.promo');?>
                            </a>
                            <ul id="promotion" class="sidebar-dropdown list-unstyled collapse multi-collapse" data-bs-parent="#promotion">
                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['promoList']) && $_SESSION['promoList']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="all-promotion" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('promotions');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.allpromo');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['promoCate']) && $_SESSION['promoCate']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="promotion-category" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('promotion-categories');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.promocate');?>
                                    </a>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </li>
                        <?php endif; ?>

                        <?php endif; ?>

                        <?php 
                        if( 
                            $_SESSION['username']==$_ENV['masterAdmin'] || 
                            ( $_SESSION['role']=='admin' && (isset($_SESSION['commission']) && $_SESSION['commission']==1) )
                        ): 
                        ?>
                        <li class="nav-item" data-page="commission">
                            <a class="sidebar-link d-flex align-items-center gap-2 collapsed" data-bs-target="#commission" data-bs-toggle="collapse" aria-expanded="false">
                                <i class="fi fi-sr-humidity"></i><?=lang('Nav.commission');?>
                            </a>
                            <ul id="commission" class="sidebar-dropdown list-unstyled collapse multi-collapse" data-bs-parent="#commission">
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="setting-regfreechip" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('commission/register-free-chip');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.regfreechip');?>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="setting-affiliate" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('commission/user-affiliate');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.affiliatesetting');?>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="setting-affiliate-lossRebate" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('commission/affiliate/loss-rebate');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.commafflossrebate');?>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="setting-self-lossRebate" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('commission/self-loss-rebate');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.commselflossrebate');?>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="setting-vip" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('commission/vip-ranking');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.viprank');?>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="setting-dailycheckin" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('commission/daily-check-in');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.dailycheckin');?>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="rewards-fortuneWheel" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('rewards/fortune-wheel');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.fortunewheel');?>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <?php endif; ?>

                        <?php if( $_SESSION['role']=='admin' ): ?>

                        <?php 
                        if( 
                            $_SESSION['username']==$_ENV['masterAdmin'] || 
                            ( $_SESSION['role']=='admin' && (isset($_SESSION['riskWithdrawal']) && $_SESSION['riskWithdrawal']==1) )
                        ): 
                        ?>
                        <li class="nav-item" data-page="riskcontrol">
                            <a class="sidebar-link d-flex align-items-center gap-2 collapsed" data-bs-target="#riskcontrol" data-bs-toggle="collapse" aria-expanded="false">
                                <i class="fi fi-rr-risk"></i><?=lang('Nav.riskcontrol');?>
                            </a>
                            <ul id="riskcontrol" class="sidebar-dropdown list-unstyled collapse multi-collapse" data-bs-parent="#riskcontrol">
                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['riskWithdrawal']) && $_SESSION['riskWithdrawal']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="risk-withdrawal" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('risk-control/withdrawal-control');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.withdrawcontrol');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['riskBannedIp']) && $_SESSION['riskBannedIp']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="risk-bannedip" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('risk-control/banned-ip');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.banip');?>
                                    </a>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </li>
                        <?php endif; ?>

                        <?php endif; ?>
                    </ul>

                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-uppercase"><?=lang('Label.payment');?></h6>
                    <ul class="nav flex-column">

                        <?php 
                        if( 
                            $_SESSION['username']==$_ENV['masterAdmin'] || 
                            ( $_SESSION['role']=='admin' && (isset($_SESSION['payPending']) && $_SESSION['payPending']==1) )
                        ): 
                        ?>
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="pendingdep" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('payment/pending-deposit');?>';">
                                <i class="fi fi-sr-pending"></i><?=lang('Nav.pendingdep');?>
                                <span class="badge text-bg-danger num-new-deposit">0</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="pendingwit" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('payment/pending-withdrawal');?>';">
                                <i class="fi fi-sr-pending"></i><?=lang('Nav.pendingwit');?>
                                <span class="badge text-bg-danger num-new-withdrawal">0</span>
                            </a>
                        </li>
                        <?php endif; ?>

                        <?php 
                        if( 
                            $_SESSION['username']==$_ENV['masterAdmin'] || 
                            ( $_SESSION['role']=='admin' && (isset($_SESSION['payHistory']) && $_SESSION['payHistory']==1) ) || 
                            $_SESSION['role']=='shareholder'
                        ): 
                        ?>
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="history" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('transaction-history');?>';">
                                <i class="fi fi-rr-time-past"></i><?=lang('Nav.tranxhistory');?>
                            </a>
                        </li>
                        <?php endif; ?>

                        <?php 
                        if( 
                            $_SESSION['username']==$_ENV['masterAdmin'] || 
                            ( $_SESSION['role']=='admin' && (isset($_SESSION['payHistory']) && $_SESSION['payHistory']==1) )
                        ): 
                        ?>
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="adjustment-history" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('adjustment-history');?>';">
                                <i class="fi fi-rr-time-past"></i><?=lang('Nav.adjustmenthistory');?>
                            </a>
                        </li>
                        <?php endif; ?>
                        <!---
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="exchangehistory" href="<?//=base_url('history/exchange');?>">
                                <i class="fi fi-rr-exchange"></i><?//=lang('Nav.exhghistory');?>
                            </a>
                        </li>
                        --->
                        <!---
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="regfreechip" href="<?//=base_url('history/registration-free-chip');?>">
                                <i class="fi fi-rs-poker-chip"></i><?//=lang('Nav.freechiphistory');?>
                            </a>
                        </li>
                        --->
                    </ul>

                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-uppercase"><?=lang('Label.report');?></h6>
                    <ul class="nav flex-column">
                        <!---
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="agplreport" href="<?//=base_url('agent/pl-report');?>">
                                <i class="fi fi-rr-growth-chart-invest"></i><?//=lang('Nav.agplreport');?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="aglottoplreport" href="<?//=base_url('agent/pl-lottery-report');?>">
                                <i class="fi fi-rr-growth-chart-invest"></i><?//=lang('Nav.aglottoplreport');?>
                            </a>
                        </li>
                        --->

                        <?php if( $_SESSION['role']=='admin' ): ?>
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="bankSummary" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('bank-summary');?>';">
                                <i class="fi fi-ss-deposit-alt"></i><?=lang('Nav.banksummary');?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="currencyPerformance" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('currency-performance');?>';">
                                <i class="fi fi-rr-usd-square"></i><?=lang('Nav.currencyperformance');?>
                            </a>
                        </li>
                        <?php endif; ?>

                        <li class="nav-item" data-page="report">
                            <a class="sidebar-link d-flex align-items-center gap-2 collapsed" data-bs-target="#report" data-bs-toggle="collapse" aria-expanded="false">
                                <i class="fi fi-rr-file-medical-alt"></i><?=lang('Nav.reports');?>
                            </a>
                            <ul id="report" class="sidebar-dropdown list-unstyled collapse multi-collapse" data-bs-parent="#report">
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="statistics" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('statistics-report');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.statisticsreport');?>
                                    </a>
                                </li>
                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['reportWinlose']) && $_SESSION['reportWinlose']==1) ) || 
                                    $_SESSION['role']=='shareholder'
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="winlose" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('winlose-report');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.winlosereport');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['reportGameSummary']) && $_SESSION['reportGameSummary']==1) ) || 
                                    $_SESSION['role']=='shareholder'
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="gsummary" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('games-summary');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.gamesummary');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['reportWinlose']) && $_SESSION['reportWinlose']==1) ) || 
                                    $_SESSION['role']=='shareholder'
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <!-- <a class="sidebar-link" data-page="agentpl" href="<?//=base_url('agent/pl-report');?>"> -->
                                    <a class="sidebar-link" data-page="agentpl" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('pt-agent/pl-report');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.agplreport');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['reportAgComm']) && $_SESSION['reportAgComm']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="agcomm" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('history/agent-comm');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.agcommreport');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['reportAgCommExp']) && $_SESSION['reportAgCommExp']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="agcomexp" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('history/agent-comm-expenses');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.agcommexpreport');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['reportAffiliate']) && $_SESSION['reportAffiliate']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="reportaff" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('report-affiliate');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.affreport');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['reportLossRebate']) && $_SESSION['reportLossRebate']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="reportafflb" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('report/loss-rebate');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.reportlb');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['reportSelfLossRebate']) && $_SESSION['reportSelfLossRebate']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="reportselflb" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('report/self-loss-rebate');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.reportselflb');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['reportFortuneWheel']) && $_SESSION['reportFortuneWheel']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="reportfw" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('report/fortune-wheel');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.reportfw');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['commission']) && $_SESSION['commission']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="reportusercheckin" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('report/user-check-in');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.usercheckin');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                            </ul>
                        </li>
                    </ul>

                    <?php if( $_SESSION['role']=='admin' ): ?>
                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-uppercase"><?=lang('Label.tools');?></h6>
                    <ul class="nav flex-column mb-5">
                                    
                        <?php if( $_SESSION['role']=='admin' && $_SESSION['username']==$_ENV['masterAdmin'] ): ?>
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="adminConfig" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('administrator-config');?>';">
                                <i class="fi fi-rr-settings-sliders"></i><?=lang('Nav.adminconfig');?>
                            </a>
                        </li>
                        <?php endif; ?>

                        <?php 
                        if( 
                            $_SESSION['username']==$_ENV['masterAdmin'] || 
                            ( $_SESSION['role']=='admin' && (isset($_SESSION['settingBankCard']) && $_SESSION['settingBankCard']==1) )
                        ): 
                        ?>
                        <li class="nav-item" data-page="setting">
                            <a class="sidebar-link d-flex align-items-center gap-2 collapsed" data-bs-target="#setting" data-bs-toggle="collapse" aria-expanded="false">
                                <i class="fi fi-rr-settings"></i><?=lang('Nav.setting');?>
                            </a>
                            <ul id="setting" class="sidebar-dropdown list-unstyled collapse multi-collapse" data-bs-parent="#setting">
                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['settingBankCard']) && $_SESSION['settingBankCard']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="settingbc" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('settings/company/deposit-bank-card');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.settingbc');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['settingPaymentGateway']) && $_SESSION['settingPaymentGateway']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="settingpg" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('settings/company/payment-gateway');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.settingpg');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['settingBanner']) && $_SESSION['settingBanner']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="settingbanner" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('settings/banner-list');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.settingbanner');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['settingBank']) && $_SESSION['settingBank']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="settingbank" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('settings/bank-list');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.settingbank');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['settingCurrency']) && $_SESSION['settingCurrency']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="settingcurrency" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('settings/currency-conversion');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.settingcurrency');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['settingSeo']) && $_SESSION['settingSeo']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="settingseo" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('settings-seo');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.settingseo');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                            </ul>
                        </li>
                        <?php endif; ?>

                        <?php 
                        if( 
                            $_SESSION['username']==$_ENV['masterAdmin'] || 
                            ( $_SESSION['role']=='admin' && (isset($_SESSION['otpList']) && $_SESSION['otpList']==1) )
                        ): 
                        ?>
                        <li class="nav-item" data-page="otplist">
                            <a class="sidebar-link d-flex align-items-center gap-2 collapsed" data-bs-target="#otplist" data-bs-toggle="collapse" aria-expanded="false">
                                <i class="fi fi-br-password-smartphone"></i><?=lang('Nav.otpmanagement');?>
                            </a>
                            <ul id="otplist" class="sidebar-dropdown list-unstyled collapse multi-collapse" data-bs-parent="#otplist">
                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['otpList']) && $_SESSION['otpList']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="settingotpchecklist" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('otp-checklist');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.otpchecklist');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['settingOtpLimit']) && $_SESSION['settingOtpLimit']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="settingotplimit" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('settings-otp/otp-limit');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i><?=lang('Nav.settingotplimit');?>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php 
                                if( 
                                    $_SESSION['username']==$_ENV['masterAdmin'] || 
                                    ( $_SESSION['role']=='admin' && (isset($_SESSION['settingSms']) && $_SESSION['settingSms']==1) )
                                ): 
                                ?>
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="settingotpsms" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('settings-otp/all-sms');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i>SMS
                                    </a>
                                </li>
                                <?php endif; ?>
                                <!---
                                <li class="sidebar-item">
                                    <a class="sidebar-link" data-page="settingotpwhatsapp" href="javascript:void(0);" onclick="javascript:window.location.href='<?//=base_url('settings-otp/all-whatsapp');?>';">
                                        <i class="fi fi-rr-arrow-small-right me-1"></i>Whatsapp
                                    </a>
                                </li>
                                --->
                            </ul>
                        </li>
                        <?php endif; ?>

                        <?php if( $_SESSION['role']=='admin' && $_SESSION['username']==$_ENV['masterAdmin'] ): ?>
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="subacc" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('sub-accounts');?>';">
                                <i class="fi fi-rs-boss"></i><?=lang('Nav.subacc');?>
                            </a>
                        </li>
                        <?php endif; ?>

                        <?php 
                        if( 
                            $_SESSION['username']==$_ENV['masterAdmin'] || 
                            ( $_SESSION['role']=='admin' && (isset($_SESSION['support']) && $_SESSION['support']==1) )
                        ): 
                        ?>
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="support" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('supports');?>';">
                                <i class="fi fi-rr-user-headset"></i><?=lang('Nav.support');?>
                            </a>
                        </li>
                        <?php endif; ?>

                        <?php
                        if( 
                            $_SESSION['username']==$_ENV['masterAdmin'] || 
                            ( $_SESSION['role']=='admin' && (isset($_SESSION['anncList']) && $_SESSION['anncList']==1) )
                        ):
                        ?>
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="announcement" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('announcements');?>';">
                                <i class="fi fi-rr-megaphone-announcement-leader"></i><?=lang('Nav.announcement');?>
                            </a>
                        </li>
                        <?php endif; ?>

                        <?php
                        if( 
                            $_SESSION['username']==$_ENV['masterAdmin'] || 
                            ( $_SESSION['role']=='admin' && (isset($_SESSION['faq']) && $_SESSION['faq']==1) )
                        ): 
                        ?>
                        <li class="nav-item">
                            <a class="sidebar-link d-flex align-items-center gap-2" data-page="faq" href="javascript:void(0);" onclick="javascript:window.location.href='<?=base_url('faqs');?>';">
                                <i class="fi fi-rs-comment-question"></i><?=lang('Nav.managefaq');?>
                            </a>
                        </li>
                        <?php endif; ?>

                        <?php 
                        if( 
                            $_SESSION['username']==$_ENV['masterAdmin'] || 
                            ( $_SESSION['role']=='admin' && (isset($_SESSION['pfSettlement']) && $_SESSION['pfSettlement']==1) )
                        ): 
                        ?>
                        <li class="nav-item mt-2">
                            <a class="sidebar-link btn btn-primary text-center" data-page="settle-profit" href="javascript:void(0);" onclick="proceedSettlement();">
                                <?=lang('Nav.settlement');?>
                            </a>
                        </li>
                        <?php endif; ?>
                        
                    </ul>
                    <?php endif; ?>
                </menu>

            </div>
        </div>

        <main class="col-md-9 ms-sm-auto col-lg-10 p-xl-4 p-lg-4 p-md-4 p-2 pb-4">