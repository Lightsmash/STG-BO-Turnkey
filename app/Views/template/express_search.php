<!--- USearch2 --->
<!--- Open User --->
<section class="modal fade modal-openUser" id="modal-openUser" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-openUser" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header px-3 py-2">
                <!-- <h5 class="modal-title fw-normal text-dark display-username">---</h5> -->
                <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <img src="<?=base_url('assets/img/avatar.svg');?>" width="30" alt="">
                    </div>
                    <div class="flex-grow-1 ms-1">
                        <h5 class="modal-title fw-normal display-username">---</h5>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <!--- Nav --->
                <section class="w-100 d-block overflow-x-scroll mb-2">
                    <nav class="nav nav-pills d-flex flex-nowrap" id="nav-tab-userSearch" role="tablist">
                        <?php if( $_SESSION['role']=='admin' ): ?>
                        <button class="nav-link me-1 text-nowrap" id="nav-userSetting-tab" data-bs-toggle="tab" data-bs-target="#nav-userSetting" type="button" role="tab" aria-controls="nav-userSetting" aria-selected="false">
                            <?=lang('Nav.usersetting');?>
                        </button>
                        <?php endif; ?>
                        <button class="nav-link me-1 text-nowrap active" id="nav-personal-tab" data-bs-toggle="tab" data-bs-target="#nav-personal" type="button" role="tab" aria-controls="nav-personal" aria-selected="true">
                            <?=lang('Nav.userinfo');?>
                        </button>
                        <button class="nav-link me-1 text-nowrap" id="nav-transaction-tab" data-bs-toggle="tab" data-bs-target="#nav-transaction" type="button" role="tab" aria-controls="nav-transaction" aria-selected="false">
                            <?=lang('Nav.tranxhistory');?>
                        </button>
                        <button class="nav-link me-1 text-nowrap" id="nav-userPromo-tab" data-bs-toggle="tab" data-bs-target="#nav-userPromo" type="button" role="tab" aria-controls="nav-userPromo" aria-selected="false">
                            <?=lang('Nav.promo');?>
                        </button>
                        <button class="nav-link me-1 text-nowrap" id="nav-betLog-tab" data-bs-toggle="tab" data-bs-target="#nav-betLog" type="button" role="tab" aria-controls="nav-betLog" aria-selected="false">
                            <?=lang('Nav.betlog');?>
                        </button>
                        <button class="nav-link me-1 text-nowrap" id="nav-scoreLog-tab" data-bs-toggle="tab" data-bs-target="#nav-scoreLog" type="button" role="tab" aria-controls="nav-scoreLog" aria-selected="false">
                            <?=lang('Nav.scorelog');?>
                        </button>
                        <button class="nav-link me-1 text-nowrap" id="nav-userPerformance-tab" data-bs-toggle="tab" data-bs-target="#nav-userPerformance" type="button" role="tab" aria-controls="nav-userPerformance" aria-selected="false">
                            <?=lang('Nav.userperformance');?>
                        </button>
                        <button class="nav-link me-1 text-nowrap" id="nav-winlose-tab" data-bs-toggle="tab" data-bs-target="#nav-winlose" type="button" role="tab" aria-controls="nav-winlose" aria-selected="false">
                            <?=lang('Nav.winlosereport');?>
                        </button>
                        <button class="nav-link me-1 text-nowrap" id="nav-downlineMember-tab" data-bs-toggle="tab" data-bs-target="#nav-downlineMember" type="button" role="tab" aria-controls="nav-downlineMember" aria-selected="false">
                            <?=lang('Nav.member');?>
                        </button>
                        <button class="nav-link me-1 text-nowrap" id="nav-affDownline-tab" data-bs-toggle="tab" data-bs-target="#nav-affDownline" type="button" role="tab" aria-controls="nav-affDownline" aria-selected="false">
                            <?=lang('Nav.affdownline');?>
                        </button>
                    </nav>
                </section>
                <!--- End Nav --->

                <!--- Quick Features --->
                <nav class="nav nav-pills mb-2">
                    <?php if( $_SESSION['role']=='admin' ): ?>
                    <a class="btn btn-danger btn-sm me-1 mb-1 icon-link btn-clear-turnover" href="javascript:void(0);"><i class="fi fi-sr-broom"></i></a>
                    <a class="btn btn-primary btn-sm me-1 mb-1 icon-link btn-user-games" href="javascript:void(0);"><i class="fi fi-sr-gamepad"></i></a>
                    <div class="dropdown me-1 mb-1">
                        <a class="btn btn-light-primary btn-sm dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?=lang('Nav.setscore');?></a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item btn-set-score" href="javascript:void(0);"><?=lang('Nav.setscore');?></a></li>
                            <li><a class="dropdown-item btn-manual-inout" href="javascript:void(0);"><?=lang('Nav.manualinout');?></a></li>
                            <li><a class="dropdown-item btn-set-free-score" href="javascript:void(0);"><?=lang('Nav.setfreescore');?></a></li>
                            <li><a class="dropdown-item btn-set-promotion" href="javascript:void(0);"><?=lang('Nav.setpromo');?></a></li>
                        </ul>
                    </div>
                    <?php endif; ?>
                    <a class="btn btn-light-primary btn-sm me-1 mb-1 icon-link btn-agent-shares" href="javascript:void(0);"><?=lang('Nav.pt');?></a>
                </nav>
                <!--- End Quick Features --->

                <!--- Tabs --->
                <div class="tab-content" id="nav-tabContent-userSearch">
                    <div class="tab-pane fade show active" id="nav-personal" role="tabpanel" aria-labelledby="nav-personal-tab" tabindex="0">
                        <!--- User Information --->
                        <dl class="row gx-3">
                            <dd class="col-xl-3 col-lg-3 col-md-3 col-12">
                                <section class="card">
                                    <div class="card-body">
                                        <?=form_open('',['class'=>'form-validation modifyPersonalForm','novalidate'=>'novalidate'],['uid'=>'','username'=>'']);?>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text"><?=lang('Label.upline');?></span>
                                            <input type="text" class="form-control input-upline" readOnly>
                                        </div>
                                        <div class="row gx-3 vip-group">
                                            <div class="col-xl-6 col-lg-12 col-md-12 col-12 mb-3">
                                                <div class="input-group">
                                                    <span class="input-group-text"><?=lang('Input.level');?></span>
                                                    <select class="form-select" name="vipLevel" id="vipLevel2-list"></select>
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-lg-12 col-md-12 col-12 mb-3">
                                                <div class="input-group">
                                                    <span class="input-group-text"><?=lang('Input.role');?></span>
                                                    <input type="text" class="form-control input-role" readOnly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label w-100"><?=lang('Input.username');?></label>
                                            <input type="text" class="form-control input-username" readOnly>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label w-100"><?=lang('Input.fname');?></label>
                                            <input type="text" class="form-control" name="fname" required>
                                        </div>
                                        <div class="">
                                            <label class="form-label"><?=lang('Input.mobileno');?></label>
                                            <div class="row gx-3">
                                                <div class="col-xl-3 col-lg-3 col-md-3 col-3 mb-3">
                                                    <input type="text" class="form-control rounded" name="phoneCountryCode" readOnly>
                                                </div>
                                                <div class="col-xl-9 col-lg-9 col-md-9 col-9 mb-3">
                                                    <input type="tel" class="form-control rounded" pattern="^[0-9]{9,}$" name="mobileNo" required>
                                                    <small class="form-text"><?=lang('Validation.eg');?>: <?=$_ENV['sampleMobile'];?></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label"><?=lang('Input.email');?></label>
                                            <input type="email" class="form-control" name="email" placeholder="yourmail@example.com">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label"><?=lang('Input.dob');?></label>
                                            <input type="date" class="form-control" name="dob">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label"><?=lang('Input.remark');?></label>
                                            <textarea class="form-control" rows="5" name="remark"></textarea>
                                        </div>
                                        <div class="text-end">
                                            <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                                        </div>
                                        <?=form_close();?>
                                    </div>
                                </section>
                            </dd>
                            <dd class="col-xl-9 col-lg-9 col-md-9 col-12 personal-infor">
                                <div class="row m-0">
                                    <div class="col-12">
                                        <dl class="row gx-3 mb-0">
                                            <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                                                <!--- Referral --->
                                                <section class="card">
                                                    <div class="card-body">
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text"><?=lang('Label.refurl');?></span>
                                                            <input type="text" class="form-control" name="refUrl" readOnly>
                                                            <button class="btn btn-primary icon-link btn-copy-affurl" type="button"><i class="fi fi-sr-copy-alt"></i></button>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text"><?=lang('Input.createddate');?></span>
                                                            <input type="text" class="form-control" name="createDate" readOnly>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text"><?=lang('Input.lastloginip');?></span>
                                                            <input type="text" class="form-control" name="lastLoginIp" readOnly>
                                                            <button class="btn btn-primary icon-link btn-copy-ip" type="button"><i class="fi fi-sr-copy-alt"></i></button>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text"><?=lang('Input.lastlogin');?></span>
                                                            <input type="text" class="form-control" name="lastLogin" readOnly>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text"><?=lang('Input.lastdep');?></span>
                                                            <input type="text" class="form-control" name="lastDepositDate" readOnly>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text"><?=lang('Input.lastwit');?></span>
                                                            <input type="text" class="form-control" name="lastWithdrawalDate" readOnly>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text"><?=lang('Input.firstdep');?></span>
                                                            <input type="text" class="form-control" name="firstDepositDate" readOnly>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text"><?=lang('Input.firstwit');?></span>
                                                            <input type="text" class="form-control" name="firstWithdrawalDate" readOnly>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text text-bg-primary"><?=lang('Input.today1stdep');?></span>
                                                            <input type="text" class="form-control" name="todayDepositDate" readOnly>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text text-bg-primary"><?=lang('Input.today1stwit');?></span>
                                                            <input type="text" class="form-control" name="todayWithdrawalDate" readOnly>
                                                        </div>
                                                    </div>
                                                </section>
                                                <!--- Referral --->
                                            </dd>
                                            <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                                                <!--- Balance --->
                                                <section class="card">
                                                    <div class="card-body">
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text text-bg-primary"><?=lang('Input.balance');?></span>
                                                            <input type="text" class="form-control" name="balance" readOnly>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text text-bg-primary"><?=lang('Input.profitwallet');?></span>
                                                            <input type="text" class="form-control" name="profitBalance" readOnly>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text text-bg-primary"><?=lang('Input.lottowallet');?></span>
                                                            <input type="text" class="form-control" name="lottoBalance" readOnly>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text text-bg-primary"><?=lang('Input.chipamount');?></span>
                                                            <input type="text" class="form-control" name="chipBalance" readOnly>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text"><?=lang('Input.totaldep');?></span>
                                                            <input type="text" class="form-control" name="totalDep" readOnly>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text"><?=lang('Input.totalwit');?></span>
                                                            <input type="text" class="form-control" name="totalWit" readOnly>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text"><?=lang('Label.totalturnover');?></span>
                                                            <input type="text" class="form-control" name="totalTurnover" readOnly>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text"><?=lang('Input.totalpromo');?></span>
                                                            <input type="text" class="form-control" name="totalPromo" readOnly>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text"><?=lang('Input.totaladjust');?></span>
                                                            <input type="text" class="form-control" name="totalAdjust" readOnly>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text"><?=lang('Input.totalchip');?></span>
                                                            <input type="text" class="form-control" name="totalChip" readOnly>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text"><?=lang('Input.totalchip2cash');?></span>
                                                            <input type="text" class="form-control" name="totalConvertChip" readOnly>
                                                        </div>
                                                        <div class="input-group">
                                                            <span class="input-group-text"><?=lang('Input.totalrebate');?></span>
                                                            <input type="text" class="form-control" name="totalRebate" readOnly>
                                                        </div>
                                                    </div>
                                                </section>
                                                <!--- End Balance --->
                                            </dd>
                                        </dl>
                                    </div>
                                    <div class="col-12">
                                        <section class="card">
                                            <div class="card-body">
                                                <!--- Nav --->
                                                <nav class="nav nav-underline" id="nav-tab" role="tablist">
                                                    <button class="nav-link active" id="nav-userPass-tab" data-bs-toggle="tab" data-bs-target="#nav-userPass" type="button" role="tab" aria-controls="nav-userPass" aria-selected="true">
                                                        <?=lang('Nav.chgpass');?>
                                                    </button>
                                                    <button class="nav-link" id="nav-userPin-tab" data-bs-toggle="tab" data-bs-target="#nav-userPin" type="button" role="tab" aria-controls="nav-userPin" aria-selected="false">
                                                        <?=lang('Nav.chgpin');?>
                                                    </button>
                                                    <button class="nav-link" id="nav-userBankCard-tab" data-bs-toggle="tab" data-bs-target="#nav-userBankCard" type="button" role="tab" aria-controls="nav-userBankCard" aria-selected="false">
                                                        <?=lang('Nav.bankcard');?>
                                                    </button>
                                                </nav>
                                                <!--- End Nav --->
                                                <!--- Tabs --->
                                                <div class="tab-content" id="nav-tabContent">
                                                    <div class="tab-pane fade" id="nav-userBankCard" role="tabpanel" aria-labelledby="nav-userBankCard-tab" tabindex="0">
                                                        <!--- User Bank Card --->
                                                        <section class="p-3">
                                                            <!--- Table --->
                                                            <table id="bankcardTable" class="w-100 nowrap table table-hover">
                                                            <thead>
                                                            <tr>
                                                            <th><?=lang('Input.status');?></th>
                                                            <th><?=lang('Input.bank');?></th>
                                                            <th><?=lang('Input.accno');?></th>
                                                            <th><?=lang('Input.accholder');?></th>
                                                            <th>BSB</th>
                                                            <th>PayID</th>
                                                            <th><?=lang('Input.remark');?></th>
                                                            <th><?=lang('Input.updatedby');?></th>
                                                            <th><?=lang('Input.createddate');?></th>
                                                            <th><?=lang('Input.action');?></th>
                                                            </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                            </table>
                                                            <!--- End Table --->
                                                        </section>
                                                        <!--- End User Bank Card --->
                                                    </div>
                                                    <div class="tab-pane fade show active" id="nav-userPass" role="tabpanel" aria-labelledby="nav-userPass-tab" tabindex="0">
                                                        <!--- User Password --->
                                                        <section class="p-3">
                                                            <div class="row gx-3">
                                                                <div class="col-xl-4 col-lg-6 col-md-12 col-12">
                                                                    <?=form_open('',['class'=>'form-validation modifyPersonalPassForm','novalidate'=>'novalidate'],['uid'=>'','username'=>'','role'=>'']);?>
                                                                    <div class="mb-3">
                                                                        <label class="form-label"><?=lang('Input.newpass');?></label>
                                                                        <div class="position-relative">
                                                                            <a href="javascript:void(0);" class="text-decoration-none showhide" onclick="showHidePass('newPersonalPass','showhide')"><i class="fi fi-rr-eye"></i></a>
                                                                            <input type="password" class="form-control" pattern="^[a-zA-Z0-9]{6,}$" name="newPass" id="newPersonalPass" required>
                                                                        </div>
                                                                        <small class="form-text"><?=lang('Validation.password',[6]);?></small>
                                                                    </div>
                                                                    <div class="">
                                                                        <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                                                                    </div>
                                                                    <?=form_close();?>
                                                                </div>
                                                            </div>
                                                        </section>
                                                        <!--- End User Password --->
                                                    </div>
                                                    <div class="tab-pane fade" id="nav-userPin" role="tabpanel" aria-labelledby="nav-userPin-tab" tabindex="0">
                                                        <!--- User Pin --->
                                                        <section class="p-3">
                                                            <div class="row gx-3">
                                                                <div class="col-xl-4 col-lg-6 col-md-12 col-12">
                                                                    <?=form_open('',['class'=>'form-validation modifyPersonalPinForm','novalidate'=>'novalidate'],['uid'=>'','username'=>'']);?>
                                                                    <div class="mb-3">
                                                                        <label class="form-label"><?=lang('Input.newpin');?></label>
                                                                        <div class="position-relative">
                                                                            <a href="javascript:void(0);" class="text-decoration-none showhide" onclick="showHidePass('newPersonalPin','showhide')"><i class="fi fi-rr-eye"></i></a>
                                                                            <input type="password" class="form-control" pattern="^[a-zA-Z0-9]{6,}$" name="newPin" id="newPersonalPin" required>
                                                                        </div>
                                                                        <small class="form-text"><?=lang('Validation.pin',[6]);?></small>
                                                                    </div>
                                                                    <div class="">
                                                                        <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                                                                    </div>
                                                                    <?=form_close();?>
                                                                </div>
                                                            </div>
                                                        </section>
                                                        <!--- End User Pin --->
                                                    </div>
                                                </div>
                                                <!--- End Tabs --->
                                            </div>
                                        </section>
                                    </div>
                                </div>
                            </dd>
                        </dl>
                        <!--- End User Information --->
                    </div>
                    <div class="tab-pane fade" id="nav-transaction" role="tabpanel" aria-labelledby="nav-transaction-tab" tabindex="0">
                        <!--- Transaction --->
                        <!--- Filter --->
                        <section class="accordion px-3 mb-3" id="accordionFilterForm">
                            <div class="accordion-item border-0 bg-transparent">
                                <nav class="text-end mb-2">
                                    <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="collapse" data-bs-target="#filterForm" aria-expanded="true" aria-controls="filterForm">
                                        <div class="d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" data-name="Layer 1" viewBox="0 0 24 24" fill="#343a40" class="me-1" width="15" height="15"><path d="m18,5.92c0-2.162-1.758-3.92-3.92-3.92H3.92C1.758,2,0,3.758,0,5.92c0,.935.335,1.841.944,2.551l5.056,5.899v3.63c0,.315.148.611.4.8l4,3c.177.132.388.2.6.2.152,0,.306-.035.447-.105.339-.169.553-.516.553-.895v-6.63l5.056-5.899c.609-.71.944-1.616.944-2.551Zm-2.462,1.25l-5.297,6.18c-.155.181-.241.412-.241.651v5l-2-1.5v-3.5c0-.239-.085-.47-.241-.651L2.462,7.169c-.298-.348-.462-.792-.462-1.25,0-1.059.861-1.92,1.92-1.92h10.16c1.059,0,1.92.861,1.92,1.92,0,.458-.164.902-.462,1.25Zm8.462,12.831c0,.552-.448,1-1,1h-8c-.552,0-1-.448-1-1s.448-1,1-1h8c.552,0,1,.448,1,1Zm0-4c0,.552-.448,1-1,1h-8c-.552,0-1-.448-1-1s.448-1,1-1h8c.552,0,1,.448,1,1Zm-6-5h5c.552,0,1,.448,1,1s-.448,1-1,1h-5c-.552,0-1-.448-1-1s.448-1,1-1Z"/></svg>
                                            <?=lang('Nav.filter');?>
                                        </div>
                                    </a>
                                </nav>

                                <div id="filterForm" class="accordion-collapse collapse show" data-bs-parent="#accordionFilterForm">
                                    <div class="accordion-body p-0">
                                        <?=form_open('',['class'=>'row g-2 align-items-center filterForm','novalidate'=>'novalidate']);?>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fi fi-rr-calendar-clock"></i></span>
                                                <input type="text" class="form-control start" placeholder="<?=lang('Input.startdate');?>" name="startdate" value="<?=date('Y-m-d');?>" readOnly>
                                            </div>
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fi fi-rr-calendar-clock"></i></span>
                                                <input type="text" class="form-control end" placeholder="<?=lang('Input.enddate');?>" name="enddate" value="<?=date('Y-m-d');?>" readOnly>
                                            </div>
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <input type="text" class="form-control" placeholder="<?=lang('Input.payid');?>" name="payId">
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <input type="text" class="form-control" placeholder="<?=lang('Input.merchantref');?>" name="merchantRef">
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <input type="text" class="form-control" placeholder="<?=lang('Input.username');?>" name="username">
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <select class="form-select" name="transactionType" id="list-transactionType"></select>
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <select class="form-select" name="payMethod">
                                            <option value=""><?=lang('Input.selectpaymethod');?></option>
                                            <option value="bank_deposit"><?=lang('Label.banktransfer');?></option>
                                            <option value="payment_gateway"><?=lang('Label.paygateway');?></option>
                                            </select>
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <select class="form-select" name="walletType" id="list-walletType"></select>
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <select class="form-select" name="status">
                                            <option value="" selected><?=lang('Input.selectstatus');?></option>
                                            <option value="Approved"><?=lang('Label.success');?></option>
                                            <option value="Rejected"><?=lang('Label.fail');?></option>
                                            <!-- <option value="Pending"><?//=lang('Label.pending');?></option> -->
                                            </select>
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <input type="text" class="form-control" placeholder="<?=lang('Input.approveby');?>" name="approvedBy">
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#FFF" class="me-1" width="15" height="15"><path d="M23.707,22.293l-5.969-5.969a10.016,10.016,0,1,0-1.414,1.414l5.969,5.969a1,1,0,0,0,1.414-1.414ZM10,18a8,8,0,1,1,8-8A8.009,8.009,0,0,1,10,18Z"/></svg>
                                                <?=lang('Nav.search');?>
                                            </button>
                                        </div>
                                        <?=form_close();?>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!--- End Filter --->

                        <!--- Table --->
                        <table id="historyTable" class="w-100 nowrap table table-hover">
                        <thead>
                            <tr>
                            <th><?=lang('Input.createddate');?></th>
                            <th><?=lang('Input.payid');?></th>
                            <th><?=lang('Input.merchantref');?></th>
                            <th><?=lang('Input.status');?></th>
                            <th><?=lang('Input.username');?></th>
                            <th><?=lang('Input.fname');?></th>
                            <th><?=lang('Input.tranxtypes');?></th>
                            <th><?=lang('Input.currency');?></th>
                            <th><?=lang('Input.be4balance');?></th>
                            <th><?=lang('Input.amount');?></th>
                            <th><?=lang('Input.charges');?></th>
                            <th><?=lang('Input.actualamt');?></th>
                            <th><?=lang('Input.convertamt');?></th>
                            <th><?=lang('Input.afterbalance');?></th>
                            <th><?=lang('Input.excludelist');?></th>
                            <th><?=lang('Input.remark');?></th>
                            <th><?=lang('Input.approveby');?></th>
                            <th><?=lang('Input.updatedby');?></th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                            <th class="text-end" colspan="8"><?=lang('Label.total');?></th>
                            <th class="text-end">&nbsp;</th>
                            <th class="text-end">&nbsp;</th>
                            <th class="text-end">&nbsp;</th>
                            <th class="text-end">&nbsp;</th>
                            <th class="text-end">&nbsp;</th>
                            <th class="text-end">&nbsp;</th>
                            <th class="text-end">&nbsp;</th>
                            <th class="text-end">&nbsp;</th>
                            <th class="text-end">&nbsp;</th>
                            <th class="text-end">&nbsp;</th>
                            </tr>
                        </tfoot>
                        <tbody></tbody>
                        </table>
                        <!--- End Table --->
                        <!--- End Transaction --->
                    </div>
                    <div class="tab-pane fade" id="nav-betLog" role="tabpanel" aria-labelledby="nav-betLog-tab" tabindex="0">
                        <!--- Bet Log --->
                        <!--- Filter --->
                        <section class="accordion px-3 mb-3" id="accordionFilterForm">
                            <div class="accordion-item border-0 bg-transparent">
                                <nav class="text-end mb-2">
                                    <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="collapse" data-bs-target="#filterForm" aria-expanded="true" aria-controls="filterForm">
                                        <div class="d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" data-name="Layer 1" viewBox="0 0 24 24" fill="#343a40" class="me-1" width="15" height="15"><path d="m18,5.92c0-2.162-1.758-3.92-3.92-3.92H3.92C1.758,2,0,3.758,0,5.92c0,.935.335,1.841.944,2.551l5.056,5.899v3.63c0,.315.148.611.4.8l4,3c.177.132.388.2.6.2.152,0,.306-.035.447-.105.339-.169.553-.516.553-.895v-6.63l5.056-5.899c.609-.71.944-1.616.944-2.551Zm-2.462,1.25l-5.297,6.18c-.155.181-.241.412-.241.651v5l-2-1.5v-3.5c0-.239-.085-.47-.241-.651L2.462,7.169c-.298-.348-.462-.792-.462-1.25,0-1.059.861-1.92,1.92-1.92h10.16c1.059,0,1.92.861,1.92,1.92,0,.458-.164.902-.462,1.25Zm8.462,12.831c0,.552-.448,1-1,1h-8c-.552,0-1-.448-1-1s.448-1,1-1h8c.552,0,1,.448,1,1Zm0-4c0,.552-.448,1-1,1h-8c-.552,0-1-.448-1-1s.448-1,1-1h8c.552,0,1,.448,1,1Zm-6-5h5c.552,0,1,.448,1,1s-.448,1-1,1h-5c-.552,0-1-.448-1-1s.448-1,1-1Z"/></svg>
                                            <?=lang('Nav.filter');?>
                                        </div>
                                    </a>
                                </nav>

                                <div id="filterForm" class="accordion-collapse collapse show" data-bs-parent="#accordionFilterForm">
                                    <div class="accordion-body p-0">
                                        <?=form_open('',['class'=>'row g-2 align-items-center filterForm','novalidate'=>'novalidate']);?>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fi fi-rr-calendar-clock"></i></span>
                                                <input type="text" class="form-control start-betLog" placeholder="<?=lang('Input.startdate');?>" name="startdate" value="<?=date('Y/m/d');?>" readOnly>
                                            </div>
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fi fi-rr-calendar-clock"></i></span>
                                                <input type="text" class="form-control end-betLog" placeholder="<?=lang('Input.enddate');?>" name="enddate" value="<?=date('Y/m/d');?>" readOnly>
                                            </div>
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <input type="text" class="form-control" placeholder="<?=lang('Input.gameusername');?>" name="gameUsername">
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <select class="form-select" name="gameCategoryId" id="list-gameCategoryCode"></select>
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <select class="form-select" name="gameProviderId" id="list-gameProviderId"></select>
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#FFF" class="me-1" width="15" height="15"><path d="M23.707,22.293l-5.969-5.969a10.016,10.016,0,1,0-1.414,1.414l5.969,5.969a1,1,0,0,0,1.414-1.414ZM10,18a8,8,0,1,1,8-8A8.009,8.009,0,0,1,10,18Z"/></svg>
                                                <?=lang('Nav.search');?>
                                            </button>
                                        </div>
                                        <?=form_close();?>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!--- End Filter --->

                        <!--- Table --->
                        <table id="betLogTable" class="w-100 nowrap table table-hover">
                        <thead>
                            <tr>
                            <th><?=lang('Input.createddate');?></th>
                            <th><?=lang('Input.username');?></th>
                            <th><?=lang('Input.game');?></th>
                            <th><?=lang('Input.gameusername');?></th>
                            <th><?=lang('Input.roundid');?></th>
                            <th><?=lang('Input.bet');?></th>
                            <th><?=lang('Input.turnover');?></th>
                            <th><?=lang('Input.win');?></th>
                            <th><?=lang('Input.winlose');?></th>
                            <th><?=lang('Input.jpwin');?></th>
                            <th><?=lang('Input.jpshare');?></th>
                        </tr>
                        </thead>
                        <tfoot>
                            <tr>
                            <th class="text-end" colspan="5"><?=lang('Label.total');?></th>
                            <th class="text-end">&nbsp;</th>
                            <th class="text-end">&nbsp;</th>
                            <th class="text-end">&nbsp;</th>
                            <th class="text-end">&nbsp;</th>
                            <th class="text-end">&nbsp;</th>
                            <th class="text-end">&nbsp;</th>
                            </tr>
                        </tfoot>
                        <tbody></tbody>
                        </table>
                        <!--- End Table --->
                        <!--- End Bet Log --->
                    </div>
                    <div class="tab-pane fade" id="nav-scoreLog" role="tabpanel" aria-labelledby="nav-scoreLog-tab" tabindex="0">
                        <!--- Score Log --->
                        <!--- Filter --->
                        <section class="accordion px-3 mb-3" id="accordionFilterForm">
                            <div class="accordion-item border-0 bg-transparent">
                                <nav class="text-end mb-2">
                                    <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="collapse" data-bs-target="#filterForm" aria-expanded="true" aria-controls="filterForm">
                                        <div class="d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" data-name="Layer 1" viewBox="0 0 24 24" fill="#343a40" class="me-1" width="15" height="15"><path d="m18,5.92c0-2.162-1.758-3.92-3.92-3.92H3.92C1.758,2,0,3.758,0,5.92c0,.935.335,1.841.944,2.551l5.056,5.899v3.63c0,.315.148.611.4.8l4,3c.177.132.388.2.6.2.152,0,.306-.035.447-.105.339-.169.553-.516.553-.895v-6.63l5.056-5.899c.609-.71.944-1.616.944-2.551Zm-2.462,1.25l-5.297,6.18c-.155.181-.241.412-.241.651v5l-2-1.5v-3.5c0-.239-.085-.47-.241-.651L2.462,7.169c-.298-.348-.462-.792-.462-1.25,0-1.059.861-1.92,1.92-1.92h10.16c1.059,0,1.92.861,1.92,1.92,0,.458-.164.902-.462,1.25Zm8.462,12.831c0,.552-.448,1-1,1h-8c-.552,0-1-.448-1-1s.448-1,1-1h8c.552,0,1,.448,1,1Zm0-4c0,.552-.448,1-1,1h-8c-.552,0-1-.448-1-1s.448-1,1-1h8c.552,0,1,.448,1,1Zm-6-5h5c.552,0,1,.448,1,1s-.448,1-1,1h-5c-.552,0-1-.448-1-1s.448-1,1-1Z"/></svg>
                                            <?=lang('Nav.filter');?>
                                        </div>
                                    </a>
                                </nav>

                                <div id="filterForm" class="accordion-collapse collapse show" data-bs-parent="#accordionFilterForm">
                                    <div class="accordion-body p-0">
                                        <?=form_open('',['class'=>'row g-2 align-items-center filterForm','novalidate'=>'novalidate']);?>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fi fi-rr-calendar-clock"></i></span>
                                                <input type="text" class="form-control start-scoreLog" placeholder="<?=lang('Input.startdate');?>" name="startdate" value="<?=date('Y/m/d');?>" readOnly>
                                            </div>
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fi fi-rr-calendar-clock"></i></span>
                                                <input type="text" class="form-control end-scoreLog" placeholder="<?=lang('Input.enddate');?>" name="enddate" value="<?=date('Y/m/d');?>" readOnly>
                                            </div>
                                        </div>
                                        <!---
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <input type="text" class="form-control" placeholder="<?//=lang('Input.username');?>" name="username">
                                        </div>
                                        --->
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <select class="form-select" name="status">
                                            <option value="" selected><?=lang('Input.selectstatus');?></option>
                                            <option value="Approved"><?=lang('Label.success');?></option>
                                            <option value="Rejected"><?=lang('Label.fail');?></option>
                                            <option value="Pending"><?=lang('Label.pending');?></option>
                                            </select>
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#FFF" class="me-1" width="15" height="15"><path d="M23.707,22.293l-5.969-5.969a10.016,10.016,0,1,0-1.414,1.414l5.969,5.969a1,1,0,0,0,1.414-1.414ZM10,18a8,8,0,1,1,8-8A8.009,8.009,0,0,1,10,18Z"/></svg>
                                                <?=lang('Nav.search');?>
                                            </button>
                                        </div>
                                        <?=form_close();?>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!--- End Filter --->

                        <!--- Table --->
                        <table id="scoreLogTable" class="w-100 nowrap table table-hover">
                        <thead>
                            <tr>
                            <th><?=lang('Input.createddate');?></th>
                            <th><?=lang('Input.status');?></th>
                            <th><?=lang('Input.username');?></th>
                            <th><?=lang('Input.from');?></th>
                            <th><?=lang('Input.to');?></th>
                            <th><?=lang('Input.amount');?></th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                            <th class="text-end" colspan="5"><?=lang('Label.total');?></th>
                            <th class="text-end">&nbsp;</th>
                            </tr>
                        </tfoot>
                        <tbody></tbody>
                        </table>
                        <!--- End Table --->
                        <!--- End Score Log --->
                    </div>
                    <div class="tab-pane fade" id="nav-winlose" role="tabpanel" aria-labelledby="nav-winlose-tab" tabindex="0">
                        <!--- Winlose Report --->
                        <!--- Filter --->
                        <section class="accordion px-3 mb-3" id="accordionFilterForm">
                            <div class="accordion-item border-0 bg-transparent">
                                <nav class="text-end mb-2">
                                    <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="collapse" data-bs-target="#filterForm" aria-expanded="true" aria-controls="filterForm">
                                        <div class="d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" data-name="Layer 1" viewBox="0 0 24 24" fill="#343a40" class="me-1" width="15" height="15"><path d="m18,5.92c0-2.162-1.758-3.92-3.92-3.92H3.92C1.758,2,0,3.758,0,5.92c0,.935.335,1.841.944,2.551l5.056,5.899v3.63c0,.315.148.611.4.8l4,3c.177.132.388.2.6.2.152,0,.306-.035.447-.105.339-.169.553-.516.553-.895v-6.63l5.056-5.899c.609-.71.944-1.616.944-2.551Zm-2.462,1.25l-5.297,6.18c-.155.181-.241.412-.241.651v5l-2-1.5v-3.5c0-.239-.085-.47-.241-.651L2.462,7.169c-.298-.348-.462-.792-.462-1.25,0-1.059.861-1.92,1.92-1.92h10.16c1.059,0,1.92.861,1.92,1.92,0,.458-.164.902-.462,1.25Zm8.462,12.831c0,.552-.448,1-1,1h-8c-.552,0-1-.448-1-1s.448-1,1-1h8c.552,0,1,.448,1,1Zm0-4c0,.552-.448,1-1,1h-8c-.552,0-1-.448-1-1s.448-1,1-1h8c.552,0,1,.448,1,1Zm-6-5h5c.552,0,1,.448,1,1s-.448,1-1,1h-5c-.552,0-1-.448-1-1s.448-1,1-1Z"/></svg>
                                            <?=lang('Nav.filter');?>
                                        </div>
                                    </a>
                                </nav>

                                <div id="filterForm" class="accordion-collapse collapse show" data-bs-parent="#accordionFilterForm">
                                    <div class="accordion-body p-0">
                                        <?=form_open('',['class'=>'row g-2 align-items-center filterForm','novalidate'=>'novalidate'],['parent'=>$parent]);?>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fi fi-rr-calendar-clock"></i></span>
                                                <input type="text" class="form-control start-winlose" placeholder="<?=lang('Input.startdate');?>" name="startdate" value="<?=date('Y-m-d',strtotime("-1 days"));?>" readOnly>
                                            </div>
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fi fi-rr-calendar-clock"></i></span>
                                                <input type="text" class="form-control end-winlose" placeholder="<?=lang('Input.enddate');?>" name="enddate" value="<?=date('Y-m-d',strtotime("-1 days"));?>" readOnly>
                                            </div>
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#FFF" class="me-1" width="15" height="15"><path d="M23.707,22.293l-5.969-5.969a10.016,10.016,0,1,0-1.414,1.414l5.969,5.969a1,1,0,0,0,1.414-1.414ZM10,18a8,8,0,1,1,8-8A8.009,8.009,0,0,1,10,18Z"/></svg>
                                                <?=lang('Nav.search');?>
                                            </button>
                                        </div>
                                        <?=form_close();?>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!--- End Filter --->

                        <!--- Breadcrumb --->
                        <section class="px-4 py-3">
                            <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='currentColor'/%3E%3C/svg%3E&#34;);" aria-label="breadcrumb">
                                <ol class="breadcrumb m-0" id="breadcrumb">
                                    <li class="breadcrumb-item"><a class="text-decoration-none txt-rapid" href="javascript:void(0);" data-index="0" onclick="loadparent()"><i class="fi fi-sr-home"></i></a></li>
                                </ol>
                            </nav>
                        </section>
                        <!--- End Breadcrumb --->

                        <!--- Table --->
                        <table id="winLoseTable" class="w-100 nowrap table table-hover">
                        <thead>
                        <tr>
                        <th>&nbsp;</th>
                        <th><?=lang('Input.username');?></th>
                        <th><?=lang('Input.fname');?></th>
                        <th><?=lang('Input.turnover');?></th>
                        <th><?=lang('Input.win');?></th>
                        <th><?=lang('Input.playerwinlose');?></th>
                        <th><?=lang('Input.jpwin');?></th>
                        <th><?=lang('Input.jpshare');?></th>
                        </tr>
                        </thead>
                        <tfoot>
                            <tr>
                            <th>&nbsp;</th>
                            <th class="text-end" colspan="2"><?=lang('Label.total');?></th>
                            <th class="text-end">&nbsp;</th>
                            <th class="text-end">&nbsp;</th>
                            <th class="text-end">&nbsp;</th>
                            <th class="text-end">&nbsp;</th>
                            <th class="text-end">&nbsp;</th>
                            </tr>
                        </tfoot>
                        <tbody></tbody>
                        </table>
                        <!--- End Table --->
                        <!--- End Winlose Report --->
                    </div>
                    <div class="tab-pane fade" id="nav-affDownline" role="tabpanel" aria-labelledby="nav-affDownline-tab" tabindex="0">
                        <!--- Affiliate Downline --->
                        <!--- Filter --->
                        <section class="accordion px-3 mb-3" id="accordionFilterForm">
                            <div class="accordion-item border-0 bg-transparent">
                                <nav class="text-end mb-2">
                                    <!---
                                    <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="modal" data-bs-target=".modal-newMember">
                                        <div class="d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                                            <?//=lang('Nav.member');?>
                                        </div>
                                    </a>
                                    --->
                                    <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="collapse" data-bs-target="#filterForm" aria-expanded="true" aria-controls="filterForm">
                                        <div class="d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" data-name="Layer 1" viewBox="0 0 24 24" fill="#343a40" class="me-1" width="15" height="15"><path d="m18,5.92c0-2.162-1.758-3.92-3.92-3.92H3.92C1.758,2,0,3.758,0,5.92c0,.935.335,1.841.944,2.551l5.056,5.899v3.63c0,.315.148.611.4.8l4,3c.177.132.388.2.6.2.152,0,.306-.035.447-.105.339-.169.553-.516.553-.895v-6.63l5.056-5.899c.609-.71.944-1.616.944-2.551Zm-2.462,1.25l-5.297,6.18c-.155.181-.241.412-.241.651v5l-2-1.5v-3.5c0-.239-.085-.47-.241-.651L2.462,7.169c-.298-.348-.462-.792-.462-1.25,0-1.059.861-1.92,1.92-1.92h10.16c1.059,0,1.92.861,1.92,1.92,0,.458-.164.902-.462,1.25Zm8.462,12.831c0,.552-.448,1-1,1h-8c-.552,0-1-.448-1-1s.448-1,1-1h8c.552,0,1,.448,1,1Zm0-4c0,.552-.448,1-1,1h-8c-.552,0-1-.448-1-1s.448-1,1-1h8c.552,0,1,.448,1,1Zm-6-5h5c.552,0,1,.448,1,1s-.448,1-1,1h-5c-.552,0-1-.448-1-1s.448-1,1-1Z"/></svg>
                                            <?=lang('Nav.filter');?>
                                        </div>
                                    </a>
                                </nav>

                                <div id="filterForm" class="accordion-collapse collapse show" data-bs-parent="#accordionFilterForm">
                                    <div class="accordion-body p-0">
                                        <?=form_open('',['class'=>'row g-2 align-items-center filterForm','novalidate'=>'novalidate'],['parent'=>$parent]);?>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <input type="tel" class="form-control" pattern="^[0-9]{9,}$" placeholder="<?=lang('Input.mobileno');?>" name="mobileNo">
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <select class="form-select" name="status">
                                            <option value="" selected><?=lang('Input.selectstatus');?></option>
                                            <option value="active"><?=lang('Label.active');?></option>
                                            <option value="deactivated"><?=lang('Label.inactive');?></option>
                                            </select>
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#FFF" class="me-1" width="15" height="15"><path d="M23.707,22.293l-5.969-5.969a10.016,10.016,0,1,0-1.414,1.414l5.969,5.969a1,1,0,0,0,1.414-1.414ZM10,18a8,8,0,1,1,8-8A8.009,8.009,0,0,1,10,18Z"/></svg>
                                                <?=lang('Nav.search');?>
                                            </button>
                                        </div>
                                        <?=form_close();?>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!--- End Filter --->

                        <!--- Table --->
                        <table id="affDownlineTable" class="w-100 nowrap table table-hover">
                        <thead>
                        <tr>
                        <th><?=lang('Input.username');?></th>
                        <th><?=lang('Input.fname');?></th>
                        <th><?=lang('Input.mobileno');?></th>
                        <th><?=lang('Input.balance');?></th>
                        <!-- <th><?//=lang('Input.profitwallet');?></th> -->
                        <th><?=lang('Input.totaldep');?></th>
                        <th><?=lang('Input.totalwit');?></th>
                        <th class="none"><?=lang('Input.lastlogin');?></th>
                        <th class="none"><?=lang('Input.createddate');?></th>
                        <th class="none"><?=lang('Input.action');?></th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                        </table>
                        <!--- End Table --->
                        <!--- End Affiliate Downline --->
                    </div>
                    <div class="tab-pane fade" id="nav-userPromo" role="tabpanel" aria-labelledby="nav-userPromo-tab" tabindex="0">
                        <!--- Affiliate Downline --->
                        <!--- Filter --->
                        <section class="accordion px-3 mb-3" id="accordionFilterForm">
                            <div class="accordion-item border-0 bg-transparent">
                                <nav class="text-end mb-2">
                                    <!---
                                    <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="modal" data-bs-target=".modal-newMember">
                                        <div class="d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                                            <?//=lang('Nav.member');?>
                                        </div>
                                    </a>
                                    --->
                                    <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="collapse" data-bs-target="#filterForm" aria-expanded="true" aria-controls="filterForm">
                                        <div class="d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" data-name="Layer 1" viewBox="0 0 24 24" fill="#343a40" class="me-1" width="15" height="15"><path d="m18,5.92c0-2.162-1.758-3.92-3.92-3.92H3.92C1.758,2,0,3.758,0,5.92c0,.935.335,1.841.944,2.551l5.056,5.899v3.63c0,.315.148.611.4.8l4,3c.177.132.388.2.6.2.152,0,.306-.035.447-.105.339-.169.553-.516.553-.895v-6.63l5.056-5.899c.609-.71.944-1.616.944-2.551Zm-2.462,1.25l-5.297,6.18c-.155.181-.241.412-.241.651v5l-2-1.5v-3.5c0-.239-.085-.47-.241-.651L2.462,7.169c-.298-.348-.462-.792-.462-1.25,0-1.059.861-1.92,1.92-1.92h10.16c1.059,0,1.92.861,1.92,1.92,0,.458-.164.902-.462,1.25Zm8.462,12.831c0,.552-.448,1-1,1h-8c-.552,0-1-.448-1-1s.448-1,1-1h8c.552,0,1,.448,1,1Zm0-4c0,.552-.448,1-1,1h-8c-.552,0-1-.448-1-1s.448-1,1-1h8c.552,0,1,.448,1,1Zm-6-5h5c.552,0,1,.448,1,1s-.448,1-1,1h-5c-.552,0-1-.448-1-1s.448-1,1-1Z"/></svg>
                                            <?=lang('Nav.filter');?>
                                        </div>
                                    </a>
                                </nav>

                                <div id="filterForm" class="accordion-collapse collapse show" data-bs-parent="#accordionFilterForm">
                                    <div class="accordion-body p-0">
                                        <?=form_open('',['class'=>'row g-2 align-items-center filterForm','novalidate'=>'novalidate'],['parent'=>$parent]);?>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <input type="text" class="form-control" placeholder="<?=lang('Input.promotion');?> ID" name="promotionId">
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <select class="form-select" name="status">
                                            <option value="" selected><?=lang('Input.selectstatus');?></option>
                                            <option value="active"><?=lang('Label.active');?></option>
                                            <option value="completed"><?=lang('Label.success');?></option>
                                            <option value="pending"><?=lang('Label.pending');?></option>
                                            </select>
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#FFF" class="me-1" width="15" height="15"><path d="M23.707,22.293l-5.969-5.969a10.016,10.016,0,1,0-1.414,1.414l5.969,5.969a1,1,0,0,0,1.414-1.414ZM10,18a8,8,0,1,1,8-8A8.009,8.009,0,0,1,10,18Z"/></svg>
                                                <?=lang('Nav.search');?>
                                            </button>
                                        </div>
                                        <?=form_close();?>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!--- End Filter --->

                        <!--- Table --->
                        <table id="userPromoTable" class="w-100 nowrap table table-hover">
                        <thead>
                        <tr>
                        <th><?=lang('Input.createddate');?></th>
                        <th><?=lang('Input.username');?></th>
                        <th><?=lang('Input.status');?></th>
                        <th><?=lang('Input.title');?></th>
                        <th><?=lang('Input.amount');?></th>
                        <th><?=lang('Input.bonus');?></th>
                        <th><?=lang('Input.turnover');?></th>
                        <th><?=lang('Input.turnoverrequried');?></th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                        </table>
                        <!--- End Table --->
                        <!--- End Affiliate Downline --->
                    </div>
                    <div class="tab-pane fade" id="nav-userPerformance" role="tabpanel" aria-labelledby="nav-userPerformance-tab" tabindex="0">
                        <!--- User Performance --->
                        <!--- Filter --->
                        <section class="accordion px-3 mb-3" id="accordionFilterForm">
                            <div class="accordion-item border-0 bg-transparent">
                                <nav class="text-end mb-2">
                                    <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="collapse" data-bs-target="#filterForm" aria-expanded="true" aria-controls="filterForm">
                                        <div class="d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" data-name="Layer 1" viewBox="0 0 24 24" fill="#343a40" class="me-1" width="15" height="15"><path d="m18,5.92c0-2.162-1.758-3.92-3.92-3.92H3.92C1.758,2,0,3.758,0,5.92c0,.935.335,1.841.944,2.551l5.056,5.899v3.63c0,.315.148.611.4.8l4,3c.177.132.388.2.6.2.152,0,.306-.035.447-.105.339-.169.553-.516.553-.895v-6.63l5.056-5.899c.609-.71.944-1.616.944-2.551Zm-2.462,1.25l-5.297,6.18c-.155.181-.241.412-.241.651v5l-2-1.5v-3.5c0-.239-.085-.47-.241-.651L2.462,7.169c-.298-.348-.462-.792-.462-1.25,0-1.059.861-1.92,1.92-1.92h10.16c1.059,0,1.92.861,1.92,1.92,0,.458-.164.902-.462,1.25Zm8.462,12.831c0,.552-.448,1-1,1h-8c-.552,0-1-.448-1-1s.448-1,1-1h8c.552,0,1,.448,1,1Zm0-4c0,.552-.448,1-1,1h-8c-.552,0-1-.448-1-1s.448-1,1-1h8c.552,0,1,.448,1,1Zm-6-5h5c.552,0,1,.448,1,1s-.448,1-1,1h-5c-.552,0-1-.448-1-1s.448-1,1-1Z"/></svg>
                                            <?=lang('Nav.filter');?>
                                        </div>
                                    </a>
                                </nav>

                                <div id="filterForm" class="accordion-collapse collapse show" data-bs-parent="#accordionFilterForm">
                                    <div class="accordion-body p-0">
                                        <?=form_open('',['class'=>'row g-2 align-items-center filterForm','novalidate'=>'novalidate']);?>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fi fi-rr-calendar-clock"></i></span>
                                                <input type="text" class="form-control start-userPerformance" placeholder="<?=lang('Input.startdate');?>" name="startdate" value="<?=date('Y-m-d');?>" readOnly>
                                            </div>
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fi fi-rr-calendar-clock"></i></span>
                                                <input type="text" class="form-control end-userPerformance" placeholder="<?=lang('Input.enddate');?>" name="enddate" value="<?=date('Y-m-d');?>" readOnly>
                                            </div>
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#FFF" class="me-1" width="15" height="15"><path d="M23.707,22.293l-5.969-5.969a10.016,10.016,0,1,0-1.414,1.414l5.969,5.969a1,1,0,0,0,1.414-1.414ZM10,18a8,8,0,1,1,8-8A8.009,8.009,0,0,1,10,18Z"/></svg>
                                                <?=lang('Nav.search');?>
                                            </button>
                                        </div>
                                        <?=form_close();?>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!--- End Filter --->

                        <!--- Table --->
                        <table id="userPerformanceTable" class="w-100 nowrap table table-hover table-bordered">
                        <thead>
                            <tr>
                            <th>&nbsp;</th>
                            <th>&nbsp;</th>
                            <th>&nbsp;</th>
                            <th>&nbsp;</th>
                            <th>&nbsp;</th>
                            <th colspan="5" class="text-center"><?=lang('Label.deposit');?></th>
                            <th colspan="5" class="text-center"><?=lang('Label.withdrawal');?></th>
                            <th colspan="4" class="text-center"><?=lang('Label.promotion');?></th>
                            <th colspan="4" class="text-center"><?=lang('Label.adjustment');?></th>
                            <th colspan="4" class="text-center"><?=lang('Label.chip2cash');?> (<?=lang('Label.promotion');?>)</th>
                            <th colspan="4" class="text-center"><?=lang('Label.chip');?></th>
                            <th colspan="4" class="text-center"><?=lang('Input.regfreechip');?></th>
                            <th>&nbsp;</th>
                            <th>&nbsp;</th>
                            </tr>
                            <tr>
                            <th>&nbsp;</th>
                            <th>&nbsp;</th>
                            <th>&nbsp;</th>
                            <th>&nbsp;</th>
                            <th>&nbsp;</th>
                            <th colspan="3" class="text-center text-primary"><?=lang('Label.today');?></th>
                            <th colspan="2" class="text-center"><?=lang('Label.total');?></th>
                            <th colspan="3" class="text-center text-primary"><?=lang('Label.today');?></th>
                            <th colspan="2" class="text-center"><?=lang('Label.total');?></th>
                            <th colspan="2" class="text-center text-primary"><?=lang('Label.today');?></th>
                            <th colspan="2" class="text-center"><?=lang('Label.total');?></th>
                            <th colspan="2" class="text-center text-primary"><?=lang('Label.today');?></th>
                            <th colspan="2" class="text-center"><?=lang('Label.total');?></th>
                            <th colspan="2" class="text-center text-primary"><?=lang('Label.today');?></th>
                            <th colspan="2" class="text-center"><?=lang('Label.total');?></th>
                            <th colspan="2" class="text-center text-primary"><?=lang('Label.today');?></th>
                            <th colspan="2" class="text-center"><?=lang('Label.total');?></th>
                            <th colspan="2" class="text-center text-primary"><?=lang('Label.today');?></th>
                            <th colspan="2" class="text-center"><?=lang('Label.total');?></th>
                            <th>&nbsp;</th>
                            <th>&nbsp;</th>
                            </tr>
                            <tr>
                            <th><?=lang('Input.username');?></th>
                            <th><?=lang('Input.firstdep');?></th>
                            <th><?=lang('Input.firstwit');?></th>
                            <th><?=lang('Input.lastdep');?></th>
                            <th><?=lang('Input.lastwit');?></th>

                            <th class="text-primary"><?=lang('Input.today1stdep');?></th>
                            <th class="text-primary"><?=lang('Input.numtotaldep');?></th>
                            <th class="text-primary"><?=lang('Input.totaldep');?></th>
                            <th><?=lang('Input.numtotaldep');?></th>
                            <th><?=lang('Input.totaldep');?></th>

                            <th class="text-primary"><?=lang('Input.today1stwit');?></th>
                            <th class="text-primary"><?=lang('Input.numtotalwit');?></th>
                            <th class="text-primary"><?=lang('Input.totalwit');?></th>
                            <th><?=lang('Input.numtotalwit');?></th>
                            <th><?=lang('Input.totalwit');?></th>

                            <th class="text-primary"><?=lang('Input.numtotalpromo');?></th>
                            <th class="text-primary"><?=lang('Input.totalpromo');?></th>
                            <th><?=lang('Input.numtotalpromo');?></th>
                            <th><?=lang('Input.totalpromo');?></th>

                            <th class="text-primary"><?=lang('Input.numtotaladjust');?></th>
                            <th class="text-primary"><?=lang('Input.totaladjust');?></th>
                            <th><?=lang('Input.numtotaladjust');?></th>
                            <th><?=lang('Input.totaladjust');?></th>

                            <th class="text-primary"><?=lang('Input.numtotalconvertcash');?></th>
                            <th class="text-primary"><?=lang('Input.totalchip2cash');?></th>
                            <th><?=lang('Input.numtotalconvertcash');?></th>
                            <th><?=lang('Input.totalchip2cash');?></th>

                            <th class="text-primary"><?=lang('Input.numtotalchip');?></th>
                            <th class="text-primary"><?=lang('Input.totalchip');?></th>
                            <th><?=lang('Input.numtotalchip');?></th>
                            <th><?=lang('Input.totalchip');?></th>

                            <th class="text-primary"><?=lang('Input.numtotalchip');?></th>
                            <th class="text-primary"><?=lang('Input.totalchip');?></th>
                            <th><?=lang('Input.numtotalchip');?></th>
                            <th><?=lang('Input.totalchip');?></th>

                            <th><?=lang('Input.todaynet');?></th>
                            <th><?=lang('Input.totalnet');?></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        </table>
                        <!--- End Table --->
                        <!--- End User Performance --->
                    </div>
                    <div class="tab-pane fade" id="nav-userSetting" role="tabpanel" aria-labelledby="nav-userSetting-tab" tabindex="0">
                        <!--- User Settings --->
                        <dl class="row gx-3 mb-3">
                            <dd class="col-xl-3 col-lg-4 col-md-4 col-6">
                                <section class="card">
                                    <h4 class="card-header d-flex justify-content-between bg-white">
                                        <?=lang('Label.deposit');?>
                                        <button id="status-allowDep" class="btn btn-sm text-lowercase"></button>
                                    </h4>
                                    <div class="card-body">
                                        <?=form_open('',['class'=>'form-validation modifyUserDepMinMax','novalidate'=>'novalidate']);?>
                                        <div class="mb-3">
                                            <label class="form-label"><?=lang('Input.mindep');?></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><?=$_ENV['currency'];?></span>
                                                <input type="number" min="0" class="form-control" name="minDeposit" required>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label"><?=lang('Input.maxdep');?></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><?=$_ENV['currency'];?></span>
                                                <input type="number" min="0" class="form-control" name="maxDeposit" required>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                                        </div>
                                        <?=form_close();?>
                                    </div>
                                </section>
                            </dd>
                            <dd class="col-xl-3 col-lg-4 col-md-4 col-6">
                                <section class="card">
                                    <h4 class="card-header d-flex justify-content-between bg-white">
                                        <?=lang('Label.withdrawal');?>
                                        <button id="status-allowWit" class="btn btn-sm text-lowercase"></button>
                                    </h4>
                                    <div class="card-body">
                                        <?=form_open('',['class'=>'form-validation modifyUserWitMinMax','novalidate'=>'novalidate']);?>
                                        <div class="mb-3">
                                            <label class="form-label"><?=lang('Input.minwit');?></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><?=$_ENV['currency'];?></span>
                                                <input type="number" min="0" class="form-control" name="minWithdrawal" required>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label"><?=lang('Input.maxwit');?></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><?=$_ENV['currency'];?></span>
                                                <input type="number" min="0" class="form-control" name="maxWithdrawal" required>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                                        </div>
                                        <?=form_close();?>
                                    </div>
                                </section>
                            </dd>
                            <dd class="col-xl-3 col-lg-4 col-md-4 col-6">
                                <section class="card">
                                    <h4 class="card-header d-flex justify-content-between bg-white">
                                        <?=lang('Input.comm');?>
                                    </h4>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <!--- Reg.FreeChip --->
                                            <div class="row g-3 align-items-center justify-content-between">
                                                <div class="col-auto">
                                                    <label class="col-form-label"><?=lang('Input.regfreechip');?></label>
                                                </div>
                                                <div class="col-auto">
                                                    <button id="status-allowRegFreeChip" class="btn btn-sm text-lowercase"></button>
                                                </div>
                                            </div>
                                            <!--- End Reg.FreeChip --->
                                        </li>
                                        <li class="list-group-item">
                                            <!--- Vip --->
                                            <div class="row g-3 align-items-center justify-content-between">
                                                <div class="col-auto">
                                                    <label class="col-form-label"><?=lang('Nav.viprank');?></label>
                                                </div>
                                                <div class="col-auto">
                                                    <button id="status-allowVip" class="btn btn-sm text-lowercase"></button>
                                                </div>
                                            </div>
                                            <!--- End Vip --->
                                        </li>
                                        <li class="list-group-item">
                                            <!--- Check-in --->
                                            <div class="row g-3 align-items-center justify-content-between">
                                                <div class="col-auto">
                                                    <label class="col-form-label"><?=lang('Nav.dailycheckin');?></label>
                                                </div>
                                                <div class="col-auto">
                                                    <button id="status-allowCheckIn" class="btn btn-sm text-lowercase"></button>
                                                </div>
                                            </div>
                                            <!--- End Check-in --->
                                        </li>
                                        <li class="list-group-item">
                                            <!--- Affiliate --->
                                            <div class="row g-3 align-items-center justify-content-between">
                                                <div class="col-auto">
                                                    <label class="col-form-label"><?=lang('Nav.affiliatesetting');?></label>
                                                </div>
                                                <div class="col-auto">
                                                    <button id="status-allowAffiliate" class="btn btn-sm text-lowercase"></button>
                                                </div>
                                            </div>
                                            <!--- End Affiliate --->
                                        </li>
                                    </ul>
                                </section>
                            </dd>
                            <dd class="col-xl-3 col-lg-4 col-md-4 col-6">
                                <section class="card">
                                    <h4 class="card-header d-flex justify-content-between bg-white">
                                        <?=lang('Label.otherusersetting');?>
                                    </h4>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <!--- Transfer --->
                                            <div class="row g-3 align-items-center justify-content-between">
                                                <div class="col-auto">
                                                    <label class="col-form-label"><?=lang('Input.utransfer');?></label>
                                                </div>
                                                <div class="col-auto">
                                                    <button id="status-allowTransfer" class="btn btn-sm text-lowercase"></button>
                                                </div>
                                            </div>
                                            <!--- End Transfer --->
                                        </li>
                                        <li class="list-group-item">
                                            <!--- Convert --->
                                            <div class="row g-3 align-items-center justify-content-between">
                                                <div class="col-auto">
                                                    <label class="col-form-label"><?=lang('Input.walletconvert');?></label>
                                                </div>
                                                <div class="col-auto">
                                                    <button id="status-allowConvert" class="btn btn-sm text-lowercase"></button>
                                                </div>
                                            </div>
                                            <!--- End Convert --->
                                        </li>
                                        <li class="list-group-item">
                                            <!--- Shop Mode --->
                                            <div class="row g-3 align-items-center justify-content-between">
                                                <div class="col-auto">
                                                    <label class="col-form-label"><?=lang('Input.shopmode');?></label>
                                                </div>
                                                <div class="col-auto">
                                                    <button id="status-activeShopMode" class="btn btn-sm text-lowercase"></button>
                                                </div>
                                            </div>
                                            <!--- End Shop Mode --->
                                        </li>
                                        <li class="list-group-item">
                                            <!--- Off Announcement --->
                                            <div class="row g-3 align-items-center justify-content-between">
                                                <div class="col-auto">
                                                    <label class="col-form-label"><?=lang('Input.offannc');?></label>
                                                </div>
                                                <div class="col-auto">
                                                    <button id="status-activeAnnc" class="btn btn-sm text-lowercase"></button>
                                                </div>
                                            </div>
                                            <!--- End Off Announcement --->
                                        </li>
                                    </ul>
                                </section>
                            </dd>
                            <dd class="col-xl-6 col-lg-6 col-md-12 col-12">
                                <!--- Game Provider --->
                                <section class="card">
                                    <h4 class="card-header d-flex justify-content-between bg-white">
                                        <?=lang('Input.excludelist');?>
                                    </h4>
                                    <article class="card-body">
                                        <ul class="list-unstyled row g-3" id="allow-vendors"></ul>
                                    </article>
                                </section>
                                <!--- End Game Provider --->
                            </dd>
                            <dd class="col-xl-6 col-lg-6 col-md-12 col-12">
                                <!--- Member Group --->
                                <section class="card">
                                    <h4 class="card-header d-flex justify-content-between bg-white">
                                        <?=lang('Nav.membergroup');?>
                                    </h4>
                                    <article class="card-body">
                                        <ul class="list-unstyled row g-3" id="join-memberGroup"></ul>
                                    </article>
                                </section>
                                <!--- End Member Group --->
                            </dd>
                        </dl>
                        <!--- End User Settings --->
                    </div>
                    <div class="tab-pane fade" id="nav-downlineMember" role="tabpanel" aria-labelledby="nav-downlineMember-tab" tabindex="0">
                        <!--- Downline Member --->
                        <!--- Filter --->
                        <section class="accordion px-3 mb-3" id="accordionFilterForm">
                            <div class="accordion-item border-0 bg-transparent">
                                <nav class="text-end mb-2">
                                    <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="collapse" data-bs-target="#filterForm" aria-expanded="true" aria-controls="filterForm">
                                        <div class="d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" data-name="Layer 1" viewBox="0 0 24 24" fill="#343a40" class="me-1" width="15" height="15"><path d="m18,5.92c0-2.162-1.758-3.92-3.92-3.92H3.92C1.758,2,0,3.758,0,5.92c0,.935.335,1.841.944,2.551l5.056,5.899v3.63c0,.315.148.611.4.8l4,3c.177.132.388.2.6.2.152,0,.306-.035.447-.105.339-.169.553-.516.553-.895v-6.63l5.056-5.899c.609-.71.944-1.616.944-2.551Zm-2.462,1.25l-5.297,6.18c-.155.181-.241.412-.241.651v5l-2-1.5v-3.5c0-.239-.085-.47-.241-.651L2.462,7.169c-.298-.348-.462-.792-.462-1.25,0-1.059.861-1.92,1.92-1.92h10.16c1.059,0,1.92.861,1.92,1.92,0,.458-.164.902-.462,1.25Zm8.462,12.831c0,.552-.448,1-1,1h-8c-.552,0-1-.448-1-1s.448-1,1-1h8c.552,0,1,.448,1,1Zm0-4c0,.552-.448,1-1,1h-8c-.552,0-1-.448-1-1s.448-1,1-1h8c.552,0,1,.448,1,1Zm-6-5h5c.552,0,1,.448,1,1s-.448,1-1,1h-5c-.552,0-1-.448-1-1s.448-1,1-1Z"/></svg>
                                            <?=lang('Nav.filter');?>
                                        </div>
                                    </a>
                                </nav>

                                <div id="filterForm" class="accordion-collapse collapse show" data-bs-parent="#accordionFilterForm">
                                    <div class="accordion-body p-0">
                                        <?=form_open('',['class'=>'row g-2 align-items-center filterForm','novalidate'=>'novalidate']);?>
                                        <!---
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <select class="form-select" name="roleMode">
                                            <option value="pf"><?//=lang('Label.ps');?></option>
                                            <option value="pt"><?//=lang('Label.pt');?></option>
                                            </select>
                                        </div>
                                        --->
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <input type="text" class="form-control" placeholder="<?=lang('Input.username');?>" name="username">
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <input type="tel" class="form-control" pattern="^[0-9]{9,}$" placeholder="<?=lang('Input.mobileno');?>" name="mobileNo">
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <select class="form-select" name="status">
                                            <option value="" selected><?=lang('Input.selectstatus');?></option>
                                            <option value="active"><?=lang('Label.active');?></option>
                                            <option value="deactivated"><?=lang('Label.inactive');?></option>
                                            </select>
                                        </div>
                                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#FFF" class="me-1" width="15" height="15"><path d="M23.707,22.293l-5.969-5.969a10.016,10.016,0,1,0-1.414,1.414l5.969,5.969a1,1,0,0,0,1.414-1.414ZM10,18a8,8,0,1,1,8-8A8.009,8.009,0,0,1,10,18Z"/></svg>
                                                <?=lang('Nav.search');?>
                                            </button>
                                        </div>
                                        <?=form_close();?>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!--- End Filter --->

                        <!--- Table --->
                        <table id="downlineMemberTable" class="w-100 nowrap table table-sm table-bordered table-hover">
                        <thead>
                        <tr>
                        <th><?=lang('Input.username');?></th>
                        <th><?=lang('Input.fname');?></th>
                        <th><?=lang('Input.mobileno');?></th>
                        <th><?=lang('Input.balance');?></th>
                        <!-- <th><?//=lang('Input.profitwallet');?></th> -->
                        <th><?=lang('Input.totaldep');?></th>
                        <th><?=lang('Input.totalwit');?></th>
                        <th class="none"><?=lang('Input.lastlogin');?></th>
                        <th class="none"><?=lang('Input.createddate');?></th>
                        <th class="none"><?=lang('Input.action');?></th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                        </table>
                        <!--- End Table --->
                        <!--- End Downline Member --->
                    </div>
                </div>
                <!--- End Tabs --->

            </div>
            <!---
            <div class="modal-footer">
                <button type="button" class="btn btn-light-dark btn-icon" data-bs-dismiss="modal"><i class="fi fi-rr-cross me-1"></i><?//=lang('Nav.discard');?></button>
            </div>
            --->
        </div>
    </div>
