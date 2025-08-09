<section class="d-flex justify-content-between align-items-center">
    <h2 class="pageTitle"><?=$pageTitle;?></h2>
    <!-- <nav class="text-end px-3 mb-3">
        <a class="text-decoration-none btn btn-danger rounded" href="<?//=base_url('');?>">
            <div class="d-flex align-items-center">
                <i class="fi fi-ts-arrow-left me-1"></i>
                <?//=lang('Nav.back');?>
            </div>
        </a>
    </nav> -->
</section>

<nav class="nav nav-pills my-3" id="nav-tab" role="tablist">
    <button class="nav-link me-2 mb-1 active" id="nav-deposit-tab" data-bs-toggle="tab" data-bs-target="#nav-deposit" type="button" role="tab" aria-controls="nav-deposit" aria-selected="true">
        <?=lang('Label.deposit');?>
    </button>
    <button class="nav-link me-2 mb-1" id="nav-depcrypto-tab" data-bs-toggle="tab" data-bs-target="#nav-depcrypto" type="button" role="tab" aria-controls="nav-depcrypto" aria-selected="false">
        <?=lang('Nav.depcryptowallet');?>
    </button>
    <button class="nav-link me-2 mb-1" id="nav-withdrawal-tab" data-bs-toggle="tab" data-bs-target="#nav-withdrawal" type="button" role="tab" aria-controls="nav-withdrawal" aria-selected="false">
        <?=lang('Label.withdrawal');?>
    </button>
    <button class="nav-link me-2 mb-1" id="nav-witcrypto-tab" data-bs-toggle="tab" data-bs-target="#nav-witcrypto" type="button" role="tab" aria-controls="nav-witcrypto" aria-selected="false">
        <?=lang('Nav.witcryptowallet');?>
    </button>
</nav>

<div class="tab-content" id="nav-tabContent">
    <div class="tab-pane fade show active" id="nav-deposit" role="tabpanel" aria-labelledby="nav-deposit-tab" tabindex="0">
        <!--- Deposit --->
        <div class="card">
            <div class="card-body px-0">
                <!--- Filter --->
                <section class="accordion px-3 mb-3" id="accordionFilterForm">
                    <div class="accordion-item border-0 bg-transparent">
                        <nav class="text-end mb-2">
                            <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="modal" data-bs-target=".modal-newDepBankCard">
                                <div class="d-flex align-items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                                    <?=lang('Nav.depbc');?>
                                </div>
                            </a>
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
                <table id="depbankcardTable" class="w-100 table table-hover">
                <thead>
                <tr>
                <th><?=lang('Input.createddate');?></th>
                <th><?=lang('Input.bank');?></th>
                <th><?=lang('Input.accholder');?></th>
                <th><?=lang('Input.accno');?></th>
                <th class="none">BSB</th>
                <th class="none">PayID</th>
                <!-- <th><?//=lang('Input.qr');?></th> -->
                <th><?=lang('Input.mindep');?></th>
                <th><?=lang('Input.maxdep');?></th>
                <th class="none"><?=lang('Input.dailymaxdep');?></th>
                <th class="none"><?=lang('Input.remark');?></th>
                <th class="none"><?=lang('Input.updatedby');?></th>
                <th><?=lang('Input.action');?></th>
                </tr>
                </thead>
                <tbody></tbody>
                </table>
                <!--- End Table --->
            </div>
        </div>
        <!--- End Deposit --->
    </div>
    <div class="tab-pane fade" id="nav-withdrawal" role="tabpanel" aria-labelledby="nav-withdrawal-tab" tabindex="0">
        <!--- Withdrawal --->
        <div class="card">
            <div class="card-body px-0">
                <!--- Filter --->
                <section class="accordion px-3 mb-3" id="accordionFilterForm">
                    <div class="accordion-item border-0 bg-transparent">
                        <nav class="text-end mb-2">
                            <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="modal" data-bs-target=".modal-newWitBankCard">
                                <div class="d-flex align-items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                                    <?=lang('Nav.withdrawbc');?>
                                </div>
                            </a>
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
                <table id="withdrawbankcardTable" class="w-100 table table-hover">
                <thead>
                <tr>
                <th><?=lang('Input.createddate');?></th>
                <th><?=lang('Input.bank');?></th>
                <th><?=lang('Input.accholder');?></th>
                <th><?=lang('Input.accno');?></th>
                <th class="none">BSB</th>
                <th class="none">PayID</th>
                <th class="none"><?=lang('Input.remark');?></th>
                <th><?=lang('Input.updatedby');?></th>
                <th><?=lang('Input.action');?></th>
                </tr>
                </thead>
                <tbody></tbody>
                </table>
                <!--- End Table --->
            </div>
        </div>
        <!--- End Withdrawal --->
    </div>
    <div class="tab-pane fade" id="nav-depcrypto" role="tabpanel" aria-labelledby="nav-depcrypto-tab" tabindex="0">
        <!--- Deposit Crypto --->
        <div class="card">
            <div class="card-body px-0">
                <!--- Filter --->
                <section class="accordion px-3 mb-3" id="accordionFilterForm">
                    <div class="accordion-item border-0 bg-transparent">
                        <nav class="text-end mb-2">
                            <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="modal" data-bs-target=".modal-newDepCryptoWallet">
                                <div class="d-flex align-items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                                    <?=lang('Nav.depcryptowallet');?>
                                </div>
                            </a>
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
                <table id="depcrytoTable" class="w-100 table table-hover">
                <thead>
                <tr>
                <th><?=lang('Input.createddate');?></th>
                <th><?=lang('Input.network');?></th>
                <th><?=lang('Input.cryptocoin');?></th>
                <th><?=lang('Input.waddr');?></th>
                <th><?=lang('Input.mindep');?></th>
                <th><?=lang('Input.maxdep');?></th>
                <th class="none"><?=lang('Input.dailymaxdep');?></th>
                <th class="none"><?=lang('Input.remark');?></th>
                <th class="none"><?=lang('Input.updatedby');?></th>
                <th><?=lang('Input.action');?></th>
                </tr>
                </thead>
                <tbody></tbody>
                </table>
                <!--- End Table --->
            </div>
        </div>
        <!--- End Deposit Crypto --->
    </div>
    <div class="tab-pane fade" id="nav-witcrypto" role="tabpanel" aria-labelledby="nav-witcrypto-tab" tabindex="0">
        <!--- Withdrawal Crypto --->
        <div class="card">
            <div class="card-body px-0">
                <!--- Filter --->
                <section class="accordion px-3 mb-3" id="accordionFilterForm">
                    <div class="accordion-item border-0 bg-transparent">
                        <nav class="text-end mb-2">
                            <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="modal" data-bs-target=".modal-newWitCryptoWallet">
                                <div class="d-flex align-items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                                    <?=lang('Nav.depcryptowallet');?>
                                </div>
                            </a>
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
                <table id="witcrytoTable" class="w-100 table table-hover">
                <thead>
                <tr>
                <th><?=lang('Input.createddate');?></th>
                <th><?=lang('Input.network');?></th>
                <th><?=lang('Input.cryptocoin');?></th>
                <th><?=lang('Input.waddr');?></th>
                <th class="none"><?=lang('Input.remark');?></th>
                <th class="none"><?=lang('Input.updatedby');?></th>
                <th><?=lang('Input.action');?></th>
                </tr>
                </thead>
                <tbody></tbody>
                </table>
                <!--- End Table --->
            </div>
        </div>
        <!--- End Withdrawal Crypto --->
    </div>
