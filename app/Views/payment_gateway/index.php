<h2 class="pageTitle"><?=$pageTitle;?></h2>

<div class="card">
    <div class="card-body px-0">
        <!--- Navigation --->
        <!---
        <nav class="text-end px-3 mb-3">
            <a class="text-decoration-none btn btn-light-dark rounded" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target=".modal-addBank">
                <div class="d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                    <?//=lang('Nav.bank');?>
                </div>
            </a>
        </nav>
        --->
        <!--- End Navigation --->

        <!--- Table --->
        <table id="pgTable" class="w-100 nowrap table table-hover">
        <thead>
        <tr>
        <th><?=lang('Input.paygateway');?></th>
        <th><?=lang('Input.mindep');?></th>
        <th><?=lang('Input.maxdep');?></th>
        <th><?=lang('Input.minwit');?></th>
        <th><?=lang('Input.maxwit');?></th>
        <th><?=lang('Input.callbackurl');?></th>
        <th class="none"><?=lang('Input.redirecturl');?></th>
        <th class="none"><?=lang('Input.merchantcode');?></th>
        <th class="none"><?=lang('Input.apiurl');?></th>
        <th class="none"><?=lang('Input.apikey');?></th>
        <th><?=lang('Input.action');?></th>
        </tr>
        </thead>
        <tbody></tbody>
        </table>
        <!--- End Table --->

    </div>
</div>

<!--- Edit Payment Gateway --->
<section class="modal fade modal-modifyPg" id="modal-modifyPg" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyPg" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifyPg');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyPgForm','novalidate'=>'novalidate'],['payGatewayCode'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.paygateway');?></label>
                    <input type="text" class="form-control" name="payGatewayName" required>
                    <small class="form-text"><?=lang('Validation.bankname');?></small>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.mindep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minDep" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxDep" required>
                        </div>
                    </div>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.minwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minWit" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxWit" required>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.callbackurl');?></label>
                    <input type="text" class="form-control" name="callbackUrl" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.redirecturl');?></label>
                    <input type="text" class="form-control" name="redirectUrl" required>
                </div>
                <!---
                <div class="mb-3">
                    <label class="form-label"><?//=lang('Input.apikey');?></label>
                    <textarea class="form-control" name="apiKey" required></textarea>
                </div>
                --->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-dark btn-icon" data-bs-dismiss="modal"><i class="fi fi-rr-cross me-1"></i><?=lang('Nav.discard');?></button>
                <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
            </div>
            <?=form_close();?>
        </div>
    </div>
</section>
<!--- End Edit Payment Gateway --->

<!--- Edit PayGPT --->
<section class="modal fade modal-modifyPayGPT" id="modal-modifyPayGPT" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyPayGPT" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifyPg');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyPayGPTForm','novalidate'=>'novalidate'],['payGatewayCode'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.paygateway');?></label>
                    <input type="text" class="form-control" name="payGatewayName" required>
                    <small class="form-text"><?=lang('Validation.bankname');?></small>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.mindep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minDep" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxDep" required>
                        </div>
                    </div>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.minwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minWit" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxWit" required>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.callbackurl');?></label>
                    <input type="text" class="form-control" name="callbackUrl" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.redirecturl');?></label>
                    <input type="text" class="form-control" name="redirectUrl" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Token</label>
                    <textarea class="form-control" name="token" required></textarea>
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
<!--- End Edit PayGPT --->

<!--- Edit DirectPay --->
<section class="modal fade modal-modifyDirectPay" id="modal-modifyDirectPay" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyDirectPay" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifyPg');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyDirectPayForm','novalidate'=>'novalidate'],['payGatewayCode'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.paygateway');?></label>
                    <input type="text" class="form-control" name="payGatewayName" required>
                    <small class="form-text"><?=lang('Validation.bankname');?></small>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.mindep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minDep" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxDep" required>
                        </div>
                    </div>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.minwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minWit" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxWit" required>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.callbackurl');?></label>
                    <input type="text" class="form-control" name="callbackUrl" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.redirecturl');?></label>
                    <input type="text" class="form-control" name="redirectUrl" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Host</label>
                    <input type="text" class="form-control" name="host" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Client ID</label>
                    <input type="text" class="form-control" name="clientId" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Client Symmetric Key</label>
                    <textarea class="form-control" name="clientSymmetricKey" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Client Secret</label>
                    <textarea class="form-control" name="clientSecret" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Private Key</label>
                    <textarea class="form-control" name="privateKey" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Public Key</label>
                    <textarea class="form-control" name="publicKey" required></textarea>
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
<!--- End Edit DirectPay --->