</section>
<!--- End Open User --->

<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    if( '<?=$_SESSION['lang']?>' == 'my' ) {
        langs = malay;
    } else if( '<?=$_SESSION['lang']?>' == 'cn' ) {
        langs = chinese;
    } else if( '<?=$_SESSION['lang']?>' == 'zh' ) {
        langs = tradchinese;
    } else if( '<?=$_SESSION['lang']?>' == 'th' ) {
        langs = thai;
    } else if( '<?=$_SESSION['lang']?>' == 'vn' ) {
        langs = viet;
    } else {
        langs = english;
    }

    airdatepicker();

    // Winlose dataTables
    var pageindex2 = 1, debug2 = false;
    const winLoseTable = $('#winLoseTable').DataTable({
        dom: "<'d-block'<'overflow-auto'tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
        // responsive: {
        //     details: {
        //         renderer: $.fn.dataTable.Responsive.renderer.tableAll({
        //             tableClass: 'w-auto table table-bordered'
        //         })
        //     }
        // },
        language: langs,
        ordering: false,
        pagingType: 'first_last_numbers',
        deferRender: true,
        serverSide: true,
        processing: true,
        destroy: true,
        pageLength: 20,
        ajax: function(data, callback, settings) {
            if (settings._iRecordsTotal == 0) {
                pageindex2 = 1;
            } else {
                var pageindex2 = settings._iDisplayStart/settings._iDisplayLength + 1;
            }

            // const parent = $('.modal-openUser [name=username]').val();
            const parent = $('#nav-winlose .filterForm [name=parent]').val();
            const startdate = $('#nav-winlose .filterForm [name=startdate]').val();
            const enddate = $('#nav-winlose .filterForm [name=enddate]').val();
            
            var payload = JSON.stringify({
                pageindex: pageindex2,
                rowperpage: data.length,
                start: startdate,
                end: enddate,
                parent: parent,
            });

            $.ajax({
                url: '/list-report/winlose',
                type: 'post',
                data: payload,
                contentType:"application/json; charset=utf-8",
                dataType:"json",
                success: function(res){
                    // console.log(res);
                    if( res.code==0 ) 
                    {
                        if( res.data!='no data' )
                        {
                            callback({
                                recordsTotal: res.totalRecord,
                                recordsFiltered: res.totalRecord,
                                data: res.data
                            });
                        } else {
                            callback({
                                recordsTotal: 0,
                                recordsFiltered: 0,
                                data: []
                            });
                        }
                    } else if( res.code==6 || res.code==7 ) {
                        swal.fire("", res.message + " (Code: "+res.code+")", "warning").then(() => {
                            userLogOut();
                        });
                    } else {
                        callback({
                            recordsTotal: 0,
                            recordsFiltered: 0,
                            data: []
                        });
                    }
                    return;
                }
            });
        },
        columns: [
            {
                "className": 'details-control',
                "orderable": false,
                "data": null,
                "defaultContent": ''
            },
            { "data": "0" },
            { "data": "1" },
            { "data": "2", render: $.fn.dataTable.render.number(',','.',2) },
            { "data": "3" },
            { "data": "4" },
            { "data": "5" },
            { "data": "6" },
        ],
        footerCallback: function ( row, data, start, end, display ) {
            var api = this.api(), data;
            var intVal = function(i){ return typeof i === 'string' ? i.replace(/[\$,]/g, '')*1 : typeof i === 'number' ? i : 0; };

            // var grandtotal = api.column(4).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // var subtotal = api.column(4, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // $(api.column(4).footer()).html('<span class="text-primary">' + subtotal.toFixed(2) +' ('+ grandtotal.toFixed(2) +')</span>');

            if( data!='' )
            {
                var totalLength = data[0].length;
                data[0].forEach( (item, index) => {
                    let col = 3;
                    let startCol = index + col;
                    
                    if( startCol<8 )
                    {
                        var totalOverAllPage = api.column(startCol).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
                        var truncate = parseFloat(totalOverAllPage).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
                        var sum = parseFloat(truncate) < 0 ? '<span class="text-danger">'+truncate+'</span>' : truncate;
                        $(api.column(startCol).footer()).html(sum);
                    }
                });
            } 
        },
        drawCallback: function() {
            // $('[data-bs-toggle="tooltip"]').tooltip();
            $('[data-bs-toggle="tooltip"]').tooltip('hide').tooltip();
        },
        aoColumnDefs: [{
            aTargets: [4,6,7],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            }
        }, {
            aTargets: [5],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            },
            fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                parseFloat(sData) < 0 ? $(nTd).addClass('text-danger') :  parseFloat(sData) > 0 ? $(nTd).addClass('text-success') : '';
            }
        }]
    });

    $('#nav-winlose #winLoseTable tbody').on('click', 'td.details-control', function() {
        var tr = $(this).closest('tr');
        var row = winLoseTable.row( tr );

        if(row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
            // Open this row
            row.child(format(row.data())).show();
            tr.addClass('shown');

            $('#nav-winlose .responseTable tbody tr').find('td').not('td:first-child').addClass('text-right');
        }
    });

    $('#nav-winlose .filterForm').off().on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            winLoseTable.draw();
        }
    });
    // End Winlose dataTables

    // Open User
    const openUserEvent = document.getElementById('modal-openUser');
    openUserEvent.addEventListener('hidden.bs.modal', function (event) {
        // const triggerSecondTabEl = document.querySelector('[data-bs-target="#nav-personal"]');
        // bootstrap.Tab.getInstance(triggerSecondTabEl).show();
        // localStorage.removeItem('lastTab');

        let triggerSecondTabEl = document.querySelector('#nav-tab-userSearch button.active');
        let triggerContentsTabEl = document.querySelector('#nav-tabContent-userSearch > .tab-pane.active');
        triggerSecondTabEl.classList.remove("active");
        triggerContentsTabEl.classList.remove(...["show","active"]);

        // console.log(triggerContentsTabEl);

        let trigger11TabEl = document.querySelector('#nav-tab-userSearch #nav-personal-tab');
        let trigger22TabEl = document.querySelector('#nav-tabContent-userSearch #nav-personal');
        trigger11TabEl.classList.add("active");
        trigger22TabEl.classList.add("show","active");

        $('form').removeClass('was-validated');
        $('form').trigger('reset');
        $('.modal-openUser #vipLevel2-list').html('');

        $('.btn-clear-turnover').show();
        $('.btn-user-games').show();
        $('.btn-manual-inout').show();
        $('.btn-set-free-score').show();
        $('.btn-set-promotion').show();
        $('.vip-group').show();
        $('#nav-userBankCard-tab').show();
        $('#nav-userPin-tab').show();
        $('#nav-betLog-tab').show();
        $('#nav-scoreLog-tab').show();
        $('#nav-downlineMember-tab').show();
        $('#nav-affDownline-tab').show();
    });
    openUserEvent.addEventListener('shown.bs.modal', function (event) {
        // getMemberVipLevels('vipLevel2-list');
        // $('.btn-agent-shares').hide();
    });

    const tabPersonalEvent = document.querySelector('[data-bs-target="#nav-personal"]');
    tabPersonalEvent.addEventListener('hidden.bs.tab', function (event) {
        $('#vipLevel2-list').html('');
    });
    tabPersonalEvent.addEventListener('shown.bs.tab', function (event) {
        let userId = $('.modifyPersonalForm [name="uid"]').val();
        let username = $('.modifyPersonalForm [name="username"]').val();
        getTheUser(userId,username);
    });

    const tabTransactionEvent = document.querySelector('[data-bs-target="#nav-transaction"]');
    tabTransactionEvent.addEventListener('hidden.bs.tab', function (event) {
        $('#list-transactionType').html('');
        $('#list-walletType').html('');
    });
    tabTransactionEvent.addEventListener('shown.bs.tab', function (event) {
        getTransactionTypes('list-transactionType');
        getWalletTypes('list-walletType');

        var pageindex = 1, debug = false;
        const historyTable = $('#historyTable').DataTable({
            dom: "<'d-block'<'overflow-auto'tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
            // responsive: {
            //     details: {
            //         renderer: $.fn.dataTable.Responsive.renderer.tableAll({
            //             tableClass: 'w-auto table table-bordered'
            //         })
            //     }
            // },
            language: langs,
            ordering: false,
            pagingType: 'first_last_numbers',
            deferRender: true,
            serverSide: true,
            processing: true,
            destroy: true,
            pageLength: 20,
            ajax: function(data, callback, settings) {
                if (settings._iRecordsTotal == 0) {
                    pageindex = 1;
                } else {
                    var pageindex = settings._iDisplayStart/settings._iDisplayLength + 1;
                }

                const parent = $('#nav-transaction .filterForm [name=parent]').val();
                const startdate = $('#nav-transaction .filterForm [name=startdate]').val();
                const enddate = $('#nav-transaction .filterForm [name=enddate]').val();
                const payId = $('#nav-transaction .filterForm [name=payId]').val();
                const transactionType = $('#nav-transaction .filterForm [name=transactionType] option:selected').val();
                const walletType = $('#nav-transaction .filterForm [name=walletType] option:selected').val();
                const status = $('#nav-transaction .filterForm [name=status] option:selected').val();
                const merchantRef = $('#nav-transaction .filterForm [name=merchantRef]').val();
                const payMethod = $('#nav-transaction .filterForm [name=payMethod]').val();
                const approvedBy = $('.filterForm [name=approvedBy]').val();

                // const username = $('#nav-transaction .filterForm [name=username]').val();
                const filterUsername = $('#nav-transaction .filterForm [name=username]').val();
                let username;
                if( filterUsername=='' ) {
                    username = $('.modal-openUser [name=username]').val();
                } else {
                    username = filterUsername;
                }
                
                var payload = JSON.stringify({
                    pageindex: pageindex,
                    rowperpage: data.length,
                    parent: parent,
                    start: startdate,
                    end: enddate,
                    payId: payId,
                    username: username,
                    transactionType: transactionType,
                    walletType: walletType,
                    status: status,
                    merchantRef: merchantRef,
                    payMethod: payMethod,
                    approvedBy: approvedBy,
                });

                $.ajax({
                    url: '/list-transaction-history',
                    type: 'post',
                    data: payload,
                    contentType:"application/json; charset=utf-8",
                    dataType:"json",
                    success: function(res){
                        // console.log(res);
                        if( res.code==0 ) 
                        {
                            if( res.data!='no data' )
                            {
                                callback({
                                    recordsTotal: res.totalRecord,
                                    recordsFiltered: res.totalRecord,
                                    data: res.data
                                });
                            } else {
                                callback({
                                    recordsTotal: 0,
                                    recordsFiltered: 0,
                                    data: []
                                });
                            }
                        } else if( res.code==6 || res.code==7 ) {
                            swal.fire("", res.message + " (Code: "+res.code+")", "warning").then(() => {
                                userLogOut();
                            });
                        } else {
                            callback({
                                recordsTotal: 0,
                                recordsFiltered: 0,
                                data: []
                            });
                        }
                        return;
                    }
                });
            },
            footerCallback: function ( row, data, start, end, display ) {
                var api = this.api(), data;
                var intVal = function(i){ return typeof i === 'string' ? i.replace(/[\$,]/g, '')*1 : typeof i === 'number' ? i : 0; };

                // var grandtotal = api.column(4).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
                // var subtotal = api.column(4, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
                // $(api.column(4).footer()).html('<span class="text-primary">' + subtotal.toFixed(2) +' ('+ grandtotal.toFixed(2) +')</span>');

                if( data!='' )
                {
                    var totalLength = data[0].length;
                    data[0].forEach( (item, index) => {
                        let col = 8;
                        let startCol = index + col;
                        
                        if( startCol<11 )
                        {
                            var totalOverAllPage = api.column(startCol).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
                            var truncate = parseFloat(totalOverAllPage).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
                            var sum = parseFloat(truncate) < 0 ? '<span class="text-danger">'+truncate+'</span>' : truncate;
                            $(api.column(startCol).footer()).html(sum);
                        }
                    });
                }
            },
            drawCallback: function() {
                // $('[data-bs-toggle="tooltip"]').tooltip();
                $('[data-bs-toggle="tooltip"]').tooltip('hide').tooltip();

                const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
                const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl));
            },
            aoColumnDefs: [{
                aTargets: [8,9,10,11,12,13],
                render: function ( data, type, row ) {
                    return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
                },
                fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                    parseFloat(sData) < 0 ? $(nTd).addClass('text-danger') : '';
                }
            }]
        });

        $('#nav-transaction .filterForm').off().on('submit', function(e) {
            e.preventDefault();

            if (this.checkValidity() !== false) {
                historyTable.draw();
            }
        });
    });

    const tabBetLogEvent = document.querySelector('[data-bs-target="#nav-betLog"]');
    tabBetLogEvent.addEventListener('hidden.bs.tab', function (event) {
        $('#list-gameCategoryCode').html('');
        $('#list-gameProviderId').html('');
    });
    tabBetLogEvent.addEventListener('shown.bs.tab', function (event) {
        getGameCategoriesInSelect('list-gameCategoryCode');
        getGameProvidersInSelect('list-gameProviderId');

        var pageindex = 1, debug = false;
        const betLogTable = $('#betLogTable').DataTable({
            dom: "<'d-block'<'overflow-auto'tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
            // responsive: {
            //     details: {
            //         renderer: $.fn.dataTable.Responsive.renderer.tableAll({
            //             tableClass: 'w-auto table table-bordered'
            //         })
            //     }
            // },
            language: langs,
            ordering: false,
            pagingType: 'first_last_numbers',
            deferRender: true,
            serverSide: true,
            processing: true,
            destroy: true,
            pageLength: 20,
            ajax: function(data, callback, settings) {
                if (settings._iRecordsTotal == 0) {
                    pageindex = 1;
                } else {
                    var pageindex = settings._iDisplayStart/settings._iDisplayLength + 1;
                }

                const parent = $('.modal-openUser [name=username]').val();
                const startdate = $('#nav-betLog .filterForm [name=startdate]').val();
                const enddate = $('#nav-betLog .filterForm [name=enddate]').val();
                const gameUsername = $('#nav-betLog .filterForm [name=gameUsername]').val();
                const gameCategoryId = $('#nav-betLog .filterForm [name=gameCategoryId] option:selected').val();
                const gameProviderId = $('#nav-betLog .filterForm [name=gameProviderId] option:selected').val();
                
                var payload = JSON.stringify({
                    pageindex: pageindex,
                    rowperpage: data.length,
                    parent: parent,
                    start: startdate,
                    end: enddate,
                    gameUsername: gameUsername,
                    gameCategoryId: gameCategoryId,
                    gameProviderId: gameProviderId,
                });

                $.ajax({
                    url: '/list-log/betting',
                    type: 'post',
                    data: payload,
                    contentType:"application/json; charset=utf-8",
                    dataType:"json",
                    success: function(res){
                        // console.log(res);
                        if( res.code==0 ) 
                        {
                            if( res.data!='no data' )
                            {
                                callback({
                                    recordsTotal: res.totalRecord,
                                    recordsFiltered: res.totalRecord,
                                    data: res.data
                                });
                            } else {
                                callback({
                                    recordsTotal: 0,
                                    recordsFiltered: 0,
                                    data: []
                                });
                            }
                        } else if( res.code==6 || res.code==7 ) {
                            swal.fire("", res.message + " (Code: "+res.code+")", "warning").then(() => {
                                userLogOut();
                            });
                        } else {
                            callback({
                                recordsTotal: 0,
                                recordsFiltered: 0,
                                data: []
                            });
                        }
                        return;
                    }
                });
            },
            footerCallback: function ( row, data, start, end, display ) {
                var api = this.api(), data;
                var intVal = function(i){ return typeof i === 'string' ? i.replace(/[\$,]/g, '')*1 : typeof i === 'number' ? i : 0; };

                // var grandtotal = api.column(4).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
                // var subtotal = api.column(4, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
                // $(api.column(4).footer()).html('<span class="text-primary">' + subtotal.toFixed(2) +' ('+ grandtotal.toFixed(2) +')</span>');

                if( data!='' )
                {
                    var totalLength = data[0].length;
                    data[0].forEach( (item, index) => {
                        let col = 5;
                        let startCol = index + col;
                        
                        if( startCol<11 )
                        {
                            var totalOverAllPage = api.column(startCol).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
                            var truncate = parseFloat(totalOverAllPage).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
                            var sum = parseFloat(truncate) < 0 ? '<span class="text-danger">'+truncate+'</span>' : truncate;
                            $(api.column(startCol).footer()).html(sum);
                        }
                    });
                }
            },
            drawCallback: function() {
                // $('[data-bs-toggle="tooltip"]').tooltip();
                $('[data-bs-toggle="tooltip"]').tooltip('hide').tooltip();
            },
            aoColumnDefs: [{
                aTargets: [5,6,7,8,9,10],
                render: function ( data, type, row ) {
                    return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
                },
                fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                    parseFloat(sData) < 0 ? $(nTd).addClass('text-danger') : '';
                }
            }]
        });

        $('#nav-betLog .filterForm').off().on('submit', function(e) {
            e.preventDefault();

            if (this.checkValidity() !== false) {
                betLogTable.draw();
            }
        });
    });

    const tabScoreLogEvent = document.querySelector('[data-bs-target="#nav-scoreLog"]');
    tabScoreLogEvent.addEventListener('shown.bs.tab', function (event) {
        var pageindex = 1, debug = false;
        const scoreLogTable = $('#scoreLogTable').DataTable({
            dom: "<'d-block'<'overflow-auto'tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
            // responsive: {
            //     details: {
            //         renderer: $.fn.dataTable.Responsive.renderer.tableAll({
            //             tableClass: 'w-auto table table-bordered'
            //         })
            //     }
            // },
            language: langs,
            ordering: false,
            pagingType: 'first_last_numbers',
            deferRender: true,
            serverSide: true,
            processing: true,
            destroy: true,
            pageLength: 20,
            ajax: function(data, callback, settings) {
                if (settings._iRecordsTotal == 0) {
                    pageindex = 1;
                } else {
                    var pageindex = settings._iDisplayStart/settings._iDisplayLength + 1;
                }

                const parent = $('.modal-openUser [name=username]').val();
                const startdate = $('#nav-scoreLog .filterForm [name=startdate]').val();
                const enddate = $('#nav-scoreLog .filterForm [name=enddate]').val();
                const status = $('#nav-scoreLog .filterForm [name=status] option:selected').val();
                
                var payload = JSON.stringify({
                    pageindex: pageindex,
                    rowperpage: data.length,
                    parent: parent,
                    start: startdate,
                    end: enddate,
                    status: status
                });

                $.ajax({
                    url: '/list-log/game-score',
                    type: 'post',
                    data: payload,
                    contentType:"application/json; charset=utf-8",
                    dataType:"json",
                    success: function(res){
                        // console.log(res);
                        if( res.code==0 ) 
                        {
                            if( res.data!='no data' )
                            {
                                callback({
                                    recordsTotal: res.totalRecord,
                                    recordsFiltered: res.totalRecord,
                                    data: res.data
                                });
                            } else {
                                callback({
                                    recordsTotal: 0,
                                    recordsFiltered: 0,
                                    data: []
                                });
                            }
                        } else if( res.code==6 || res.code==7 ) {
                            swal.fire("", res.message + " (Code: "+res.code+")", "warning").then(() => {
                                userLogOut();
                            });
                        } else {
                            callback({
                                recordsTotal: 0,
                                recordsFiltered: 0,
                                data: []
                            });
                        }
                        return;
                    }
                });
            },
            footerCallback: function ( row, data, start, end, display ) {
                var api = this.api(), data;
                var intVal = function(i){ return typeof i === 'string' ? i.replace(/[\$,]/g, '')*1 : typeof i === 'number' ? i : 0; };

                // var grandtotal = api.column(4).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
                // var subtotal = api.column(4, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
                // $(api.column(4).footer()).html('<span class="text-primary">' + subtotal.toFixed(2) +' ('+ grandtotal.toFixed(2) +')</span>');

                if( data!='' )
                {
                    var totalLength = data[0].length;
                    data[0].forEach( (item, index) => {
                        let col = 5;
                        let startCol = index + col;
                        
                        if( startCol<6 )
                        {
                            var totalOverAllPage = api.column(startCol).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
                            var truncate = parseFloat(totalOverAllPage).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
                            var sum = parseFloat(truncate) < 0 ? '<span class="text-danger">'+truncate+'</span>' : truncate;
                            $(api.column(startCol).footer()).html(sum);
                        }
                    });
                }
            },
            drawCallback: function() {
                // $('[data-bs-toggle="tooltip"]').tooltip();
                $('[data-bs-toggle="tooltip"]').tooltip('hide').tooltip();
            },
            aoColumnDefs: [{
                aTargets: [5],
                render: function ( data, type, row ) {
                    return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
                },
                fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                    // parseFloat(sData) < 0 ? $(nTd).addClass('text-danger') :  parseFloat(sData) > 0 ? $(nTd).addClass('text-success') : '';
                    parseFloat(sData) < 0 ? $(nTd).addClass('text-danger') : '';
                }
            }]
        });

        $('#nav-scoreLog .filterForm').off().on('submit', function(e) {
            e.preventDefault();

            if (this.checkValidity() !== false) {
                scoreLogTable.draw();
            }
        });
    });

    const tabWinloseEvent = document.querySelector('[data-bs-target="#nav-winlose"]');
    tabWinloseEvent.addEventListener('shown.bs.tab', function (event) {
        let parent = $('.modal-openUser [name=username]').val();
        $('#nav-winlose .filterForm [name=parent]').val(parent);
        $('#winLoseTable').DataTable().ajax.reload(null,false);
    });

    const tabAffDownlineEvent = document.querySelector('[data-bs-target="#nav-affDownline"]');
    tabAffDownlineEvent.addEventListener('shown.bs.tab', function (event) {
        var pageindex = 1, debug = false;
        const affDownlineTable = $('#affDownlineTable').DataTable({
            dom: "<'d-block'<'overflow-auto'tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
            responsive: {
                details: {
                    renderer: $.fn.dataTable.Responsive.renderer.tableAll({
                        tableClass: 'w-auto table table-bordered'
                    })
                }
            },
            language: langs,
            ordering: false,
            pagingType: 'first_last_numbers',
            deferRender: true,
            serverSide: true,
            processing: true,
            destroy: true,
            pageLength: 15,
            ajax: function(data, callback, settings) {
                if (settings._iRecordsTotal == 0) {
                    pageindex = 1;
                } else {
                    var pageindex = settings._iDisplayStart/settings._iDisplayLength + 1;
                }

                const parent = $('.modal-openUser [name=username]').val();
                const status = $('#nav-affDownline .filterForm [name=status] option:selected').val();
                const mobileNo = $('#nav-affDownline .filterForm [name=mobileNo]').val();
                
                var payload = JSON.stringify({
                    pageindex: pageindex,
                    rowperpage: data.length,
                    parent: parent,
                    status: status,
                    mobileNo: mobileNo
                });

                $.ajax({
                    url: '/list/affiliate-downline',
                    type: 'post',
                    data: payload,
                    contentType:"application/json; charset=utf-8",
                    dataType:"json",
                    success: function(res){
                        if( res.code==0 ) 
                        {
                            if( res.data!='no data' )
                            {
                                callback({
                                    recordsTotal: res.totalRecord,
                                    recordsFiltered: res.totalRecord,
                                    data: res.data
                                });
                            } else {
                                callback({
                                    recordsTotal: 0,
                                    recordsFiltered: 0,
                                    data: []
                                });
                            }
                        } else if( res.code==6 || res.code==7 ) {
                            swal.fire("", res.message + " (Code: "+res.code+")", "warning").then(() => {
                                userLogOut();
                            });
                        } else {
                            callback({
                                recordsTotal: 0,
                                recordsFiltered: 0,
                                data: []
                            });
                        }
                        return;
                    }
                });
            },
            drawCallback: function() {
                // $('[data-bs-toggle="tooltip"]').tooltip();
                $('[data-bs-toggle="tooltip"]').tooltip('hide').tooltip();
            },
            aoColumnDefs: [{
                aTargets: [3,4,5],
                render: function ( data, type, row ) {
                    return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
                }
            }]
        });

        $('#nav-affDownline .filterForm').off().on('submit', function(e) {
            e.preventDefault();

            if (this.checkValidity() !== false) {
                affDownlineTable.draw();
            }
        });
    });

    const tabDownlineMemberEvent = document.querySelector('[data-bs-target="#nav-downlineMember"]');
    tabDownlineMemberEvent.addEventListener('shown.bs.tab', function (event) {
        var pageindex = 1, debug = false;
        const downlineMemberTable = $('#downlineMemberTable').DataTable({
            dom: "<'d-block'<'overflow-auto'tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
            // responsive: {
            //     details: {
            //         renderer: $.fn.dataTable.Responsive.renderer.tableAll({
            //             tableClass: 'w-auto table table-bordered'
            //         })
            //     }
            // },
            language: langs,
            ordering: false,
            pagingType: 'first_last_numbers',
            deferRender: true,
            serverSide: true,
            processing: true,
            destroy: true,
            pageLength: 15,
            ajax: function(data, callback, settings) {
                if (settings._iRecordsTotal == 0) {
                    pageindex = 1;
                } else {
                    var pageindex = settings._iDisplayStart/settings._iDisplayLength + 1;
                }

                const parent = $('.modal-openUser [name=username]').val();
                const username = $('#nav-downlineMember .filterForm [name=username]').val();
                const status = $('#nav-downlineMember .filterForm [name=status] option:selected').val();
                const mobileNo = $('#nav-downlineMember .filterForm [name=mobileNo]').val();
                
                var payload = JSON.stringify({
                    pageindex: pageindex,
                    rowperpage: data.length,
                    parent: parent,
                    username: username,
                    status: status,
                    mobileNo: mobileNo
                });

                $.ajax({
                    url: '/list-downline-member-pagination',
                    type: 'post',
                    data: payload,
                    contentType:"application/json; charset=utf-8",
                    dataType:"json",
                    success: function(res){
                        if( res.code==0 ) 
                        {
                            if( res.data!='no data' )
                            {
                                callback({
                                    recordsTotal: res.totalRecord,
                                    recordsFiltered: res.totalRecord,
                                    data: res.data
                                });
                            } else {
                                callback({
                                    recordsTotal: 0,
                                    recordsFiltered: 0,
                                    data: []
                                });
                            }
                        } else if( res.code==6 || res.code==7 ) {
                            swal.fire("", res.message + " (Code: "+res.code+")", "warning").then(() => {
                                userLogOut();
                            });
                        } else {
                            callback({
                                recordsTotal: 0,
                                recordsFiltered: 0,
                                data: []
                            });
                        }
                        return;
                    }
                });
            },
            drawCallback: function() {
                // $('[data-bs-toggle="tooltip"]').tooltip();
                $('[data-bs-toggle="tooltip"]').tooltip('hide').tooltip();
            },
            aoColumnDefs: [{
                aTargets: [3,4,5],
                render: function ( data, type, row ) {
                    return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
                }
            }]
        });

        $('#nav-downlineMember .filterForm').off().on('submit', function(e) {
            e.preventDefault();

            if (this.checkValidity() !== false) {
                downlineMemberTable.draw();
            }
        });
    });

    const tabUserPromoEvent = document.querySelector('[data-bs-target="#nav-userPromo"]');
    tabUserPromoEvent.addEventListener('shown.bs.tab', function (event) {
        var pageindex = 1, debug = false;
        const userPromoTable = $('#userPromoTable').DataTable({
            dom: "<'d-block'<'overflow-auto'tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
            responsive: {
                details: {
                    renderer: $.fn.dataTable.Responsive.renderer.tableAll({
                        tableClass: 'w-auto table table-bordered'
                    })
                }
            },
            language: langs,
            ordering: false,
            pagingType: 'first_last_numbers',
            deferRender: true,
            serverSide: true,
            processing: true,
            destroy: true,
            pageLength: 15,
            ajax: function(data, callback, settings) {
                if (settings._iRecordsTotal == 0) {
                    pageindex = 1;
                } else {
                    var pageindex = settings._iDisplayStart/settings._iDisplayLength + 1;
                }

                const parent = $('.modal-openUser [name=username]').val();
                const status = $('#nav-userPromo .filterForm [name=status] option:selected').val();
                const promotionId = $('#nav-userPromo .filterForm [name=promotionId]').val();
                
                var payload = JSON.stringify({
                    pageindex: pageindex,
                    rowperpage: data.length,
                    username: parent,
                    status: status,
                    promotionId: promotionId
                });

                $.ajax({
                    url: '/list/user-promotion',
                    type: 'post',
                    data: payload,
                    contentType:"application/json; charset=utf-8",
                    dataType:"json",
                    success: function(res){
                        if( res.code==0 ) 
                        {
                            if( res.data!='no data' )
                            {
                                callback({
                                    recordsTotal: res.totalRecord,
                                    recordsFiltered: res.totalRecord,
                                    data: res.data
                                });
                            } else {
                                callback({
                                    recordsTotal: 0,
                                    recordsFiltered: 0,
                                    data: []
                                });
                            }
                        } else if( res.code==6 || res.code==7 ) {
                            swal.fire("", res.message + " (Code: "+res.code+")", "warning").then(() => {
                                userLogOut();
                            });
                        } else {
                            callback({
                                recordsTotal: 0,
                                recordsFiltered: 0,
                                data: []
                            });
                        }
                        return;
                    }
                });
            },
            drawCallback: function() {
                // $('[data-bs-toggle="tooltip"]').tooltip();
                $('[data-bs-toggle="tooltip"]').tooltip('hide').tooltip();
            },
            aoColumnDefs: [{
                aTargets: [4,5,6,7],
                render: function ( data, type, row ) {
                    return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
                }
            }]
        });

        $('#nav-userPromo .filterForm').off().on('submit', function(e) {
            e.preventDefault();

            if (this.checkValidity() !== false) {
                userPromoTable.draw();
            }
        });
    });

    const tabUserPerformanceEvent = document.querySelector('[data-bs-target="#nav-userPerformance"]');
    tabUserPerformanceEvent.addEventListener('shown.bs.tab', function (event) {

        const parent = $('.modal-openUser [name=uid]').val();
        const startdate = $('#nav-userPerformance .filterForm [name=startdate]').val();
        const enddate = $('#nav-userPerformance .filterForm [name=enddate]').val();
        reportUserPerformance(startdate,enddate,parent);
        
        $('#nav-userPerformance .filterForm').off().on('submit', function(e) {
            e.preventDefault();

            if (this.checkValidity() !== false) {
                const parent = $('.modal-openUser [name=uid]').val();
                const startdate = $('#nav-userPerformance .filterForm [name=startdate]').val();
                const enddate = $('#nav-userPerformance .filterForm [name=enddate]').val();

                reportUserPerformance(startdate,enddate,parent);
            }
        });
    });

    const elExistUserSettings = document.querySelector('#nav-userSetting-tab');
    if(  elExistUserSettings !== null )
    {
        const tabUserSettingEvent = document.querySelector('[data-bs-target="#nav-userSetting"]');
        tabUserSettingEvent.addEventListener('shown.bs.tab', function (event) {
            const parent = $('.modal-openUser [name=uid]').val();
            // userSettings(parent);
            getGameProvidersInButton(parent,'allow-vendors');
            getMemberGroupsInButton(parent,'join-memberGroup');
        });
        tabUserSettingEvent.addEventListener('shown.bs.tab', function (event) {
            $('.modifyUserDepMinMax').removeClass('was-validated');
            $('.modifyUserDepMinMax').trigger('reset');
            $('.modifyUserWitMinMax').removeClass('was-validated');
            $('.modifyUserWitMinMax').trigger('reset');
        });
    }
    // End Open User

    // User Information
    $('.modifyPersonalForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyPersonalForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/user-profile/modify', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                    $('#userTable').DataTable().ajax.reload(null,false);

                    $('form').removeClass('was-validated');
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                }
            })
            .done(function() {
                $('.modifyPersonalForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.modifyPersonalForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });
    // End User Information

    // User Bank Card
    const tabUserBankCardEvent = document.querySelector('[data-bs-target="#nav-userBankCard"]');
    tabUserBankCardEvent.addEventListener('shown.bs.tab', function (event) {
        let username = $('.modifyPersonalForm [name="username"]').val();
        userBankCard(username);
    });
    // End User Bank Card

    // User Password
    $('.modifyPersonalPassForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyPersonalPassForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/user-password/modify', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                    $('.modifyPersonalPassForm').removeClass('was-validated');
                    $('.modifyPersonalPassForm').trigger('reset');
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                }
            })
            .done(function() {
                $('.modifyPersonalPassForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.modifyPersonalPassForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });

    const tabUserPassEvent = document.querySelector('[data-bs-target="#nav-userPass"]');
    tabUserPassEvent.addEventListener('hidden.bs.tab', function (event) {
        $('.modifyPersonalPassForm').removeClass('was-validated');
        $('.modifyPersonalPassForm').trigger('reset');
    });
    // End User Password

    // User Pin
    $('.modifyPersonalPinForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyPersonalPinForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/user-pin/modify', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                    $('.modifyPersonalPinForm').removeClass('was-validated');
                    $('.modifyPersonalPinForm').trigger('reset');
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                }
            })
            .done(function() {
                $('.modifyPersonalPinForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.modifyPersonalPinForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });

    const tabUserPinEvent = document.querySelector('[data-bs-target="#nav-userPin"]');
    tabUserPinEvent.addEventListener('hidden.bs.tab', function (event) {
        $('.modifyPersonalPinForm').removeClass('was-validated');
        $('.modifyPersonalPinForm').trigger('reset');
    });
    // End User Pin

    // User Settings
    $('.modifyUserDepMinMax').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyUserDepMinMax [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
                params['uid'] = $('.modal-openUser [name=uid]').val();
            });

            $.post('/user-settings/modify-deposit-minmax', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                    $('.modifyUserDepMinMax').removeClass('was-validated');

                    userSettings(params['uid']);
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                }
            })
            .done(function() {
                $('.modifyUserDepMinMax [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.modifyUserDepMinMax [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });

    $('.modifyUserWitMinMax').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyUserWitMinMax [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
                params['uid'] = $('.modal-openUser [name=uid]').val();
            });

            $.post('/user-settings/modify-withdrawal-minmax', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                    $('.modifyUserWitMinMax').removeClass('was-validated');

                    userSettings(params['uid']);
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                }
            })
            .done(function() {
                $('.modifyUserWitMinMax [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.modifyUserWitMinMax [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });
    // End User Settings
});

// User Settings
function setUserLeaveGroup(uid,memberGroupId)
{
    generalLoading();
    
    var params = {};
        params['uid'] = uid;
        params['memberGroupId'] = memberGroupId

    $.post('/user/member-group/leave-group', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            getMemberGroupsInButton(uid,'join-memberGroup');
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.close();
            toastMsg(obj.message,obj.code);
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.close();
        toastMsg('Please try again later','-1');
    });
}

function setUserJoinGroup(uid,memberGroupId)
{
    generalLoading();
    
    var params = {};
        params['uid'] = uid;
        params['memberGroupId'] = memberGroupId

    $.post('/user/member-group/join-group', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            getMemberGroupsInButton(uid,'join-memberGroup');
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.close();
            toastMsg(obj.message,obj.code);
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.close();
        toastMsg('Please try again later','-1');
    });
}

function setUserActiveAnnc(uid,status)
{
    generalLoading();
    
    var params = {};
        params['uid'] = uid;
        params['offAnnouncement'] = status

    $.post('/user-settings/modify-off-announcement', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            userSettings(uid);
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.close();
            toastMsg(obj.message,obj.code);
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.close();
        toastMsg('Please try again later','-1');
    });
}