</div>

<!--- Add Deposit Bank Card --->
<section class="modal fade modal-newDepBankCard" id="modal-newDepBankCard" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-newDepBankCard" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.addbc');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation addCompDepBankCardForm','novalidate'=>'novalidate']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.bank');?></label>
                    <select class="form-select" name="bankId" id="list-banks" required></select>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.currency');?></label>
                    <select class="form-select" name="currencyCode" id="currency-list" required></select>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.accholder');?></label>
                    <input type="text" class="form-control" name="accHolder" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.accno');?></label>
                    <input type="text" class="form-control" name="accNo" required>
                </div>
                <?php if( $_ENV['disable_BsbPayId']==1 ): ?>
                <div class="mb-3">
                    <label class="form-label">BSB</label>
                    <input type="text" class="form-control" name="bsb">
                </div>
                <div class="mb-3">
                    <label class="form-label">PayID</label>
                    <input type="text" class="form-control" name="payId">
                </div>
                <?php endif; ?>
                <div class="row g-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.mindep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="0" class="form-control" name="minDeposit" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="0" class="form-control" name="maxDeposit" required>
                        </div>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.dailymaxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="0" class="form-control" name="dailyMaxDeposit" required>
                        </div>
                    </div>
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
<!--- End Add Deposit Bank Card --->

<!--- Modify Bank Card --->
<section class="modal fade modal-modifyComDepBankCard" id="modal-modifyComDepBankCard" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyComDepBankCard" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.editbc');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyCompBankCardForm','novalidate'=>'novalidate'],['bankCardId'=>'','currencyCode'=>'']);?>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.bank');?></label>
                        <input type="text" class="form-control-plaintext input-bank" readonly>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.currency');?></label>
                        <input type="text" class="form-control-plaintext input-currency" readonly>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.accholder');?></label>
                    <input type="text" class="form-control" name="accHolder" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.accno');?></label>
                    <input type="text" class="form-control" name="accNo" required>
                </div>
                <?php if( $_ENV['disable_BsbPayId']==1 ): ?>
                <div class="mb-3">
                    <label class="form-label">BSB</label>
                    <input type="text" class="form-control" name="bsb">
                </div>
                <div class="mb-3">
                    <label class="form-label">PayID</label>
                    <input type="text" class="form-control" name="payId">
                </div>
                <?php endif; ?>
                <div class="row g-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.mindep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="0" class="form-control" name="minDeposit" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="0" class="form-control" name="maxDeposit" required>
                        </div>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.dailymaxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="0" class="form-control" name="dailyMaxDeposit" required>
                        </div>
                    </div>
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
<!--- End Modify Bank Card --->

