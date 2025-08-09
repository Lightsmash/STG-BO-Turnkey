        </main>
    </div>
</div>

<!--- Toast --->
<section class="toast-container position-static mb-3 position-fixed bottom-0 start-50 translate-middle-x">
    <div id="liveToast" class="toast align-items-center text-bg-primary border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <article class="toast-body"></article>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</section>
<!--- End Toast --->

<!--- Modify BO Password --->
<section class="modal fade modal-modifyUserBoPass" id="modal-modifyUserBoPass" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyUserBoPass" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifyuserpass');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyUserBoPassForm','novalidate'=>'novalidate'],['username'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.username');?></label>
                    <input type="text" class="form-control input-username" pattern="^[a-zA-Z0-9]{6,}$" readOnly required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.newpass');?></label>
                    <div class="position-relative">
                        <a href="javascript:void(0);" class="text-decoration-none showhide" onclick="showHidePass('newBoPass','showhide')"><i class="fi fi-rr-eye"></i></a>
                        <input type="password" class="form-control" pattern="^[a-zA-Z0-9]{6,}$" name="newBoPass" id="newBoPass" required>
                    </div>
                    <small class="form-text"><?=lang('Validation.password',[6]);?></small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-dark btn-icon" data-bs-dismiss="modal"><i class="fi fi-rr-cross me-1"></i><?=lang('Nav.discard');?></button>
                <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
            </div>
            <?=form_close();?>
        </div>
    </div>
</section>
<!--- End Modify BO Password --->

<!--- Modify User --->
<section class="modal fade modal-modifyUser" id="modal-modifyUser" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyUser" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifyuser');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyUserForm','novalidate'=>'novalidate'],['uid'=>'']);?>
            <div class="modal-body">
                <div class="row gx-3 vip-group">
                    <div class="col-xl-4 col-lg-4 col-md-4 col-6 mb-3">
                        <label class="form-label"><?=lang('Input.level');?></label>
                        <select class="form-select" name="vipLevel" id="vipLevel-list"></select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.username');?></label>
                    <input type="text" class="form-control input-username" pattern="^[a-zA-Z0-9]{6,}$" readOnly required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.fname');?></label>
                    <input type="text" class="form-control" pattern="^[a-zA-Z ]{3,}$" name="fname" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.mobileno');?></label>
                    <div class="input-group">
                        <span class="input-group-btn me-2">
                            <select class="form-select" name="countryCode">
                            <option value="<?=$_ENV['mobileCode'];?>">+<?=$_ENV['mobileCode'];?></option>
                            </select>
                        </span>
                        <input type="tel" class="form-control rounded" pattern="^[0-9]{9,}$" name="mobileNo" required>
                    </div>
                    <small class="form-text"><?=lang('Validation.eg');?>: <?=$_ENV['sampleMobile'];?></small>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.email');?></label>
                    <input type="email" class="form-control" name="email">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-dark btn-icon" data-bs-dismiss="modal"><i class="fi fi-rr-cross me-1"></i><?=lang('Nav.discard');?></button>
                <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
            </div>
            <?=form_close();?>
        </div>
    </div>
</section>
<!--- End Modify User --->

<!--- Modify User Password --->
<section class="modal fade modal-modifyUserPass" id="modal-modifyUserPass" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyUserPass" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifyuserpass');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyUserPassForm','novalidate'=>'novalidate'],['uid'=>'','username'=>'','role'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.username');?></label>
                    <input type="text" class="form-control input-username" pattern="^[a-zA-Z0-9]{6,}$" readOnly required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.newpass');?></label>
                    <div class="position-relative">
                        <a href="javascript:void(0);" class="text-decoration-none showhide" onclick="showHidePass('newPass','showhide')"><i class="fi fi-rr-eye"></i></a>
                        <input type="password" class="form-control" pattern="^[a-zA-Z0-9]{6,}$" name="newPass" id="newPass" required>
                    </div>
                    <small class="form-text"><?=lang('Validation.password',[6]);?></small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-dark btn-icon" data-bs-dismiss="modal"><i class="fi fi-rr-cross me-1"></i><?=lang('Nav.discard');?></button>
                <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
            </div>
            <?=form_close();?>
        </div>
    </div>
</section>
<!--- End Modify User Password --->

<!--- Modify User Pin --->
<section class="modal fade modal-modifyUserPin" id="modal-modifyUserPin" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyUserPin" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifyuserpin');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyUserPinForm','novalidate'=>'novalidate'],['uid'=>'','username'=>'','role'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.username');?></label>
                    <input type="text" class="form-control input-username" pattern="^[a-zA-Z0-9]{6,}$" readOnly required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.newpin');?></label>
                    <div class="position-relative">
                        <a href="javascript:void(0);" class="text-decoration-none showhide" onclick="showHidePass('newPin','showhide')"><i class="fi fi-rr-eye"></i></a>
                        <input type="password" class="form-control" pattern="^[a-zA-Z0-9]{6,}$" name="newPin" id="newPin" required>
                    </div>
                    <small class="form-text"><?=lang('Validation.pin',[6]);?></small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-dark btn-icon" data-bs-dismiss="modal"><i class="fi fi-rr-cross me-1"></i><?=lang('Nav.discard');?></button>
                <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
            </div>
            <?=form_close();?>
        </div>
    </div>
</section>
<!--- End Modify User Pin --->

<!--- Set Score --->
<section class="modal fade modal-setScore" id="modal-setScore" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-setScore" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.setscore');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation setScoreForm','novalidate'=>'novalidate'],['uid'=>'','username'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.username');?></label>
                    <input type="text" class="form-control input-username" pattern="^[a-zA-Z0-9]{6,}$" readOnly required>
                </div>
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.types');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="scoreTypes" id="scoreTypes-cash" value="cash" checked required>
                        <label class="form-check-label" for="scoreTypes-cash"><?=lang('Label.cash');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="scoreTypes" id="scoreTypes-chip" value="chip">
                        <label class="form-check-label" for="scoreTypes-chip"><?=lang('Label.chip');?></label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.adjusttypes');?></label>
                    <select class="form-select" name="adjustTypes" id="adjustTypes"></select>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.amount');?></label>
                    <input type="number" step="any" class="form-control rounded" name="amount" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.remark');?></label>
                    <textarea class="form-control" name="remark"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-dark btn-icon" data-bs-dismiss="modal"><i class="fi fi-rr-cross me-1"></i><?=lang('Nav.discard');?></button>
                <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
            </div>
            <?=form_close();?>
        </div>
    </div>
</section>
<!--- End Set Score --->

<!--- Manual Deposit Withdrawal --->
<section class="modal fade modal-manualDepWit" id="modal-manualDepWit" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-manualDepWit" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Nav.manualinout');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!--- Nav --->
                <nav class="nav nav-pills" id="nav-tab" role="tablist">
                    <button class="nav-link active me-2" id="nav-dep-tab" data-bs-toggle="tab" data-bs-target="#nav-dep" type="button" role="tab" aria-controls="nav-dep" aria-selected="true"><?=lang('Label.deposit');?></button>
                    <button class="nav-link" id="nav-wit-tab" data-bs-toggle="tab" data-bs-target="#nav-wit" type="button" role="tab" aria-controls="nav-wit" aria-selected="false"><?=lang('Label.withdrawal');?></button>
                </nav>
                <!--- End Nav --->

                <div class="tab-content" id="nav-tabContent">
                    <section class="tab-pane fade show active" id="nav-dep" role="tabpanel" aria-labelledby="nav-dep-tab" tabindex="0">
                        <?=form_open('',['class'=>'form-validation p-3 manualDepositForm','novalidate'=>'novalidate'],['uid'=>'','username'=>'']);?>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.username');?></label>
                            <input type="text" class="form-control input-username" pattern="^[a-zA-Z0-9]{6,}$" readOnly required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.comdepbankacc');?></label>
                            <select class="form-select" name="compDepBankId" id="compDepBank-list" required></select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.amount');?></label>
                            <input type="number" step="any" class="form-control rounded" name="amount" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.remark');?></label>
                            <textarea class="form-control" name="remark"></textarea>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                        </div>
                        <?=form_close();?>
                    </section>
                    <section class="tab-pane fade" id="nav-wit" role="tabpanel" aria-labelledby="nav-wit-tab" tabindex="0">
                        <?=form_open('',['class'=>'form-validation p-3 manualWithdrawalForm','novalidate'=>'novalidate'],['uid'=>'','username'=>'']);?>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.username');?></label>
                            <input type="text" class="form-control input-username" pattern="^[a-zA-Z0-9]{6,}$" readOnly required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.comwitbankacc');?></label>
                            <select class="form-select" name="compWitBankId" id="compWitBank-list" required></select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.userwitbankacc').'/'.lang('Input.network');?></label>
                            <select class="form-select" name="userWitBankId" id="userWitBank-list" required></select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.accholder').'/'.lang('Input.cryptocoin');?></label>
                            <input type="text" class="form-control" name="accHolder" readOnly required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.accno').'/'.lang('Input.waddr');?></label>
                            <input type="text" class="form-control" name="accNo" readOnly required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.amount');?></label>
                            <input type="number" step="any" class="form-control rounded" name="amount" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.remark');?></label>
                            <textarea class="form-control" name="remark"></textarea>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                        </div>
                        <?=form_close();?>
                    </section>
                </div>
            </div>
        </div>
    </div>
</section>
<!--- End Manual Deposit Withdrawal --->

<!--- Set Free Score --->
<section class="modal fade modal-setFreeScore" id="modal-setFreeScore" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-setFreeScore" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Nav.setfreescore');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation setFreeScoreForm','novalidate'=>'novalidate'],['uid'=>'','username'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.username');?></label>
                    <input type="text" class="form-control input-username" pattern="^[a-zA-Z0-9]{6,}$" readOnly required>
                </div>
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.amount');?></label>
                        <input type="number" step="any" class="form-control" name="amount" required>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.rollover');?></label>
                        <input type="number" step="any" min="1" class="form-control" name="rollover" value="1" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxwithdrawal');?></label>
                        <input type="number" step="any" class="form-control" name="maxWithdrawal" value="0" required>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.minrstturnover');?></label>
                        <input type="number" step="any" class="form-control" name="minReset" value="0" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 mb-3">
                        <label class="form-label w-100"><?=lang('Input.excludelist');?></label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="excludeTypes" id="exclude-category" value="category" checked required>
                            <label class="form-check-label" for="exclude-category"><?=lang('Label.gcate');?></label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="excludeTypes" id="exclude-provider" value="provider">
                            <label class="form-check-label" for="exclude-provider"><?=lang('Label.gprovider');?></label>
                        </div>
                    </div>
                    <div class="col-xl-auto col-lg-auto col-md-auto col-12 mb-3 gameCategory-group">
                        <label class="form-label"><?=lang('Input.excludelist');?></label>
                        <div id="promo-category"></div>
                    </div>
                    <div class="col-xl-auto col-lg-auto col-md-auto col-12 mb-3 gameProvider-group">
                        <label class="form-label"><?=lang('Input.excludelist');?></label>
                        <div id="promo-gameprovider"></div>
                        <!-- <select class="form-select" id="promo-gameprovider" name="gameProviderCode"></select> -->
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-dark btn-icon" data-bs-dismiss="modal"><i class="fi fi-rr-cross me-1"></i><?=lang('Nav.discard');?></button>
                <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
            </div>
            <?=form_close();?>
        </div>
    </div>
</section>
<!--- End Set Free Score --->

