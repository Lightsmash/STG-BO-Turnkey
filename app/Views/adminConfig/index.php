<h2 class="pageTitle"><?=$pageTitle;?></h2>

<dl class="row g-3 pb-5">
    <dd class="col-xl-4 col-lg-4 col-md-6 col-12">
        
        <section class="card bg-white">
            <div class="card-body">
                <h5 class="card-title pb-3 d-flex align-items-center">
                    <?=lang('Input.syswitlimit');?>
                    <i class="fi fi-sr-info ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-html="true" data-bs-title="<?=lang('Validation.syswitlimit');?>"></i>
                </h5>

                <?=form_open('',['class'=>'form-validation modifySysWithdrawalForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.minwit');?></label>
                    <div class="input-group">
                        <span class="input-group-text"><?=$_ENV['currency'];?></span>
                        <input type="number" step="any" min="1" class="form-control" name="minWithdrawal" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.maxwit');?></label>
                    <div class="input-group">
                        <span class="input-group-text"><?=$_ENV['currency'];?></span>
                        <input type="number" step="any" min="1" class="form-control" name="maxWithdrawal" required>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>
        
    </dd>
    <dd class="col-xl-4 col-lg-4 col-md-6 col-12">
        
        <section class="card bg-white">
            <div class="card-body">
                <h5 class="card-title pb-3 d-flex align-items-center">
                    <?=lang('Input.adminconfigdepnoturnover');?>
                </h5>

                <?=form_open('',['class'=>'form-validation modifyDepNoTurnoverForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.depnoturnover');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="depNoTurnover" id="depNoTurnover-true" value="true" checked required>
                        <label class="form-check-label" for="depNoTurnover-true"><?=lang('Label.yes');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="depNoTurnover" id="depNoTurnover-false" value="false">
                        <label class="form-check-label" for="depNoTurnover-false"><?=lang('Label.no');?></label>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>
        
    </dd>
    <dd class="col-xl-4 col-lg-4 col-md-6 col-12">
        
        <section class="card bg-white">
            <div class="card-body">
                <h5 class="card-title pb-3 d-flex align-items-center">
                    <?=lang('Input.adminconfigbankdep');?>
                </h5>

                <?=form_open('',['class'=>'form-validation modifyBankDepositForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.bankdep');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="bankDep" id="bankDep-true" value="true" checked required>
                        <label class="form-check-label" for="bankDep-true"><?=lang('Label.yes');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="bankDep" id="bankDep-false" value="false">
                        <label class="form-check-label" for="bankDep-false"><?=lang('Label.no');?></label>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>
        
    </dd>
    <dd class="col-xl-4 col-lg-4 col-md-6 col-12">
        
        <section class="card bg-white">
            <div class="card-body">
                <h5 class="card-title pb-3 d-flex align-items-center">
                    <?=lang('Input.adminconfigpaygatewaydep');?>
                </h5>

                <?=form_open('',['class'=>'form-validation modifyPayGatewayDepositForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.paygatewaydep');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="payGatewayDep" id="payGatewayDep-true" value="true" checked required>
                        <label class="form-check-label" for="payGatewayDep-true"><?=lang('Label.yes');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="payGatewayDep" id="payGatewayDep-false" value="false">
                        <label class="form-check-label" for="payGatewayDep-false"><?=lang('Label.no');?></label>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>
        
    </dd>
    <dd class="col-xl-4 col-lg-4 col-md-6 col-12">
        
        <section class="card bg-white">
            <div class="card-body">
                <h5 class="card-title pb-3 d-flex align-items-center">
                    <?=lang('Input.adminconfigbankwit');?>
                </h5>

                <?=form_open('',['class'=>'form-validation modifyBankWithdrawalForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.bankwit');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="bankWit" id="bankWit-true" value="true" checked required>
                        <label class="form-check-label" for="bankWit-true"><?=lang('Label.yes');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="bankWit" id="bankWit-false" value="false">
                        <label class="form-check-label" for="bankWit-false"><?=lang('Label.no');?></label>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>
        
    </dd>
    <dd class="col-xl-4 col-lg-4 col-md-6 col-12">
        
        <section class="card bg-white">
            <div class="card-body">
                <h5 class="card-title pb-3 d-flex align-items-center">
                    <?=lang('Input.adminconfigewalletwit');?>
                </h5>

                <?=form_open('',['class'=>'form-validation modifyEwalletWithdrawalForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.ewalletwit');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="eWalletWit" id="eWalletWit-true" value="true" checked required>
                        <label class="form-check-label" for="eWalletWit-true"><?=lang('Label.yes');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="eWalletWit" id="eWalletWit-false" value="false">
                        <label class="form-check-label" for="eWalletWit-false"><?=lang('Label.no');?></label>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>
        
    </dd>
    <dd class="col-xl-4 col-lg-4 col-md-6 col-12">
        
        <section class="card bg-white">
            <div class="card-body">
                <h5 class="card-title pb-3 d-flex align-items-center">
                    <?=lang('Input.adminconfigdepreceipt');?>
                    <i class="fi fi-sr-info ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-html="true" data-bs-title="<?=lang('Validation.depreceipt');?>"></i>
                </h5>

                <?=form_open('',['class'=>'form-validation modifyDepositReceiptRequiredForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.adminconfigdepreceipt');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="depReceipt" id="depReceipt-true" value="true" checked required>
                        <label class="form-check-label" for="depReceipt-true"><?=lang('Label.yes');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="depReceipt" id="depReceipt-false" value="false">
                        <label class="form-check-label" for="depReceipt-false"><?=lang('Label.no');?></label>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>
        
    </dd>
    <dd class="col-xl-4 col-lg-4 col-md-6 col-12">
        
        <section class="card bg-white">
            <div class="card-body">
                <h5 class="card-title pb-3 d-flex align-items-center">
                    <?=lang('Input.adminconfigforcebc');?>
                    <i class="fi fi-sr-info ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-html="true" data-bs-title="<?=lang('Validation.forceaddbc');?>"></i>
                </h5>

                <?=form_open('',['class'=>'form-validation modifyForceAddBankAccForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.adminconfigforcebc');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="forceBankCard" id="forceBankCard-true" value="true" checked required>
                        <label class="form-check-label" for="forceBankCard-true"><?=lang('Label.yes');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="forceBankCard" id="forceBankCard-false" value="false">
                        <label class="form-check-label" for="forceBankCard-false"><?=lang('Label.no');?></label>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>
        
    </dd>
    <dd class="col-xl-4 col-lg-4 col-md-6 col-12">
        
        <section class="card bg-white">
            <div class="card-body">
                <h5 class="card-title pb-3 d-flex align-items-center">
                    <?=lang('Input.adminconfigregotp');?>
                </h5>

                <?=form_open('',['class'=>'form-validation modifyRegOtpRequireForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.regotpreq');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="regOtp" id="regOtp-true" value="true" checked required>
                        <label class="form-check-label" for="regOtp-true"><?=lang('Label.yes');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="regOtp" id="regOtp-false" value="false">
                        <label class="form-check-label" for="regOtp-false"><?=lang('Label.no');?></label>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>
        
    </dd>
    <dd class="col-xl-4 col-lg-4 col-md-6 col-12">
        
        <section class="card bg-white">
            <div class="card-body">
                <h5 class="card-title pb-3 d-flex align-items-center">
                    <?=lang('Input.adminconfigfrgtpassusername');?>
                </h5>

                <?=form_open('',['class'=>'form-validation modifyForgotPassUsernameForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.frgtpassusername');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="frgtPassUsername" id="frgtPassUsername-true" value="true" checked required>
                        <label class="form-check-label" for="frgtPassUsername-true"><?=lang('Label.yes');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="frgtPassUsername" id="frgtPassUsername-false" value="false">
                        <label class="form-check-label" for="frgtPassUsername-false"><?=lang('Label.no');?></label>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>
        
    </dd>
    <dd class="col-xl-4 col-lg-4 col-md-6 col-12">
        
        <section class="card bg-white">
            <div class="card-body">
                <h5 class="card-title pb-3 d-flex align-items-center">
                    <?=lang('Input.adminconfigwitpin');?>
                </h5>

                <?=form_open('',['class'=>'form-validation modifyWitPinForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.withdrawalpin');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="witPin" id="witPin-true" value="true" checked required>
                        <label class="form-check-label" for="witPin-true"><?=lang('Label.yes');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="witPin" id="witPin-false" value="false">
                        <label class="form-check-label" for="witPin-false"><?=lang('Label.no');?></label>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>
        
    </dd>
    <dd class="col-xl-4 col-lg-4 col-md-6 col-12">
        
        <section class="card bg-white">
            <div class="card-body">
                <h5 class="card-title pb-3 d-flex align-items-center">
                    <?=lang('Input.adminconfigbholdername');?>
                </h5>

                <?=form_open('',['class'=>'form-validation modifyBankHolderMatchFullNameForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.bholdername');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="bankHolderMatchFullName" id="bankHolderMatchFullName-true" value="true" checked required>
                        <label class="form-check-label" for="bankHolderMatchFullName-true"><?=lang('Label.yes');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="bankHolderMatchFullName" id="bankHolderMatchFullName-false" value="false">
                        <label class="form-check-label" for="bankHolderMatchFullName-false"><?=lang('Label.no');?></label>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>
        
    </dd>
    <dd class="col-xl-4 col-lg-4 col-md-6 col-12">
        
        <section class="card bg-white">
            <div class="card-body">
                <h5 class="card-title pb-3 d-flex align-items-center">
                    <?=lang('Input.adminconfigbankbsbpayid');?>
                </h5>

                <?=form_open('',['class'=>'form-validation modifyBankBsbPayIdForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.bankbsbpayid');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="bankBsbPayId" id="bankBsbPayId-true" value="true" checked required>
                        <label class="form-check-label" for="bankBsbPayId-true"><?=lang('Label.yes');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="bankBsbPayId" id="bankBsbPayId-false" value="false">
                        <label class="form-check-label" for="bankBsbPayId-false"><?=lang('Label.no');?></label>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>
        
    </dd>
    <dd class="col-xl-4 col-lg-4 col-md-6 col-12">
        
        <section class="card bg-white">
            <div class="card-body">
                <h5 class="card-title pb-3 d-flex align-items-center">
                    <?=lang('Input.lottowallet');?>
                </h5>

                <?=form_open('',['class'=>'form-validation modifySysWalletStatusForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.uselottowallet');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="lottoWalletStatus" id="lottoWalletStatus-true" value="true" required>
                        <label class="form-check-label" for="lottoWalletStatus-true"><?=lang('Label.yes');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="lottoWalletStatus" id="lottoWalletStatus-false" value="false">
                        <label class="form-check-label" for="lottoWalletStatus-false"><?=lang('Label.no');?></label>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>
        
    </dd>
    <dd class="col-xl-4 col-lg-4 col-md-6 col-12">
        
        <section class="card bg-white">
            <div class="card-body">
                <h5 class="card-title pb-3 d-flex align-items-center">
                    <?=lang('Input.cryptowallet');?>
                </h5>

                <?=form_open('',['class'=>'form-validation modifySysCryptoWalletStatusForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.usecryptowallet');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="cryptoWalletStatus" id="cryptoWalletStatus-true" value="true" required>
                        <label class="form-check-label" for="cryptoWalletStatus-true"><?=lang('Label.yes');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="cryptoWalletStatus" id="cryptoWalletStatus-false" value="false">
                        <label class="form-check-label" for="cryptoWalletStatus-false"><?=lang('Label.no');?></label>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>
        
    </dd>
    <dd class="col-xl-4 col-lg-4 col-md-6 col-12">
        
        <section class="card bg-white">
            <div class="card-body">
                <h5 class="card-title pb-3 d-flex align-items-center">
                    <?=lang('Input.fortunewheel');?>
                </h5>

                <?=form_open('',['class'=>'form-validation modifySysFortuneWheelStatusForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.usefortunewheel');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="fortuneWheelStatus" id="fortuneWheelStatus-true" value="true" required>
                        <label class="form-check-label" for="fortuneWheelStatus-true"><?=lang('Label.yes');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="fortuneWheelStatus" id="fortuneWheelStatus-false" value="false">
                        <label class="form-check-label" for="fortuneWheelStatus-false"><?=lang('Label.no');?></label>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>
        
    </dd>
    <dd class="col-xl-4 col-lg-4 col-md-6 col-12">
        
        <section class="card bg-white">
            <div class="card-body">
                <h5 class="card-title pb-3 d-flex align-items-center">
                    <?=lang('Input.lottocomm');?>
                    <i class="fi fi-sr-info ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-html="true" data-bs-title="<?=lang('Validation.syslottocomm');?>"></i>
                </h5>

                <?=form_open('',['class'=>'form-validation modifySysLottoCommForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.lottocomm');?></label>
                    <div class="input-group">
                        <input type="number" step="any" min="0" class="form-control" name="lottoComm" required>
                        <span class="input-group-text">%</span>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.comm2wallet');?></label>
                    <select class="form-select" name="commWalletTypes" id="commWallet-list" required></select>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>
        
    </dd>
    <dd class="col-xl-8 col-lg-8 col-md-8 col-12">
        
        <section class="card bg-white">
            <!-- <div class="card-header"><?//=lang('Input.syswalletsetting');?></div> -->
            <div class="card-body">
                <h5 class="card-title pb-3 d-flex align-items-center">
                    <?=lang('Input.syswalletsetting');?>
                    <!-- <i class="fi fi-sr-info ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-html="true" data-bs-title="<?//=lang('Validation.walletsetting');?>"></i> -->
                </h5>

                <?=form_open('',['class'=>'form-validation modifySysWalletConfigForm','novalidate'=>'novalidate']);?>
                <div class="row gx-3">
                    <div class="col-xl-8 col-lg-8 col-md-8 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.editwalletconfig');?></label>
                        <div class="input-group">
                            <select class="form-select" name="sourceWallet" id="sourceWallet-list" required></select>
                            <span class="input-group-text"><i class="fi fi-br-arrow-alt-right"></i></span>
                            <select class="form-select" name="targetWallet" id="targetWallet-list" required>
                            <option value="">--- <?=lang('Label.select');?> ---</option>
                            <option value="LT"><?=lang('Label.lottowallet');?></option>
                            <option value="PW"><?=lang('Label.pwallet');?></option>
                            <option value="GP"><?=lang('Label.uwallet');?></option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
                        <label class="form-label w-100"><?=lang('Input.chargefrom');?></label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="chargeFrom" id="chargeFrom-target" value="target" checked required>
                            <label class="form-check-label" for="chargeFrom-target"><?=lang('Label.targetwallet');?></label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="chargeFrom" id="chargeFrom-source" value="source">
                            <label class="form-check-label" for="chargeFrom-source"><?=lang('Label.sourcewallet');?></label>
                        </div>
                    </div>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
                        <label class="form-label w-100"><?=lang('Input.chargetypes');?></label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="chargeType" id="chargeType-percent" value="percent" checked required>
                            <label class="form-check-label" for="chargeType-percent"><?=lang('Label.percentage');?></label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="chargeType" id="chargeType-amount" value="amount">
                            <label class="form-check-label" for="chargeType-amount"><?=lang('Label.amount');?></label>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.charges');?></label>
                        <input type="number" step="any" min="0" class="form-control" name="charges" value="0" required>
                    </div>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
                        <label class="form-label w-100"><?=lang('Input.bonustypes');?></label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="bonusType" id="bonusType-percent" value="percent" checked required>
                            <label class="form-check-label" for="bonusType-percent"><?=lang('Label.percentage');?></label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="bonusType" id="bonusType-amount" value="amount">
                            <label class="form-check-label" for="bonusType-amount"><?=lang('Label.amount');?></label>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.bonus');?></label>
                        <input type="number" step="any" min="0" class="form-control" name="bonus" value="0" required>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
                <hr>
                <!--- Wallets --->
                <div class="d-block w-100">
                    <table class="w-100 table table-bordered">
                    <thead>
                        <tr>
                        <th><?=lang('Label.targetwallet');?></th>
                        <th><?=lang('Label.sourcewallet');?></th>
                        <th><?=lang('Input.charges');?></th>
                        <th><?=lang('Input.bonus');?></th>
                        <th><?=lang('Input.action');?></th>
                        </tr>
                    </thead>
                    <tbody id="walletSetting-list"></tbody>
                    </table>
                </div>
                <!--- End Wallets --->
            </div>
        </section>
        
    </dd>
</dl>

<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('.sidebar .sidebar-link[data-page=adminConfig]').addClass('active');

    getAdminConfig();
    getWalletTypes('commWallet-list');

    // Set Wallet Settings
    $('.modifySysWalletConfigForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifySysWalletConfigForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/system-config/wallet-settings/update', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        $('#sourceWallet-list').html('');
                        $('#walletSetting-list').html('');
                        getSystemWalletSetting();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifySysWalletConfigForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifySysWalletConfigForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifySysWalletConfigForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Set Wallet Settings

    // Modify Deposit Receipt
    $('.modifyDepositReceiptRequiredForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyDepositReceiptRequiredForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/admin-config/deposit-receipt-required/modify-status', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        getAdminConfig();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyDepositReceiptRequiredForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyDepositReceiptRequiredForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyDepositReceiptRequiredForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Deposit Receipt

    // Modify Force Add Bank Account
    $('.modifyForceAddBankAccForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyForceAddBankAccForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/admin-config/force-add-bank-account/modify-status', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        getAdminConfig();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyForceAddBankAccForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyForceAddBankAccForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyForceAddBankAccForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Force Add Bank Account

    // Modify System Withdrawal Limit
    $('.modifySysWithdrawalForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifySysWithdrawalForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/system-config/modify-withdrawal-limit', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        getAdminConfig();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifySysWithdrawalForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifySysWithdrawalForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifySysWithdrawalForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify System Withdrawal Limit

    // Modify Wallet Status
    $('.modifySysWalletStatusForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifySysWalletStatusForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/system-config/modify-wallet-settings-status', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        getAdminConfig();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifySysWalletStatusForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifySysWalletStatusForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifySysWalletStatusForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Wallet Status

    // Set Use Crypto Wallet
    $('.modifySysCryptoWalletStatusForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifySysCryptoWalletStatusForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/admin-config/use-crypto-wallet/modify-status', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        getAdminConfig();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifySysCryptoWalletStatusForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifySysCryptoWalletStatusForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifySysCryptoWalletStatusForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Set Use Crypto Wallet

    // Set Use Fortune Wheel
    $('.modifySysFortuneWheelStatusForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifySysFortuneWheelStatusForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/admin-config/use-fortune-wheel/modify-status', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        getAdminConfig();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifySysFortuneWheelStatusForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifySysFortuneWheelStatusForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifySysFortuneWheelStatusForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Set Use Fortune Wheel

    // Modify Upline Lotto Wallet Comm and Wallet Types
    $('.modifySysLottoCommForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifySysLottoCommForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/system-config/upline-commission/modify-lottery-commission', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    // $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        getAdminConfig();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifySysLottoCommForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifySysLottoCommForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifySysLottoCommForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Upline Lotto Wallet Comm and Wallet Types

    // Modify Register OTP Required
    $('.modifyRegOtpRequireForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyRegOtpRequireForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/admin-config/register-otp-required/modify-status', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        getAdminConfig();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyRegOtpRequireForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyRegOtpRequireForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyRegOtpRequireForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Register OTP Required

    // Modify Forgot Password Username
    $('.modifyForgotPassUsernameForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyForgotPassUsernameForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/admin-config/forgot-password-username/modify-status', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        getAdminConfig();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyForgotPassUsernameForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyForgotPassUsernameForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyForgotPassUsernameForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Forgot Password Username

    // Modify Withdrawal Pin
    $('.modifyWitPinForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyWitPinForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/admin-config/withdrawal-pin/modify-status', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        getAdminConfig();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyWitPinForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyWitPinForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyWitPinForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Withdrawal Pin

    // Modify Bank Holder Name Match
    $('.modifyBankHolderMatchFullNameForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyBankHolderMatchFullNameForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/admin-config/bank-holder-match-full-name/modify-status', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        getAdminConfig();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyBankHolderMatchFullNameForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyBankHolderMatchFullNameForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyBankHolderMatchFullNameForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Bank Holder Name Match

    // Modify Bank BSB and PayId
    $('.modifyBankBsbPayIdForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyBankBsbPayIdForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/admin-config/bank-bsb-payid/modify-status', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        getAdminConfig();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyBankBsbPayIdForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyBankBsbPayIdForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyBankBsbPayIdForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Bank BSB and PayId

    // Modify Bank Transfer Deposit
    $('.modifyBankDepositForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyBankDepositForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/admin-config/bank-transfer-deposit/modify-status', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        getAdminConfig();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyBankDepositForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyBankDepositForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyBankDepositForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Bank Transfer Deposit

    // Modify Payment Gateway Deposit
    $('.modifyPayGatewayDepositForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyPayGatewayDepositForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/admin-config/payment-gateway-deposit/modify-status', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        getAdminConfig();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyPayGatewayDepositForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyPayGatewayDepositForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyPayGatewayDepositForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Payment Gateway Deposit

    // Modify Bank Transfer Withdrawal
    $('.modifyBankWithdrawalForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyBankWithdrawalForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/admin-config/bank-transfer-withdrawal/modify-status', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        getAdminConfig();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyBankWithdrawalForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyBankWithdrawalForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyBankWithdrawalForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Bank Transfer Withdrawal

    // Modify eWallet Withdrawal
    $('.modifyEwalletWithdrawalForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyEwalletWithdrawalForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/admin-config/ewallet-withdrawal/modify-status', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        getAdminConfig();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyEwalletWithdrawalForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyEwalletWithdrawalForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyEwalletWithdrawalForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify eWallet Withdrawal

    // Modify Deposite Without Turnover
    $('.modifyDepNoTurnoverForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyDepNoTurnoverForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/admin-config/deposit-without-turnover/modify-status', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        getAdminConfig();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyDepNoTurnoverForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyDepNoTurnoverForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyDepNoTurnoverForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Deposite Without Turnover
});

async function confirmDelWalletSettings(params)
{
    generalLoading();

    $.post('/system-config/wallet-settings/delete', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('#sourceWallet-list').html('');
            $('#walletSetting-list').html('');
            getSystemWalletSetting();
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

function deleteWalletSettings(source,target)
{
    var params = {};
    params['sourceWallet'] = source;
    params['targetWallet'] = target;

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
            confirmDelWalletSettings(params);
        }
    });
}

async function getSystemWalletSetting()
{
    generalLoading();

    $.get('/system-config/get-wallet-settings', function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            document.getElementById('walletSetting-list').innerHTML = '';

            var nodeLast = document.createElement("option");
            var textnodeLast = document.createTextNode('--- <?=lang('Label.select');?> ---');
            nodeLast.setAttribute("value", '');
            nodeLast.appendChild(textnodeLast);
            document.getElementById('sourceWallet-list').appendChild(nodeLast);

            const types = obj.data;
            types.forEach(function(item, index) {
                var node = document.createElement("option");
                var textnode = document.createTextNode(item.name);
                node.setAttribute("value", item.code);
                // node.setAttribute("value", item.code);
                node.appendChild(textnode);
                document.getElementById('sourceWallet-list').appendChild(node);

                // Add List
                let list = item.convert_to;
                list.forEach(function(item2, index2) {
                    var nodeTR = document.createElement("tr");
                    var nodeTD = document.createElement("td");
                    var nodeTD2 = document.createElement("td");
                    var nodeTD3 = document.createElement("td");
                    var nodeTD4 = document.createElement("td");
                    var nodeTD5 = document.createElement("td");
                    var nodeHref = document.createElement("a");
                    var nodeIcon = document.createElement("i");

                    nodeIcon.classList.add('fi','fi-sr-trash-xmark','text-danger');
                    nodeHref.setAttribute("href", 'javascript:void(0);');
                    nodeHref.setAttribute("onclick", "deleteWalletSettings('"+item.code+"','"+item2.wallet+"')");
                    nodeHref.classList.add('d-inline-block','text-decoration-none');

                    var toWallet;
                    switch( item2.wallet ) {
                        case 'GP': toWallet = '<?=lang('Label.uwallet');?>'; break;
                        case 'PW': toWallet = '<?=lang('Label.pwallet');?>'; break;
                        case 'LT': toWallet = '<?=lang('Label.lottowallet');?>'; break;

                        default:
                            toWallet = '---';
                    }

                    nodeTD.innerHTML = item.name;
                    nodeTD2.innerHTML = toWallet;
                    nodeTD3.innerHTML = '<span class="badge text-bg-danger me-1">'+item2.charge_type+'</span>'+item2.charge_amount;
                    nodeTD4.innerHTML = '<span class="badge text-bg-primary me-1">'+item2.bonus_type+'</span>'+item2.bonus_amount;

                    nodeHref.appendChild(nodeIcon);
                    nodeTD5.appendChild(nodeHref);
                    
                    nodeTR.appendChild(nodeTD);
                    nodeTR.appendChild(nodeTD2);
                    nodeTR.appendChild(nodeTD3);
                    nodeTR.appendChild(nodeTD4);
                    nodeTR.appendChild(nodeTD5);

                    document.getElementById('walletSetting-list').appendChild(nodeTR);
                });
                // End Add List
            });

            // $('.modifyUseWhatsappForm [name="useWhatsapp"]#useWhatsapp-'+obj.data).prop("checked", true);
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

async function getSystemWithdrawal()
{
    generalLoading();

    $.get('/system-config/get-withdrawal-limit', function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();

            $('.modifySysWithdrawalForm [name="minWithdrawal"]').val(obj.data.min);
            $('.modifySysWithdrawalForm [name="maxWithdrawal"]').val(obj.data.max);
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.close();
            toastMsg(obj.message,obj.code);
        }
    })
    .done(function() {
        // getSystemUseWhatsapp();
        getSystemWalletSetting();
    })
    .fail(function() {
        swal.close();
        toastMsg('Please try again later','-1');
    });
}

async function getAdminConfig()
{
    generalLoading();

    $.get('/get-admin-config', function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();

            $('.modifyDepositReceiptRequiredForm [name="depReceipt"]#depReceipt-'+obj.data.DEPOSIT_BANK_SLIP_IS_REQUIRED.value).prop("checked", true);
            $('.modifyForceAddBankAccForm [name="forceBankCard"]#forceBankCard-'+obj.data.BANK_CARD_IS_REQUIRED.value).prop("checked", true);
            $('.modifySysCryptoWalletStatusForm [name="cryptoWalletStatus"]#cryptoWalletStatus-'+obj.data.CRYPTO_WALLET_IS_ENABLED.value).prop("checked", true);
            $('.modifyRegOtpRequireForm [name="regOtp"]#regOtp-'+obj.data.REGISTER_OTP_IS_REQUIRED.value).prop("checked", true);
            $('.modifyForgotPassUsernameForm [name="frgtPassUsername"]#frgtPassUsername-'+obj.data.FORGOT_PASSWORD_USERNAME_COMPULSORY.value).prop("checked", true);
            $('.modifyWitPinForm [name="witPin"]#witPin-'+obj.data.WITHDRAWAL_PIN_IS_REQUIRED.value).prop("checked", true);
            $('.modifyBankHolderMatchFullNameForm [name="bankHolderMatchFullName"]#bankHolderMatchFullName-'+obj.data.BANK_ACC_NAME_MATCH_FULLNAME_IS_REQUIRED.value).prop("checked", true);
            $('.modifyBankBsbPayIdForm [name="bankBsbPayId"]#bankBsbPayId-'+obj.data.BANK_BSB_PAYID_IS_REQUIRED.value).prop("checked", true);
            $('.modifyBankDepositForm [name="bankDep"]#bankDep-'+obj.data.BANK_TRANSFER_IS_ENABLED.value).prop("checked", true);
            $('.modifyPayGatewayDepositForm [name="payGatewayDep"]#payGatewayDep-'+obj.data.PAYMENT_GATEWAY_IS_ENABLED.value).prop("checked", true);
            $('.modifyBankWithdrawalForm [name="bankWit"]#bankWit-'+obj.data.WD_BANK_TRANSFER_IS_ENABLED.value).prop("checked", true);
            $('.modifyEwalletWithdrawalForm [name="eWalletWit"]#eWalletWit-'+obj.data.WD_EWALLET_IS_ENABLED.value).prop("checked", true);
            $('.modifyDepNoTurnoverForm [name="depNoTurnover"]#depNoTurnover-'+obj.data.DEPOSIT_WITHOUT_PROMO_REQUIRED_TURNOVER.value).prop("checked", true);

            $('.modifySysWalletStatusForm [name="lottoWalletStatus"]#lottoWalletStatus-'+obj.data.LOTTERY_WALLET_IS_ENABLED.value).prop("checked", true);
            $('.modifySysFortuneWheelStatusForm [name="fortuneWheelStatus"]#fortuneWheelStatus-'+obj.data.LUCKY_WHEEL_IS_ENABLED.value).prop("checked", true);
            
            setTimeout( function(){
                $('.modifySysLottoCommForm [name=lottoComm]').val(obj.data.LOTTERY_WALLET_CREDIT_BONUS_PERCENTAGE.value);
                $('.modifySysLottoCommForm [name="commWalletTypes"] option[value="'+obj.data.LOTTERY_WALLET_CREDIT_BONUS_WALLET_TYPE.value+'"]').attr("selected", "selected");
            }, 2000);
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.close();
            toastMsg(obj.message,obj.code);
        }
    })
    .done(function() {
        getSystemWithdrawal();
    })
    .fail(function() {
        swal.close();
        toastMsg('Please try again later','-1');
    });
}
</script>