<!--- Add Withdrawal Bank Card --->
<section class="modal fade modal-newWitBankCard" id="modal-newWitBankCard" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-newWitBankCard" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.addbc');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation addCompWitBankCardForm','novalidate'=>'novalidate']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.bank');?></label>
                    <select class="form-select" name="bankId" id="list-banks2" required></select>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.currency');?></label>
                    <select class="form-select" name="currencyCode" id="currency2-list" required></select>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.accholder');?></label>
                    <input type="text" class="form-control" name="accHolder" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.accno');?></label>
                    <input type="text" class="form-control" name="accNo" required>
                </div>
                <?php if( $_ENV['disable_BsbPayId']==1 ): ?>
                <div class="mb-3">
                    <label class="form-label">BSB</label>
                    <input type="text" class="form-control" name="bsb">
                </div>
                <div class="mb-3">
                    <label class="form-label">PayID</label>
                    <input type="text" class="form-control" name="payId">
                </div>
                <?php endif; ?>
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
<!--- End Add Withdrawal Bank Card --->

<!--- Modify Withdrawal Bank Card --->
<section class="modal fade modal-modifyComWitBankCard" id="modal-modifyComWitBankCard" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyComWitBankCard" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.editbc');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyCompWitBankCardForm','novalidate'=>'novalidate'],['bankCardId'=>'','currencyCode'=>'']);?>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.bank');?></label>
                        <input type="text" class="form-control-plaintext input-bank" readonly>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.currency');?></label>
                        <input type="text" class="form-control-plaintext input-currency" readonly>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.accholder');?></label>
                    <input type="text" class="form-control" name="accHolder" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.accno');?></label>
                    <input type="text" class="form-control" name="accNo" required>
                </div>
                <?php if( $_ENV['disable_BsbPayId']==1 ): ?>
                <div class="mb-3">
                    <label class="form-label">BSB</label>
                    <input type="text" class="form-control" name="bsb">
                </div>
                <div class="mb-3">
                    <label class="form-label">PayID</label>
                    <input type="text" class="form-control" name="payId">
                </div>
                <?php endif; ?>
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
<!--- End Modify Withdrawal Bank Card --->

<!--- Modify Deposit QR --->
<section class="modal fade modal-modifyDepQR" id="modal-modifyDepQR" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyDepQR" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifydepqr');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyCompDepQrForm','novalidate'=>'novalidate'],['bankCardId'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.qr');?></label>
                    <input type="file" class="form-control" name="depQr" id="depQr">
                    <figure class="d-block mt-3 mb-0 w-50 mx-auto"><img class="w-100 rounded currentDepQr" src=""></figure>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-dark btn-icon" data-bs-dismiss="modal"><i class="fi fi-rr-cross me-1"></i><?=lang('Nav.discard');?></button>
                <button type="button" class="btn btn-light-danger btn-rmqr"><?=lang('Nav.rmqr');?></button>
                <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
            </div>
            <?=form_close();?>
        </div>
    </div>
</section>
<!--- End Modify Deposit QR --->

<!--- Add Deposit Crypto Wallet --->
<section class="modal fade modal-newDepCryptoWallet" id="modal-newDepCryptoWallet" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-newDepCryptoWallet" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.addcryptowallet');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation addCompDepCryptoWalletForm','novalidate'=>'novalidate']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.network');?></label>
                    <select class="form-select" name="networkTypes" id="networkTypes-list" required></select>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.cryptocoin');?></label>
                    <select class="form-select" name="cryptoCoin" id="cryptoCoin-list" required></select>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.waddr');?></label>
                    <textarea class="form-control" name="walletAddr"></textarea>
                </div>
                <div class="row g-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.mindep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="0" class="form-control" name="minDeposit" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="0" class="form-control" name="maxDeposit" required>
                        </div>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.dailymaxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="0" class="form-control" name="dailyMaxDeposit" required>
                        </div>
                    </div>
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
<!--- End Add Deposit Crypto Wallet --->