<!--- Set Promotion --->
<section class="modal fade modal-setPromotion" id="modal-setPromotion" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-setPromotion" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Nav.setpromo');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation setPromoForm','novalidate'=>'novalidate'],['uid'=>'','username'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.username');?></label>
                    <input type="text" class="form-control input-username" pattern="^[a-zA-Z0-9]{6,}$" readOnly required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.amount');?></label>
                    <input type="number" step="any" class="form-control rounded" name="amount" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.promotion');?></label>
                    <select class="form-select" name="promotionId" id="promotionId-list" required></select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-dark btn-icon" data-bs-dismiss="modal"><i class="fi fi-rr-cross me-1"></i><?=lang('Nav.discard');?></button>
                <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
            </div>
            <?=form_close();?>
        </div>
    </div>
</section>
<!--- End Set Promotion --->

<!--- Modify Shares --->
<section class="modal fade modal-modifyShares" id="modal-modifyShares" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyShares" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.editpt');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifySharesForm','novalidate'=>'novalidate'],['uid'=>'']);?>
            <div class="modal-body">
                <div class="accordion" id="accordionShares">
                    <!--- Games --->
                    <div class="accordion-item">
                        <button class="accordion-header accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGame" aria-expanded="true" aria-controls="collapseGame"><?=lang('Nav.games');?> %</button>
                        <div id="collapseGame" class="accordion-collapse collapse show" data-bs-parent="#accordionShares">
                            <div class="accordion-body">
                                <div class="row g-2">
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                                        <label class="form-label d-flex align-items-center"><i class="fi fi-sr-slot-machine me-1"></i><?=lang('Label.slot');?>%</label>
                                        <div class="input-group">
                                            <span class="input-group-text shares-min-slot">0</span>
                                            <input type="number" step="any" min="0" class="form-control" name="slotCommRate" required>
                                            <span class="input-group-text shares-max-slot">0</span>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                                        <label class="form-label d-flex align-items-center"><i class="fi fi-ss-spade me-1"></i><?=lang('Label.casino');?>%</label>
                                        <div class="input-group">
                                            <span class="input-group-text shares-min-casino">0</span>
                                            <input type="number" step="any" min="0" class="form-control" name="casinoCommRate" required>
                                            <span class="input-group-text shares-max-casino">0</span>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                                        <label class="form-label d-flex align-items-center"><i class="fi fi-br-football me-1"></i><?=lang('Label.sport');?>%</label>
                                        <div class="input-group">
                                            <span class="input-group-text shares-min-sport">0</span>
                                            <input type="number" step="any" min="0" class="form-control" name="sportCommRate" required>
                                            <span class="input-group-text shares-max-sport">0</span>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                                        <label class="form-label d-flex align-items-center"><i class="fi fi-rr-fish me-1"></i><?=lang('Label.fishing');?>%</label>
                                        <div class="input-group">
                                            <span class="input-group-text shares-min-fish">0</span>
                                            <input type="number" step="any" min="0" class="form-control" name="fishCommRate" required>
                                            <span class="input-group-text shares-max-fish">0</span>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                                        <label class="form-label d-flex align-items-center"><i class="fi fi-sr-joystick me-1"></i><?=lang('Label.arcade');?>%</label>
                                        <div class="input-group">
                                            <span class="input-group-text shares-min-arcade">0</span>
                                            <input type="number" step="any" min="0" class="form-control" name="arcadeCommRate" required>
                                            <span class="input-group-text shares-max-arcade">0</span>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                                        <label class="form-label d-flex align-items-center"><i class="fi fi-rr-gamepad me-1"></i><?=lang('Label.esport');?>%</label>
                                        <div class="input-group">
                                            <span class="input-group-text shares-min-virtual">0</span>
                                            <input type="number" step="any" min="0" class="form-control" name="virtualCommRate" required>
                                            <span class="input-group-text shares-max-virtual">0</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--- End Games --->
                    <!--- Agent Comm --->
                    <div class="accordion-item">
                        <button class="accordion-header accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAgComm" aria-expanded="false" aria-controls="collapseAgComm"><?=lang('Input.agcomm');?></button>
                        <div id="collapseAgComm" class="accordion-collapse collapse" data-bs-parent="#accordionShares">
                            <div class="accordion-body">
                                <div class="row g-2">
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-12 mb-3">
                                        <label class="form-label d-flex align-items-center"><i class="fi fi-sr-billiard me-1"></i><?=lang('Input.lottoagcomm');?></label>
                                        <div class="input-group">
                                            <span class="input-group-text shares-min-lotto">0</span>
                                            <input type="number" step="any" min="0" class="form-control" name="lottoCommRate" required>
                                            <span class="input-group-text shares-max-lotto">0</span>
                                        </div>
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-12 mb-3">
                                        <label class="form-label d-flex align-items-center"><i class="fi fi-sr-badge-percent me-1"></i><?=lang('Input.casinoagcomm');?></label>
                                        <div class="input-group">
                                            <span class="input-group-text shares-min-agcomm-casino">0</span>
                                            <input type="number" step="any" min="0" class="form-control" name="casinoAgComm" required>
                                            <span class="input-group-text shares-max-agcomm-casino">0</span>
                                        </div>
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-12 mb-3">
                                        <label class="form-label d-flex align-items-center"><i class="fi fi-sr-badge-percent me-1"></i><?=lang('Input.sportagcomm');?></label>
                                        <div class="input-group">
                                            <span class="input-group-text shares-min-agcomm-sport">0</span>
                                            <input type="number" step="any" min="0" class="form-control" name="sportAgComm" required>
                                            <span class="input-group-text shares-max-agcomm-sport">0</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--- End Agent Comm --->
                    <!--- Exchange Fee --->
                    <!---
                    <div class="accordion-item">
                        <button class="accordion-header accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseExchange" aria-expanded="false" aria-controls="collapseExchange"><?//=lang('Input.exchangefee');?></button>
                        <div id="collapseExchange" class="accordion-collapse collapse" data-bs-parent="#accordionShares">
                            <div class="accordion-body">
                                <div class="row g-2">
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-12 mb-3">
                                        <label class="form-label d-flex align-items-center"><i class="fi fi-rr-exchange-cryptocurrency me-1"></i><?//=lang('Input.exchangefee');?></label>
                                        <div class="input-group">
                                            <span class="input-group-text shares-min-exchangeFee">0</span>
                                            <input type="number" step="any" class="form-control" name="exchangeFeeRate" required>
                                            <span class="input-group-text shares-max-exchangeFee">0</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    --->
                    <!--- End Exchange Fee --->
                    <!--- Register Free Chip --->
                    <div class="accordion-item">
                        <button class="accordion-header accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRegFreeChip" aria-expanded="false" aria-controls="collapseRegFreeChip"><?=lang('Input.reward');?></button>
                        <div id="collapseRegFreeChip" class="accordion-collapse collapse" data-bs-parent="#accordionShares">
                            <div class="accordion-body">
                                <div class="row g-2">
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-12 mb-3">
                                        <!--- Register Free Chip --->
                                        <label class="form-label d-flex align-items-center"><i class="fi fi-sr-chip me-1"></i><?=lang('Input.regfreechip');?></label>
                                        <div class="input-group">
                                            <span class="input-group-text shares-min-refFreeChip">0</span>
                                            <input type="number" step="any" min="0" class="form-control" name="regFreeChipRate" required>
                                            <span class="input-group-text shares-max-refFreeChip">0</span>
                                        </div>
                                        <!--- End Register Free Chip --->
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-12 mb-3">
                                        <!--- Check In --->
                                        <label class="form-label d-flex align-items-center"><i class="fi fi-br-check-in-calendar me-1"></i><?=lang('Nav.dailycheckin');?></label>
                                        <div class="input-group">
                                            <span class="input-group-text shares-min-checkIn">0</span>
                                            <input type="number" step="any" min="0" class="form-control" name="checkInRate" required>
                                            <span class="input-group-text shares-max-checkIn">0</span>
                                        </div>
                                        <!--- End Check In --->
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-12 mb-3">
                                        <!--- Fortune Wheel --->
                                        <label class="form-label d-flex align-items-center"><i class="fi fi-sr-tire-flat me-1"></i><?=lang('Nav.fortunewheel');?></label>
                                        <div class="input-group">
                                            <span class="input-group-text shares-min-fortuneWheel">0</span>
                                            <input type="number" step="any" min="0" class="form-control" name="fortuneWheelRate" required>
                                            <span class="input-group-text shares-max-fortuneWheel">0</span>
                                        </div>
                                        <!--- End Fortune Wheel --->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--- End Register Free Chip --->
                    <!--- Commission --->
                    <div class="accordion-item">
                        <button class="accordion-header accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseComm" aria-expanded="false" aria-controls="collapseComm"><?=lang('Input.comm');?></button>
                        <div id="collapseComm" class="accordion-collapse collapse" data-bs-parent="#accordionShares">
                            <div class="accordion-body">
                                <div class="row g-2">
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-12 mb-3">
                                        <!--- VIP Ranking --->
                                        <label class="form-label d-flex align-items-center"><i class="fi fi-sr-membership-vip me-1"></i><?=lang('Nav.viprank');?></label>
                                        <div class="input-group">
                                            <span class="input-group-text shares-min-vip">0</span>
                                            <input type="number" step="any" min="0" class="form-control" name="vipRate" required>
                                            <span class="input-group-text shares-max-vip">0</span>
                                        </div>
                                        <!--- End VIP Ranking --->
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-12 mb-3">
                                        <!--- Affiliate --->
                                        <label class="form-label d-flex align-items-center"><i class="fi fi-rr-people-network-partner me-1"></i><?=lang('Nav.affiliate');?></label>
                                        <div class="input-group">
                                            <span class="input-group-text shares-min-affiliate">0</span>
                                            <input type="number" step="any" min="0" class="form-control" name="affiliateRate" required>
                                            <span class="input-group-text shares-max-affiliate">0</span>
                                        </div>
                                        <!--- End Affiliate --->
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-12 mb-3">
                                        <!--- Loss Rebate --->
                                        <label class="form-label d-flex align-items-center"><i class="fi fi-ss-cheap-dollar me-1"></i><?=lang('Nav.commafflossrebate');?></label>
                                        <div class="input-group">
                                            <span class="input-group-text shares-min-lossRebate">0</span>
                                            <input type="number" step="any" min="0" class="form-control" name="lossRebateRate" required>
                                            <span class="input-group-text shares-max-lossRebate">0</span>
                                        </div>
                                        <!--- End Loss Rebate --->
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-12 mb-3">
                                        <!--- Self Loss Rebate --->
                                        <label class="form-label d-flex align-items-center"><i class="fi fi-ss-cheap-stack me-1"></i><?=lang('Nav.commselflossrebate');?></label>
                                        <div class="input-group">
                                            <span class="input-group-text shares-min-selfLossRebate">0</span>
                                            <input type="number" step="any" min="0" class="form-control" name="selfLossRebateRate" required>
                                            <span class="input-group-text shares-max-selfLossRebate">0</span>
                                        </div>
                                        <!--- End Self Loss Rebate --->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--- End Commission --->
                    <!-- Convert Wallet --->
                    <div class="accordion-item">
                        <button class="accordion-header accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseConvertWallet" aria-expanded="false" aria-controls="collapseConvertWallet"><?=lang('Nav.convertwallet');?></button>
                        <div id="collapseConvertWallet" class="accordion-collapse collapse" data-bs-parent="#accordionShares">
                            <div class="accordion-body">
                                <div class="row g-2">
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-12 mb-3">
                                        <!--- Wallet Bonus --->
                                        <label class="form-label d-flex align-items-center"><i class="fi fi-sr-circle-9 me-1"></i><?=lang('Input.convertwalletbonus');?></label>
                                        <div class="input-group">
                                            <span class="input-group-text shares-min-convertWalletBonus">0</span>
                                            <input type="number" step="any" min="0" class="form-control" name="convertWalletBonusRate" required>
                                            <span class="input-group-text shares-max-convertWalletBonus">0</span>
                                        </div>
                                        <!--- End Wallet Bonus --->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Convert Wallet --->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-dark btn-icon" data-bs-dismiss="modal"><i class="fi fi-rr-cross me-1"></i><?=lang('Nav.discard');?></button>
                <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
            </div>
            <?=form_close();?>
        </div>
    </div>
