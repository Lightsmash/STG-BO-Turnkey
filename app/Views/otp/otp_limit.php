<section class="d-flex justify-content-between align-items-center">
    <h2 class="pageTitle"><?=$pageTitle;?></h2>
    <!---
    <nav class="text-end px-3 mb-3">
        <a class="text-decoration-none btn btn-danger rounded" href="<?//=base_url('game-providers');?>">
            <div class="d-flex align-items-center">
                <i class="fi fi-ts-arrow-left me-1"></i>
                <?//=lang('Nav.back');?>
            </div>
        </a>
    </nav>
    --->
</section>

<div class="card mb-3">
    <div class="card-body">
        <?=form_open('',['class'=>'form-validation row g-2 align-items-center modifyUserOtpLimitForm','novalidate'=>'novalidate']);?>
        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
            <div class="input-group">
                <span class="input-group-text" id="basic-addon1"><?=lang('Input.userotpnumlimit');?></span>
                <input type="number" min="0" class="form-control" name="userNumLimit">
            </div>
        </div>
        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
            <button type="submit" class="btn btn-primary w-100">
                <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#FFF" class="me-1" width="15" height="15"><path d="M23.707,22.293l-5.969-5.969a10.016,10.016,0,1,0-1.414,1.414l5.969,5.969a1,1,0,0,0,1.414-1.414ZM10,18a8,8,0,1,1,8-8A8.009,8.009,0,0,1,10,18Z"/></svg>
                <?=lang('Nav.submit');?>
            </button>
        </div>
        <?=form_close();?>
    </div>
</div>

<div class="card">
    <div class="card-body px-0">

        <!--- Table --->
        <table id="otpTable" class="w-100 nowrap table table-hover">
        <thead>
        <tr>
        <th><?=lang('Input.otptypes');?></th>
        <th><?=lang('Input.numlimit');?></th>
        <th><?=lang('Input.action');?></th>
        </tr>
        </thead>
        <tbody></tbody>
        </table>
        <!--- End Table --->

    </div>
</div>

<!--- Modify OTP Limit --->
<section class="modal fade modal-modifyLimit" id="modal-modifyLimit" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyLimit" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.editotplimit');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open_multipart('',['class'=>'form-validation modifyOtpLimitForm','novalidate'=>'novalidate'],['otpTypes'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.otptypes');?></label>
                    <input type="text" class="form-control input-otyTypes" readOnly>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.numlimit');?></label>
                    <input type="number" min="0" class="form-control" name="numLimit" required>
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
<!--- End Modify OTP Limit --->

<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('[data-page=otplist] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=settingotplimit]').addClass('active');
    $('#otplist').addClass('show');
    $('.sidebar-nav [data-page=settingotplimit]').addClass('active');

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

    userOtp();

    const otpTable = $('#otpTable').DataTable({
        dom: "<'d-block'<'overflow-auto'tr>>" + "<'row mt-2'<'col-xl-6 col-lg-6 col-md-6 col-12'i><'col-xl-6 col-lg-6 col-md-6 col-12'p>>",
        ajax: {
            type : "GET",
            contentType: "application/json; charset=utf-8",
            url: "/system-config/list/get-otp-limit",
            dataSrc: function(json) {
                if(json == "no data") {
                    return [];
                } else {
                    return json.data;
                }
            }
        },
        // responsive: {
        //     details: {
        //         renderer: $.fn.dataTable.Responsive.renderer.tableAll({
        //             tableClass: 'w-100 nowrap table table-sm table-bordered table-hover'
        //         })
        //     }
        // },
        language: langs,
        processing: true,
        stateSave: true,
        deferRender: true,
        ordering: false,
        destroy: true,
        // aoColumnDefs: [{
        //     aTargets: [2,4,6,8,10,12,14,16,18,20,22,24],
        //     render: function ( data, type, row ) {
        //         return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
        //     }
        // }]
    });

    // Modify OTP Limit
    $('.modifyOtpLimitForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyOtpLimitForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/system-config/modify-otp-limit', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#otpTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifyLimit').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyOtpLimitForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyOtpLimitForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyOtpLimitForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifyLimitEvent = document.getElementById('modal-modifyLimit');
    modifyLimitEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify OTP Limit

    // Modify User OTP Limit
    $('.modifyUserOtpLimitForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyUserOtpLimitForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/user-otp/modify-limit', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('form').removeClass('was-validated');
                        userOtp();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyUserOtpLimitForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyUserOtpLimitForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyUserOtpLimitForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify User OTP Limit
});

function userOtp()
{
    generalLoading();

    $.get('/user-otp/get-limit', function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modifyUserOtpLimitForm [name="userNumLimit"]').val(obj.data);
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

function modifyLimit(otpName,otpTypes,Limit)
{
    $('.modal-modifyLimit').modal('toggle');
    $('.modifyOtpLimitForm [name="otpTypes"]').val(otpTypes);

    $('.modifyOtpLimitForm .input-otyTypes').val(otpName);
    $('.modifyOtpLimitForm [name="numLimit"]').val(Limit);
}
</script>