<!--- Edit TngPin --->
<section class="modal fade modal-modifyTngPin" id="modal-modifyTngPin" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyTngPin" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifyPg');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyTngPinForm','novalidate'=>'novalidate'],['payGatewayCode'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.paygateway');?></label>
                    <input type="text" class="form-control" name="payGatewayName" required>
                    <small class="form-text"><?=lang('Validation.bankname');?></small>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.mindep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minDep" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxDep" required>
                        </div>
                    </div>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.minwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minWit" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxWit" required>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.callbackurl');?></label>
                    <input type="text" class="form-control" name="callbackUrl" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.redirecturl');?></label>
                    <input type="text" class="form-control" name="redirectUrl" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Host</label>
                    <input type="text" class="form-control" name="host" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Key</label>
                    <textarea class="form-control" name="key" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pass</label>
                    <textarea class="form-control" name="pass" required></textarea>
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
<!--- End Edit TngPin --->

<!--- Edit PayEssence --->
<section class="modal fade modal-modifyPe" id="modal-modifyPe" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyPe" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifyPg');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyPeForm','novalidate'=>'novalidate'],['payGatewayCode'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.paygateway');?></label>
                    <input type="text" class="form-control" name="payGatewayName" required>
                    <small class="form-text"><?=lang('Validation.bankname');?></small>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.mindep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minDep" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxDep" required>
                        </div>
                    </div>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.minwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minWit" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxWit" required>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.callbackurl');?></label>
                    <input type="text" class="form-control" name="callbackUrl" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.redirecturl');?></label>
                    <input type="text" class="form-control" name="redirectUrl" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Merchant Code</label>
                    <input type="text" class="form-control" name="merchantCode" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Secret Key</label>
                    <textarea class="form-control" name="secretKey" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deposit URL</label>
                    <input type="text" class="form-control" name="depositUrl" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Check Status URL</label>
                    <input type="text" class="form-control" name="checkStatusUrl" required>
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
<!--- End Edit PayEssence --->

<!--- Edit VPay --->
<section class="modal fade modal-modifyVPay" id="modal-modifyVPay" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyVPay" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifyPg');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyVPayForm','novalidate'=>'novalidate'],['payGatewayCode'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.paygateway');?></label>
                    <input type="text" class="form-control" name="payGatewayName" required>
                    <small class="form-text"><?=lang('Validation.bankname');?></small>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.mindep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minDep" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxDep" required>
                        </div>
                    </div>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.minwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minWit" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxWit" required>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.callbackurl');?></label>
                    <input type="text" class="form-control" name="callbackUrl" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.redirecturl');?></label>
                    <input type="text" class="form-control" name="redirectUrl" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Token</label>
                    <textarea class="form-control" name="token" required></textarea>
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
<!--- End Edit VPay --->

<!--- Edit SuperPay --->
<section class="modal fade modal-modifySuperPay" id="modal-modifySuperPay" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifySuperPay" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifyPg');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifySuperPayForm','novalidate'=>'novalidate'],['payGatewayCode'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.paygateway');?></label>
                    <input type="text" class="form-control" name="payGatewayName" required>
                    <small class="form-text"><?=lang('Validation.bankname');?></small>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.mindep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minDep" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxDep" required>
                        </div>
                    </div>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.minwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minWit" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxWit" required>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.callbackurl');?></label>
                    <input type="text" class="form-control" name="callbackUrl" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.redirecturl');?></label>
                    <input type="text" class="form-control" name="redirectUrl" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Host</label>
                    <input type="text" class="form-control" name="host" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Client ID</label>
                    <input type="text" class="form-control" name="clientId" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Client Symmetric Key</label>
                    <textarea class="form-control" name="clientSymmetricKey" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Client Secret</label>
                    <textarea class="form-control" name="clientSecret" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Private Key</label>
                    <textarea class="form-control" name="privateKey" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Public Key</label>
                    <textarea class="form-control" name="publicKey" required></textarea>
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
<!--- End Edit SuperPay --->

<!--- Edit PayByte --->
<section class="modal fade modal-modifyPayByte" id="modal-modifyPayByte" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyPayByte" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifyPg');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyPayByteForm','novalidate'=>'novalidate'],['payGatewayCode'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.paygateway');?></label>
                    <input type="text" class="form-control" name="payGatewayName" required>
                    <small class="form-text"><?=lang('Validation.bankname');?></small>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.mindep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minDep" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxDep" required>
                        </div>
                    </div>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.minwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minWit" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxWit" required>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.callbackurl');?></label>
                    <input type="text" class="form-control" name="callbackUrl" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.redirecturl');?></label>
                    <input type="text" class="form-control" name="redirectUrl" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Host</label>
                    <input type="text" class="form-control" name="host" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">API Key</label>
                    <textarea class="form-control" name="apiKey" required></textarea>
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
<!--- End Edit PayByte --->

