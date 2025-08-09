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

<nav class="nav nav-pills my-3" id="nav-tab" role="tablist">
    <button class="nav-link me-2 mb-1 active" id="nav-metadata-tab" data-bs-toggle="tab" data-bs-target="#nav-metadata" type="button" role="tab" aria-controls="nav-metadata" aria-selected="true"><?=lang('Nav.metadata');?></button>
    <button class="nav-link me-2 mb-1" id="nav-tracecode-tab" data-bs-toggle="tab" data-bs-target="#nav-tracecode" type="button" role="tab" aria-controls="nav-tracecode" aria-selected="false"><?=lang('Nav.tracecode');?></button>
</nav>

<div class="tab-content" id="nav-tabContent">
    <div class="tab-pane fade show active" id="nav-metadata" role="tabpanel" aria-labelledby="nav-metadata-tab" tabindex="0">
        <!--- Meta Data --->
        <section class="card">
            <div class="card-body px-0">
                <!--- Filter --->
                <nav class="text-end px-3 mb-3">
                    <?php 
                    if( 
                        $_SESSION['username']==$_ENV['masterAdmin'] || 
                        ( $_SESSION['role']=='admin' && (isset($_SESSION['addAnnc']) && $_SESSION['addAnnc']==1) )
                    ): 
                    ?>
                    <a class="text-decoration-none btn btn-light-dark rounded" href="<?=base_url('add-new-seo');?>">
                        <div class="d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                            SEO
                        </div>
                    </a>
                    <?php endif; ?>
                </nav>
                <!--- End Filter --->

                <!--- Table --->
                <table id="seoTable" class="w-100 nowrap table table-hover">
                <thead>
                <tr>
                <th><?=lang('Input.createddate');?></th>
                <th><?=lang('Input.code');?></th>
                <th><?=lang('Input.title');?></th>
                <th><?=lang('Input.keywords');?></th>
                <th><?=lang('Input.metadesc');?></th>
                <th><?=lang('Input.order');?></th>
                <th><?=lang('Input.updateddate');?></th>
                <th><?=lang('Input.action');?></th>
                </tr>
                </thead>
                <tbody></tbody>
                </table>
                <!--- End Table --->

            </div>
        </section>
        <!--- End Meta Data --->
    </div>
    <div class="tab-pane fade" id="nav-tracecode" role="tabpanel" aria-labelledby="nav-tracecode-tab" tabindex="0">
        <!--- Trace Code --->
        <dl class="row g-3 mb-0">
            <dd class="col-xl-4 col-lg-4 col-md-4 col-12">
                <section class="card">
                    <div class="card-body">
                        <?=form_open('',['class'=>'form-validation modifyGoogleTraceCodeForm','novalidate'=>'novalidate']);?>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.googletrace');?></label>
                            <textarea class="form-control" rows="20" name="googleTrace"></textarea>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                        </div>
                        <?=form_close();?>
                    </div>
                </section>
            </dd>
            <dd class="col-xl-4 col-lg-4 col-md-4 col-12">
                <section class="card">
                    <div class="card-body">
                        <?=form_open('',['class'=>'form-validation modifyPixelTraceCodeForm','novalidate'=>'novalidate']);?>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.pixeltrace');?></label>
                            <textarea class="form-control" rows="20" name="pixelTrace"></textarea>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                        </div>
                        <?=form_close();?>
                    </div>
                </section>
            </dd>
        </dl>
        <!--- End Trace Code --->
    </div>
</div>



<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('[data-page=setting] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=settingseo]').addClass('active');
    $('#setting').addClass('show');
    $('.sidebar-nav [data-page=settingseo]').addClass('active');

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

    compMetaData();

    const tabMetaDataEvent = document.querySelector('[data-bs-target="#nav-metadata"]');
    tabMetaDataEvent.addEventListener('shown.bs.tab', function (event) {
        compMetaData();
    });

    const tabTraceCodeEvent = document.querySelector('[data-bs-target="#nav-tracecode"]');
    tabTraceCodeEvent.addEventListener('shown.bs.tab', function (event) {
        compMetaTraceCode();
    });

    // Modify Google Trace Code
    $('.modifyGoogleTraceCodeForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyGoogleTraceCodeForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/seo-trace-code/modify-google', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        compMetaTraceCode();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyGoogleTraceCodeForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyGoogleTraceCodeForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyGoogleTraceCodeForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Google Trace Code

    // Modify Pixel Trace Code
    $('.modifyPixelTraceCodeForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyPixelTraceCodeForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/seo-trace-code/modify-pixel', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        compMetaTraceCode();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyPixelTraceCodeForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyPixelTraceCodeForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyPixelTraceCodeForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Pixel Trace Code
});

function changeSeoStatus(seoId,seoCode,seoStatus)
{
    generalLoading();
    
    var params = {};
        params['seoId'] = seoId;
        params['seoCode'] = seoCode;
        params['status'] = seoStatus;

    $.post('/seo/modify-status', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            toastMsg(obj.message,obj.code);
            $('#seoTable').DataTable().ajax.reload(null,false);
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

async function compMetaTraceCode()
{
    generalLoading();

    $.get('/get-admin-config', function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();

            $('.modifyGoogleTraceCodeForm [name="googleTrace"]').val(obj.data.GOOGLE_TRACE_CODE.value);
            $('.modifyPixelTraceCodeForm [name="pixelTrace"]').val(obj.data.META_PIXEL_TRACE_CODE.value);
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

async function compMetaData()
{
    var pageindex = 1, debug = false;
    const seoTable = $('#seoTable').DataTable({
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
                url: '/list-seo',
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
}
</script>