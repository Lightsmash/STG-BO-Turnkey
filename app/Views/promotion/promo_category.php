<h2 class="pageTitle"><?=$pageTitle;?></h2>

<div class="card">
    <div class="card-body px-0">
        <!--- Navigation --->
        <nav class="text-end px-3 mb-3">
            <a class="text-decoration-none btn btn-light-dark rounded" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target=".modal-addPromoCate">
                <div class="d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                    <?=lang('Nav.promocate');?>
                </div>
            </a>
        </nav>
        <!--- End Navigation --->

        <!--- Table --->
        <table id="promoTable" class="w-100 nowrap table table-hover">
        <thead>
        <tr>
        <th><?=lang('Input.title');?></th>
        <th><?=lang('Input.updateddate');?></th>
        <th><?=lang('Input.updatedby');?></th>
        <th><?=lang('Input.createddate');?></th>
        <th><?=lang('Input.createby');?></th>
        <th><?=lang('Input.action');?></th>
        </tr>
        </thead>
        <tbody></tbody>
        </table>
        <!--- End Table --->

    </div>
</div>

<!--- Add Promotion Category --->
<section class="modal fade modal-addPromoCate" id="modal-addPromoCate" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-addPromoCate" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.editpromocate');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation addPromoCateForm','novalidate'=>'novalidate']);?>
            <div class="modal-body">
                <dl class="row gx-3 mb-0">
                    <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><span class="badge badge-primary me-1">English</span><?=lang('Input.title');?></label>
                        <input type="text" class="form-control" name="titleEn" required>
                    </dd>
                    <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><span class="badge badge-primary me-1">Bahasa Melayu</span><?=lang('Input.title');?></label>
                        <input type="text" class="form-control" name="titleMs" required>
                    </dd>
                    <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><span class="badge badge-primary me-1">简体中文</span><?=lang('Input.title');?></label>
                        <input type="text" class="form-control" name="titleCn" required>
                    </dd>
                    <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><span class="badge badge-primary me-1">繁体中文</span><?=lang('Input.title');?></label>
                        <input type="text" class="form-control" name="titleZh" required>
                    </dd>
                    <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><span class="badge badge-primary me-1">한국어 Korean</span><?=lang('Input.title');?></label>
                        <input type="text" class="form-control" name="titleKo" required>
                    </dd>
                    <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><span class="badge badge-primary me-1">नेपाली Nepali</span><?=lang('Input.title');?></label>
                        <input type="text" class="form-control" name="titleNe" required>
                    </dd>
                    <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><span class="badge badge-primary me-1">বাংলা Bengali</span><?=lang('Input.title');?></label>
                        <input type="text" class="form-control" name="titleBn" required>
                    </dd>
                    <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><span class="badge badge-primary me-1">မြန်မာ Myanmar</span><?=lang('Input.title');?></label>
                        <input type="text" class="form-control" name="titleMy" required>
                    </dd>
                    <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><span class="badge badge-primary me-1">Tiếng Việt Vietnamese</span><?=lang('Input.title');?></label>
                        <input type="text" class="form-control" name="titleVi" required>
                    </dd>
                </dl>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-dark btn-icon" data-bs-dismiss="modal"><i class="fi fi-rr-cross me-1"></i><?=lang('Nav.discard');?></button>
                <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
            </div>
            <?=form_close();?>
        </div>
    </div>
</section>
<!--- End Add Promotion Category --->