<!--- Modify Deposit Crypto Wallet --->
<section class="modal fade modal-modifyDepCryptoWallet" id="modal-modifyDepCryptoWallet" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyDepCryptoWallet" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.editcryptowallet');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyCompDepCryptoWalletForm','novalidate'=>'novalidate'],['bankCardId'=>'']);?>
            <div class="modal-body">
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.network');?></label>
                        <input type="text" class="form-control-plaintext" name="networkTypes" readOnly required>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.cryptocoin');?></label>
                        <input type="text" class="form-control-plaintext" name="cryptoCoin" readOnly required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.waddr');?></label>
                    <textarea class="form-control" name="walletAddr"></textarea>
                </div>
                <div class="row g-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.mindep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="0" class="form-control" name="minDeposit" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.maxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="0" class="form-control" name="maxDeposit" required>
                        </div>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.dailymaxdep');?></label>
                        <div class="input-group">
                            <span class="input-group-text"><?=$_ENV['currency'];?></span>
                            <input type="number" step="any" min="0" class="form-control" name="dailyMaxDeposit" required>
                        </div>
                    </div>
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
<!--- End Modify Deposit Crypto Wallet --->

<!--- Add Withdrawal Crypto Wallet --->
<section class="modal fade modal-newWitCryptoWallet" id="modal-newWitCryptoWallet" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-newWitCryptoWallet" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.addcryptowallet');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation addCompWitCryptoWalletForm','novalidate'=>'novalidate']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.network');?></label>
                    <select class="form-select" name="networkTypes" id="networkTypes2-list" required></select>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.cryptocoin');?></label>
                    <select class="form-select" name="cryptoCoin" id="cryptoCoin2-list" required></select>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.waddr');?></label>
                    <textarea class="form-control" name="walletAddr"></textarea>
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
<!--- End Add Withdrawal Crypto Wallet --->

<!--- Modify Withdrawal Crypto Wallet --->
<section class="modal fade modal-modifyWitCryptoWallet" id="modal-modifyWitCryptoWallet" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyWitCryptoWallet" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.editcryptowallet');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyCompWitCryptoWalletForm','novalidate'=>'novalidate'],['bankCardId'=>'']);?>
            <div class="modal-body">
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.network');?></label>
                        <input type="text" class="form-control-plaintext" name="networkTypes" readOnly required>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.cryptocoin');?></label>
                        <input type="text" class="form-control-plaintext" name="cryptoCoin" readOnly required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.waddr');?></label>
                    <textarea class="form-control" name="walletAddr"></textarea>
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
<!--- End Modify Withdrawal Crypto Wallet --->

