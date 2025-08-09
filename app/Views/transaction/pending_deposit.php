<h2 class="pageTitle"><?=$pageTitle;?></h2>

<div class="card">
    <div class="card-body px-0">
        <!--- Filter --->
        <section class="accordion px-3 mb-3" id="accordionFilterForm">
            <div class="accordion-item border-0 bg-transparent">
                <nav class="text-end mb-2">
                    <!---
                    <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" onclick="startRefresh();">
                        <div class="d-flex align-items-center">
                            <i class="fi fi-sr-bell-ring me-1"></i>
                            <?//=lang('Nav.startrefresh');?>
                        </div>
                    </a>
                    <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" onclick="stopRefresh();">
                        <div class="d-flex align-items-center">
                            <i class="fi fi-rr-bell-slash me-1"></i>
                            <?//=lang('Nav.stoprefresh');?>
                        </div>
                    </a>
                    --->
                    <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="modal" data-bs-target=".modal-extraManualDep">
                        <div class="d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                            <?=lang('Nav.deposit');?>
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
                            <input type="text" class="form-control" placeholder="<?=lang('Input.payid');?>" name="payId">
                        </div>
                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                            <input type="text" class="form-control" placeholder="<?=lang('Input.merchantref');?>" name="merchantRef">
                        </div>
                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                            <input type="text" class="form-control" placeholder="<?=lang('Input.username');?>" name="username">
                        </div>
                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                            <select class="form-select" name="payMethod">
                            <option value=""><?=lang('Input.selectpaymethod');?></option>
                            <option value="bank_deposit"><?=lang('Label.banktransfer');?></option>
                            <option value="payment_gateway"><?=lang('Label.paygateway');?></option>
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
        <table id="pendingDepTable" class="w-100 nowrap table table-hover">
        <thead>
        <tr>
        <th><?=lang('Input.createddate');?></th>
        <th><?=lang('Input.payid');?></th>
        <th><?=lang('Input.username');?></th>
        <th><?=lang('Input.fname');?></th>
        <th><?=lang('Input.tranxtypes');?></th>
        <th><?=lang('Input.currency');?></th>
        <th><?=lang('Input.amount');?></th>
        <th><?=lang('Input.actualamt');?></th>
        <th class="none"><?=lang('Input.promotion');?></th>
        <th class="none"><?=lang('Input.bank').'/'.lang('Input.network');?></th>
        <th class="none"><?=lang('Input.accholder').'/'.lang('Input.cryptocoin');?></th>
        <th class="none"><?=lang('Input.accno').'/'.lang('Input.waddr');?></th>
        <th><?=lang('Input.action');?></th>
        </tr>
        </thead>
        <tbody></tbody>
        </table>
        <!--- End Table --->

    </div>
</div>

<!--- Audit --->
<section class="modal fade modal-auditDeposit" id="modal-auditDeposit" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-auditDeposit" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.auditdeposit');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation auditDepForm','novalidate'=>'novalidate'],['transactionId'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.decision');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="decision" id="decision-approve" value="approve" required>
                        <label class="form-check-label" for="decision-approve"><?=lang('Nav.approve');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="decision" id="decision-reject" value="reject">
                        <label class="form-check-label" for="decision-reject"><?=lang('Nav.reject');?></label>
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
<!--- End Audit --->

<!--- Manual Deposit --->
<section class="modal fade modal-extraManualDep" id="modal-extraManualDep" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-extraManualDep" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Nav.deposit');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation extraManualDepositForm','novalidate'=>'novalidate']);?>
            <div class="modal-body">
                <!--- Deposit --->
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.username');?></label>
                    <input type="text" class="form-control" pattern="^[a-zA-Z0-9]{6,}$" name="username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.comdepbankacc');?></label>
                    <select class="form-select" name="compDepBankId" id="compExtManualDepBank-list" required></select>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.amount');?></label>
                    <input type="number" step="any" class="form-control rounded" name="amount" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.remark');?></label>
                    <textarea class="form-control" name="remark"></textarea>
                </div>
                <!--- End Deposit --->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-dark btn-icon" data-bs-dismiss="modal"><i class="fi fi-rr-cross me-1"></i><?=lang('Nav.discard');?></button>
                <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
            </div>
            <?=form_close();?>
        </div>
    </div>