<!--- Edit AgxgPay --->
<section class="modal fade modal-modifyAgxgPay" id="modal-modifyAgxgPay" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyAgxgPay" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifyPg');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyAgxgPayForm','novalidate'=>'novalidate'],['payGatewayCode'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.paygateway');?></label>
                    <input type="text" class="form-control" name="payGatewayName" required>
                    <small class="form-text"><?=lang('Validation.bankname');?></small>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.mindep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minDep" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxDep" required>
                        </div>
                    </div>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.minwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minWit" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxWit" required>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.callbackurl');?></label>
                    <input type="text" class="form-control" name="callbackUrl" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.redirecturl');?></label>
                    <input type="text" class="form-control" name="redirectUrl" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Host</label>
                    <input type="text" class="form-control" name="host" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Merchant Code</label>
                    <input type="text" class="form-control" name="merchantCode" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Private Key</label>
                    <textarea class="form-control" name="privateKey" required></textarea>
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
<!--- End Edit AgxgPay --->

<!--- Edit SLPay --->
<section class="modal fade modal-modifySLPay" id="modal-modifySLPay" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifySLPay" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifyPg');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifySLPayForm','novalidate'=>'novalidate'],['payGatewayCode'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.paygateway');?></label>
                    <input type="text" class="form-control" name="payGatewayName" required>
                    <small class="form-text"><?=lang('Validation.bankname');?></small>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.mindep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minDep" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxDep" required>
                        </div>
                    </div>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.minwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minWit" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxWit" required>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.callbackurl');?></label>
                    <input type="text" class="form-control" name="callbackUrl" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.redirecturl');?></label>
                    <input type="text" class="form-control" name="redirectUrl" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Host</label>
                    <input type="text" class="form-control" name="host" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Merchant Code</label>
                    <input type="text" class="form-control" name="merchantCode" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Secret Key</label>
                    <textarea class="form-control" name="secretKey" required></textarea>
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
<!--- End Edit SLPay --->

<!--- Edit ECPay --->
<section class="modal fade modal-modifyECPay" id="modal-modifyECPay" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyECPay" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifyPg');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyECPayForm','novalidate'=>'novalidate'],['payGatewayCode'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.paygateway');?></label>
                    <input type="text" class="form-control" name="payGatewayName" required>
                    <small class="form-text"><?=lang('Validation.bankname');?></small>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.mindep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minDep" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxDep" required>
                        </div>
                    </div>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.minwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minWit" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxWit" required>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.callbackurl');?></label>
                    <input type="text" class="form-control" name="callbackUrl" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.redirecturl');?></label>
                    <input type="text" class="form-control" name="redirectUrl" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Host</label>
                    <input type="text" class="form-control" name="host" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">API Key</label>
                    <textarea class="form-control" name="apiKey" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Secret Key</label>
                    <textarea class="form-control" name="secretKey" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Ifram Username</label>
                    <input type="text" class="form-control" name="iframeUsername" required>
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
<!--- End Edit ECPay --->

<!--- Edit DirePay --->
<section class="modal fade modal-modifyDirePay" id="modal-modifyDirePay" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyDirePay" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifyPg');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyDirePayForm','novalidate'=>'novalidate'],['payGatewayCode'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.paygateway');?></label>
                    <input type="text" class="form-control" name="payGatewayName" required>
                    <small class="form-text"><?=lang('Validation.bankname');?></small>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.mindep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minDep" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxDep" required>
                        </div>
                    </div>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.minwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="minWit" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxwit');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="5" class="form-control" name="maxWit" required>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">CheckOut URL</label>
                    <input type="text" class="form-control" name="callbackUrl" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.redirecturl');?></label>
                    <input type="text" class="form-control" name="redirectUrl" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.checkouturl');?></label>
                    <input type="text" class="form-control" name="checkoutUrl" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Host</label>
                    <input type="text" class="form-control" name="host" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="text" class="form-control" name="password" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Secret Key</label>
                    <input type="text" class="form-control" name="secretKey" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Platform</label>
                    <input type="text" class="form-control" name="platform" required>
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
<!--- End Edit DirePay --->