<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('[data-page=setting] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=settingbc]').addClass('active');
    $('#setting').addClass('show');
    $('.sidebar-nav [data-page=settingbc]').addClass('active');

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

    compDepositBankCard();

    const tabDepositEvent = document.querySelector('[data-bs-target="#nav-deposit"]');
    tabDepositEvent.addEventListener('shown.bs.tab', function (event) {
        compDepositBankCard();
    });

    const tabDepositCryptoEvent = document.querySelector('[data-bs-target="#nav-depcrypto"]');
    tabDepositCryptoEvent.addEventListener('shown.bs.tab', function (event) {
        compDepositCrypto();
    });

    const tabWithdrawalEvent = document.querySelector('[data-bs-target="#nav-withdrawal"]');
    tabWithdrawalEvent.addEventListener('shown.bs.tab', function (event) {
        compWithdrawalBankCard();
    });

    const tabWithdrawalCryptoEvent = document.querySelector('[data-bs-target="#nav-witcrypto"]');
    tabWithdrawalCryptoEvent.addEventListener('shown.bs.tab', function (event) {
        compWithdrawalCrypto();
    });

    // Add Deposit Bank Card
    $('.addCompDepBankCardForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.addCompDepBankCardForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/company/new-deposit-bank-card', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => {
                        $('#depbankcardTable').DataTable().ajax.reload(null,false);
                        $('.modal-newDepBankCard').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.addCompDepBankCardForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.addCompDepBankCardForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.addCompDepBankCardForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const newDepBankCardEvent = document.getElementById('modal-newDepBankCard');
    newDepBankCardEvent.addEventListener('shown.bs.modal', event => {
        getBanks('list-banks');
    });
    newDepBankCardEvent.addEventListener('hidden.bs.modal', event => {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');

        $('.addCompDepBankCardForm #list-banks').html('');
        $('.addCompDepBankCardForm #currency-list').html('');
    });

    const selectBankCurrency = document.querySelectorAll('.addCompDepBankCardForm [name=bankId]');
    selectBankCurrency.forEach(currency => currency.addEventListener('change', () => {
        // console.log(decision.value);
        // console.log(currency.options[currency.selectedIndex].dataset.currencies);
        $('.addCompDepBankCardForm #currency-list').html('');
        getBankCurrencyInSelect(currency.options[currency.selectedIndex].dataset.currencies,'currency-list');
    }));
    // End Add Deposit Bank Card

    // Modify Bank Card
    $('.modifyCompBankCardForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyCompBankCardForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/company/deposit-bank-card/modify', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => {
                        $('#depbankcardTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifyComDepBankCard').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyCompBankCardForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyCompBankCardForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyCompBankCardForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifyComDepBankCardEvent = document.getElementById('modal-modifyComDepBankCard');
    modifyComDepBankCardEvent.addEventListener('shown.bs.modal', event => {
    });
    modifyComDepBankCardEvent.addEventListener('hidden.bs.modal', event => {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify Bank Card

    // Add Withdrawal Bank Card
    $('.addCompWitBankCardForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.addCompWitBankCardForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/company/new-withdrawal-bank-card', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => {
                        $('#withdrawbankcardTable').DataTable().ajax.reload(null,false);
                        $('.modal-newWitBankCard').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.addCompWitBankCardForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.addCompWitBankCardForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.addCompWitBankCardForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const newWitBankCardEvent = document.getElementById('modal-newWitBankCard');
    newWitBankCardEvent.addEventListener('shown.bs.modal', event => {
        getBanks('list-banks2');
    });
    newWitBankCardEvent.addEventListener('hidden.bs.modal', event => {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');

        $('.addCompWitBankCardForm #list-banks2').html('');
        $('.addCompWitBankCardForm #currency2-list').html('');
    });

    const selectWitBankCurrency = document.querySelectorAll('.addCompWitBankCardForm [name=bankId]');
    selectWitBankCurrency.forEach(currency2 => currency2.addEventListener('change', () => {
        // console.log(decision.value);
        // console.log(currency.options[currency.selectedIndex].dataset.currencies);
        $('.addCompWitBankCardForm #currency2-list').html('');
        getBankCurrencyInSelect(currency2.options[currency2.selectedIndex].dataset.currencies,'currency2-list');
    }));
    // End Add Withdrawal Bank Card

    // Modify Withdrawal Bank Card
    $('.modifyCompWitBankCardForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyCompWitBankCardForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/company/withdrawal-bank-card/modify', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => {
                        $('#withdrawbankcardTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifyComWitBankCard').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyCompWitBankCardForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyCompWitBankCardForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyCompWitBankCardForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifyComWitBankCardEvent = document.getElementById('modal-modifyComWitBankCard');
    modifyComWitBankCardEvent.addEventListener('shown.bs.modal', event => {
    });
    modifyComWitBankCardEvent.addEventListener('hidden.bs.modal', event => {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify Withdrawal Bank Card

    // Modify Deposit QR
    $('.modifyCompDepQrForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyCompDepQrForm [type=submit]').prop('disabled', true);

            let timestamp = Math.floor(Date.now() / 1000);
            const userstamp = '<?=isset($_SESSION['username'])?$_SESSION['username']:'';?>';

            const imgSourceEn = $('.modifyCompDepQrForm [name=depQr]')[0].files[0];

            let imgEn,extEn,filenameEn;
            if( imgSourceEn )
            {
                imgEn = $('.modifyCompDepQrForm [name=depQr]')[0].files[0]['name'];
                extEn = imgEn.substr( (imgEn.lastIndexOf('.') +1) );
                filenameEn = userstamp + 'En' + timestamp + '.' + extEn;
            } else {
                filenameEn = '';
            }

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
                params['depQr'] = filenameEn;
            });

            var fd = new FormData();
            fd.append('_method', 'PUT');
            fd.append('id', params.bankCardId);
            if( imgSourceEn ) { fd.append('qr', imgSourceEn, params.depQr); }

            $.ajax({
                type: 'POST',
                url: '<?=$_ENV['uploadUrl'];?>/api/admin/financial/bank/fund-account', 
                data: fd,
                contentType: false,
                enctype: 'multipart/form-data',
                processData: false,
                cache: false,
                headers: {
                    // "Accept": "application/json",
                    // "Content-Type": "application/json",
                    "Authorization": "Bearer"+" <?=$_SESSION['token'];?>"
                },
                success: function (data, status) {
                    // const obj = JSON.parse(data);
                    const obj = data;
                    if( obj.code==0 )
                    {
                        swal.close();
                        $('.modal-modifyDepQR').modal('hide');
                        $('#depbankcardTable').DataTable().ajax.reload(null,false);
                        toastMsg(obj.message,obj.code);
                    } else if( obj.code==6 || obj.code==7 ) {
                        userLogOut();
                    } else {
                        // swal.close();
                        toastMsg(obj.message,obj.code);
                    }
                },
                error: function(err){
                    console.log(err);
                },
                beforeSend: function() {}
            }).done(function() {
                $('form').removeClass('was-validated');
                $('form').trigger('reset');
                $('.modifyCompDepQrForm [type=submit]').prop('disabled', false);
            });
        }
    });

    const modifyDepQREvent = document.getElementById('modal-modifyDepQR');
    modifyDepQREvent.addEventListener('shown.bs.modal', event => {
    });
    modifyDepQREvent.addEventListener('hidden.bs.modal', event => {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
        $(".modifyCompDepQrForm .currentDepQr").attr("src",'');
        $(".modifyCompDepQrForm .btn-rmqr").removeAttr("onclick");
    });
    // End Modify Deposit QR

    // Network Coins
    const selectNetwork = document.querySelectorAll('.addCompDepCryptoWalletForm [name=networkTypes]');
    selectNetwork.forEach(network => network.addEventListener('change', () => {
        // console.log(decision.value);
        $('.addCompDepCryptoWalletForm #cryptoCoin-list').html('');
        getCryptoCoinInSelect(network.value,'cryptoCoin-list');
    }));

    const selectNetwork2 = document.querySelectorAll('.addCompWitCryptoWalletForm [name=networkTypes]');
    selectNetwork2.forEach(network => network.addEventListener('change', () => {
        // console.log(decision.value);
        $('.addCompWitCryptoWalletForm #cryptoCoin2-list').html('');
        getCryptoCoinInSelect(network.value,'cryptoCoin2-list');
    }));
    // End Network Coins

    // Add Deposit Crypto Wallet
    $('.addCompDepCryptoWalletForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.addCompDepCryptoWalletForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/company/new-deposit-crypto-wallet', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => {
                        $('#depcrytoTable').DataTable().ajax.reload(null,false);
                        $('.modal-newDepCryptoWallet').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.addCompDepCryptoWalletForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.addCompDepCryptoWalletForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.addCompDepCryptoWalletForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const newDepCryptoWalletEvent = document.getElementById('modal-newDepCryptoWallet');
    newDepCryptoWalletEvent.addEventListener('shown.bs.modal', event => {
        getNetworkCoinsInSelect('networkTypes-list');
    });
    newDepCryptoWalletEvent.addEventListener('hidden.bs.modal', event => {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');

        $('.addCompDepCryptoWalletForm #networkTypes-list').html('');
        $('.addCompDepCryptoWalletForm #cryptoCoin-list').html('');
    });
    // End Add Deposit Crypto Wallet

    // Modify Deposit Crypto Wallet
    $('.modifyCompDepCryptoWalletForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyCompDepCryptoWalletForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/company/deposit-crypto-wallet/modify', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => {
                        $('#depcrytoTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifyDepCryptoWallet').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyCompDepCryptoWalletForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyCompDepCryptoWalletForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyCompDepCryptoWalletForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifyDepCryptoWalletEvent = document.getElementById('modal-modifyDepCryptoWallet');
    modifyDepCryptoWalletEvent.addEventListener('shown.bs.modal', event => {
        // getNetworkCoinsInSelect('networkTypes-list');
    });
    modifyDepCryptoWalletEvent.addEventListener('hidden.bs.modal', event => {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify Deposit Crypto Wallet

    // Add Withdrawal Crypto Wallet
    $('.addCompWitCryptoWalletForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.addCompWitCryptoWalletForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/company/new-withdrawal-crypto-wallet', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => {
                        $('#witcrytoTable').DataTable().ajax.reload(null,false);
                        $('.modal-newWitCryptoWallet').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.addCompWitCryptoWalletForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.addCompWitCryptoWalletForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.addCompWitCryptoWalletForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const newWitCryptoWalletEvent = document.getElementById('modal-newWitCryptoWallet');
    newWitCryptoWalletEvent.addEventListener('shown.bs.modal', event => {
        getNetworkCoinsInSelect('networkTypes2-list');
    });
    newWitCryptoWalletEvent.addEventListener('hidden.bs.modal', event => {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');

        $('.addCompWitCryptoWalletForm #networkTypes2-list').html('');
        $('.addCompWitCryptoWalletForm #cryptoCoin2-list').html('');
    });
    // End Add Withdrawal Crypto Wallet

    // Modify Withdrawal Crypto Wallet
    $('.modifyCompWitCryptoWalletForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyCompWitCryptoWalletForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/company/withdrawal-crypto-wallet/modify', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => {
                        $('#witcrytoTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifyWitCryptoWallet').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyCompWitCryptoWalletForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyCompWitCryptoWalletForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyCompWitCryptoWalletForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifyWitCryptoWalletEvent = document.getElementById('modal-modifyWitCryptoWallet');
    modifyWitCryptoWalletEvent.addEventListener('shown.bs.modal', event => {
        // getNetworkCoinsInSelect('networkTypes-list');
    });
    modifyWitCryptoWalletEvent.addEventListener('hidden.bs.modal', event => {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify Withdrawal Crypto Wallet
});

async function compWithdrawalCrypto()
{
    var pageindex = 1, debug = false;
    const witcrytoTable = $('#witcrytoTable').DataTable({
        dom: "<'d-block'<''tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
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

            const status = $('#nav-witcrypto .filterForm [name=status] option:selected').val();
            
            var payload = JSON.stringify({
                pageindex: pageindex,
                rowperpage: data.length,
                status: status
            });

            $.ajax({
                url: '/company/list-withdrawal-crypto-wallet',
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
        //     aTargets: [4,5,6],
        //     render: function ( data, type, row ) {
        //         return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
        //     }
        // }]
    });

    $('#nav-witcrypto .filterForm').off().on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            witcrytoTable.draw();
        }
    });
}

async function compDepositCrypto()
{
    var pageindex = 1, debug = false;
    const depcrytoTable = $('#depcrytoTable').DataTable({
        dom: "<'d-block'<''tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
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

            const status = $('#nav-depcrypto .filterForm [name=status] option:selected').val();
            
            var payload = JSON.stringify({
                pageindex: pageindex,
                rowperpage: data.length,
                status: status
            });

            $.ajax({
                url: '/company/list-deposit-crypto-wallet',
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
        aoColumnDefs: [{
            aTargets: [4,5,6],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            }
        }]
    });

    $('#nav-depcrypto .filterForm').off().on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            depcrytoTable.draw();
        }
    });
}

async function compWithdrawalBankCard()
{
    var pageindex = 1, debug = false;
    const withdrawbankcardTable = $('#withdrawbankcardTable').DataTable({
        dom: "<'d-block'<''tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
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

            const status = $('#nav-withdrawal .filterForm [name=status] option:selected').val();
            
            var payload = JSON.stringify({
                pageindex: pageindex,
                rowperpage: data.length,
                status: status
            });

            $.ajax({
                url: '/company/list-withdrawal-bank-card',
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

    $('#nav-withdrawal .filterForm').off().on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            withdrawbankcardTable.draw();
        }
    });
}

async function compDepositBankCard()
{
    var pageindex = 1, debug = false;
    const depbankcardTable = $('#depbankcardTable').DataTable({
        dom: "<'d-block'<''tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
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

            const status = $('#nav-deposit .filterForm [name=status] option:selected').val();
            
            var payload = JSON.stringify({
                pageindex: pageindex,
                rowperpage: data.length,
                status: status
            });

            $.ajax({
                url: '/company/list-deposit-bank-card',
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
        aoColumnDefs: [{
            aTargets: [6,7,8],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            }
        }]
    });

    $('#nav-deposit .filterForm').off().on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            depbankcardTable.draw();
        }
    });
}

function removeDepQr(params)
{
    generalLoading();

    $.post('/company/deposit-bank-card/remove-qr', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.fire("", obj.message, "success").then(() => { 
                $('#depbankcardTable').DataTable().ajax.reload(null,false);
                $('.modal-modifyDepQR').modal('hide');
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            toastMsg(obj.message,obj.code);
        }
    })
    .done(function() {
    })
    .fail(function() {
        toastMsg('Please try again later','-1');
    });
}

function preRemoveDepQr(bankCardId)
{
    var params = {};
        params['bankCardId'] = bankCardId;
        params['delQr'] = true;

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
            removeDepQr(params);
        }
    });
}

function modifyDepQr(bankCardId)
{
    generalLoading();
    
    var params = {};
        params['bankCardId'] = bankCardId;

    $.post('/company/get-deposit-bank-card', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifyDepQR').modal('toggle');
            $('.modifyCompDepQrForm [name="bankCardId"]').val(bankCardId);

            $(".modifyCompDepQrForm .currentDepQr").attr("src",obj.data.qr);
            $(".modifyCompDepQrForm .btn-rmqr").attr("onclick",'preRemoveDepQr("'+bankCardId+'");');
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

function changeCompWitCryptoWalletStatus(bankCardId,type,cryptoCoin,status)
{
    generalLoading();
    
    var params = {};
        params['type'] = type;
        params['currencyCode'] = cryptoCoin;
        params['bankCardId'] = bankCardId;
        params['status'] = status;

    $.post('/company/withdrawal-crypto-wallet/modify-status', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            toastMsg(obj.message,obj.code);
            $('#witcrytoTable').DataTable().ajax.reload(null,false);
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

function changeCompWitBcStatus(bankCardId,type,status)
{
    generalLoading();
    
    var params = {};
        params['bankCardId'] = bankCardId;
        params['type'] = type;
        params['status'] = status;

    $.post('/company/withdrawal-bank-card/modify-status', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            toastMsg(obj.message,obj.code);
            $('#withdrawbankcardTable').DataTable().ajax.reload(null,false);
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

function changeCompCryptoWalletStatus(bankCardId,type,cryptoCoin,status)
{
    generalLoading();
    
    var params = {};
        params['type'] = type;
        params['currencyCode'] = cryptoCoin;
        params['bankCardId'] = bankCardId;
        params['status'] = status;

    $.post('/company/deposit-bank-card/modify-status', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            toastMsg(obj.message,obj.code);
            $('#depcrytoTable').DataTable().ajax.reload(null,false);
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

function getCompWitCrypto(bankCardId)
{
    generalLoading();
    
    var params = {};
        params['bankCardId'] = bankCardId;

    $.post('/company/get-withdrawal-bank-card', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifyWitCryptoWallet').modal('toggle');
            $('.modifyCompWitCryptoWalletForm [name="bankCardId"]').val(bankCardId);

            $('.modifyCompWitCryptoWalletForm [name="networkTypes"]').val(obj.data.network);
            $('.modifyCompWitCryptoWalletForm [name="cryptoCoin"]').val(obj.data.coin);
            $('.modifyCompWitCryptoWalletForm [name="walletAddr"]').val(obj.data.address);
            $('.modifyCompWitCryptoWalletForm [name=remark]').val(obj.data.remark);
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

function getCompDepCrypto(bankCardId)
{
    generalLoading();
    
    var params = {};
        params['bankCardId'] = bankCardId;

    $.post('/company/get-deposit-bank-card', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifyDepCryptoWallet').modal('toggle');
            $('.modifyCompDepCryptoWalletForm [name="bankCardId"]').val(bankCardId);

            $('.modifyCompDepCryptoWalletForm [name="networkTypes"]').val(obj.data.network);
            $('.modifyCompDepCryptoWalletForm [name="cryptoCoin"]').val(obj.data.coin);
            $('.modifyCompDepCryptoWalletForm [name="walletAddr"]').val(obj.data.address);
            $('.modifyCompDepCryptoWalletForm [name=remark]').val(obj.data.remark);

            $('.modifyCompDepCryptoWalletForm [name=minDeposit]').val(parseFloat(obj.data.min_deposit).toFixed(2));
            $('.modifyCompDepCryptoWalletForm [name=maxDeposit]').val(parseFloat(obj.data.max_deposit).toFixed(2));
            $('.modifyCompDepCryptoWalletForm [name=dailyMaxDeposit]').val(parseFloat(obj.data.daily_max_deposit).toFixed(2));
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

function getCompWitBankCard(bankCardId)
{
    generalLoading();
    
    var params = {};
        params['bankCardId'] = bankCardId;

    $.post('/company/get-withdrawal-bank-card', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifyComWitBankCard').modal('toggle');
            $('.modifyCompWitBankCardForm [name="bankCardId"]').val(bankCardId);
            $('.modifyCompWitBankCardForm [name="currencyCode"]').val(obj.data.currency);

            $('.modifyCompWitBankCardForm .input-bank').val(obj.data.bank.name);
            $('.modifyCompWitBankCardForm .input-currency').val(obj.data.currency);
            $('.modifyCompWitBankCardForm [name=accHolder]').val(obj.data.acc_name);
            $('.modifyCompWitBankCardForm [name=accNo]').val(obj.data.acc_no);
            $('.modifyCompWitBankCardForm [name=bsb]').val(obj.data.bsb);
            $('.modifyCompWitBankCardForm [name=payId]').val(obj.data.pay_id);
            $('.modifyCompWitBankCardForm [name=remark]').val(obj.data.remark);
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

function changeCompBcStatus(bankCardId,type,currencyCode,status)
{
    generalLoading();
    
    var params = {};
        params['type'] = type;
        params['currencyCode'] = currencyCode;
        params['bankCardId'] = bankCardId;
        params['status'] = status;

    $.post('/company/deposit-bank-card/modify-status', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            toastMsg(obj.message,obj.code);
            $('#depbankcardTable').DataTable().ajax.reload(null,false);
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

function getCompDepBankCard(bankCardId)
{
    generalLoading();
    
    var params = {};
        params['bankCardId'] = bankCardId;

    $.post('/company/get-deposit-bank-card', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifyComDepBankCard').modal('toggle');
            $('.modifyCompBankCardForm [name="bankCardId"]').val(bankCardId);
            $('.modifyCompBankCardForm [name="currencyCode"]').val(obj.data.currency);

            $('.modifyCompBankCardForm .input-bank').val(obj.data.bank.name);
            $('.modifyCompBankCardForm .input-currency').val(obj.data.currency);
            $('.modifyCompBankCardForm [name=accHolder]').val(obj.data.acc_name);
            $('.modifyCompBankCardForm [name=accNo]').val(obj.data.acc_no);
            $('.modifyCompBankCardForm [name=bsb]').val(obj.data.bsb);
            $('.modifyCompBankCardForm [name=payId]').val(obj.data.pay_id);
            $('.modifyCompBankCardForm [name=remark]').val(obj.data.remark);

            $('.modifyCompBankCardForm [name=minDeposit]').val(parseFloat(obj.data.min_deposit).toFixed(2));
            $('.modifyCompBankCardForm [name=maxDeposit]').val(parseFloat(obj.data.max_deposit).toFixed(2));
            $('.modifyCompBankCardForm [name=dailyMaxDeposit]').val(parseFloat(obj.data.daily_max_deposit).toFixed(2));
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