function setUserActiveShopMode(uid,status)
{
    generalLoading();
    
    var params = {};
        params['uid'] = uid;
        params['activeShopMode'] = status

    $.post('/user-settings/modify-shop-mode', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            userSettings(uid);
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.close();
            toastMsg(obj.message,obj.code);
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.close();
        toastMsg('Please try again later','-1');
    });
}

function setUserDisallowVendors(uid,gameProviderCode,status)
{
    generalLoading();
    
    var params = {};
        params['uid'] = uid;
        params['allowVendor'] = status;
        params['gameProviderCode'] = gameProviderCode

    $.post('/user-settings/modify-allow-game-provider', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            getGameProvidersInButton(uid,'allow-vendors');
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.close();
            toastMsg(obj.message,obj.code);
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.close();
        toastMsg('Please try again later','-1');
    });
}

function setUserAllowComm(uid,commCode,status)
{
    generalLoading();
    
    var params = {};
        params['uid'] = uid;
        params['allowComm'] = status;
        params['commCode'] = commCode

    $.post('/user-settings/modify-allow-commission', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            userSettings(uid);
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.close();
            toastMsg(obj.message,obj.code);
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.close();
        toastMsg('Please try again later','-1');
    });
}

function setUserAllowConvert(uid,status)
{
    generalLoading();
    
    var params = {};
        params['uid'] = uid;
        params['allowConvert'] = status

    $.post('/user-settings/modify-allow-convert', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            userSettings(uid);
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.close();
            toastMsg(obj.message,obj.code);
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.close();
        toastMsg('Please try again later','-1');
    });
}