</section>
<!--- End Modify Shares --->

<!--- User Turnover --->
<section class="modal fade modal-userTurnover" id="modal-userTurnover" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-userTurnover" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.usrturnover');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="progress" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 0%">30%</div>
                </div>
                <label class=""><?=lang('Input.turnoverrequried');?>: <span class="totalTurnoverRequired">0</span></label>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary btn-clear-turnover"><?=lang('Nav.clearturnover');?></button>
                <button type="button" class="btn btn-light-dark btn-icon" data-bs-dismiss="modal"><i class="fi fi-rr-cross me-1"></i><?=lang('Nav.discard');?></button>
            </div>
        </div>
    </div>
</section>
<!--- End User Turnover --->

<!--- User Game Provider --->
<section class="modal fade modal-userGameProvider" id="modal-userGameProvider" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-userGameProvider" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.gprovider');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table id="selectleadTable" class="w-100 table table-sm table-bordered table-hover">
                <thead>
                <tr>
                <th><?=lang('Input.gprovider');?></th>
                <th><?=lang('Input.balance');?></th>
                <th><?=lang('Input.action');?></th>
                </tr>
                </thead>
                <tbody id="userGameAccount-list"></tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-dark btn-icon" data-bs-dismiss="modal"><i class="fi fi-rr-cross me-1"></i><?=lang('Nav.discard');?></button>
            </div>
        </div>
    </div>
</section>
<!--- End User Game Provider --->

<!--- Game Balance Deposit --->
<section class="modal fade modal-gameBalanceDeposit" id="modal-gameBalanceDeposit" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-gameBalanceDeposit" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 text-dark"><?=lang('Label.depgame');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation gameDepositForm','novalidate'=>'novalidate'],['username'=>'','gameProviderId'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.amount');?></label>
                    <label class="badge text-bg-primary fw-normal">Current Score: <span class="currentScore">0.00</span></label>
                    <input type="number" step="any" min="1" class="form-control rounded" name="amount" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-dark btn-icon" data-bs-dismiss="modal"><i class="fi fi-rr-cross me-1"></i><?=lang('Nav.discard');?></button>
                <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
            </div>
            <?=form_close();?>
        </div>
    </div>
</section>
<!--- End Game Balance Deposit --->

<!--- Audit Promo --->
<section class="modal fade modal-auditPromo" id="modal-auditPromo" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-auditPromo" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.auditpromo');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation auditPromoForm','novalidate'=>'novalidate'],['userPromoId'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.title');?></label>
                    <textarea class="form-control-plaintext text-uppercase fw-bold text-primary input-title" readOnly></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label form-text"><?=lang('Validation.rejectpromo');?></label>
                </div>
                <div class="">
                    <button type="submit" class="btn btn-danger w-100"><?=lang('Nav.reject');?></button>
                </div>
            </div>
            <?=form_close();?>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-dark btn-icon" data-bs-dismiss="modal"><i class="fi fi-rr-cross me-1"></i><?=lang('Nav.discard');?></button>
            </div>
        </div>
    </div>
</section>
<!--- End Audit Promo --->

<audio id="audioDeposit" src="<?=base_url('assets/sound/cash-register.mp3');?>" autostart="false" ></audio>
<audio id="audioWithdrawal" src="<?=base_url('assets/sound/bellring.mp3');?>" autostart="false" ></audio>