<!--- Modify Promotion Category --->
<section class="modal fade modal-modifyPromoCate" id="modal-modifyPromoCate" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyPromoCate" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.editpromocate');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyPromoCateForm','novalidate'=>'novalidate'],['promoCateId'=>'']);?>
            <div class="modal-body">
                <dl class="row gx-3 mb-0">
                    <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><span class="badge badge-primary me-1">English</span><?=lang('Input.title');?></label>
                        <input type="text" class="form-control" name="titleEn" required>
                    </dd>
                    <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><span class="badge badge-primary me-1">Bahasa Melayu</span><?=lang('Input.title');?></label>
                        <input type="text" class="form-control" name="titleMs" required>
                    </dd>
                    <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><span class="badge badge-primary me-1">简体中文</span><?=lang('Input.title');?></label>
                        <input type="text" class="form-control" name="titleCn" required>
                    </dd>
                    <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><span class="badge badge-primary me-1">繁体中文</span><?=lang('Input.title');?></label>
                        <input type="text" class="form-control" name="titleZh" required>
                    </dd>
                    <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><span class="badge badge-primary me-1">한국어 Korean</span><?=lang('Input.title');?></label>
                        <input type="text" class="form-control" name="titleKo" required>
                    </dd>
                    <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><span class="badge badge-primary me-1">नेपाली Nepali</span><?=lang('Input.title');?></label>
                        <input type="text" class="form-control" name="titleNe" required>
                    </dd>
                    <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><span class="badge badge-primary me-1">বাংলা Bengali</span><?=lang('Input.title');?></label>
                        <input type="text" class="form-control" name="titleBn" required>
                    </dd>
                    <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><span class="badge badge-primary me-1">မြန်မာ Myanmar</span><?=lang('Input.title');?></label>
                        <input type="text" class="form-control" name="titleMy" required>
                    </dd>
                    <dd class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><span class="badge badge-primary me-1">Tiếng Việt Vietnamese</span><?=lang('Input.title');?></label>
                        <input type="text" class="form-control" name="titleVi" required>
                    </dd>
                </dl>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-dark btn-icon" data-bs-dismiss="modal"><i class="fi fi-rr-cross me-1"></i><?=lang('Nav.discard');?></button>
                <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
            </div>
            <?=form_close();?>
        </div>
    </div>
</section>
<!--- End Modify Promotion Category --->

<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('[data-page=promotion] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=promotion-category]').addClass('active');
    $('#promotion').addClass('show');
    $('.sidebar-nav [data-page=promotion-category]').addClass('active');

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

    var pageindex = 1, debug = false;
    const promoTable = $('#promoTable').DataTable({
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

            var payload = JSON.stringify({
                pageindex: pageindex,
                rowperpage: data.length,
            });

            $.ajax({
                url: '/list-promotion-category-pagination',
                type: 'post',
                data: payload,
                contentType:"application/json; charset=utf-8",
                dataType:"json",
                success: function(res) {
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

    // Add Promotion Category
    $('.addPromoCateForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.addPromoCateForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/promotion-category/add', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#promoTable').DataTable().ajax.reload(null,false);
                        $('.modal-addPromoCate').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.addPromoCateForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.addPromoCateForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.addPromoCateForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const addPromoCateEvent = document.getElementById('modal-addPromoCate');
    addPromoCateEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Add Promotion Category

    // Modify Promotion Category
    $('.modifyPromoCateForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyPromoCateForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/promotion-category/modify', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#promoTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifyPromoCate').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyPromoCateForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyPromoCateForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyPromoCateForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifyPromoCateEvent = document.getElementById('modal-modifyPromoCate');
    modifyPromoCateEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify Promotion Category
});

function changePromoCateStatus(promoCateId,status)
{
    generalLoading();
    
    var params = {};
        params['promoCateId'] = promoCateId;
        params['status'] = status;

    $.post('/promotion-category/modify-status', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            toastMsg(obj.message,obj.code);
            $('#promoTable').DataTable().ajax.reload(null,false);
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

function getPromoCategory(promoCateId)
{
    generalLoading();
    
    var params = {};
        params['promoCateId'] = promoCateId;

    $.post('/get-promotion-category', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifyPromoCate').modal('toggle');
            $('.modal-modifyPromoCate [name=promoCateId]').val(promoCateId);

            $('.modal-modifyPromoCate [name=titleEn]').val(obj.data.name.en);
            $('.modal-modifyPromoCate [name=titleMs]').val(obj.data.name.ms);
            $('.modal-modifyPromoCate [name=titleCn]').val(obj.data.name.zh);
            $('.modal-modifyPromoCate [name=titleZh]').val(obj.data.name.zh_hant);
            $('.modal-modifyPromoCate [name=titleKo]').val(obj.data.name.ko);
            $('.modal-modifyPromoCate [name=titleNe]').val(obj.data.name.ne);
            $('.modal-modifyPromoCate [name=titleBn]').val(obj.data.name.bn);
            $('.modal-modifyPromoCate [name=titleMy]').val(obj.data.name.my);
            $('.modal-modifyPromoCate [name=titleVi]').val(obj.data.name.vi);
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