function setUserAllowTransfer(uid,status)
{
    generalLoading();
    
    var params = {};
        params['uid'] = uid;
        params['allowTransfer'] = status

    $.post('/user-settings/modify-allow-transfer', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            userSettings(uid);
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.close();
            toastMsg(obj.message,obj.code);
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.close();
        toastMsg('Please try again later','-1');
    });
}

function setUserAllowWit(uid,status)
{
    generalLoading();
    
    var params = {};
        params['uid'] = uid;
        params['allowWithdrawal'] = status

    $.post('/user-settings/modify-allow-withdrawal', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            userSettings(uid);
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.close();
            toastMsg(obj.message,obj.code);
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.close();
        toastMsg('Please try again later','-1');
    });
}

function setUserAllowDep(uid,status)
{
    generalLoading();
    
    var params = {};
        params['uid'] = uid;
        params['allowDeposit'] = status

    $.post('/user-settings/modify-allow-deposit', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            userSettings(uid);
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.close();
            toastMsg(obj.message,obj.code);
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.close();
        toastMsg('Please try again later','-1');
    });
}

async function userSettings(uid)
{
    generalLoading();
    
    var params = {};
        params['uid'] = uid;

    $.post('/get-user-settings', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            
            $('.modifyUserDepMinMax [name="minDeposit"]').val(parseFloat(obj.data.deposit_min).toFixed(2));
            $('.modifyUserDepMinMax [name="maxDeposit"]').val(parseFloat(obj.data.deposit_max).toFixed(2));

            $('.modifyUserWitMinMax [name="minWithdrawal"]').val(parseFloat(obj.data.withdraw_min).toFixed(2));
            $('.modifyUserWitMinMax [name="maxWithdrawal"]').val(parseFloat(obj.data.withdraw_max).toFixed(2));

            if( obj.data.deposit==1 )
            {
                $('#status-allowDep').removeClass('btn-danger');
                $('#status-allowDep').addClass('btn-success');
                $('#status-allowDep').html('<?=lang('Label.active');?>');
                $('#status-allowDep').attr("onclick",'setUserAllowDep("'+uid+'","0")');
            } else {
                $('#status-allowDep').removeClass('btn-success');
                $('#status-allowDep').addClass('btn-danger');
                $('#status-allowDep').html('<?=lang('Label.inactive');?>');
                $('#status-allowDep').attr("onclick",'setUserAllowDep("'+uid+'","1")');
            }

            if( obj.data.withdraw==1 )
            {
                $('#status-allowWit').removeClass('btn-danger');
                $('#status-allowWit').addClass('btn-success');
                $('#status-allowWit').html('<?=lang('Label.active');?>');
                $('#status-allowWit').attr("onclick",'setUserAllowWit("'+uid+'","0")');
            } else {
                $('#status-allowWit').removeClass('btn-success');
                $('#status-allowWit').addClass('btn-danger');
                $('#status-allowWit').html('<?=lang('Label.inactive');?>');
                $('#status-allowWit').attr("onclick",'setUserAllowWit("'+uid+'","1")');
            }

            if( obj.data.transfer==1 )
            {
                $('#status-allowTransfer').removeClass('btn-danger');
                $('#status-allowTransfer').addClass('btn-success');
                $('#status-allowTransfer').html('<?=lang('Label.active');?>');
                $('#status-allowTransfer').attr("onclick",'setUserAllowTransfer("'+uid+'","0")');
            } else {
                $('#status-allowTransfer').removeClass('btn-success');
                $('#status-allowTransfer').addClass('btn-danger');
                $('#status-allowTransfer').html('<?=lang('Label.inactive');?>');
                $('#status-allowTransfer').attr("onclick",'setUserAllowTransfer("'+uid+'","1")');
            }

            if( obj.data.convert==1 )
            {
                $('#status-allowConvert').removeClass('btn-danger');
                $('#status-allowConvert').addClass('btn-success');
                $('#status-allowConvert').html('<?=lang('Label.active');?>');
                $('#status-allowConvert').attr("onclick",'setUserAllowConvert("'+uid+'","0")');
            } else {
                $('#status-allowConvert').removeClass('btn-success');
                $('#status-allowConvert').addClass('btn-danger');
                $('#status-allowConvert').html('<?=lang('Label.inactive');?>');
                $('#status-allowConvert').attr("onclick",'setUserAllowConvert("'+uid+'","1")');
            }

            if( obj.data.shop_mode==1 )
            {
                $('#status-activeShopMode').removeClass('btn-danger');
                $('#status-activeShopMode').addClass('btn-success');
                $('#status-activeShopMode').html('<?=lang('Label.active');?>');
                $('#status-activeShopMode').attr("onclick",'setUserActiveShopMode("'+uid+'","0")');
            } else {
                $('#status-activeShopMode').removeClass('btn-success');
                $('#status-activeShopMode').addClass('btn-danger');
                $('#status-activeShopMode').html('<?=lang('Label.inactive');?>');
                $('#status-activeShopMode').attr("onclick",'setUserActiveShopMode("'+uid+'","1")');
            }

            if( obj.data.announcement==1 )
            {
                $('#status-activeAnnc').removeClass('btn-danger');
                $('#status-activeAnnc').addClass('btn-success');
                $('#status-activeAnnc').html('<?=lang('Label.active');?>');
                $('#status-activeAnnc').attr("onclick",'setUserActiveAnnc("'+uid+'","0")');
            } else {
                $('#status-activeAnnc').removeClass('btn-success');
                $('#status-activeAnnc').addClass('btn-danger');
                $('#status-activeAnnc').html('<?=lang('Label.inactive');?>');
                $('#status-activeAnnc').attr("onclick",'setUserActiveAnnc("'+uid+'","1")');
            }

            if( obj.data.commissions.regFreeChip==true )
            {
                $('#status-allowRegFreeChip').removeClass('btn-danger');
                $('#status-allowRegFreeChip').addClass('btn-success');
                $('#status-allowRegFreeChip').html('<?=lang('Label.active');?>');
                $('#status-allowRegFreeChip').attr("onclick",'setUserAllowComm("'+uid+'","regFreeChip","false")');
            } else {
                $('#status-allowRegFreeChip').removeClass('btn-success');
                $('#status-allowRegFreeChip').addClass('btn-danger');
                $('#status-allowRegFreeChip').html('<?=lang('Label.inactive');?>');
                $('#status-allowRegFreeChip').attr("onclick",'setUserAllowComm("'+uid+'","regFreeChip","true")');
            }

            if( obj.data.commissions.vip==true )
            {
                $('#status-allowVip').removeClass('btn-danger');
                $('#status-allowVip').addClass('btn-success');
                $('#status-allowVip').html('<?=lang('Label.active');?>');
                $('#status-allowVip').attr("onclick",'setUserAllowComm("'+uid+'","vip","false")');
            } else {
                $('#status-allowVip').removeClass('btn-success');
                $('#status-allowVip').addClass('btn-danger');
                $('#status-allowVip').html('<?=lang('Label.inactive');?>');
                $('#status-allowVip').attr("onclick",'setUserAllowComm("'+uid+'","vip","true")');
            }

            if( obj.data.commissions.checkin==true )
            {
                $('#status-allowCheckIn').removeClass('btn-danger');
                $('#status-allowCheckIn').addClass('btn-success');
                $('#status-allowCheckIn').html('<?=lang('Label.active');?>');
                $('#status-allowCheckIn').attr("onclick",'setUserAllowComm("'+uid+'","checkin","false")');
            } else {
                $('#status-allowCheckIn').removeClass('btn-success');
                $('#status-allowCheckIn').addClass('btn-danger');
                $('#status-allowCheckIn').html('<?=lang('Label.inactive');?>');
                $('#status-allowCheckIn').attr("onclick",'setUserAllowComm("'+uid+'","checkin","true")');
            }

            if( obj.data.commissions.affiliate==true )
            {
                $('#status-allowAffiliate').removeClass('btn-danger');
                $('#status-allowAffiliate').addClass('btn-success');
                $('#status-allowAffiliate').html('<?=lang('Label.active');?>');
                $('#status-allowAffiliate').attr("onclick",'setUserAllowComm("'+uid+'","affiliate","false")');
            } else {
                $('#status-allowAffiliate').removeClass('btn-success');
                $('#status-allowAffiliate').addClass('btn-danger');
                $('#status-allowAffiliate').html('<?=lang('Label.inactive');?>');
                $('#status-allowAffiliate').attr("onclick",'setUserAllowComm("'+uid+'","affiliate","true")');
            }

            if( obj.data.disabled_providers!="" )
            {
                const disallowVendors = obj.data.disabled_providers;
                disallowVendors.forEach( (item, index) => {
                    console.log(item);
                    $('#allow-vendors #status-allow'+item).removeClass('btn-success');
                    $('#allow-vendors #status-allow'+item).addClass('btn-danger');
                    $('#allow-vendors #status-allow'+item).attr("onclick",'setUserDisallowVendors("'+uid+'","'+item+'","1")');
                });
            }
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.close();
            toastMsg(obj.message,obj.code);
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.close();
        toastMsg('Please try again later','-1');
    });
}