<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('[data-page=setting] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=settingpg]').addClass('active');
    $('#setting').addClass('show');
    $('.sidebar-nav [data-page=settingpg]').addClass('active');

    airdatepicker();

    if( '<?=$_SESSION['lang']?>' == 'ms' ) {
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

    const pgTable = $('#pgTable').DataTable({
        dom: "<'d-block'<'overflow-auto'tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
        ajax: {
            type : "GET",
            contentType: "application/json; charset=utf-8",
            url: "/list/all-payment-gateway",
            // data: {"start": start, "end": end},
            dataSrc: function(json) {
                if(json == "no data") {
                    return [];
                } else {
                    return json.data;
                }
            }
        },
        responsive: {
            details: {
                renderer: $.fn.dataTable.Responsive.renderer.tableAll({
                    tableClass: 'w-100 nowrap table table-sm table-bordered table-hover'
                })
            }
        },
        language: langs,
        processing: true,
        stateSave: true,
        deferRender: true,
        ordering: false,
        destroy: true,
        pageLength: 20,
        aoColumnDefs: [{
            aTargets: [1,2,3,4],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            }
        }]
    });

    // Modify Payment Gateway
    $('.modifyPgForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyPgForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/payment-gateway/modify', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#pgTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifyPg').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyPgForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyPgForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyPgForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifyPgEvent = document.getElementById('modal-modifyPg');
    modifyPgEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify Payment Gateway

    // Modify PayGPT
    $('.modifyPayGPTForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyPayGPTForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/payment-gateway/modify-paygpt', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#pgTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifyPayGPT').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyPayGPTForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyPayGPTForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyPayGPTForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifyPayGPTEvent = document.getElementById('modal-modifyPayGPT');
    modifyPayGPTEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify PayGPT

    // Modify DirectPay
    $('.modifyDirectPayForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyDirectPayForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/payment-gateway/modify-directpay', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#pgTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifyDirectPay').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyDirectPayForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyDirectPayForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyDirectPayForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifyDirectPayEvent = document.getElementById('modal-modifyDirectPay');
    modifyDirectPayEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify DirectPay

    // Modify TngPin
    $('.modifyTngPinForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyTngPinForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/payment-gateway/modify-tngpin', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#pgTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifyTngPin').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyTngPinForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyTngPinForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyTngPinForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifyTngPinEvent = document.getElementById('modal-modifyTngPin');
    modifyTngPinEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify TngPin

    // Modify PayEssences
    $('.modifyPeForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyPeForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/payment-gateway/modify-pe', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#pgTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifyPe').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyPeForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyPeForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyPeForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifyPeEvent = document.getElementById('modal-modifyPe');
    modifyPeEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify PayEssences

    // Modify VPay
    $('.modifyVPayForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyVPayForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/payment-gateway/modify-vpay', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#pgTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifyVPay').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyVPayForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyVPayForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyVPayForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifyVPayEvent = document.getElementById('modal-modifyVPay');
    modifyVPayEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify VPay

    // Modify SuperPay
    $('.modifySuperPayForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifySuperPayForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/payment-gateway/modify-superpay', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#pgTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifySuperPay').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifySuperPayForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifySuperPayForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifySuperPayForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifySuperPayEvent = document.getElementById('modal-modifySuperPay');
    modifySuperPayEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify SuperPay

    // Modify PayByte
    $('.modifyPayByteForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyPayByteForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/payment-gateway/modify-paybyte', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#pgTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifyPayByte').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyPayByteForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyPayByteForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyPayByteForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifyPayByteEvent = document.getElementById('modal-modifyPayByte');
    modifyPayByteEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify PayByte

    // Modify AgxgPay
    $('.modifyAgxgPayForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyAgxgPayForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/payment-gateway/modify-agxgpay', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#pgTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifyAgxgPay').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyAgxgPayForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyAgxgPayForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyAgxgPayForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifyAgxgPayEvent = document.getElementById('modal-modifyAgxgPay');
    modifyAgxgPayEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify AgxgPay

    // Modify SLPay
    $('.modifySLPayForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifySLPayForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/payment-gateway/modify-slpay', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#pgTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifySLPay').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifySLPayForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifySLPayForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifySLPayForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifySLPayEvent = document.getElementById('modal-modifySLPay');
    modifySLPayEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify SLPay

    // Modify ECPay
    $('.modifyECPayForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyECPayForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/payment-gateway/modify-ecpay', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#pgTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifyECPay').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyECPayForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyECPayForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyECPayForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifyECPayEvent = document.getElementById('modal-modifyECPay');
    modifyECPayEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify ECPay

    // Modify DirePay
    $('.modifyDirePayForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyDirePayForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/payment-gateway/modify-direpay', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#pgTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifyDirePay').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyDirePayForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyDirePayForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyDirePayForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifyDirePayEvent = document.getElementById('modal-modifyDirePay');
    modifyDirePayEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify DirePay
});

function getDirePay(payGatewayCode)
{
    generalLoading();
    
    var params = {};
        params['payGatewayCode'] = payGatewayCode;

    $.post('/get-payment-gateway', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifyDirePay').modal('toggle');
            $('.modifyDirePayForm [name="payGatewayCode"]').val(obj.data.code);

            $('.modifyDirePayForm [name="payGatewayName"]').val(obj.data.display_name);
            $('.modifyDirePayForm [name="minDep"]').val(parseFloat(obj.data.min_deposit).toFixed(2));
            $('.modifyDirePayForm [name="maxDep"]').val(parseFloat(obj.data.max_deposit).toFixed(2));
            $('.modifyDirePayForm [name="minWit"]').val(parseFloat(obj.data.min_withdraw).toFixed(2));
            $('.modifyDirePayForm [name="maxWit"]').val(parseFloat(obj.data.max_withdraw).toFixed(2));
            $('.modifyDirePayForm [name="callbackUrl"]').val(obj.data.callback_url);
            $('.modifyDirePayForm [name="redirectUrl"]').val(obj.data.redirect_url);

            $('.modifyDirePayForm [name="host"]').val(obj.data.credentials[0].value);
            $('.modifyDirePayForm [name="email"]').val(obj.data.credentials[1].value);
            $('.modifyDirePayForm [name="password"]').val(obj.data.credentials[2].value);
            $('.modifyDirePayForm [name="secretKey"]').val(obj.data.credentials[3].value);
            $('.modifyDirePayForm [name="platform"]').val(obj.data.credentials[4].value);
            $('.modifyDirePayForm [name="checkoutUrl"]').val(obj.data.credentials[5].value);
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

function getECPay(payGatewayCode)
{
    generalLoading();
    
    var params = {};
        params['payGatewayCode'] = payGatewayCode;

    $.post('/get-payment-gateway', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifyECPay').modal('toggle');
            $('.modifyECPayForm [name="payGatewayCode"]').val(obj.data.code);

            $('.modifyECPayForm [name="payGatewayName"]').val(obj.data.display_name);
            $('.modifyECPayForm [name="minDep"]').val(parseFloat(obj.data.min_deposit).toFixed(2));
            $('.modifyECPayForm [name="maxDep"]').val(parseFloat(obj.data.max_deposit).toFixed(2));
            $('.modifyECPayForm [name="minWit"]').val(parseFloat(obj.data.min_withdraw).toFixed(2));
            $('.modifyECPayForm [name="maxWit"]').val(parseFloat(obj.data.max_withdraw).toFixed(2));
            $('.modifyECPayForm [name="callbackUrl"]').val(obj.data.callback_url);
            $('.modifyECPayForm [name="redirectUrl"]').val(obj.data.redirect_url);

            $('.modifyECPayForm [name="host"]').val(obj.data.credentials[0].value);
            $('.modifyECPayForm [name="apiKey"]').val(obj.data.credentials[1].value);
            $('.modifyECPayForm [name="secretKey"]').val(obj.data.credentials[2].value);
            $('.modifyECPayForm [name="iframeUsername"]').val(obj.data.credentials[3].value);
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

function getSLPay(payGatewayCode)
{
    generalLoading();
    
    var params = {};
        params['payGatewayCode'] = payGatewayCode;

    $.post('/get-payment-gateway', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifySLPay').modal('toggle');
            $('.modifySLPayForm [name="payGatewayCode"]').val(obj.data.code);

            $('.modifySLPayForm [name="payGatewayName"]').val(obj.data.display_name);
            $('.modifySLPayForm [name="minDep"]').val(parseFloat(obj.data.min_deposit).toFixed(2));
            $('.modifySLPayForm [name="maxDep"]').val(parseFloat(obj.data.max_deposit).toFixed(2));
            $('.modifySLPayForm [name="minWit"]').val(parseFloat(obj.data.min_withdraw).toFixed(2));
            $('.modifySLPayForm [name="maxWit"]').val(parseFloat(obj.data.max_withdraw).toFixed(2));
            $('.modifySLPayForm [name="callbackUrl"]').val(obj.data.callback_url);
            $('.modifySLPayForm [name="redirectUrl"]').val(obj.data.redirect_url);

            $('.modifySLPayForm [name="host"]').val(obj.data.credentials[0].value);
            $('.modifySLPayForm [name="merchantCode"]').val(obj.data.credentials[1].value);
            $('.modifySLPayForm [name="secretKey"]').val(obj.data.credentials[2].value);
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

function getAgxgPay(payGatewayCode)
{
    generalLoading();
    
    var params = {};
        params['payGatewayCode'] = payGatewayCode;

    $.post('/get-payment-gateway', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifyAgxgPay').modal('toggle');
            $('.modifyAgxgPayForm [name="payGatewayCode"]').val(obj.data.code);

            $('.modifyAgxgPayForm [name="payGatewayName"]').val(obj.data.display_name);
            $('.modifyAgxgPayForm [name="minDep"]').val(parseFloat(obj.data.min_deposit).toFixed(2));
            $('.modifyAgxgPayForm [name="maxDep"]').val(parseFloat(obj.data.max_deposit).toFixed(2));
            $('.modifyAgxgPayForm [name="minWit"]').val(parseFloat(obj.data.min_withdraw).toFixed(2));
            $('.modifyAgxgPayForm [name="maxWit"]').val(parseFloat(obj.data.max_withdraw).toFixed(2));
            $('.modifyAgxgPayForm [name="callbackUrl"]').val(obj.data.callback_url);
            $('.modifyAgxgPayForm [name="redirectUrl"]').val(obj.data.redirect_url);

            $('.modifyAgxgPayForm [name="host"]').val(obj.data.credentials[0].value);
            $('.modifyAgxgPayForm [name="merchantCode"]').val(obj.data.credentials[1].value);
            $('.modifyAgxgPayForm [name="privateKey"]').val(obj.data.credentials[2].value);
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

function getPayByte(payGatewayCode)
{
    generalLoading();
    
    var params = {};
        params['payGatewayCode'] = payGatewayCode;

    $.post('/get-payment-gateway', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifyPayByte').modal('toggle');
            $('.modifyPayByteForm [name="payGatewayCode"]').val(obj.data.code);

            $('.modifyPayByteForm [name="payGatewayName"]').val(obj.data.display_name);
            $('.modifyPayByteForm [name="minDep"]').val(parseFloat(obj.data.min_deposit).toFixed(2));
            $('.modifyPayByteForm [name="maxDep"]').val(parseFloat(obj.data.max_deposit).toFixed(2));
            $('.modifyPayByteForm [name="minWit"]').val(parseFloat(obj.data.min_withdraw).toFixed(2));
            $('.modifyPayByteForm [name="maxWit"]').val(parseFloat(obj.data.max_withdraw).toFixed(2));
            $('.modifyPayByteForm [name="callbackUrl"]').val(obj.data.callback_url);
            $('.modifyPayByteForm [name="redirectUrl"]').val(obj.data.redirect_url);

            $('.modifyPayByteForm [name="host"]').val(obj.data.credentials[0].value);
            $('.modifyPayByteForm [name="apiKey"]').val(obj.data.credentials[1].value);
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

function getSuperPay(payGatewayCode)
{
    generalLoading();
    
    var params = {};
        params['payGatewayCode'] = payGatewayCode;

    $.post('/get-payment-gateway', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifySuperPay').modal('toggle');
            $('.modifySuperPayForm [name="payGatewayCode"]').val(obj.data.code);

            $('.modifySuperPayForm [name="payGatewayName"]').val(obj.data.display_name);
            $('.modifySuperPayForm [name="minDep"]').val(parseFloat(obj.data.min_deposit).toFixed(2));
            $('.modifySuperPayForm [name="maxDep"]').val(parseFloat(obj.data.max_deposit).toFixed(2));
            $('.modifySuperPayForm [name="minWit"]').val(parseFloat(obj.data.min_withdraw).toFixed(2));
            $('.modifySuperPayForm [name="maxWit"]').val(parseFloat(obj.data.max_withdraw).toFixed(2));
            $('.modifySuperPayForm [name="callbackUrl"]').val(obj.data.callback_url);
            $('.modifySuperPayForm [name="redirectUrl"]').val(obj.data.redirect_url);

            $('.modifySuperPayForm [name="host"]').val(obj.data.credentials[0].value);
            $('.modifySuperPayForm [name="clientId"]').val(obj.data.credentials[1].value);
            $('.modifySuperPayForm [name="clientSymmetricKey"]').val(obj.data.credentials[2].value);
            $('.modifySuperPayForm [name="clientSecret"]').val(obj.data.credentials[3].value);
            $('.modifySuperPayForm [name="privateKey"]').val(obj.data.credentials[4].value);
            $('.modifySuperPayForm [name="publicKey"]').val(obj.data.credentials[5].value);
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

function getVPay(payGatewayCode)
{
    generalLoading();
    
    var params = {};
        params['payGatewayCode'] = payGatewayCode;

    $.post('/get-payment-gateway', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifyVPay').modal('toggle');
            $('.modifyVPayForm [name="payGatewayCode"]').val(obj.data.code);

            $('.modifyVPayForm [name="payGatewayName"]').val(obj.data.display_name);
            $('.modifyVPayForm [name="minDep"]').val(parseFloat(obj.data.min_deposit).toFixed(2));
            $('.modifyVPayForm [name="maxDep"]').val(parseFloat(obj.data.max_deposit).toFixed(2));
            $('.modifyVPayForm [name="minWit"]').val(parseFloat(obj.data.min_withdraw).toFixed(2));
            $('.modifyVPayForm [name="maxWit"]').val(parseFloat(obj.data.max_withdraw).toFixed(2));
            $('.modifyVPayForm [name="callbackUrl"]').val(obj.data.callback_url);
            $('.modifyVPayForm [name="redirectUrl"]').val(obj.data.redirect_url);
            $('.modifyVPayForm [name="token"]').val(obj.data.credentials[0].value);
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

function getPayEssence(payGatewayCode)
{
    generalLoading();
    
    var params = {};
        params['payGatewayCode'] = payGatewayCode;

    $.post('/get-payment-gateway', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifyPe').modal('toggle');
            $('.modifyPeForm [name="payGatewayCode"]').val(obj.data.code);

            $('.modifyPeForm [name="payGatewayName"]').val(obj.data.display_name);
            $('.modifyPeForm [name="minDep"]').val(parseFloat(obj.data.min_deposit).toFixed(2));
            $('.modifyPeForm [name="maxDep"]').val(parseFloat(obj.data.max_deposit).toFixed(2));
            $('.modifyPeForm [name="minWit"]').val(parseFloat(obj.data.min_withdraw).toFixed(2));
            $('.modifyPeForm [name="maxWit"]').val(parseFloat(obj.data.max_withdraw).toFixed(2));
            $('.modifyPeForm [name="callbackUrl"]').val(obj.data.callback_url);
            $('.modifyPeForm [name="redirectUrl"]').val(obj.data.redirect_url);

            $('.modifyPeForm [name="merchant_code"]').val(obj.data.credentials[0].merchant_code);
            $('.modifyPeForm [name="secret_key"]').val(obj.data.credentials[1].secret_key);
            $('.modifyPeForm [name="deposit_url"]').val(obj.data.credentials[2].value);
            $('.modifyPeForm [name="check_status_url"]').val(obj.data.credentials[3].value);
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

function getTngPin(payGatewayCode)
{
    generalLoading();
    
    var params = {};
        params['payGatewayCode'] = payGatewayCode;

    $.post('/get-payment-gateway', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifyTngPin').modal('toggle');
            $('.modifyTngPinForm [name="payGatewayCode"]').val(obj.data.code);

            $('.modifyTngPinForm [name="payGatewayName"]').val(obj.data.display_name);
            $('.modifyTngPinForm [name="minDep"]').val(parseFloat(obj.data.min_deposit).toFixed(2));
            $('.modifyTngPinForm [name="maxDep"]').val(parseFloat(obj.data.max_deposit).toFixed(2));
            $('.modifyTngPinForm [name="minWit"]').val(parseFloat(obj.data.min_withdraw).toFixed(2));
            $('.modifyTngPinForm [name="maxWit"]').val(parseFloat(obj.data.max_withdraw).toFixed(2));
            $('.modifyTngPinForm [name="callbackUrl"]').val(obj.data.callback_url);
            $('.modifyTngPinForm [name="redirectUrl"]').val(obj.data.redirect_url);

            $('.modifyTngPinForm [name="host"]').val(obj.data.credentials[0].value);
            $('.modifyTngPinForm [name="key"]').val(obj.data.credentials[1].value);
            $('.modifyTngPinForm [name="pass"]').val(obj.data.credentials[2].value);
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

function getDirectPay(payGatewayCode)
{
    generalLoading();
    
    var params = {};
        params['payGatewayCode'] = payGatewayCode;

    $.post('/get-payment-gateway', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifyDirectPay').modal('toggle');
            $('.modifyDirectPayForm [name="payGatewayCode"]').val(obj.data.code);

            $('.modifyDirectPayForm [name="payGatewayName"]').val(obj.data.display_name);
            $('.modifyDirectPayForm [name="minDep"]').val(parseFloat(obj.data.min_deposit).toFixed(2));
            $('.modifyDirectPayForm [name="maxDep"]').val(parseFloat(obj.data.max_deposit).toFixed(2));
            $('.modifyDirectPayForm [name="minWit"]').val(parseFloat(obj.data.min_withdraw).toFixed(2));
            $('.modifyDirectPayForm [name="maxWit"]').val(parseFloat(obj.data.max_withdraw).toFixed(2));
            $('.modifyDirectPayForm [name="callbackUrl"]').val(obj.data.callback_url);
            $('.modifyDirectPayForm [name="redirectUrl"]').val(obj.data.redirect_url);

            $('.modifyDirectPayForm [name="host"]').val(obj.data.credentials[0].value);
            $('.modifyDirectPayForm [name="clientId"]').val(obj.data.credentials[1].value);
            $('.modifyDirectPayForm [name="clientSymmetricKey"]').val(obj.data.credentials[2].value);
            $('.modifyDirectPayForm [name="clientSecret"]').val(obj.data.credentials[3].value);
            $('.modifyDirectPayForm [name="privateKey"]').val(obj.data.credentials[4].value);
            $('.modifyDirectPayForm [name="publicKey"]').val(obj.data.credentials[5].value);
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

function getPayGPT(payGatewayCode)
{
    generalLoading();
    
    var params = {};
        params['payGatewayCode'] = payGatewayCode;

    $.post('/get-payment-gateway', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifyPayGPT').modal('toggle');
            $('.modifyPayGPTForm [name="payGatewayCode"]').val(obj.data.code);

            $('.modifyPayGPTForm [name="payGatewayName"]').val(obj.data.display_name);
            $('.modifyPayGPTForm [name="minDep"]').val(parseFloat(obj.data.min_deposit).toFixed(2));
            $('.modifyPayGPTForm [name="maxDep"]').val(parseFloat(obj.data.max_deposit).toFixed(2));
            $('.modifyPayGPTForm [name="minWit"]').val(parseFloat(obj.data.min_withdraw).toFixed(2));
            $('.modifyPayGPTForm [name="maxWit"]').val(parseFloat(obj.data.max_withdraw).toFixed(2));
            $('.modifyPayGPTForm [name="callbackUrl"]').val(obj.data.callback_url);
            $('.modifyPayGPTForm [name="redirectUrl"]').val(obj.data.redirect_url);
            $('.modifyPayGPTForm [name="token"]').val(obj.data.credentials[0].value);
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

function changePgStatus(payGatewayCode,pgStatus)
{
    generalLoading();
    
    var params = {};
        params['payGatewayCode'] = payGatewayCode;
        params['status'] = pgStatus;

    $.post('/payment-gateway/modify-status', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            toastMsg(obj.message,obj.code);
            $('#pgTable').DataTable().ajax.reload(null,false);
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

function getPaymentGateway(payGatewayCode)
{
    generalLoading();
    
    var params = {};
        params['payGatewayCode'] = payGatewayCode;

    $.post('/get-payment-gateway', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifyPg').modal('toggle');
            $('.modifyPgForm [name="payGatewayCode"]').val(obj.data.code);

            $('.modifyPgForm [name="payGatewayName"]').val(obj.data.display_name);
            $('.modifyPgForm [name="minDep"]').val(parseFloat(obj.data.min_deposit).toFixed(2));
            $('.modifyPgForm [name="maxDep"]').val(parseFloat(obj.data.max_deposit).toFixed(2));
            $('.modifyPgForm [name="minWit"]').val(parseFloat(obj.data.min_withdraw).toFixed(2));
            $('.modifyPgForm [name="maxWit"]').val(parseFloat(obj.data.max_withdraw).toFixed(2));
            $('.modifyPgForm [name="callbackUrl"]').val(obj.data.callback_url);
            $('.modifyPgForm [name="redirectUrl"]').val(obj.data.redirect_url);
            // $('.modifyPgForm [name="apiKey"]').val(obj.data.display_name);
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
</script>