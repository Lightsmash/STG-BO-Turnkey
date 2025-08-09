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
        <section class="accordion px-3 mb-3" id="accordionFilterForm">
            <div class="accordion-item border-0 bg-transparent">
                <nav class="text-end mb-2">
                    <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" onclick="checkSmsBalance();">
                        <div class="d-flex align-items-center">
                            <i class="fi fi-rr-sack-dollar me-1"></i>
                            <span class="smsBalance">0.00</span>
                        </div>
                    </a>
                    <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="modal" data-bs-target=".modal-newChannel">
                        <div class="d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                            <?=lang('Nav.channel');?>
                        </div>
                    </a>
                </nav>
            </div>
        </section>
        <!--- End Filter --->

        <!--- Table --->
        <table id="smsTable" class="w-100 nowrap table table-hover">
        <thead>
        <tr>
        <th><?=lang('Input.vendor');?></th>
        <th>App ID</th>
        <th>API Key</th>
        <th><?=lang('Input.secretkey');?></th>
        <th><?=lang('Input.msgprefix');?></th>
        <th><?=lang('Input.action');?></th>
        </tr>
        </thead>
        <tbody></tbody>
        </table>
        <!--- End Table --->

    </div>
</div>

<!--- Add Channel --->
<section class="modal fade modal-newChannel" id="modal-newChannel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-newChannel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.addchannel');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open_multipart('',['class'=>'form-validation addSmsChannelForm','novalidate'=>'novalidate']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Channel</label>
                    <select class="form-select" name="smsTypes" id="smsTypes-list" required></select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Channel Name</label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">App ID</label>
                    <input type="text" class="form-control" name="appId" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">API Key</label>
                    <input type="text" class="form-control" name="apiKey" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.secretkey');?></label>
                    <input type="text" class="form-control" name="secretKey" required>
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
<!--- End Add Channel --->

<!--- Modify Channel --->
<section class="modal fade modal-modifySmsChannel" id="modal-modifySmsChannel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifySmsChannel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.editchannel');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open_multipart('',['class'=>'form-validation modifySmsChannelForm','novalidate'=>'novalidate'],['channelCode'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.vendor');?></label>
                    <input type="text" class="form-control input-channelCode" readOnly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Channel Name</label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">App ID</label>
                    <input type="text" class="form-control" name="appId" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">API Key</label>
                    <input type="text" class="form-control" name="apiKey" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.secretkey');?></label>
                    <input type="text" class="form-control" name="secretKey" required>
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
<!--- End Modify Channel --->

<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('[data-page=otplist] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=settingotpsms]').addClass('active');
    $('#otplist').addClass('show');
    $('.sidebar-nav [data-page=settingotpsms]').addClass('active');

    checkSmsBalance();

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
        dom: "<'d-block'<'overflow-auto'tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
        ajax: {
            type : "GET",
            contentType: "application/json; charset=utf-8",
            url: "/list-sms",
            dataSrc: function(json) {
                if(json.data == "no data") {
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
        // aoColumnDefs: [{
        //     aTargets: [2,4,6,8,10,12,14,16,18,20,22,24],
        //     render: function ( data, type, row ) {
        //         return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
        //     }
        // }]
    });

    // Modify SMS Channel
    $('.modifySmsChannelForm').off().on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifySmsChannelForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/sms/modify-channel', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('.modal-modifySmsChannel').modal('hide');
					swal.fire("", obj.message, "success").then(() => { 
                        $('#smsTable').DataTable().ajax.reload(null,false);
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifySmsChannelForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifySmsChannelForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifySmsChannelForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifySmsChannelEvent = document.getElementById('modal-modifySmsChannel');
    modifySmsChannelEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify SMS Channel

    // Add SMS Channel
    $('.addSmsChannelForm').off().on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.addSmsChannelForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/sms/add-channel', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('.modal-newChannel').modal('hide');
					swal.fire("", obj.message, "success").then(() => { 
                        $('#smsTable').DataTable().ajax.reload(null,false);
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.addSmsChannelForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.addSmsChannelForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.addSmsChannelForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const newChannelEvent = document.getElementById('modal-newChannel');
    newChannelEvent.addEventListener('shown.bs.modal', function (event) {
        getSmsTypes('smsTypes-list');
    });
    newChannelEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Add SMS Channel
});

function setDefaultSmsChannel(channelCode)
{
    generalLoading();

    var params = {};
        params['channelCode'] = channelCode;

    $.post('/sms/set-default-channel', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('#smsTable').DataTable().ajax.reload(null,false);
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

function getChannel(channelCode)
{
    generalLoading();

    var params = {};
        params['channelCode'] = channelCode;

    $.post('/sms/get-channel', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifySmsChannel').modal('toggle');
            $('.modifySmsChannelForm .input-channelCode').val(obj.data.code);

            $('.modifySmsChannelForm [name="channelCode"]').val(obj.data.code);
            $('.modifySmsChannelForm [name="name"]').val(obj.data.name);
            $('.modifySmsChannelForm [name="appId"]').val(obj.data.app_id);
            $('.modifySmsChannelForm [name="apiKey"]').val(obj.data.api_key);
            $('.modifySmsChannelForm [name="secretKey"]').val(obj.data.secret_key);
            $('.modifySmsChannelForm [name="msgPrefix"]').val(obj.data.msg_prefix);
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

function getSmsTypes(element)
{
    generalLoading();

    $.get('/list-sms-types', function(data, status) {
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
                var textnode = document.createTextNode(item);
                node.setAttribute("value", item);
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

async function checkSmsBalance()
{
    generalLoading();

    $.get('/sms/check-balance', function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.smsBalance').html(obj.data.balance);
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