</section>
<!--- End Manual Deposit --->

<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('.sidebar .sidebar-link[data-page=pendingdep]').addClass('active');

    // airdatepicker();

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
    const pendingDepTable = $('#pendingDepTable').DataTable({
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
        pageLength: 20,
        ajax: function(data, callback, settings) {
            if (settings._iRecordsTotal == 0) {
                pageindex = 1;
            } else {
                var pageindex = settings._iDisplayStart/settings._iDisplayLength + 1;
            }

            const payMethod = $('.filterForm [name=payMethod] option:selected').val();
            const payId = $('.filterForm [name=payId]').val();
            const merchantRef = $('.filterForm [name=merchantRef]').val();
            const username = $('.filterForm [name=username]').val();
            
            var payload = JSON.stringify({
                pageindex: pageindex,
                rowperpage: data.length,
                payMethod: payMethod,
                payId: payId,
                merchantRef: merchantRef,
                username: username,
            });

            $.ajax({
                url: '/list/pending-deposits',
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
            aTargets: [6,7],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            }
        }]
    });

    $('.filterForm').off().on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            pendingDepTable.draw();
        }
    });

    // Audit
    $('.auditDepForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            $('.auditDepForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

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
                    confirmSubmitAudit(params);
                } else {
                    $('.auditDepForm [type=submit]').prop('disabled', false);
                }
            });
        }
    });

    const auditDepositEvent = document.getElementById('modal-auditDeposit');
    auditDepositEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Audit

    // Manual Deposit
    $('.extraManualDepositForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.extraManualDepositForm [type=submit]').prop('disabled', true);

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
                    $('.modal-extraManualDep').modal('hide');
                    toastMsg(obj.message,obj.code);
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                }
            })
            .done(function() {
                kioskBalance();
                $('.extraManualDepositForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.extraManualDepositForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });

    const extraManualDepEvent = document.getElementById('modal-extraManualDep');
    extraManualDepEvent.addEventListener('shown.bs.modal', event => {
        compDepositBankCardInSelect('compExtManualDepBank-list');
    });
    extraManualDepEvent.addEventListener('hidden.bs.modal', event => {
        $('.extraManualDepositForm').removeClass('was-validated');
        $('.extraManualDepositForm').trigger('reset');
        $('#compExtManualDepBank-list').html('');
    });
    // End Manual Deposit
});

function confirmSubmitAudit(params)
{
    generalLoading();

    $.post('/pending-deposits/audit', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.fire("", obj.message, "success").then(() => { 
                kioskBalance();
                $('#pendingDepTable').DataTable().ajax.reload(null,false);
                $('.modal-auditDeposit').modal('hide');
            });
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                $('.auditDepForm [type=submit]').prop('disabled', false);
            });
        }
    })
    .done(function() {
        $('.auditDepForm [type=submit]').prop('disabled', false);
    })
    .fail(function() {
        swal.fire("", "Sorry! Something wrong.", "error").then(() => {
            $('.auditDepForm [type=submit]').prop('disabled', false);
        });
    });
}

function auditDeposit(transactionId)
{
    $('.modal-auditDeposit').modal('toggle');
    $('.auditDepForm [name="transactionId"]').val(transactionId);
}

function handleDeposit(transactionId)
{
    generalLoading();

    var params = {};
        params['transactionId'] = transactionId;

    $.post('/handle-deposit', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            // toastMsg(obj.message,obj.code);
            $('#pendingDepTable').DataTable().ajax.reload(null,false);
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
</script>