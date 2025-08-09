<h2 class="pageTitle"><?=$pageTitle;?></h2>

<div class="card">
    <div class="card-body px-0">
        <!--- Navigation --->
        <nav class="text-end px-3 mb-3">
            <a class="text-decoration-none btn btn-light-dark rounded" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target=".modal-addBank">
                <div class="d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                    <?=lang('Nav.bank');?>
                </div>
            </a>
        </nav>
        <!--- End Navigation --->
        
        <!--- Table --->
        <table id="bankTable" class="w-100 nowrap table table-hover">
        <thead>
        <tr>
        <th><?=lang('Input.createddate');?></th>
        <th><?=lang('Input.bank');?></th>
        <th><?=lang('Input.currency');?></th>
        <th><?=lang('Input.updateddate');?></th>
        <th><?=lang('Input.action');?></th>
        </tr>
        </thead>
        <tbody></tbody>
        </table>
        <!--- End Table --->

    </div>
</div>

<!--- Add Bank --->
<section class="modal fade modal-addBank" id="modal-addBank" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-addBank" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.addbank');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation addBankForm','novalidate'=>'novalidate']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.bank');?></label>
                    <input type="text" class="form-control" name="bankName" required>
                    <small class="form-text"><?=lang('Validation.bankname');?></small>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.currency');?></label>
                    <div id="currency2-list"></div>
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
<!--- End Add Bank --->

<!--- Edit Bank --->
<section class="modal fade modal-editBank" id="modal-editBank" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-editBank" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifybank');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyBankForm','novalidate'=>'novalidate'],['bankId'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.bank');?></label>
                    <input type="text" class="form-control" name="bankName" required>
                    <small class="form-text"><?=lang('Validation.bankname');?></small>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.currency');?></label>
                    <div id="currency-list"></div>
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
<!--- End Edit Bank --->

<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('[data-page=setting] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=settingbank]').addClass('active');
    $('#setting').addClass('show');
    $('.sidebar-nav [data-page=settingbank]').addClass('active');

    airdatepicker();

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
    const bankTable = $('#bankTable').DataTable({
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
            
            var payload = JSON.stringify({
                pageindex: pageindex,
                rowperpage: data.length,
            });

            $.ajax({
                url: '/list/all-banks',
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
        }
    });

    // Add Bank
    $('.addBankForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.addBankForm [type=submit]').prop('disabled', true);

            const currencies = [];
            $.each($('.addBankForm [name=currency]:checked'), function() {
                currencies.push($(this).val());
            });

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
                params['currency'] = currencies;
            });

            $.post('/add-bank', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#bankTable').DataTable().ajax.reload(null,false);
                        $('.modal-addBank').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.addBankForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.addBankForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.addBankForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const addBankEvent = document.getElementById('modal-addBank');
    addBankEvent.addEventListener('shown.bs.modal', function (event) {
        getAvailableCurrenciesInCheckbox('currency2-list');
    });
    addBankEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
        $('#currency2-list').html('');
    });
    // End Add Bank

    // Modify Bank
    $('.modifyBankForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyBankForm [type=submit]').prop('disabled', true);

            const currencies = [];
            $.each($('.modifyBankForm [name=currency]:checked'), function() {
                currencies.push($(this).val());
            });

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
                params['currency'] = currencies;
            });

            $.post('/bank/modify', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#bankTable').DataTable().ajax.reload(null,false);
                        $('.modal-editBank').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyBankForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyBankForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyBankForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const editBankEvent = document.getElementById('modal-editBank');
    editBankEvent.addEventListener('shown.bs.modal', function (event) {
        
    });
    editBankEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
        $('#currency-list').html('');
    });
    // End Modify Bank
});

function changeBankStatus(bankId,bankStatus)
{
    generalLoading();
    
    var params = {};
        params['bankId'] = bankId;
        params['status'] = bankStatus;

    $.post('/bank/modify-status', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            toastMsg(obj.message,obj.code);
            $('#bankTable').DataTable().ajax.reload(null,false);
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

function getBank(bankId)
{
    generalLoading();
    
    var params = {};
        params['bankId'] = bankId;

    $.post('/get-bank', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            getAvailableCurrenciesInCheckbox('currency-list');

            $('.modal-editBank').modal('toggle');
            $('.modifyBankForm [name="bankId"]').val(obj.data.id);

            $('.modifyBankForm [name="bankName"]').val(obj.data.name.en);

            const currencies = obj.data.available_currencies;
            setTimeout( function(){
                currencies.forEach(function(item, index) {
                    $('.modifyBankForm [name="currency"]#'+item).prop("checked", true);
                });
                swal.close();
            }, 3000);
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