async function getGameProvidersInButton(uid,element)
{
    generalLoading();

    $.get('/list-types/game-providers', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            // swal.close();
            document.getElementById(element).innerHTML = '';

            // <li class="col-auto">
            //     <button id="status-allowPragmatic" class="btn btn-sm text-lowercase"></button>
            // </li>

            const vendors = obj.data;
            vendors.forEach( (item, index) => {
                var node = document.createElement("li");
                var nodeBtn = document.createElement("button");
                var textBtn = document.createTextNode(item.name);

                node.classList.add('col-auto');

                nodeBtn.classList.add('btn','btn-sm','text-lowercase','btn-success');
                nodeBtn.setAttribute("id", 'status-allow'+item.code);
                nodeBtn.setAttribute("onclick",'setUserDisallowVendors("'+uid+'","'+item.code+'","0")');

                nodeBtn.appendChild(textBtn);
                node.appendChild(nodeBtn);
                var ele = document.getElementById(element).appendChild(node);
                // ele.classList.add('form-check', 'form-check-inline');
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
        userSettings(uid);
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getMemberGroupsInButton(uid,element)
{
    generalLoading();

    $.get('/list-raw/member-group', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            // swal.close();
            document.getElementById(element).innerHTML = '';

            const vendors = obj.data;
            vendors.forEach( (item, index) => {
                var node = document.createElement("li");
                var nodeBtn = document.createElement("button");
                var textBtn = document.createTextNode(item.group_name);

                node.classList.add('col-auto');

                nodeBtn.classList.add('btn','btn-sm','text-lowercase','btn-primary');
                nodeBtn.setAttribute("id", 'status-join'+item.id);
                nodeBtn.setAttribute("onclick",'setUserJoinGroup("'+uid+'","'+item.id+'")');

                nodeBtn.appendChild(textBtn);
                node.appendChild(nodeBtn);
                var ele = document.getElementById(element).appendChild(node);
                // ele.classList.add('form-check', 'form-check-inline');
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
        refreshUserMemberGroup(uid);
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function refreshUserMemberGroup(uid)
{
    generalLoading();

    var params = {};
        params['uid'] = uid;

    $.post('/get-user', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            
            if( obj.data.user_groups!="" )
            {
                const groups = obj.data.user_groups;
                groups.forEach( (item, index) => {
                    $('#join-memberGroup #status-join'+item.id).removeClass('btn-primary');
                    $('#join-memberGroup #status-join'+item.id).addClass('btn-success');
                    $('#join-memberGroup #status-join'+item.id).attr("onclick",'setUserLeaveGroup("'+uid+'","'+item.id+'")');
                });
            }
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.close();
            toastMsg(obj.message,obj.code);
        }
    })
    .done(function() {
        // userBankCard(username);
    })
    .fail(function() {
        swal.close();
        toastMsg('Please try again later','-1');
    });
}
// End User Settings

// User Performance
async function reportUserPerformance(start,end,uid)
{
    const userPerformanceTable = $('#userPerformanceTable').DataTable({
        dom: "<'d-block'<'overflow-auto'tr>>" + "<'row mt-2'<'col-xl-6 col-lg-6 col-md-6 col-12'i><'col-xl-6 col-lg-6 col-md-6 col-12'p>>",
        ajax: {
            type : "POST",
            // contentType: "application/json; charset=utf-8",
            url: "/list-report/user-performance",
            data: {
                "start": start, 
                "end": end,
                "uid": uid,
            },
            dataSrc: function(json) {
                if(json == "no data") {
                    return [];
                } else {
                    return json.data;
                }
            }
        },
        language: langs,
        processing: true,
        stateSave: true,
        deferRender: true,
        ordering: false,
        destroy: true,
        aoColumnDefs: [{
            aTargets: [7,9,12,14,16,18,20,22,24,26,28,30,31],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            }
        }]
    });

    userPerformanceTable.draw();
}
// End User Performance

// Winlose
function format(d)
{
    let obj = String(d).split(',').slice(7);

    var tbl='', res='', game='', value='', value2='', value3='', value4='';
    obj.forEach(function(item, index) {
        if( index % 7 === 0 ) {
            game = '<td>' + item + '</td>';
        } else {
            value6 = (parseFloat(item) < 0 ? '<td class="text-danger">' + parseFloat(item).toFixed(2) + '</td>' :  parseFloat(item) > 0 ? '<td class="text-success">' + parseFloat(item).toFixed(2) + '</td>' : '<td>' + parseFloat(item).toFixed(2) + '</td>');
        }

        index % 7 === 1 ? value = '<td>' + parseFloat(item).toFixed(2) + '</td>' : '';
        index % 7 === 2 ? value2 = '<td>' + parseFloat(item).toFixed(2) + '</td>' : '';
        index % 7 === 3 ? value3 = '<td>' + parseFloat(item).toFixed(2) + '</td>' : '';
        index % 7 === 4 ? value4 = (parseFloat(item) < 0 ? '<td class="text-danger">' + parseFloat(item).toFixed(2) + '</td>' :  parseFloat(item) > 0 ? '<td class="text-success">' + parseFloat(item).toFixed(2) + '</td>' : '<td>' + item + '</td>') : '';
        index % 7 === 5 ? value5 = '<td>' + parseFloat(item).toFixed(2) + '</td>' : '';

        index % 7 === 6 ? res += '<tr>' + game + value.replace(/\d(?=(\d{3})+\.)/g, '$&,') + value2.replace(/\d(?=(\d{3})+\.)/g, '$&,') + value3.replace(/\d(?=(\d{3})+\.)/g, '$&,') + value4.replace(/\d(?=(\d{3})+\.)/g, '$&,') + value5.replace(/\d(?=(\d{3})+\.)/g, '$&,') + value6.replace(/\d(?=(\d{3})+\.)/g, '$&,') + '</tr>' : '';
    });

    tbl = '<table class="w-auto nowrap table table-sm table-bordered table-hover responseTable">';
    tbl += '<thead><tr>'
    tbl += '<th><?=lang('Input.gprovider');?></th>';
    tbl += '<th><?=lang('Input.turnover');?></th>';
    tbl += '<th><?=lang('Input.effectbet');?></th>';
    tbl += '<th><?=lang('Input.win');?></th>';
    tbl += '<th><?=lang('Input.winlose');?></th>';
    tbl += '<th><?=lang('Input.jpwin');?></th>';
    tbl += '<th><?=lang('Input.jpshare');?></th>';
    tbl += '</tr></thead>';
    tbl += '<tbody>' + res + '</tbody>';
    tbl += '</table>';
    return tbl;
}

function loadparent()
{
    let parent = $('.modal-openUser [name=username]').val();
    $('#nav-winlose .filterForm [name=parent]').val(parent);
    $('#winLoseTable').DataTable().draw();
    
    const fakeImages = document.querySelectorAll(".breadcrumb-item");
    fakeImages.forEach(function(item, index) {
        if( index > 0 ) {
            item.remove();
        }
	});
}

function reload(user)
{
    var refer = user.split("+");
    var userId = refer[0];
    var username = refer[1];

    $('#nav-winlose .filterForm [name=parent]').val(username);
    $('#winLoseTable').DataTable().draw();

    breadcrumb(userId,username);
}

function breadcrumb(userId,username)
{
    var count = document.getElementById("breadcrumb").children.length;

    var node = document.createElement("li");
    var nodeHref = document.createElement("a");
    var textnode = document.createTextNode(username);
    node.setAttribute("class", 'breadcrumb-item');
    nodeHref.setAttribute("class", 'text-decoration-none text-default');
    nodeHref.setAttribute("data-index", count);
    nodeHref.setAttribute("href", "javascript:reloadCustom(" + count + ",'"+username+"')");
    nodeHref.appendChild(textnode);
    node.appendChild(nodeHref);
    document.getElementById("breadcrumb").appendChild(node);
    // console.log(count);
}

function reloadCustom(gene,username)
{
    var hh = document.getElementById("breadcrumb");
    var count = document.getElementById("breadcrumb").children;

    $('#nav-winlose .filterForm [name=parent]').val(username);
    $('#winLoseTable').DataTable().draw();

    const fakeImages = document.querySelectorAll(".breadcrumb-item");
    fakeImages.forEach(function(item, index) {
        // if( index==gene ) {
	    //     console.log(item);
        // }

        if( index > gene ) {
            item.remove();
        }
	});
}
// End Winlose

function changeBankCardStatus(bankCardId,status)
{
    generalLoading();
    
    var params = {};
        params['bankCardId'] = bankCardId;
        params['status'] = status;

    $.post('/user/bank-card/modify-status', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            toastMsg(obj.message,obj.code);
            $('#bankcardTable').DataTable().ajax.reload(null,false);
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.close();
            toastMsg(obj.message,obj.code);
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.close();
        toastMsg('Please try again later','-1');
    });
}

async function userBankCard(username)
{
    var pageindex = 1, debug = false;
    const bankcardTable = $('#bankcardTable').DataTable({
        dom: "<'d-block'<'ovesrflow-visible'tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
        responsive: {
            details: {
                renderer: $.fn.dataTable.Responsive.renderer.tableAll({
                    tableClass: 'w-auto table table-bordered'
                })
            }
        },
        language: langs,
        ordering: false,
        pagingType: 'first_last_numbers',
        deferRender: true,
        serverSide: true,
        processing: true,
        destroy: true,
        pageLength: 20,
        ajax: function(data, callback, settings) {
            if (settings._iRecordsTotal == 0) {
                pageindex = 1;
            } else {
                var pageindex = settings._iDisplayStart/settings._iDisplayLength + 1;
            }
            
            var payload = JSON.stringify({
                pageindex: pageindex,
                rowperpage: data.length,
                parent: username,
            });

            $.ajax({
                url: '/user/list-bank-card-pagination',
                type: 'post',
                data: payload,
                contentType:"application/json; charset=utf-8",
                dataType:"json",
                success: function(res){
                    // console.log(res);
                    if( res.code==0 ) 
                    {
                        if( res.data!='no data' )
                        {
                            callback({
                                recordsTotal: res.totalRecord,
                                recordsFiltered: res.totalRecord,
                                data: res.data
                            });
                        } else {
                            callback({
                                recordsTotal: 0,
                                recordsFiltered: 0,
                                data: []
                            });
                        }
                    } else if( res.code==6 || res.code==7 ) {
                        swal.fire("", res.message + " (Code: "+res.code+")", "warning").then(() => {
                            userLogOut();
                        });
                    } else {
                        callback({
                            recordsTotal: 0,
                            recordsFiltered: 0,
                            data: []
                        });
                    }
                    return;
                }
            });
        },
        drawCallback: function() {
            // $('[data-bs-toggle="tooltip"]').tooltip();
            $('[data-bs-toggle="tooltip"]').tooltip('hide').tooltip();
        },
        // aoColumnDefs: [{
        //     aTargets: [3,4],
        //     render: function ( data, type, row ) {
        //         return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
        //     }
        // }]
    });
}

function openUser(userId,username,role)
{
    $('.modal-openUser').modal('toggle');
    getTheUser(userId,username);
}

async function getTheUser(userId,username)
{
    generalLoading();

    var params = {};
        params['uid'] = userId;

    $.post('/get-user', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            // swal.close();
            $('#nav-personal [name=uid]').val(obj.data.id);
            $('#nav-personal [name=username]').val(obj.data.username);
            $('#nav-personal [name=role]').val(obj.data.role);

            $('.modal-openUser .modifyPersonalForm [name=uid]').val(obj.data.id);
            $('.modal-openUser .modifyPersonalForm [name="username"]').val(obj.data.username);

            $('.modal-openUser .input-upline').val(obj.data.upline_username);
            $('.modal-openUser .display-username').html(obj.data.username);
            $('.modal-openUser .input-username').val(obj.data.username);
            $('.modal-openUser .input-role').val(obj.data.role);
            $('.modal-openUser .btn-clear-turnover').attr("onclick",'checkUserTurnover("'+obj.data.id+'")');
            $('.modal-openUser .btn-user-games').attr("onclick",'showUserGameProviders("userGameAccount-list","'+obj.data.username+'","'+obj.data.id+'")');
            $('.modal-openUser .btn-set-score').attr("onclick",'setUserScore("'+obj.data.id+'","'+obj.data.username+'")');
            $('.modal-openUser .btn-manual-inout').attr("onclick",'setManualInOut("'+obj.data.id+'","'+obj.data.username+'")');
            $('.modal-openUser .btn-set-free-score').attr("onclick",'setFreeScore("'+obj.data.id+'","'+obj.data.username+'")');
            $('.modal-openUser .btn-set-promotion').attr("onclick",'setPromotion("'+obj.data.id+'","'+obj.data.username+'")');
            
            $('.modifyPersonalForm [name="fname"]').val(obj.data.name);
            $('.modifyPersonalForm [name="phoneCountryCode"]').val(obj.data.mobile_code);
            $('.modifyPersonalForm [name="mobileNo"]').val(obj.data.mobile);
            $('.modifyPersonalForm [name="email"]').val(obj.data.email);
            $('.modifyPersonalForm [name="dob"]').val(obj.data.dob);

            if( obj.data.role=='Member' )
            {
                $('.btn-agent-shares').hide();
                $('#nav-downlineMember-tab').hide();

                getMemberVipLevels('vipLevel2-list');
                var currentVip;
                var oriVip = parseInt(obj.data.vip_level);
                var oriVipOverride = obj.data.vip_level_override!=null ? parseInt(obj.data.vip_level_override) : 0;
                if( oriVip>=oriVipOverride )
                {
                    currentVip = oriVip;
                } else {
                    currentVip = oriVipOverride;
                }

                setTimeout( function(){
                    $('.modifyPersonalForm [name="vipLevel"] option[value="'+currentVip+'"]').attr("selected", "selected");
                    swal.close();
                }, 500);
            } else {
                swal.close();
                $('.btn-agent-shares').show();
                $('.modal-openUser .btn-agent-shares').attr("onclick",'getShares("'+obj.data.id+'","'+obj.data.username+'")');

                $('.btn-clear-turnover').hide();
                $('.btn-user-games').hide();
                $('.btn-manual-inout').hide();
                $('.btn-set-free-score').hide();
                $('.btn-set-promotion').hide();
                $('.vip-group').hide();
                $('#nav-userBankCard-tab').hide();
                $('#nav-userPin-tab').hide();
                $('#nav-betLog-tab').hide();
                $('#nav-scoreLog-tab').hide();
                $('#nav-affDownline-tab').hide();
                $('#nav-userPromo-tab').hide();
            }

            $('.personal-infor [name="refUrl"]').val(obj.data.referral_code);
            $('.personal-infor [name="createDate"]').val(obj.data.created_at);
            $('.personal-infor [name="lastLoginIp"]').val(obj.data.last_login_ip);
            $('.personal-infor [name="lastLogin"]').val(obj.data.last_login_at);

            $('.personal-infor .btn-copy-affurl').attr("onclick",'shareQr("<?=$_ENV['affiliate'];?>'+obj.data.referral_code+'")');
            $('.personal-infor .btn-copy-ip').attr("onclick",'handleCopyIP("'+obj.data.last_login_ip+'")');

            $('.personal-infor [name="balance"]').val(obj.data.wallets[0].wallet_balance);
            $('.personal-infor [name="profitBalance"]').val(obj.data.wallets[1].wallet_balance);

            var chipAmount = parseFloat(obj.data.free_score) + parseFloat(obj.data.reg_free_chip);
            $('.personal-infor [name="chipBalance"]').val(chipAmount);
            
            if(obj.data.wallets[2] !== undefined)
            {
                $('.personal-infor [name="lottoBalance"]').val(obj.data.wallets[2].wallet_balance);
            }

            $('.personal-infor [name="totalDep"]').val(obj.data.total_deposit);
            $('.personal-infor [name="totalWit"]').val(obj.data.total_withdrawal);
            $('.personal-infor [name="totalTurnover"]').val(obj.data.total_personal);
            $('.personal-infor [name="totalPromo"]').val(obj.data.total_promotion);
            $('.personal-infor [name="totalAdjust"]').val(obj.data.total_adjustments);

            let totalFreeScore = parseFloat(obj.data.total_free_scores);
            let totalRegFreeChip = parseFloat(obj.data.total_reg_free_chips);
            let totalChip = totalFreeScore + totalRegFreeChip;
            $('.personal-infor [name="totalChip"]').val(parseFloat(totalChip));

            $('.personal-infor [name="totalConvertChip"]').val(obj.data.total_converted_free_chip);
            $('.personal-infor [name="totalRebate"]').val(obj.data.total_rebate);

            $('.personal-infor [name="firstDepositDate"]').val(obj.data.first_deposit_datetime);
            $('.personal-infor [name="firstWithdrawalDate"]').val(obj.data.first_withdrawal_datetime);

            $('.personal-infor [name="lastDepositDate"]').val(obj.data.last_deposit_datetime);
            $('.personal-infor [name="lastWithdrawalDate"]').val(obj.data.last_withdrawal_datetime);

            $('.personal-infor [name="todayDepositDate"]').val(obj.data.today_first_deposit_datetime);
            $('.personal-infor [name="todayWithdrawalDate"]').val(obj.data.today_first_withdrawal_datetime);
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.close();
            toastMsg(obj.message,obj.code);
        }
    })
    .done(function() {
        // userBankCard(username);
    })
    .fail(function() {
        swal.close();
        toastMsg('Please try again later','-1');
    });
}
</script>
<!--- End USearch2 --->