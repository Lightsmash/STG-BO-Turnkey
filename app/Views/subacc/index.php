<h2 class="pageTitle"><?=$pageTitle;?></h2>

<div class="card">
    <div class="card-body px-0">
        <!--- Navigation --->
        <nav class="text-end px-3 mb-3">
            <a class="text-decoration-none btn btn-light-dark rounded" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target=".modal-addSubAcc">
                <div class="d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                    <?=lang('Nav.subacc');?>
                </div>
            </a>
        </nav>
        <!--- End Navigation --->

        <!--- Table --->
        <table id="userTable" class="w-100 table table-hover">
        <thead>
        <tr>
        <th><?=lang('Input.createddate');?></th>
        <th><?=lang('Input.username');?></th>
        <th><?=lang('Input.remark');?></th>
        <th><?=lang('Input.action');?></th>
        </tr>
        </thead>
        <tbody></tbody>
        </table>
        <!--- End Table --->
    </div>
</div>

<!--- Add SubAccount --->
<section class="modal fade modal-addSubAcc" id="modal-addSubAcc" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-addSubAcc" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.addsubacc');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation addSubAccForm','novalidate'=>'novalidate']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.username');?></label>
                    <input type="text" class="form-control" pattern="^[a-zA-Z0-9]{6,12}$" name="username" required>
                    <small class="form-text"><?=lang('Validation.username',[6]);?></small>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.newpass');?></label>
                    <div class="position-relative">
                        <a href="javascript:void(0);" class="text-decoration-none showhide showhide-subacc2" onclick="showHidePass('newPassSubAcc2','showhide-subacc2')"><i class="fi fi-rr-eye"></i></a>
                        <input type="password" class="form-control" pattern="^[a-zA-Z0-9]{6,}$" name="newPassSubAcc" id="newPassSubAcc2" required>
                    </div>
                    <small class="form-text"><?=lang('Validation.password',[6]);?></small>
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
<!--- End Add SubAccount --->

<!--- Modify SubAccount --->
<section class="modal fade modal-modifySubAcc" id="modal-modifySubAcc" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifySubAcc" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifysubacc');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifySubAccForm','novalidate'=>'novalidate'],['subAccId'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.username');?></label>
                    <input type="text" class="form-control input-username" readOnly>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.newpass');?></label>
                    <div class="position-relative">
                        <a href="javascript:void(0);" class="text-decoration-none showhide showhide-subacc" onclick="showHidePass('newPassSubAcc','showhide-subacc')"><i class="fi fi-rr-eye"></i></a>
                        <input type="password" class="form-control" pattern="^[a-zA-Z0-9]{6,}$" name="newPassSubAcc" id="newPassSubAcc">
                    </div>
                    <small class="form-text"><?=lang('Validation.password',[6]);?></small>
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
<!--- End Modify SubAccount --->

