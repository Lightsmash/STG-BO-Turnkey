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

<div class="card">
    <div class="card-body px-0">
        <!--- Filter --->
        <!---
        <section class="accordion px-3 mb-3" id="accordionFilterForm">
            <div class="accordion-item border-0 bg-transparent">
                <nav class="text-end mb-2">
                    <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="modal" data-bs-target=".modal-newMember">
                        <div class="d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                            <?//=lang('Nav.member');?>
                        </div>
                    </a>
                </nav>
            </div>
        </section>
        --->
        <!--- End Filter --->

        <!--- Table --->
        <table id="smsTable" class="w-100 nowrap table table-hover">
        <thead>
        <tr>
        <th><?=lang('Input.vendor');?></th>
        <th>API Key</th>
        <th><?=lang('Input.sender');?></th>
        <th><?=lang('Input.msgprefix');?></th>
        <th><?=lang('Input.action');?></th>
        </tr>
        </thead>
        <tbody></tbody>
        </table>
        <!--- End Table --->

    </div>
</div>

<!--- Modify SMS --->
<section class="modal fade modal-modifySms" id="modal-modifySms" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifySms" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifysms',['Whatsapp']);?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open_multipart('',['class'=>'form-validation modifySmsForm','novalidate'=>'novalidate']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.vendor');?></label>
                    <input type="text" class="form-control" value="VN Whatsapp" readOnly>
                </div>
                <div class="mb-3">
                    <label class="form-label">API Key</label>
                    <input type="text" class="form-control" name="apiKey" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.sender');?></label>
                    <input type="text" class="form-control" name="sender" placeholder="<?=lang('Input.mobileno');?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.msgprefix');?></label>
                    <input type="text" class="form-control" name="msgPrefix" required>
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
<!--- End Modify SMS --->

<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('[data-page=otplist] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=settingotpwhatsapp]').addClass('active');
    $('#otplist').addClass('show');
    $('.sidebar-nav [data-page=settingotpwhatsapp]').addClass('active');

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

    const smsTable = $('#smsTable').DataTable({
        dom: "<'d-block'<'overflow-auto'tr>>" + "<'row mt-2'<'col-xl-6 col-lg-6 col-md-6 col-12'i><'col-xl-6 col-lg-6 col-md-6 col-12'p>>",
        ajax: {
            type : "GET",
            contentType: "application/json; charset=utf-8",
            url: "/list-whatsapp",
            dataSrc: function(json) {
                if(json.data == "no data") {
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

    // Modify SMS
    $('.modifySmsForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifySmsForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/whatsapp/modify-credentials', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#smsTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifySms').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifySmsForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifySmsForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifySmsForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifySmsEvent = document.getElementById('modal-modifySms');
    modifySmsEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify SMS
});

function modifySms(apiKey,sender,msgPrefix)
{
    $('.modal-modifySms').modal('toggle');
    $('.modifySmsForm [name="apiKey"]').val(apiKey);
    $('.modifySmsForm [name="sender"]').val(sender);
    $('.modifySmsForm [name="msgPrefix"]').val(msgPrefix);
}

function addSms()
{
    $('.modal-modifySms').modal('toggle');
}
</script>