<script src="<?=base_url('assets/vendors/bootstrap/js/bootstrap.bundle.min.js');?>"></script>
<script src="<?=base_url('assets/vendors/sweetalert2/sweetalert2.min.js');?>"></script>
<script src="<?=base_url('assets/vendors/airdatepicker/air-datepicker.js');?>"></script>
<script src="<?=base_url('assets/vendors/airdatepicker/locale.js');?>"></script>
<script src="<?=base_url('assets/js/master.js?v='.rand());?>"></script>
<script src="<?=base_url('assets/vendors/html2canvas/html2canvas.js');?>"></script>
<script src="<?=base_url('assets/vendors/qrcode/qrcode.min.js');?>"></script>
<script>
var loggedUserRole = '<?=isset($_SESSION['role'])?$_SESSION['role']:'';?>';
document.addEventListener('DOMContentLoaded', (event) => {
    
    if( loggedUserRole=='admin' )
    {
        startRefreshNewOrder();
    }
    
    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
    
    const el1 = document.querySelector('header');
    if (el1 !== null) {
        kioskBalance();
    }

    // Modify BO Password
    $('.modifyUserBoPassForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyUserBoPassForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/user/change-password', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    $('.modal-modifyUserBoPass').modal('hide');
                    toastMsg(obj.message,obj.code);
                    // $('#userTable').DataTable().ajax.reload(null,false);
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                }
            })
            .done(function() {
                $('.modifyUserBoPassForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.modifyUserBoPassForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });

    const modifyUserBoPassEvent = document.getElementById('modal-modifyUserBoPass');
    modifyUserBoPassEvent.addEventListener('shown.bs.modal', event => {
        $('.modifyUserBoPassForm [name=username]').val('<?=isset($_SESSION['username'])?$_SESSION['username']:'';?>');
        $('.modifyUserBoPassForm .input-username').val('<?=isset($_SESSION['username'])?$_SESSION['username']:'';?>');
    });
    modifyUserBoPassEvent.addEventListener('hidden.bs.modal', event => {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify BO Password

    // Modify User
    $('.modifyUserForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyUserForm [type=submit]').prop('disabled', true);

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
                    $('.modal-modifyUser').modal('hide');
                    toastMsg(obj.message,obj.code);
                    $('#userTable').DataTable().ajax.reload(null,false);
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                }
            })
            .done(function() {
                $('.modifyUserForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.modifyUserForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });

    const modifyUserEvent = document.getElementById('modal-modifyUser');
    modifyUserEvent.addEventListener('shown.bs.modal', event => {
        getMemberVipLevels('vipLevel-list');
    });
    modifyUserEvent.addEventListener('hidden.bs.modal', event => {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
        $('#vipLevel-list').html('');
    });
    // End Modify User

    // Modify User Password
    $('.modifyUserPassForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyUserPassForm [type=submit]').prop('disabled', true);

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
                    $('.modal-modifyUserPass').modal('hide');
                    toastMsg(obj.message,obj.code);
                    // $('#userTable').DataTable().ajax.reload(null,false);
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                }
            })
            .done(function() {
                $('.modifyUserPassForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.modifyUserPassForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });

    const modifyUserPassEvent = document.getElementById('modal-modifyUserPass');
    modifyUserPassEvent.addEventListener('hidden.bs.modal', event => {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify User Password

    // Modify User Pin
    $('.modifyUserPinForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyUserPinForm [type=submit]').prop('disabled', true);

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
                    $('.modal-modifyUserPin').modal('hide');
                    toastMsg(obj.message,obj.code);
                    // $('#userTable').DataTable().ajax.reload(null,false);
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                }
            })
            .done(function() {
                $('.modifyUserPinForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.modifyUserPinForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });

    const modifyUserPinEvent = document.getElementById('modal-modifyUserPin');
    modifyUserPinEvent.addEventListener('hidden.bs.modal', event => {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify User Pin

    // Set Score
    $('.setScoreForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.setScoreForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/set-score', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    kioskBalance();
                    $('.setScoreForm [type=submit]').prop('disabled', false);

                    $('.modal-setScore').modal('hide');
                    toastMsg(obj.message,obj.code);

                    getTheUser(params['uid'],params['username']);
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                }
            })
            .done(function() {
                $('#userTable').DataTable().ajax.reload(null,false);
            })
            .fail(function() {
                swal.close();
                $('.setScoreForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });

    const setScoreEvent = document.getElementById('modal-setScore');
    setScoreEvent.addEventListener('shown.bs.modal', event => {
        // getWalletTypes('walletTypes');
        getAdjustmentTypes('adjustTypes');
    });
    setScoreEvent.addEventListener('hidden.bs.modal', event => {
        $('.setScoreForm').removeClass('was-validated');
        $('.setScoreForm').trigger('reset');
        $('#walletTypes').html('');
        $('#adjustTypes').html('');
    });
    // End Set Score

    // Manual Deposit-Withdrawal
    const tabManualDep = document.querySelector('[data-bs-target="#nav-dep"]');
    tabManualDep.addEventListener('shown.bs.tab', event => {
        event.target // newly activated tab
        event.relatedTarget // previous active tab
        compDepositBankCardInSelect('compDepBank-list');
    });
    tabManualDep.addEventListener('hidden.bs.tab', event => {
        // $('form').removeClass('was-validated');
        // $('form').trigger('reset');
        $('.manualDepositForm [name="amount"]').val('');
        $('.manualDepositForm [name="remark"]').val('');
        $('#compDepBank-list').html('');
    });

    const tabManualWit = document.querySelector('[data-bs-target="#nav-wit"]');
    tabManualWit.addEventListener('shown.bs.tab', event => {
        event.target // newly activated tab
        event.relatedTarget // previous active tab
        compWithdrawalBankCardInSelect('compWitBank-list');

        let parent = $('.modal-manualDepWit [name=username]').val();
        userWithdrawalBankCardInSelect('userWitBank-list',parent);
    });
    tabManualWit.addEventListener('hidden.bs.tab', event => {
        // $('form').removeClass('was-validated');
        // $('form').trigger('reset');
        $('.manualWithdrawalForm [name="amount"]').val('');
        $('.manualWithdrawalForm [name="remark"]').val('');
        $('#compWitBank-list').html('');
        $('#userWitBank-list').html('');
    });

    $('#userWitBank-list').on('change', function() {
        const idx = this.options.selectedIndex;
        const accno = this.options[idx].dataset.accno;
        const holder = this.options[idx].dataset.holder;

        $('.manualWithdrawalForm [name=accNo]').val(accno);
        $('.manualWithdrawalForm [name=accHolder]').val(holder);
    });

    $('.manualDepositForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.manualDepositForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/set-manual-deposit', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    $('.modal-manualDepWit').modal('hide');
                    toastMsg(obj.message,obj.code);
                    $('#historyTable').DataTable().ajax.reload(null,false);

                    getTheUser(params['uid'],params['username']);
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                    $('.manualDepositForm [type=submit]').prop('disabled', false);
                }
            })
            .done(function() {
                kioskBalance();
                $('.manualDepositForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.manualDepositForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });

    $('.manualWithdrawalForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.manualWithdrawalForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/set-manual-withdrawal', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    $('.modal-manualDepWit').modal('hide');
                    toastMsg(obj.message,obj.code);
                    $('#historyTable').DataTable().ajax.reload(null,false);

                    getTheUser(params['uid'],params['username']);
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                    $('.manualWithdrawalForm [type=submit]').prop('disabled', true);
                }
            })
            .done(function() {
                kioskBalance();
                $('.manualWithdrawalForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.manualWithdrawalForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });

    const manualDepWitEvent = document.getElementById('modal-manualDepWit');
    manualDepWitEvent.addEventListener('shown.bs.modal', event => {
        compDepositBankCardInSelect('compDepBank-list');
    });
    manualDepWitEvent.addEventListener('hidden.bs.modal', event => {
        $('.manualDepositForm').removeClass('was-validated');
        $('.manualDepositForm').trigger('reset');
        $('.manualWithdrawalForm').removeClass('was-validated');
        $('.manualWithdrawalForm').trigger('reset');
        $('#compDepBank-list').html('');
    });
    // End Manual Deposit-Withdrawal

    // Modify Shares
    $('.modifySharesForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifySharesForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/user-shares/modify', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#userTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifyShares').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifySharesForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifySharesForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifySharesForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifySharesEvent = document.getElementById('modal-modifyShares');
    modifySharesEvent.addEventListener('hidden.bs.modal', function (event) {
        $('.modifySharesForm').removeClass('was-validated');
        $('.modifySharesForm').trigger('reset');
    });
    // End Modify Shares

    // Game Deposit
    $('.gameDepositForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.gameDepositForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/user/game-provider/game-deposit', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#userTable').DataTable().ajax.reload(null,false);
                        $('.modal-gameBalanceDeposit').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.gameDepositForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.gameDepositForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.gameDepositForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const gameBalanceDepositEvent = document.getElementById('modal-gameBalanceDeposit');
    gameBalanceDepositEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Game Deposit

    // User Turnover
    const userTurnoverEvent = document.getElementById('modal-userTurnover');
    userTurnoverEvent.addEventListener('hidden.bs.modal', function (event) {
        $('.progress-bar').html(0);
        $('.progress').attr("aria-valuenow",0);
        $('.progress-bar').attr("style",'width: 0%');
        $('.modal-userTurnover .btn-clear-turnover').attr("onclick",'');
    });
    // End User Turnover

    // Set FreeScore
    $('.setFreeScoreForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.setFreeScoreForm [type=submit]').prop('disabled', true);

            const gameProviders = [];
            $.each($(".setFreeScoreForm [name=gameProviderCode]:checked"), function() {
                gameProviders.push($(this).val());
            });

			const gameCategories = [];
            $.each($(".setFreeScoreForm [name=gameCategoryId]:checked"), function() {
                gameCategories.push($(this).val());
            });

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
                params['gameCategoryId'] = gameCategories;
				params['gameProviderCode'] = gameProviders;
            });

            if( params['excludeTypes']=='category' && params['gameCategoryId']=='' )
            {
                toastMsg('<?=lang('Validation.excludegcate',[1]);?>',-1);
                swal.close();
                $('.setFreeScoreForm [type=submit]').prop('disabled', false);
                return false;
            } 
            else if( params['excludeTypes']=='provider' && params['gameProviderCode']=='' )
            {
                toastMsg('<?=lang('Validation.excludegp',[1]);?>',-1);
                swal.close();
                $('.setFreeScoreForm [type=submit]').prop('disabled', false);
                return false;
            }

            $.post('/set-free-score', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    $('.modal-setFreeScore').modal('hide');
                    toastMsg(obj.message,obj.code);
                    $('#historyTable').DataTable().ajax.reload(null,false);

                    getTheUser(params['uid'],params['username']);
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                    $('.setFreeScoreForm [type=submit]').prop('disabled', false);
                }
            })
            .done(function() {
                kioskBalance();
                $('.setFreeScoreForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.setFreeScoreForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });

    const setFreeScoreEvent = document.getElementById('modal-setFreeScore');
    setFreeScoreEvent.addEventListener('shown.bs.modal', event => {
        getGameCategoriesInCheckbox('promo-category');

        $('.gameProvider-group').hide();
        const radioExcludeTypes = document.querySelectorAll('.setFreeScoreForm input[type=radio][name=excludeTypes]');
        radioExcludeTypes.forEach(excludeTypes => excludeTypes.addEventListener('change', () => {
            // triggerWallet.value==1 ? $('.specialPromo-group').show() : $('.specialPromo-group').hide();

            var isAllCheck = true;
            if( excludeTypes.value=='provider' )
            {
                $('.gameProvider-group').show();
                getGameProvidersInCheckbox('promo-gameprovider');
            } else {
                $('.gameProvider-group').hide();
                $('.gameProvider-group #promo-gameprovider').html(' ');
            }

            if( excludeTypes.value=='category' )
            {
                $('.gameCategory-group').show();
                getGameCategoriesInCheckbox('promo-category');
            } else {
                $('.gameCategory-group').hide();
                $('.gameCategory-group #promo-category').html(' ');
            }
        }));
    });
    setFreeScoreEvent.addEventListener('hidden.bs.modal', event => {
        $('.setFreeScoreForm').removeClass('was-validated');
        $('.setFreeScoreForm').trigger('reset');
        $('#promo-gameprovider').html('');
        $('#promo-category').html('');
    });
    // End Set FreeScore

    // Set Promotion
    $('.setPromoForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.setPromoForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/set-promotion', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    kioskBalance();
                    $('.setPromoForm [type=submit]').prop('disabled', false);

                    $('.modal-setPromotion').modal('hide');
                    toastMsg(obj.message,obj.code);

                    getTheUser(params['uid'],params['username']);
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                    $('.setPromoForm [type=submit]').prop('disabled', false);
                }
            })
            .done(function() {
                $('#historyTable').DataTable().ajax.reload(null,false);
            })
            .fail(function() {
                swal.close();
                $('.setPromoForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });

    const setPromotionEvent = document.getElementById('modal-setPromotion');
    setPromotionEvent.addEventListener('shown.bs.modal', event => {
        getPromoInSelect('promotionId-list')
    });
    setPromotionEvent.addEventListener('hidden.bs.modal', event => {
        $('.setPromoForm').removeClass('was-validated');
        $('.setPromoForm').trigger('reset');
        $('#promotionId-list').html('');
    });
    // End Set Promotion

    // User Game Accounts
    const userGameProviderEvent = document.getElementById('modal-userGameProvider');
    userGameProviderEvent.addEventListener('hidden.bs.modal', event => {
        // $('form').removeClass('was-validated');
        // $('form').trigger('reset');
        $('#userGameAccount-list').html('');
    });
    // End User Game Accounts

    // Audit Promotion
    $('.auditPromoForm').off().on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.auditPromoForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/pending-deposit/audit-promotion', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('.modal-auditPromo').modal('hide');
					swal.fire("", obj.message, "success").then(() => { 
                        $('#pendingDepTable').DataTable().ajax.reload(null,false);
                        $('#userPromoTable').DataTable().ajax.reload(null,false);
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.auditPromoForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.auditPromoForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.auditPromoForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const auditPromoEvent = document.getElementById('modal-auditPromo');
    auditPromoEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Audit Promotion
});

// Settlement
function proceedSettlement()
{
    Swal.fire({
        title: "<?=lang('Label.rusure');?>?",
        text: "<?=lang('Label.cantrevert');?>!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "<?=lang('Nav.yesconfim');?>!"
    }).then((result) => {
        if (result.isConfirmed)
        {
            generalLoading();

            var params = {};

            $.post('/settlement/run-pf-profit', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.fire(obj.message, obj.code , "warning").then(() => {
                    });
                }
            })
            .done(function() {
            })
            .fail(function() {
                swal.fire('Please try again later','-1', "error").then(() => {
                });
            });
        }
    });
}
// End Settlement

// Balance
function getPromotion(userPromoId,promoTitle)
{
    $('.modal-auditPromo').modal('toggle');
    let title = promoTitle.toString();

    $('.auditPromoForm [name="userPromoId"]').val(userPromoId);
    $('.auditPromoForm .input-title').val(title);
}

function gameWithdraw(gameProviderId,username)
{
    var params = {};
        params['gameProviderId'] = gameProviderId;
        params['username'] = username;

    Swal.fire({
        title: "<?=lang('Validation.rusure');?>?",
        text: "<?=lang('Validation.wouldntrevert');?>!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "<?=lang('Nav.yesconfim');?>!"
    }).then((result) => {
        if (result.isConfirmed)
        {
            generalLoading();

            $.post('/user/game-provider/game-withdrawal', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                // console.log(obj);
                if( obj.code==0 ) {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                    $('#userTable').DataTable().ajax.reload(null,false);
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
                }
            })
            .done(function() {
                $('.modal-userGameProvider').modal('hide');
            })
            .fail(function() {
                swal.fire("", "Please try again later.", "error");
            });
        }
    });
}

function gameDeposit(gameProviderId,username,uid)
{
    generalLoading();
    $('.modal').modal('hide');

    var params = {};
        params['uid'] = uid;

    $.post('/get-user', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-gameBalanceDeposit').modal('toggle');
            $('.gameDepositForm [name="username"]').val(username);
            $('.gameDepositForm [name="gameProviderId"]').val(gameProviderId);

            $('.gameDepositForm .currentScore').html(parseFloat(obj.data.wallets[0].wallet_balance).toFixed(2));
            $('.gameDepositForm [name="amount"]').attr("max",parseFloat(obj.data.wallets[0].wallet_balance).toFixed(2));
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

function checkUserGameBalance(uid,gameProviderId)
{
    generalLoading();

    var params = {};
        params['uid'] = uid;
        params['gameProviderId'] = gameProviderId;

    $.post('/user-game/check-balance', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            swal.close();
            $('.gameBalance'+gameProviderId).html(obj.balance);
            
            obj.username!='' ? $('.gameUsername'+gameProviderId).html(obj.username) : $('.gameUsername'+gameProviderId).html('');
            obj.password!='' ? $('.gamePass'+gameProviderId).html(obj.password) : $('.gamePass'+gameProviderId).html('');
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
        
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

function showUserGameProviders(element,username,uid)
{
    generalLoading();

    var params = {};
        params['uid'] = uid;

    $.post('/list-user/game-accounts', {
        params
    },function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-userGameProvider').modal('toggle');

            const gcate = obj.data;
            gcate.forEach( (item, index) => {
                var node = document.createElement("tr");
                var nodeTd = document.createElement("td");
                var nodeTd2 = document.createElement("td");
                var nodeTd3 = document.createElement("td");
                var nodeBtn = document.createElement("button");
                var gameProviderName = document.createTextNode(item.gameName.en);
                var gameAccountBalance = document.createTextNode('0.00');
                var textBtn = document.createTextNode('<?=lang('Nav.in');?>');
                var nodeBtn2 = document.createElement("button");
                var textBtn2 = document.createTextNode('<?=lang('Nav.out');?>');

                nodeBtn.classList.add('btn','btn-success','btn-sm','me-1');
                nodeBtn.setAttribute("onclick", 'gameDeposit('+item.gameProviderId+',"'+username+'","'+uid+'")');
                nodeBtn.appendChild(textBtn);

                nodeBtn2.classList.add('btn','btn-danger','btn-sm');
                nodeBtn2.setAttribute("onclick", 'gameWithdraw('+item.gameProviderId+',"'+username+'")');
                nodeBtn2.appendChild(textBtn2);

                // nodeTd.appendChild(gameProviderName);
                nodeTd.innerHTML = '<span class="badge text-bg-primary me-1">'+item.gameName.en+'</span>';
                nodeTd.innerHTML += '<br>';
                nodeTd.innerHTML += '<span class="text-primary me-1"><i class="fi fi-rr-circle-user"></i></span>';
                nodeTd.innerHTML += '<data class="user-select-all gameUsername'+item.gameProviderId+'">'+item.gameUsername+'</data>';
                nodeTd.innerHTML += '<span class="text-primary mx-1"><i class="fi fi-sr-lock"></i></span>';
                nodeTd.innerHTML += '<data class="user-select-all gamePass'+item.gameProviderId+'">'+item.gamePassword+'</data>';

                nodeTd2.appendChild(nodeBtn);
                nodeTd2.appendChild(nodeBtn2);

                // nodeTd3.appendChild(gameAccountBalance);
                nodeTd3.innerHTML = '<span class="gameBalance'+item.gameProviderId+'">0.00</span>';
                nodeTd3.innerHTML += '<a class="btn btn-light-primary btn-sm ms-1 icon-link" href="javascript:void(0);" onclick="checkUserGameBalance(\''+uid+'\',\''+item.gameProviderId+'\');"><i class="fi fi-rr-refresh"></i></a>';
                
                node.appendChild(nodeTd);
                node.appendChild(nodeTd3);
                node.appendChild(nodeTd2);
                
                var ele = document.getElementById(element).appendChild(node);
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

function clearTurnover(uid)
{
    var params = {};
        params['uid'] = uid;

    Swal.fire({
        title: "<?=lang('Validation.rusure');?>?",
        text: "<?=lang('Validation.wouldntrevert');?>!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "<?=lang('Nav.yesconfim');?>!"
    }).then((result) => {
        if (result.isConfirmed)
        {
            generalLoading();
            
            $.post('/user-turnover/reset', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                    $('.modal-userTurnover').modal('hide');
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
    });
}

function checkUserTurnover(uid)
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
            $('.modal-userTurnover').modal('toggle');

            $('.totalTurnoverRequired').html(parseFloat(obj.data.promo_turnover_required).toFixed(2));
            
            // if( parseFloat(obj.data.promo_turnover_required)>0 )
            // {
                let progressPercentage = (parseFloat(obj.data.promo_current_turnover) / parseFloat(obj.data.promo_turnover_required)) * 100;
                let currenctTurnover = parseFloat(obj.data.promo_current_turnover).toFixed(2);
                $('.progress-bar').html(currenctTurnover);
                $('.progress').attr("aria-valuenow",progressPercentage);
                $('.progress-bar').attr("style",'width: '+progressPercentage+'%');
                $('.modal-userTurnover .btn-clear-turnover').attr("onclick",'clearTurnover("'+uid+'")');
            // }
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

function setPromotion(uid,username)
{
    $('.modal-setPromotion').modal('toggle');
    $('.modal-setPromotion [name=uid]').val(uid);
    $('.modal-setPromotion [name=username]').val(username);

    $('.modal-setPromotion .input-username').val(username);
}

function setFreeScore(uid,username)
{
    $('.modal-setFreeScore').modal('toggle');
    $('.modal-setFreeScore [name=uid]').val(uid);
    $('.modal-setFreeScore [name=username]').val(username);

    $('.modal-setFreeScore .input-username').val(username);
}

function setManualInOut(uid,username)
{
    $('.modal-manualDepWit').modal('toggle');
    $('.modal-manualDepWit [name=uid]').val(uid);
    $('.modal-manualDepWit [name=username]').val(username);

    $('.modal-manualDepWit .input-username').val(username);
}

function setUserScore(uid,username)
{
    $('.modal-setScore').modal('toggle');
    $('.modal-setScore [name=uid]').val(uid);
    $('.modal-setScore [name=username]').val(username);

    $('.modal-setScore .input-username').val(username);
}
// End Balance

// User
function resetUserOTP(username)
{
    generalLoading();
    
    var params = {};
        params['username'] = username;

    $.post('/user-otp/reset-limit', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            toastMsg(obj.message,obj.code);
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

async function userWithdrawalBankCardInSelect(element,parent)
{
    generalLoading();

    $.get('/user/list-raw-withdrawal-bank-card/'+parent, function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            swal.close();

            var nodeLast = document.createElement("option");
            var textnodeLast = document.createTextNode('--- <?=lang('Label.select');?> ---');
            nodeLast.setAttribute("value", '');
            nodeLast.appendChild(textnodeLast);
            document.getElementById(element).appendChild(nodeLast);

            const bc = obj.data;
            bc.forEach( (item, index) => {
                if( item.status=='active' )
                {
                    var node = document.createElement("option");

                    if( item.type=='bank' )
                    {
                        var textnode = document.createTextNode('('+item.currency+') '+item.bank_name+' - '+item.acc_no);
                        // node.setAttribute("value", item.bank_id);
                        node.setAttribute("value", item.id);
                        node.setAttribute("data-accno", item.acc_no);
                        node.setAttribute("data-holder", item.acc_name);
                    }
                    else if( item.type=='crypto' )
                    {
                        
                        var textnode = document.createTextNode('('+item.coin+') '+item.network);
                        node.setAttribute("value", item.id);
                        node.setAttribute("data-accno", item.address);
                        node.setAttribute("data-holder", item.network);
                    }
                    
                    node.appendChild(textnode);
                    document.getElementById(element).appendChild(node);
                }
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

function getMemberVipLevels(element)
{
    generalLoading();

    $.get('/list/vip-level', function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            // $('.modal-modifyShares').modal('toggle');

            var nodeLast = document.createElement("option");
            var textnodeLast = document.createTextNode('Level 0');
            nodeLast.setAttribute("value", '');
            nodeLast.appendChild(textnodeLast);
            document.getElementById(element).appendChild(nodeLast);

            const levels = obj.data.levels;
            levels.forEach(function(item, index) {
                let level = index+1;

                var node = document.createElement("option");
                var textnode = document.createTextNode('Level '+level);
                node.setAttribute("value", level);
                node.appendChild(textnode);
                document.getElementById(element).appendChild(node);
            });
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

function handleCopyIP(clientIp)
{
    navigator.clipboard.writeText(clientIp);
    toastMsg('<?=lang('Nav.copied');?>','');
}

function getShares(uid,username)
{
    generalLoading();
    
    var params = {};
        params['uid'] = uid;
        params['username'] = username;

    $.post('/get-shares', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifyShares').modal('toggle');
            $('.modal-modifyShares [name=uid]').val(uid);

            $('.modal-modifyShares .shares-min-slot').html(obj.data.slot_min);
            $('.modal-modifyShares .shares-max-slot').html(obj.data.slot_max);
            $('.modal-modifyShares [name=slotCommRate]').val(obj.data.slot);
            $(".modal-modifyShares [name=slotCommRate]").attr("min", obj.data.slot_min);
            $(".modal-modifyShares [name=slotCommRate]").attr("max", obj.data.slot_max);

            $('.modal-modifyShares .shares-min-casino').html(obj.data.live_casino_min);
            $('.modal-modifyShares .shares-max-casino').html(obj.data.live_casino_max);
            $('.modal-modifyShares [name=casinoCommRate]').val(obj.data.live_casino);
            $(".modal-modifyShares [name=casinoCommRate]").attr("min", obj.data.live_casino_min);
            $(".modal-modifyShares [name=casinoCommRate]").attr("max", obj.data.live_casino_max);

            $('.modal-modifyShares .shares-min-sport').html(obj.data.sport_min);
            $('.modal-modifyShares .shares-max-sport').html(obj.data.sport_max);
            $('.modal-modifyShares [name=sportCommRate]').val(obj.data.sport);
            $(".modal-modifyShares [name=sportCommRate]").attr("min", obj.data.sport_min);
            $(".modal-modifyShares [name=sportCommRate]").attr("max", obj.data.sport_max);

            $('.modal-modifyShares .shares-min-fish').html(obj.data.fishing_min);
            $('.modal-modifyShares .shares-max-fish').html(obj.data.fishing_max);
            $('.modal-modifyShares [name=fishCommRate]').val(obj.data.fishing);
            $(".modal-modifyShares [name=fishCommRate]").attr("min", obj.data.fishing_min);
            $(".modal-modifyShares [name=fishCommRate]").attr("max", obj.data.fishing_max);

            $('.modal-modifyShares .shares-min-arcade').html(obj.data.arcade_min);
            $('.modal-modifyShares .shares-max-arcade').html(obj.data.arcade_max);
            $('.modal-modifyShares [name=arcadeCommRate]').val(obj.data.arcade);
            $(".modal-modifyShares [name=arcadeCommRate]").attr("min", obj.data.arcade_min);
            $(".modal-modifyShares [name=arcadeCommRate]").attr("max", obj.data.arcade_max);

            $('.modal-modifyShares .shares-min-virtual').html(obj.data.virtual_min);
            $('.modal-modifyShares .shares-max-virtual').html(obj.data.virtual_max);
            $('.modal-modifyShares [name=virtualCommRate]').val(obj.data.virtual);
            $(".modal-modifyShares [name=virtualCommRate]").attr("min", obj.data.virtual_min);
            $(".modal-modifyShares [name=virtualCommRate]").attr("max", obj.data.virtual_max);

            $('.modal-modifyShares .shares-min-lotto').html(obj.data.lottery_min);
            $('.modal-modifyShares .shares-max-lotto').html(obj.data.lottery_max);
            $('.modal-modifyShares [name=lottoCommRate]').val(obj.data.lottery);
            $(".modal-modifyShares [name=lottoCommRate]").attr("min", obj.data.lottery_min);
            $(".modal-modifyShares [name=lottoCommRate]").attr("max", obj.data.lottery_max);

            $('.modal-modifyShares .shares-min-agcomm-casino').html(obj.data.livecasino_ag_comm_min);
            $('.modal-modifyShares .shares-max-agcomm-casino').html(obj.data.livecasino_ag_comm_max);
            $('.modal-modifyShares [name=casinoAgComm]').val(obj.data.livecasino_ag_comm);
            $(".modal-modifyShares [name=casinoAgComm]").attr("min", obj.data.livecasino_ag_comm_min);
            $(".modal-modifyShares [name=casinoAgComm]").attr("max", obj.data.livecasino_ag_comm_max);

            $('.modal-modifyShares .shares-min-agcomm-sport').html(obj.data.sportsbook_ag_comm_min);
            $('.modal-modifyShares .shares-max-agcomm-sport').html(obj.data.sportsbook_ag_comm_max);
            $('.modal-modifyShares [name=sportAgComm]').val(obj.data.sportsbook_ag_comm);
            $(".modal-modifyShares [name=sportAgComm]").attr("min", obj.data.sportsbook_ag_comm_min);
            $(".modal-modifyShares [name=sportAgComm]").attr("max", obj.data.sportsbook_ag_comm_max);

            $('.modal-modifyShares .shares-min-exchangeFee').html(obj.data.exchange_min);
            $('.modal-modifyShares .shares-max-exchangeFee').html(obj.data.exchange_max);
            $('.modal-modifyShares [name=exchangeFeeRate]').val(obj.data.exchange);
            $(".modal-modifyShares [name=exchangeFeeRate]").attr("min", obj.data.exchange_min);
            $(".modal-modifyShares [name=exchangeFeeRate]").attr("max", obj.data.exchange_max);

            $('.modal-modifyShares .shares-min-refFreeChip').html(obj.data.registration_free_chip_min);
            $('.modal-modifyShares .shares-max-refFreeChip').html(obj.data.registration_free_chip_max);
            $('.modal-modifyShares [name=regFreeChipRate]').val(obj.data.registration_free_chip);
            $(".modal-modifyShares [name=regFreeChipRate]").attr("min", obj.data.registration_free_chip_min);
            $(".modal-modifyShares [name=regFreeChipRate]").attr("max", obj.data.registration_free_chip_max);

            $('.modal-modifyShares .shares-min-checkIn').html(obj.data.check_in_comm_min);
            $('.modal-modifyShares .shares-max-checkIn').html(obj.data.check_in_comm_max);
            $('.modal-modifyShares [name=checkInRate]').val(obj.data.check_in_comm);
            $(".modal-modifyShares [name=checkInRate]").attr("min", obj.data.check_in_comm_min);
            $(".modal-modifyShares [name=checkInRate]").attr("max", obj.data.check_in_comm_max);

            $('.modal-modifyShares .shares-min-fortuneWheel').html(obj.data.lucky_wheel_min);
            $('.modal-modifyShares .shares-max-fortuneWheel').html(obj.data.lucky_wheel_max);
            $('.modal-modifyShares [name=fortuneWheelRate]').val(obj.data.lucky_wheel);
            $(".modal-modifyShares [name=fortuneWheelRate]").attr("min", obj.data.lucky_wheel_min);
            $(".modal-modifyShares [name=fortuneWheelRate]").attr("max", obj.data.lucky_wheel_max);

            $('.modal-modifyShares .shares-min-vip').html(obj.data.vip_comm_min);
            $('.modal-modifyShares .shares-max-vip').html(obj.data.vip_comm_max);
            $('.modal-modifyShares [name=vipRate]').val(obj.data.vip_comm);
            $(".modal-modifyShares [name=vipRate]").attr("min", obj.data.vip_comm_min);
            $(".modal-modifyShares [name=vipRate]").attr("max", obj.data.vip_comm_max);

            $('.modal-modifyShares .shares-min-affiliate').html(obj.data.affiliate_min);
            $('.modal-modifyShares .shares-max-affiliate').html(obj.data.affiliate_max);
            $('.modal-modifyShares [name=affiliateRate]').val(obj.data.affiliate);
            $(".modal-modifyShares [name=affiliateRate]").attr("min", obj.data.affiliate_min);
            $(".modal-modifyShares [name=affiliateRate]").attr("max", obj.data.affiliate_max);

            $('.modal-modifyShares .shares-min-lossRebate').html(obj.data.daily_lose_turnover_bonus_min);
            $('.modal-modifyShares .shares-max-lossRebate').html(obj.data.daily_lose_turnover_bonus_max);
            $('.modal-modifyShares [name=lossRebateRate]').val(obj.data.daily_lose_turnover_bonus);
            $(".modal-modifyShares [name=lossRebateRate]").attr("min", obj.data.daily_lose_turnover_bonus_min);
            $(".modal-modifyShares [name=lossRebateRate]").attr("max", obj.data.daily_lose_turnover_bonus_max);

            $('.modal-modifyShares .shares-min-selfLossRebate').html(obj.data.daily_self_lose_turnover_bonus_min);
            $('.modal-modifyShares .shares-max-selfLossRebate').html(obj.data.daily_self_lose_turnover_bonus_max);
            $('.modal-modifyShares [name=selfLossRebateRate]').val(obj.data.daily_self_lose_turnover_bonus);
            $(".modal-modifyShares [name=selfLossRebateRate]").attr("min", obj.data.daily_self_lose_turnover_bonus_min);
            $(".modal-modifyShares [name=selfLossRebateRate]").attr("max", obj.data.daily_self_lose_turnover_bonus_max);

            $('.modal-modifyShares .shares-min-convertWalletBonus').html(obj.data.convert_wallet_bonus_min);
            $('.modal-modifyShares .shares-max-convertWalletBonus').html(obj.data.convert_wallet_bonus_max);
            $('.modal-modifyShares [name=convertWalletBonusRate]').val(obj.data.convert_wallet_bonus);
            $(".modal-modifyShares [name=convertWalletBonusRate]").attr("min", obj.data.convert_wallet_bonus_min);
            $(".modal-modifyShares [name=convertWalletBonusRate]").attr("max", obj.data.convert_wallet_bonus_max);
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

function changeUserStatus(uid,username,status)
{
    generalLoading();
    
    var params = {};
        params['uid'] = uid;
        params['username'] = username;
        params['status'] = status;

    $.post('/user-status/modify', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            toastMsg(obj.message,obj.code);
            $('#userTable').DataTable().ajax.reload(null,false);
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

function changeUserPin(uid,username,role)
{
    $('.modal-modifyUserPin').modal('toggle');
    $('.modal-modifyUserPin [name=uid]').val(uid);
    $('.modal-modifyUserPin [name=username]').val(username);
    $('.modal-modifyUserPin [name=role]').val(role);

    $('.modal-modifyUserPin .input-username').val(username);
}

function changeUserPass(uid,username,role)
{
    $('.modal-modifyUserPass').modal('toggle');
    $('.modal-modifyUserPass [name=uid]').val(uid);
    $('.modal-modifyUserPass [name=username]').val(username);
    $('.modal-modifyUserPass [name=role]').val(role);

    $('.modal-modifyUserPass .input-username').val(username);
}

function getUser(uid)
{
    generalLoading();
    
    var params = {};
        params['uid'] = uid;

    $.post('/get-user', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            // swal.close();
            $('.modal-modifyUser').modal('toggle');
            $('.modal-modifyUser [name=uid]').val(uid);

            $('.modal-modifyUser .input-username').val(obj.data.username);
            $('.modal-modifyUser [name=fname]').val(obj.data.name);
            $('.modal-modifyUser [name=mobileNo]').val(obj.data.mobile);
            $('.modal-modifyUser [name=email]').val(obj.data.email);

            if( obj.data.role=='Member' )
            {
                var currentVip;
                var oriVip = parseInt(obj.data.vip_level);
                var oriVipOverride = parseInt(obj.data.vip_level_override);
                if( oriVip>=oriVipOverride )
                {
                    currentVip = oriVip;
                } else {
                    currentVip = oriVipOverride;
                }

                setTimeout( function(){
                    $('.modifyUserForm [name="vipLevel"] option[value="'+currentVip+'"]').attr("selected", "selected");
                    swal.close();
                }, 4000);
            } else {
                $('.vip-group').hide();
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
// End User

// Affiliate
function shareQr(url)
{
    swal.fire({
        title: '<?=lang('Label.refurl');?>',
        text: url,  
        showCancelButton: true,
        confirmButtonText: '<?=lang('Nav.copy');?>',
    })
    .then((value) => {
        if (value.isConfirmed) {
            var str = $('.swal2-html-container')[0].innerText;
            // console.log(str);
            navigator.clipboard.writeText(str);
        }
    });
}

function affiliateUpline(uplineAgentUsername)
{
    generalLoading();

    swal.fire({
        title: '<?=lang('Label.uplineag');?>',
        text: uplineAgentUsername
    });
}
// End Affiliate

// Company
async function compWithdrawalBankCardInSelect(element)
{
    generalLoading();

    $.get('/company/list-raw-withdrawal-bank-card', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            swal.close();

            var nodeLast = document.createElement("option");
            var textnodeLast = document.createTextNode('---Select---');
            nodeLast.setAttribute("value", '');
            nodeLast.appendChild(textnodeLast);
            document.getElementById(element).appendChild(nodeLast);

            var nodeGroup = document.createElement("optgroup");
            nodeGroup.setAttribute("label", '<?=lang('Label.bankdep');?>');

            var nodeGroup2 = document.createElement("optgroup");
            nodeGroup2.setAttribute("label", '<?=lang('Label.cryptodep');?>');

            const witbc = obj.data;
            witbc.forEach( (item, index) => {
                if( item.type=='bank' )
                {
                    var node = document.createElement("option");
                    var textnode = document.createTextNode('('+item.currency+') '+item.bank.name+' - '+item.acc_no);

                    node.setAttribute("value", item.id);

                    node.appendChild(textnode);
                    nodeGroup.appendChild(node);
                    document.getElementById(element).appendChild(nodeGroup);
                }
                else if( item.type=='crypto' )
                {
                    var node = document.createElement("option");
                    var textnode = document.createTextNode('('+item.coin+') '+item.network+' - '+item.address);

                    node.setAttribute("value", item.id);

                    node.appendChild(textnode);
                    nodeGroup2.appendChild(node);
                    document.getElementById(element).appendChild(nodeGroup2);
                }
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function compDepositBankCardInSelect(element)
{
    generalLoading();

    $.get('/company/list-raw-deposit-bank-card', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            swal.close();

            var nodeLast = document.createElement("option");
            var textnodeLast = document.createTextNode('---Select---');
            nodeLast.setAttribute("value", '');
            nodeLast.appendChild(textnodeLast);
            document.getElementById(element).appendChild(nodeLast);

            var nodeGroup = document.createElement("optgroup");
            nodeGroup.setAttribute("label", '<?=lang('Label.bankdep');?>');

            const bc = obj.company_deposit_bank;
            bc.forEach( (item, index) => {
                var node = document.createElement("option");
                var textnode = document.createTextNode('('+item.currency+') '+item.bank.name+' - '+item.acc_no);

                node.setAttribute("value", item.id);

                node.appendChild(textnode);
                nodeGroup.appendChild(node);
                document.getElementById(element).appendChild(nodeGroup);
            });

            var nodeGroup2 = document.createElement("optgroup");
            nodeGroup2.setAttribute("label", '<?=lang('Label.cryptodep');?>');

            const cryptoWallets = obj.company_deposit_crypto;
            cryptoWallets.forEach( (item, index) => {
                var node = document.createElement("option");
                var textnode = document.createTextNode('('+item.coin+') '+item.network+' - '+item.address);

                node.setAttribute("value", item.id);

                node.appendChild(textnode);
                nodeGroup2.appendChild(node);
                document.getElementById(element).appendChild(nodeGroup2);
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}
// End Company

// Common
async function getMemberGroupsInCheckbox(element)
{
    // generalLoading();

    $.get('/list-raw/member-group', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            // swal.close();

            const groups = obj.data;
            groups.forEach( (item, index) => {
                var node = document.createElement("div");                
                var nodeInput = document.createElement("input");
                var nodeLabel = document.createElement("label");
                var textnode = document.createTextNode(item.group_name);
                nodeInput.setAttribute("type", 'checkbox');
                nodeInput.setAttribute("name", 'memberGroupId');
                nodeInput.setAttribute("value", item.id);
                nodeInput.classList.add('form-check-input');
                nodeInput.setAttribute("id", 'memberGroup-'+item.id);
                nodeLabel.classList.add('form-check-label');
                nodeLabel.setAttribute("for", 'memberGroup-'+item.id);
                nodeLabel.appendChild(textnode);
                node.appendChild(nodeInput);
                node.appendChild(nodeLabel);
                var ele = document.getElementById(element).appendChild(node);
                ele.classList.add('form-check', 'form-check-inline');
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getPromoInSelect(element)
{
    // generalLoading();

    $.get('/list-raw/promotions', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            // swal.close();

            var nodeLast = document.createElement("option");
            var textnodeLast = document.createTextNode('--- <?=lang('Label.select');?> ---');
            nodeLast.setAttribute("value", '');
            nodeLast.appendChild(textnodeLast);
            document.getElementById(element).appendChild(nodeLast);

            const promo = obj.data;
            promo.forEach(function(item, index) {
                if( item.status=='active' )
                {
                    var node = document.createElement("option");
                    var textnode = document.createTextNode(item.title.en);
                    node.setAttribute("value", item.id);
                    node.appendChild(textnode);
                    document.getElementById(element).appendChild(node);
                }
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getPromoCategoryInSelect(element)
{
    // generalLoading();

    $.get('/list-promotion-category', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            // swal.close();

            var nodeLast = document.createElement("option");
            var textnodeLast = document.createTextNode('--- <?=lang('Input.selectpromocate');?> ---');
            nodeLast.setAttribute("value", '');
            nodeLast.appendChild(textnodeLast);
            document.getElementById(element).appendChild(nodeLast);

            const gp = obj.data;
            gp.forEach(function(item, index) {
                var node = document.createElement("option");
                var textnode = document.createTextNode(item.name);
                node.setAttribute("value", item.id);
                node.appendChild(textnode);
                document.getElementById(element).appendChild(node);
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getGameProvidersInCheckbox(element)
{
    // generalLoading();

    $.get('/list-types/game-providers', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            // swal.close();

            const gcate = obj.data;
            gcate.forEach( (item, index) => {
                var node = document.createElement("div");                
                var nodeInput = document.createElement("input");
                var nodeLabel = document.createElement("label");
                var textnode = document.createTextNode(item.name);
                nodeInput.setAttribute("type", 'checkbox');
                nodeInput.setAttribute("name", 'gameProviderCode');
                nodeInput.setAttribute("value", item.code);
                nodeInput.classList.add('form-check-input');
                nodeInput.setAttribute("id", 'gameProvider-'+item.code);
                nodeLabel.classList.add('form-check-label');
                nodeLabel.setAttribute("for", 'gameProvider-'+item.code);
                nodeLabel.appendChild(textnode);
                node.appendChild(nodeInput);
                node.appendChild(nodeLabel);
                var ele = document.getElementById(element).appendChild(node);
                ele.classList.add('form-check', 'form-check-inline');
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getGameProvidersInSelect(element)
{
    generalLoading();

    $.get('/list-types/game-providers', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            swal.close();

            var nodeLast = document.createElement("option");
            var textnodeLast = document.createTextNode('--- <?=lang('Label.select');?> ---');
            nodeLast.setAttribute("value", '');
            nodeLast.appendChild(textnodeLast);
            document.getElementById(element).appendChild(nodeLast);

            const gp = obj.data;
            gp.forEach(function(item, index) {
                var node = document.createElement("option");
                var textnode = document.createTextNode(item.name);
                node.setAttribute("value", item.code);
                node.appendChild(textnode);
                document.getElementById(element).appendChild(node);
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getGameCategoriesInSelect(element)
{
    generalLoading();

    $.get('/list-types/game-category', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            swal.close();

            var nodeLast = document.createElement("option");
            var textnodeLast = document.createTextNode('--- <?=lang('Label.select');?> ---');
            nodeLast.setAttribute("value", '');
            nodeLast.appendChild(textnodeLast);
            document.getElementById(element).appendChild(nodeLast);

            const gcate = obj.data;
            gcate.forEach( (item, index) => {
                var node = document.createElement("option");
                var textnode = document.createTextNode(item.name);
                node.setAttribute("value", item.id);
                node.appendChild(textnode);
                document.getElementById(element).appendChild(node);
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getGameCategoriesInCheckbox(element)
{
    // generalLoading();

    $.get('/list-types/game-category', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            // swal.close();

            const gcate = obj.data;
            gcate.forEach( (item, index) => {
                var node = document.createElement("div");                
                var nodeInput = document.createElement("input");
                var nodeLabel = document.createElement("label");
                var textnode = document.createTextNode(item.name);
                nodeInput.setAttribute("type", 'checkbox');
                nodeInput.setAttribute("name", 'gameCategoryId');
                nodeInput.setAttribute("value", item.id);
                nodeInput.classList.add('form-check-input');
                nodeInput.setAttribute("id", 'gameCategory-'+item.id);
                nodeLabel.classList.add('form-check-label');
                nodeLabel.setAttribute("for", 'gameCategory-'+item.id);
                nodeLabel.appendChild(textnode);
                node.appendChild(nodeInput);
                node.appendChild(nodeLabel);
                var ele = document.getElementById(element).appendChild(node);
                ele.classList.add('form-check', 'form-check-inline');
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getGameCategoriesInRadio(element)
{
    generalLoading();

    $.get('/list-types/game-category', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            swal.close();

            const gcate = obj.data;
            gcate.forEach( (item, index) => {
                var node = document.createElement("div");                
                var nodeInput = document.createElement("input");
                var nodeLabel = document.createElement("label");
                var textnode = document.createTextNode(item.name);
                nodeInput.setAttribute("type", 'radio');
                nodeInput.setAttribute("name", 'gameCategoryId');
                nodeInput.setAttribute("value", item.id);
                nodeInput.classList.add('form-check-input');
                nodeInput.setAttribute("id", 'gameCategory-'+item.id);
                nodeLabel.classList.add('form-check-label');
                nodeLabel.setAttribute("for", 'gameCategory-'+item.id);
                nodeLabel.appendChild(textnode);
                node.appendChild(nodeInput);
                node.appendChild(nodeLabel);
                var ele = document.getElementById(element).appendChild(node);
                ele.classList.add('form-check', 'form-check-inline');
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getTransactionTypes(element)
{
    generalLoading();

    $.get('/list-types/transaction', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            swal.close();

            var nodeLast = document.createElement("option");
            var textnodeLast = document.createTextNode('<?=lang('Input.tranxtypes');?>');
            nodeLast.setAttribute("value", '');
            nodeLast.appendChild(textnodeLast);
            document.getElementById(element).appendChild(nodeLast);
            
            const types = obj.data;
            types.forEach(function(item, index) {
                var node = document.createElement("option");
                var textnode = document.createTextNode(item.name);
                node.setAttribute("value", item.code);
                // node.setAttribute("value", item.code);
                node.appendChild(textnode);
                document.getElementById(element).appendChild(node);
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getPaymentTypes(element)
{
    generalLoading();

    $.get('/list-types/payment', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            swal.close();

            // var nodeLast = document.createElement("option");
            // var textnodeLast = document.createTextNode('--- Select ---');
            // nodeLast.setAttribute("value", '');
            // nodeLast.appendChild(textnodeLast);
            // document.getElementById(element).appendChild(nodeLast);
            
            // const types = obj.data;
            // types.forEach(function(item, index) {
            //     var node = document.createElement("option");
            //     var textnode = document.createTextNode(item.name);
            //     node.setAttribute("value", item.id);
            //     // node.setAttribute("value", item.code);
            //     node.appendChild(textnode);
            //     document.getElementById(element).appendChild(node);
            // });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getAdjustmentCodeTypes(element)
{
    generalLoading();

    $.get('/list-types/adjustment', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            swal.close();

            var nodeLast = document.createElement("option");
            var textnodeLast = document.createTextNode('--- <?=lang('Label.select');?> ---');
            nodeLast.setAttribute("value", '');
            nodeLast.appendChild(textnodeLast);
            document.getElementById(element).appendChild(nodeLast);
            
            const types = obj.data;
            types.forEach(function(item, index) {
                var node = document.createElement("option");
                var textnode = document.createTextNode(item.name);
                // node.setAttribute("value", item.id);
                node.setAttribute("value", item.code);
                node.appendChild(textnode);
                document.getElementById(element).appendChild(node);
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getAdjustmentTypes(element)
{
    generalLoading();

    $.get('/list-types/adjustment', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            swal.close();

            var nodeLast = document.createElement("option");
            var textnodeLast = document.createTextNode('--- <?=lang('Label.select');?> ---');
            nodeLast.setAttribute("value", '');
            nodeLast.appendChild(textnodeLast);
            document.getElementById(element).appendChild(nodeLast);
            
            const types = obj.data;
            types.forEach(function(item, index) {
                var node = document.createElement("option");
                var textnode = document.createTextNode(item.name);
                node.setAttribute("value", item.id);
                // node.setAttribute("value", item.code);
                node.appendChild(textnode);
                document.getElementById(element).appendChild(node);
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getCryptoCoinInSelect(network,element)
{
    generalLoading();

    $.get('/list-types/network-coins', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            swal.close();

            var nodeLast = document.createElement("option");
            var textnodeLast = document.createTextNode('--- Select ---');
            nodeLast.setAttribute("value", '');
            nodeLast.appendChild(textnodeLast);
            document.getElementById(element).appendChild(nodeLast);
            
            const netTypes = obj.data;
            netTypes.forEach(function(item, index) {
                if( item.id==network )
                {
                    let coins = item.coins;
                    coins.forEach(function(item2, index2) {
                        var node = document.createElement("option");
                        var textnode = document.createTextNode(item2.name);
                        node.setAttribute("value", item2.id);
                        node.appendChild(textnode);
                        document.getElementById(element).appendChild(node);
                    });
                }
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getNetworkCoinsInSelect(element)
{
    generalLoading();

    $.get('/list-types/network-coins', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            swal.close();

            var nodeLast = document.createElement("option");
            var textnodeLast = document.createTextNode('--- Select ---');
            nodeLast.setAttribute("value", '');
            nodeLast.appendChild(textnodeLast);
            document.getElementById(element).appendChild(nodeLast);
            
            const types = obj.data;
            types.forEach(function(item, index) {
                var node = document.createElement("option");
                var textnode = document.createTextNode(item.name);
                // node.setAttribute("value", item.id);
                node.setAttribute("value", item.id);
                node.appendChild(textnode);
                document.getElementById(element).appendChild(node);
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getBankCurrencyInSelect(currencies,element)
{
    // generalLoading();
    const currencyRaw = atob(currencies);
    // console.log(currencyRaw.split(','));

    var nodeLast = document.createElement("option");
    var textnodeLast = document.createTextNode('--- Select ---');
    nodeLast.setAttribute("value", '');
    nodeLast.appendChild(textnodeLast);
    document.getElementById(element).appendChild(nodeLast);

    const currencyLoop = currencyRaw.split(',');
    currencyLoop.forEach(function(item, index) {
        var node = document.createElement("option");
        var textnode = document.createTextNode(item);
        node.setAttribute("value", item);
        node.appendChild(textnode);
        document.getElementById(element).appendChild(node);
    });
}

async function getWalletTypes(element)
{
    generalLoading();

    $.get('/list-types/wallet', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            swal.close();

            var nodeLast = document.createElement("option");
            var textnodeLast = document.createTextNode('--- <?=lang('Label.selectwallet');?> ---');
            nodeLast.setAttribute("value", '');
            nodeLast.appendChild(textnodeLast);
            document.getElementById(element).appendChild(nodeLast);
            
            const types = obj.data;
            types.forEach(function(item, index) {
                var node = document.createElement("option");
                var textnode = document.createTextNode(item.name);
                // node.setAttribute("value", item.id);
                node.setAttribute("value", item.code);
                node.appendChild(textnode);
                document.getElementById(element).appendChild(node);
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getBanks(element)
{
    generalLoading();

    // $.get('/list-types/banks', function(data, status) {
    $.get('/list-raw/all-banks', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            swal.close();

            var nodeLast = document.createElement("option");
            var textnodeLast = document.createTextNode('--- Select ---');
            nodeLast.setAttribute("value", '');
            nodeLast.appendChild(textnodeLast);
            document.getElementById(element).appendChild(nodeLast);
            
            const types = obj.data;
            types.forEach(function(item, index) {
                if( item.status=='active' )
                {
                    var node = document.createElement("option");
                    var textnode = document.createTextNode(item.name.en);
                    node.setAttribute("value", item.id);
                    node.setAttribute("data-currencies", btoa(item.available_currencies));
                    node.appendChild(textnode);
                    document.getElementById(element).appendChild(node);
                }
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getAvailableCurrenciesInCheckbox(element)
{
    // generalLoading();

    $.get('/list-types/available-currencies', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            // swal.close();
            const currency = obj.data;

            currency.forEach( (item, index) => {
                if( item.code!='USDT' && item.code!='BNB' && item.code!='RBT' && item.code!='BTC' && item.code!='ETH' && item.code!='DOGE' )
                {
                    var node = document.createElement("div");                
                    var nodeInput = document.createElement("input");
                    var nodeLabel = document.createElement("label");
                    var textnode = document.createTextNode(item.name);

                    node.classList.add('form-check','form-check-inline');
                    nodeInput.classList.add('form-check-input');
                    nodeInput.setAttribute("type", 'checkbox');
                    nodeInput.setAttribute("name", 'currency');
                    nodeInput.setAttribute("id", item.code);
                    nodeInput.setAttribute("value", item.code);
                    nodeLabel.classList.add('form-check-label');
                    nodeLabel.setAttribute("for", item.code);

                    nodeLabel.appendChild(textnode);
                    node.appendChild(nodeInput);
                    node.appendChild(nodeLabel);
                    document.getElementById(element).appendChild(node);
                }
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getGlobalCurrenciesInRadio(element)
{
    // generalLoading();

    $.get('/list-types/global-currencies', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            // swal.close();
            const global = obj.data;

            global.forEach( (item, index) => {
                if( 
                    item.code=='USDT' || item.code=='BNB' || item.code=='RBT' || item.code=='BTC' || item.code=='ETH' || item.code=='DOGE' ||
                    item.code=='USD' || item.code=='CNY' || item.code=='HKD' || item.code=='MYR' || item.code=='THB' || item.code=='IDR' || item.code=='VND' || item.code=='SGD' || item.code=='AUD' || item.code=='BND' || item.code=='EUR' || item.code=='RUB' || item.code=='BDT'
                )
                {
                    var node = document.createElement("div");                
                    var nodeInput = document.createElement("input");
                    var nodeLabel = document.createElement("label");
                    var textnode = document.createTextNode(item.name);

                    node.classList.add('form-check','form-check-inline');
                    nodeInput.classList.add('form-check-input');
                    nodeInput.setAttribute("type", 'radio');
                    nodeInput.setAttribute("name", 'currencyCode');
                    nodeInput.setAttribute("id", item.code);
                    nodeInput.setAttribute("value", item.code);
                    nodeLabel.classList.add('form-check-label');
                    nodeLabel.setAttribute("for", item.code);

                    nodeLabel.appendChild(textnode);
                    node.appendChild(nodeInput);
                    node.appendChild(nodeLabel);
                    document.getElementById(element).appendChild(node);
                }
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getGlobalCurrenciesInCheckbox(element)
{
    // generalLoading();

    $.get('/list-types/global-currencies', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            // swal.close();
            const global = obj.data;

            global.forEach( (item, index) => {
                if( 
                    item.code=='USDT' || item.code=='BNB' || item.code=='RBT' || item.code=='BTC' || item.code=='ETH' || item.code=='DOGE' ||
                    item.code=='USD' || item.code=='CNY' || item.code=='HKD' || item.code=='MYR' || item.code=='THB' || item.code=='IDR' || item.code=='VND' || item.code=='SGD' || item.code=='AUD' || item.code=='BND' || item.code=='EUR' || item.code=='RUB' || item.code=='BDT'
                )
                {
                    var node = document.createElement("div");                
                    var nodeInput = document.createElement("input");
                    var nodeLabel = document.createElement("label");
                    var textnode = document.createTextNode(item.name);

                    node.classList.add('form-check','form-check-inline');
                    nodeInput.classList.add('form-check-input');
                    nodeInput.setAttribute("type", 'checkbox');
                    nodeInput.setAttribute("name", 'currencyCode');
                    nodeInput.setAttribute("id", item.code);
                    nodeInput.setAttribute("value", item.code);
                    nodeLabel.classList.add('form-check-label');
                    nodeLabel.setAttribute("for", item.code);

                    nodeLabel.appendChild(textnode);
                    node.appendChild(nodeInput);
                    node.appendChild(nodeLabel);
                    document.getElementById(element).appendChild(node);
                }
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}

async function getCountryCodeInSelect(element)
{
    // generalLoading();

    $.get('/list-types/country-code', function(data, status) {
        const obj = JSON.parse(data);
        // console.log(obj);
        if( obj.code==0 ) {
            // swal.close();

            const pcode = obj.data;
            pcode.forEach(function(item, index) {
                var node = document.createElement("option");
                var textnode = document.createTextNode(item.phoneCode);

                node.setAttribute("value", item.phoneCode);
                node.setAttribute("data-countrycode", item.code);
                if( item.code=='<?=$_ENV['country'];?>' )
                {
                    node.setAttribute("selected",'selected');
                }

                node.appendChild(textnode);
                document.getElementById(element).appendChild(node);
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error");
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error");
    });
}
// End Common

// New Order Notification
// document.addEventListener("visibilitychange", function (event) {
//     if (document.hidden) {
//         stopRefreshNewOrder();
//     } else {
//         startRefreshNewOrder();
//     }
// });

var scheduleNotif;
function refreshNewOrder(timer)
{
    var x = document.getElementById("audioDeposit");
    var x2 = document.getElementById("audioWithdrawal");

    refresh = timer * 1000;
    scheduleNotif = setTimeout(function() {
        $.get('/notification/pending-transactions', function(data, status) {
            const obj = JSON.parse(data);
            if( obj.code==0 && obj.deposit==true ) {
                x.play();
                // $('#pendingDepTable').DataTable().ajax.reload(null,false);
                $('.num-new-deposit').html(obj.numNewDeposit);
                $('.num-new-deposit').addClass('shake-icon');
            } else if( obj.code==0 && obj.withdrawal==true ) {
                x2.play();
                // $('#pendingDepTable').DataTable().ajax.reload(null,false);
                $('.num-new-withdrawal').html(obj.numNewWithdrawal);
                $('.num-new-withdrawal').addClass('shake-icon');
            } else if( obj.code==0 && obj.deposit==false ) {
                $('.num-new-deposit').html('0');
                $('.num-new-deposit').removeClass('shake-icon');
            } else if( obj.code==0 && obj.withdrawal==false ) {
                $('.num-new-withdrawal').html('0');
                $('.num-new-withdrawal').removeClass('shake-icon');
            } else if( obj.code==6 || obj.code==7 ) {
                userLogOut();
            }
        })
        .done(function() {
            refreshNewOrder(timer);
        })
        .fail(function() {
        });
    }, refresh);
}

function startRefreshNewOrder()
{
    // alertToast('bg-success','Auto Refresh Activated');
    // swal.fire("", "<?//=lang('Label.refreshactive');?>", "success");
    clearTimeout(scheduleNotif);
    refreshNewOrder(15);
}

function stopRefreshNewOrder()
{
    // alertToast('bg-danger','Auto Refresh Deactivated');
    // swal.fire("", "<?//=lang('Label.refreshdeactive');?>", "success");
    clearTimeout(scheduleNotif);
}
// End New Order Notification

// Auth
function userLogOut()
{
    generalLoading();

    $.get('/user-logout', function(data, status) {
    })
    .done(function() {
        swal.close();
        location.reload();
    })
    .fail(function() {
        swal.fire("", "Sorry! Something wrong.", "error").then(() => {
        });
    });
}
// End Auth

function copy(item)
{
    if( item!='' || item!=null ) {
        // item.select();
        // document.execCommand('copy');
        navigator.clipboard.writeText(item);
        toastMsg('<?=lang('Nav.copied');?>',0);
    }
}

async function kioskBalance()
{
    if( loggedUserRole=='admin' )
    {
        $.ajax({
            method: 'GET',
            url: '/admin/kiosk-balance',
            success: function (data,status,xhr) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('.userBalance').html(parseFloat(obj.balance).toFixed(2));
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                }
            },
            error: function (jqXhr, textStatus, errorMessage) {
                swal.fire("", "Please try again later.", "error").then(() => { location.reload(); });
            },
            beforeSend: function(xhr) {
                $('.userBalance').html('---');
            }
        })
        .fail(function() {
            swal.fire("", "Please try again later.", "error").then(() => { location.reload(); });
        })
        .done(function(msg) {});
    } else {
        getUserProfile();
    }
}

async function getUserProfile()
{
    $.ajax({
        method: 'POST',
        url: '/get-user',
        data: {},
        success: function (data,status,xhr) {
            const obj = JSON.parse(data);
            if( obj.code==0 ) {
                $('.userBalance').html(parseFloat(obj.data.wallets[0].wallet_balance).toFixed(2));
            } else if( obj.code==6 || obj.code==7 ) {
                userLogOut();
            }
        },
        error: function (jqXhr, textStatus, errorMessage) {
            swal.fire("", "Please try again later.", "error").then(() => { location.reload(); });
        },
        beforeSend: function(xhr) {
            $('.userBalance').html('---');
        }
    })
    .fail(function() {
        swal.fire("", "Please try again later.", "error").then(() => { location.reload(); });
    })
    .done(function(msg) {});
}

function translation(vlang)
{
    const lang = vlang ? vlang : $(".select-lang").children("option:selected").val();

	$.get("/translate/" + lang, function (data, status) {
		const obj = JSON.parse(data);
		obj.code==1 ? location.reload() : '';
	});
}

async function toastMsg(msg,respCode)
{
    if( respCode==0 )
    {
        $('.toast').removeClass('text-bg-primary text-bg-success text-bg-danger').addClass('text-bg-success');
    } else {
        $('.toast').removeClass('text-bg-primary text-bg-success text-bg-danger').addClass('text-bg-danger');
    }
    $('.toast-body').html(msg);


    $('.toast').toast('show');
}

function airdatepicker()
{
    let dpMin, dpMax, 
    startBet, endBet, 
    startScore, endSore, 
    startWinlose, endWinlose, 
    createDate, setDate,
    startUserPerformance, endUserPerformance;

    dpMin = new AirDatepicker('.start', {
        onSelect({date}) {
            // dpMax.update({
            //     minDate: date,
            // }),
            dpMax.show();
        },
        dateFormat: 'yyyy-MM-dd',
        isMobile: true,
        autoClose: true,
        buttons: ['clear']
    });
    dpMax = new AirDatepicker('.end', {
        // onSelect({date}) {
        //     dpMin.update({
        //         maxDate: date
        //     })
        // },
        dateFormat: 'yyyy-MM-dd',
        isMobile: true,
        autoClose: true,
        buttons: ['clear']
    });

    startBet = new AirDatepicker('.start-betLog', {
        onSelect({date}) {
            // dpMax.update({
            //     minDate: date,
            // }),
            endBet.show();
        },
        dateFormat: 'yyyy-MM-dd',
        isMobile: true,
        autoClose: true,
        buttons: ['clear']
    });
    endBet = new AirDatepicker('.end-betLog', {
        // onSelect({date}) {
        //     dpMin.update({
        //         maxDate: date
        //     })
        // },
        dateFormat: 'yyyy-MM-dd',
        isMobile: true,
        autoClose: true,
        buttons: ['clear']
    });

    startScore = new AirDatepicker('.start-scoreLog', {
        onSelect({date}) {
            // dpMax.update({
            //     minDate: date,
            // }),
            endSore.show();
        },
        dateFormat: 'yyyy-MM-dd',
        isMobile: true,
        autoClose: true,
        buttons: ['clear']
    });
    endSore = new AirDatepicker('.end-scoreLog', {
        // onSelect({date}) {
        //     dpMin.update({
        //         maxDate: date
        //     })
        // },
        dateFormat: 'yyyy-MM-dd',
        isMobile: true,
        autoClose: true,
        buttons: ['clear']
    });

    startWinlose = new AirDatepicker('.start-winlose', {
        onSelect({date}) {
            // dpMax.update({
            //     minDate: date,
            // }),
            endSore.show();
        },
        dateFormat: 'yyyy-MM-dd',
        isMobile: true,
        autoClose: true,
        buttons: ['clear']
    });
    endSore = new AirDatepicker('.end-winlose', {
        // onSelect({date}) {
        //     dpMin.update({
        //         maxDate: date
        //     })
        // },
        dateFormat: 'yyyy-MM-dd',
        isMobile: true,
        autoClose: true,
        buttons: ['clear']
    });

    createDate = new AirDatepicker('[name="createDate"]', {
        dateFormat: 'yyyy-MM-dd',
        isMobile: true,
        autoClose: true,
        buttons: ['clear']
    });

    setDate = new AirDatepicker('[name="setDate"]', {
        dateFormat: 'yyyy-MM-dd',
        isMobile: true,
        autoClose: true,
        buttons: ['clear']
    });

    startUserPerformance = new AirDatepicker('.start-userPerformance', {
        onSelect({date}) {
            // dpMax.update({
            //     minDate: date,
            // }),
            endUserPerformance.show();
        },
        dateFormat: 'yyyy-MM-dd',
        isMobile: true,
        autoClose: true,
        buttons: ['clear']
    });
    endUserPerformance = new AirDatepicker('.end-userPerformance', {
        // onSelect({date}) {
        //     dpMin.update({
        //         maxDate: date
        //     })
        // },
        dateFormat: 'yyyy-MM-dd',
        isMobile: true,
        autoClose: true,
        buttons: ['clear']
    });
}

function generalLoading()
{
    swal.fire({
        showConfirmButton: false,
        showConfirmButton: false,
        allowOutsideClick: false,
        allowEscapeKey: false,
        imageUrl: '<?=base_url('assets/img/loading.svg');?>',
        imageAlt: '<?=$_ENV['company'];?>',
        background: 'transparent',
        customClass: {
            container: 'swal2-container',
            image: 'w-50',
        }
	});
}
</script>
</body>
</html>