<!--- Edit SubAccount Permission --->
<section class="modal fade modal-editSubAccPermission" id="modal-editSubAccPermission" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-editSubAccPermission" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.editpermission');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation editSubAccPermissionForm','novalidate'=>'novalidate'],['subAccId'=>'','role'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label d-block fw-semibold"><?=lang('Label.pfprofit');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="pf-settlement" name="pfSettlement" value="1">
                        <label class="form-check-label" for="pf-settlement"><?=lang('Nav.settlement');?></label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label d-block fw-semibold"><?=lang('Nav.Users');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="user-memberGroup" name="userMemberGroup" value="1">
                        <label class="form-check-label" for="user-memberGroup"><?=lang('Nav.membergroup');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="user-agent" name="userAgent" value="1">
                        <label class="form-check-label" for="user-agent"><?=lang('Nav.agent');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="user-member" name="userMember" value="1">
                        <label class="form-check-label" for="user-member"><?=lang('Nav.member');?></label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label d-block fw-semibold"><?=lang('Nav.gprovider');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="gp-gprovider" name="gpProvider" value="1">
                        <label class="form-check-label" for="gp-gprovider"><?=lang('Nav.gprovider');?></label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label d-block fw-semibold"><?=lang('Nav.promo');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="promo-allpromo" name="promoList" value="1">
                        <label class="form-check-label" for="promo-allpromo"><?=lang('Nav.allpromo');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="promo-promocate" name="promoCate" value="1">
                        <label class="form-check-label" for="promo-promocate"><?=lang('Nav.promocate');?></label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label d-block fw-semibold"><?=lang('Nav.commission');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="comm-settings" name="commSettings" value="1">
                        <label class="form-check-label" for="comm-settings"><?=lang('Nav.commsettings');?></label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label d-block fw-semibold"><?=lang('Nav.riskcontrol');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="risk-withdrawal" name="riskWithdrawal" value="1">
                        <label class="form-check-label" for="risk-withdrawal"><?=lang('Nav.withdrawcontrol');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="risk-banip" name="riskBanip" value="1">
                        <label class="form-check-label" for="risk-banip"><?=lang('Nav.banip');?></label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label d-block fw-semibold"><?=lang('Label.payment');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="payment-pending" name="paymentPending" value="1">
                        <label class="form-check-label" for="payment-pending"><?=lang('Nav.pendingtrans');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="payment-history" name="paymentHistory" value="1">
                        <label class="form-check-label" for="payment-history"><?=lang('Nav.tranxhistory');?></label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label d-block fw-semibold"><?=lang('Nav.reports');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="report-winlose" name="reportWinlose" value="1">
                        <label class="form-check-label" for="report-winlose"><?=lang('Nav.winlosereport');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="report-gameSummary" name="reportGameSummary" value="1">
                        <label class="form-check-label" for="report-gameSummary"><?=lang('Nav.gamesummary');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="report-agComm" name="reportAgComm" value="1">
                        <label class="form-check-label" for="report-agComm"><?=lang('Nav.agcommreport');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="report-agCommExp" name="reportAgCommExp" value="1">
                        <label class="form-check-label" for="report-agCommExp"><?=lang('Nav.agcommexpreport');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="report-affiliate" name="reportAffiliate" value="1">
                        <label class="form-check-label" for="report-affiliate"><?=lang('Nav.affreport');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="report-lossRebate" name="reportLossRebate" value="1">
                        <label class="form-check-label" for="report-lossRebate"><?=lang('Nav.reportlb');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="report-selfLossRebate" name="reportSelfLossRebate" value="1">
                        <label class="form-check-label" for="report-selfLossRebate"><?=lang('Nav.reportselflb');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="report-fortuneWheel" name="reportFortuneWheel" value="1">
                        <label class="form-check-label" for="report-fortuneWheel"><?=lang('Nav.reportfw');?></label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label d-block fw-semibold"><?=lang('Nav.setting');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="setting-bankCard" name="settingBankCard" value="1">
                        <label class="form-check-label" for="setting-bankCard"><?=lang('Nav.settingbc');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="setting-payGateway" name="settingPaymentGateway" value="1">
                        <label class="form-check-label" for="setting-payGateway"><?=lang('Nav.settingpg');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="setting-banner" name="settingBanner" value="1">
                        <label class="form-check-label" for="setting-banner"><?=lang('Nav.settingbanner');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="setting-bank" name="settingBank" value="1">
                        <label class="form-check-label" for="setting-bank"><?=lang('Nav.settingbank');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="setting-currency" name="settingCurrency" value="1">
                        <label class="form-check-label" for="setting-currency"><?=lang('Nav.settingcurrency');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="setting-seo" name="settingSeo" value="1">
                        <label class="form-check-label" for="setting-seo"><?=lang('Nav.settingseo');?></label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label d-block fw-semibold"><?=lang('Nav.otpmanagement');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="otp-list" name="otpList" value="1">
                        <label class="form-check-label" for="otp-list"><?=lang('Nav.otpchecklist');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="setting-otpLimit" name="settingOtpLimit" value="1">
                        <label class="form-check-label" for="setting-otpLimit"><?=lang('Nav.settingotplimit');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="setting-sms" name="settingSms" value="1">
                        <label class="form-check-label" for="setting-sms">SMS</label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label d-block fw-semibold"><?=lang('Nav.support');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="support-list" name="support" value="1">
                        <label class="form-check-label" for="support-list"><?=lang('Nav.support');?></label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label d-block fw-semibold"><?=lang('Nav.announcement');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="annc-list" name="anncList" value="1">
                        <label class="form-check-label" for="annc-list"><?=lang('Nav.announcement');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="anncs-addNew" name="addAnnc" value="1">
                        <label class="form-check-label" for="anncs-addNew"><?=lang('Nav.addannc');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="anncs-modify" name="editAnnc" value="1">
                        <label class="form-check-label" for="anncs-modify"><?=lang('Label.editannc');?></label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label d-block fw-semibold"><?=lang('Nav.faq');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="faq-list" name="faq" value="1">
                        <label class="form-check-label" for="faq-list"><?=lang('Nav.faq');?></label>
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
<!--- End Edit SubAccount Permission --->

<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('.sidebar .sidebar-link[data-page=subacc]').addClass('active');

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

    var pageindex = 1, debug = false;
    const userTable = $('#userTable').DataTable({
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
        pageLength: 20,
        ajax: function(data, callback, settings) {
            if (settings._iRecordsTotal == 0) {
                pageindex = 1;
            } else {
                var pageindex = settings._iDisplayStart/settings._iDisplayLength + 1;
            }

            const parent = $('.filterForm [name=parent]').val();
            // const roleMode = $('.filterForm [name=roleMode] option:selected').val();
            const username = $('.filterForm [name=username]').val();
            const status = $('.filterForm [name=status] option:selected').val();
            const mobileNo = $('.filterForm [name=mobileNo]').val();
            
            var payload = JSON.stringify({
                pageindex: pageindex,
                rowperpage: data.length,
                parent: parent,
                // roleMode: roleMode,
                username: username,
                status: status,
                mobileNo: mobileNo
            });

            $.ajax({
                url: '/list-sub-account-pagination',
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
        //     aTargets: [3],
        //     render: function ( data, type, row ) {
        //         return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
        //     }
        // }]
    });

    // Add SubAccount
    $('.addSubAccForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.addSubAccForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/add-sub-account', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#userTable').DataTable().ajax.reload(null,false);
                        $('.modal-addSubAcc').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.addSubAccForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.addSubAccForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.addSubAccForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const addSubAccEvent = document.getElementById('modal-addSubAcc');
    addSubAccEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Add SubAccount

    // Modify SubAccount
    $('.modifySubAccForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifySubAccForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/sub-account/modify-profile', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    $('.modal-modifySubAcc').modal('hide');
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
                $('.modifySubAccForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.modifySubAccForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });

    const modifySubAccEvent = document.getElementById('modal-modifySubAcc');
    modifySubAccEvent.addEventListener('shown.bs.modal', event => {
    });
    modifySubAccEvent.addEventListener('hidden.bs.modal', event => {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify SubAccount

    // Modify Permission
    $('.editSubAccPermissionForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.editSubAccPermissionForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/user/modify-permission', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    $('.modal-editSubAccPermission').modal('hide');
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
                $('.editSubAccPermissionForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.editSubAccPermissionForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });

    const editSubAccPermissionEvent = document.getElementById('modal-editSubAccPermission');
    editSubAccPermissionEvent.addEventListener('shown.bs.modal', event => {
    });
    editSubAccPermissionEvent.addEventListener('hidden.bs.modal', event => {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify Permission
});

function changeSubAccStatus(subAccId,username,status)
{
    generalLoading();
    
    var params = {};
        params['subAccId'] = subAccId;
        params['username'] = username;
        params['status'] = status;

    $.post('/sub-account/update-status', {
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

function getSubAccPermission(subAccId,role)
{
    generalLoading();

    var params = {};
        params['subAccId'] = subAccId;

    $.post('/get-subacc', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-editSubAccPermission').modal('toggle');
            $('.editSubAccPermissionForm [name=subAccId]').val(subAccId);
            $('.editSubAccPermissionForm [name=role]').val(role);
            
            // $('.editSubAccPermissionForm [name=role]').val(role);
            obj.data.permissions.profit_sharing.pf_settlement ? $('.editSubAccPermissionForm [name="pfSettlement"]').prop("checked", true) : $('.editSubAccPermissionForm [name="pfSettlement"]').prop("checked", false);
            
            obj.data.permissions.user.agent ? $('.editSubAccPermissionForm [name="userAgent"]#user-agent').prop("checked", true) : $('.editSubAccPermissionForm [name="userAgent"]#user-agent').prop("checked", false);
            obj.data.permissions.user.member ? $('.editSubAccPermissionForm [name="userMember"]#user-member').prop("checked", true) : $('.editSubAccPermissionForm [name="userMember"]#user-member').prop("checked", false);
            obj.data.permissions.user.member_group ? $('.editSubAccPermissionForm [name="userMemberGroup"]#user-memberGroup').prop("checked", true) : $('.editSubAccPermissionForm [name="userMemberGroup"]#user-memberGroup').prop("checked", false);

            obj.data.permissions.game_provider.game_provider ? $('.editSubAccPermissionForm [name="gpProvider"]#gp-gprovider').prop("checked", true) : $('.editSubAccPermissionForm [name="gpProvider"]#gp-gprovider').prop("checked", false);

            obj.data.permissions.promotion.promo_list ? $('.editSubAccPermissionForm [name="promoList"]#promo-allpromo').prop("checked", true) : $('.editSubAccPermissionForm [name="promoList"]#promo-allpromo').prop("checked", false);
            obj.data.permissions.promotion.promo_category ? $('.editSubAccPermissionForm [name="promoCate"]#promo-promocate').prop("checked", true) : $('.editSubAccPermissionForm [name="promoCate"]#promo-promocate').prop("checked", false);

            obj.data.permissions.commission.comm_settings ? $('.editSubAccPermissionForm [name="commSettings"]#comm-settings').prop("checked", true) : $('.editSubAccPermissionForm [name="commSettings"]#comm-settings').prop("checked", false);

            obj.data.permissions.risk_control.risk_withdrawal ? $('.editSubAccPermissionForm [name="riskWithdrawal"]#risk-withdrawal').prop("checked", true) : $('.editSubAccPermissionForm [name="riskWithdrawal"]#risk-withdrawal').prop("checked", false);
            obj.data.permissions.risk_control.risk_banned_ip ? $('.editSubAccPermissionForm [name="riskBanip"]#risk-banip').prop("checked", true) : $('.editSubAccPermissionForm [name="riskBanip"]#risk-banip').prop("checked", false);

            obj.data.permissions.payment.payment_pending ? $('.editSubAccPermissionForm [name="paymentPending"]#payment-pending').prop("checked", true) : $('.editSubAccPermissionForm [name="paymentPending"]#payment-pending').prop("checked", false);
            obj.data.permissions.payment.payment_history ? $('.editSubAccPermissionForm [name="paymentHistory"]#payment-history').prop("checked", true) : $('.editSubAccPermissionForm [name="paymentHistory"]#payment-history').prop("checked", false);

            obj.data.permissions.report.winlose_report ? $('.editSubAccPermissionForm [name="reportWinlose"]#report-winlose').prop("checked", true) : $('.editSubAccPermissionForm [name="reportWinlose"]#report-winlose').prop("checked", false);
            obj.data.permissions.report.game_summary ? $('.editSubAccPermissionForm [name="reportGameSummary"]#report-gameSummary').prop("checked", true) : $('.editSubAccPermissionForm [name="reportGameSummary"]#report-gameSummary').prop("checked", false);
            obj.data.permissions.report.agent_comm ? $('.editSubAccPermissionForm [name="reportAgComm"]#report-agComm').prop("checked", true) : $('.editSubAccPermissionForm [name="reportAgComm"]#report-agComm').prop("checked", false);
            obj.data.permissions.report.agent_comm_expenses ? $('.editSubAccPermissionForm [name="reportAgCommExp"]#report-agCommExp').prop("checked", true) : $('.editSubAccPermissionForm [name="reportAgCommExp"]#report-agCommExp').prop("checked", false);
            obj.data.permissions.report.affiliate_report ? $('.editSubAccPermissionForm [name="reportAffiliate"]#report-affiliate').prop("checked", true) : $('.editSubAccPermissionForm [name="reportAffiliate"]#report-affiliate').prop("checked", false);
            obj.data.permissions.report.loss_rebate_report ? $('.editSubAccPermissionForm [name="reportLossRebate"]#report-lossRebate').prop("checked", true) : $('.editSubAccPermissionForm [name="reportLossRebate"]#report-lossRebate').prop("checked", false);
            obj.data.permissions.report.self_loss_rebate_report ? $('.editSubAccPermissionForm [name="reportSelfLossRebate"]#report-selfLossRebate').prop("checked", true) : $('.editSubAccPermissionForm [name="reportSelfLossRebate"]#report-selfLossRebate').prop("checked", false);
            obj.data.permissions.report.fortune_wheel_report ? $('.editSubAccPermissionForm [name="reportFortuneWheel"]#report-fortuneWheel').prop("checked", true) : $('.editSubAccPermissionForm [name="reportFortuneWheel"]#report-fortuneWheel').prop("checked", false);

            obj.data.permissions.settings.bank_card ? $('.editSubAccPermissionForm [name="settingBankCard"]#setting-bankCard').prop("checked", true) : $('.editSubAccPermissionForm [name="settingBankCard"]#setting-bankCard').prop("checked", false);
            obj.data.permissions.settings.payment_gateway ? $('.editSubAccPermissionForm [name="settingPaymentGateway"]#setting-payGateway').prop("checked", true) : $('.editSubAccPermissionForm [name="settingPaymentGateway"]#setting-payGateway').prop("checked", false);
            obj.data.permissions.settings.banner ? $('.editSubAccPermissionForm [name="settingBanner"]#setting-banner').prop("checked", true) : $('.editSubAccPermissionForm [name="settingBanner"]#setting-banner').prop("checked", false);
            obj.data.permissions.settings.bank ? $('.editSubAccPermissionForm [name="settingBank"]#setting-bank').prop("checked", true) : $('.editSubAccPermissionForm [name="settingBank"]#setting-bank').prop("checked", false);
            obj.data.permissions.settings.currency ? $('.editSubAccPermissionForm [name="settingCurrency"]#setting-currency').prop("checked", true) : $('.editSubAccPermissionForm [name="settingCurrency"]#setting-currency').prop("checked", false);
            obj.data.permissions.settings.seo ? $('.editSubAccPermissionForm [name="settingSeo"]#setting-seo').prop("checked", true) : $('.editSubAccPermissionForm [name="settingSeo"]#setting-seo').prop("checked", false);

            obj.data.permissions.otp.otp_list ? $('.editSubAccPermissionForm [name="otpList"]#otp-list').prop("checked", true) : $('.editSubAccPermissionForm [name="otpList"]#otp-list').prop("checked", false);
            obj.data.permissions.otp.otp_limit ? $('.editSubAccPermissionForm [name="settingOtpLimit"]#setting-otpLimit').prop("checked", true) : $('.editSubAccPermissionForm [name="settingOtpLimit"]#setting-otpLimit').prop("checked", false);
            obj.data.permissions.otp.sms ? $('.editSubAccPermissionForm [name="settingSms"]#setting-sms').prop("checked", true) : $('.editSubAccPermissionForm [name="settingSms"]#setting-sms').prop("checked", false);

            obj.data.permissions.support.support ? $('.editSubAccPermissionForm [name="support"]#support-list').prop("checked", true) : $('.editSubAccPermissionForm [name="support"]#support-list').prop("checked", false);

            obj.data.permissions.announcement.announcement_list ? $('.editSubAccPermissionForm [name="anncList"]#annc-list').prop("checked", true) : $('.editSubAccPermissionForm [name="anncList"]#annc-list').prop("checked", false);
            obj.data.permissions.announcement.add_announcement ? $('.editSubAccPermissionForm [name="addAnnc"]#anncs-addNew').prop("checked", true) : $('.editSubAccPermissionForm [name="addAnnc"]#anncs-addNew').prop("checked", false);
            obj.data.permissions.announcement.edit_announcement ? $('.editSubAccPermissionForm [name="editAnnc"]#anncs-modify').prop("checked", true) : $('.editSubAccPermissionForm [name="editAnnc"]#anncs-modify').prop("checked", false);

            obj.data.permissions.faq.faq ? $('.editSubAccPermissionForm [name="faq"]#faq-list').prop("checked", true) : $('.editSubAccPermissionForm [name="faq"]#faq-list').prop("checked", false);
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

function getSubAcc(subAccId)
{
    generalLoading();
    
    var params = {};
        params['subAccId'] = subAccId;

    $.post('/get-subacc', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifySubAcc').modal('toggle');
            $('.modifySubAccForm [name=subAccId]').val(subAccId);

            $('.modal-modifySubAcc .input-username').val(obj.data.username);
            $('.modal-modifySubAcc [name=remark]').val(obj.data.remark);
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