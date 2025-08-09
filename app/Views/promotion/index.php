<h2 class="pageTitle"><?=$pageTitle;?></h2>

<div class="card">
    <div class="card-body px-0">
        <!--- Navigation --->
        <nav class="text-end px-3 mb-3">
            <a class="text-decoration-none btn btn-light-dark rounded" href="<?=base_url('add-promotion');?>">
                <div class="d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                    <?=lang('Nav.promo');?>
                </div>
            </a>
        </nav>
        <!--- End Navigation --->

        <!--- Table --->
        <table id="promoTable" class="w-100 nowrap table table-hover">
        <thead>
        <tr>
        <th><?=lang('Input.claimtype');?></th>
        <th><?=lang('Input.title');?></th>
        <th><?=lang('Input.rollover');?></th>
        <th><?=lang('Input.minrstturnover');?></th>
        <th><?=lang('Input.maxwithdrawal');?></th>
        <th><?=lang('Input.order');?></th>
        <th class="none"><?=lang('Input.createddate');?></th>
        <th class="none"><?=lang('Input.updatedby');?></th>
        <th><?=lang('Input.action');?></th>
        </tr>
        </thead>
        <tbody></tbody>
        </table>
        <!--- End Table --->

    </div>
</div>

<!--- Modify Promotion Banner --->
<section class="modal fade modal-modifyPromoBanner" id="modal-modifyPromoBanner" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyPromoBanner" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.modifypromobanner');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open_multipart('',['class'=>'form-validation modifyPromoBannerForm','novalidate'=>'novalidate'],['promoId'=>'']);?>
            <div class="modal-body">
                <section class="d-block">
                    <div class="alert alert-primary" role="alert">
                        <i class="fi fi-br-info me-1"></i> <?=lang('Validation.suggestimgsize',[1280,720]);?>
                    </div>
                </section>

                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.title');?></label>
                    <input type="text" class="form-control" name="title" readOnly>
                </div>

                <nav class="nav nav-pills mt-3" id="nav-tab" role="tablist">
                    <button class="nav-link me-2 active" id="nav-en-tab" data-bs-toggle="tab" data-bs-target="#nav-en" type="button" role="tab" aria-controls="nav-en" aria-selected="true">
                        English
                    </button>
                    <button class="nav-link me-2" id="nav-cn-tab" data-bs-toggle="tab" data-bs-target="#nav-cn" type="button" role="tab" aria-controls="nav-cn" aria-selected="false">
                        简体中文
                    </button>
                    <button class="nav-link me-2" id="nav-zh-tab" data-bs-toggle="tab" data-bs-target="#nav-zh" type="button" role="tab" aria-controls="nav-zh" aria-selected="false">
                        繁体中文
                    </button>
                    <button class="nav-link me-2" id="nav-ms-tab" data-bs-toggle="tab" data-bs-target="#nav-ms" type="button" role="tab" aria-controls="nav-ms" aria-selected="false">
                        Bahasa Melayu
                    </button>
                    <button class="nav-link me-2" id="nav-ko-tab" data-bs-toggle="tab" data-bs-target="#nav-ko" type="button" role="tab" aria-controls="nav-ko" aria-selected="false">
                        한국어 Korean
                    </button>
                    <button class="nav-link me-2" id="nav-ne-tab" data-bs-toggle="tab" data-bs-target="#nav-ne" type="button" role="tab" aria-controls="nav-ne" aria-selected="false">
                        नेपाली Nepali
                    </button>
                    <button class="nav-link me-2" id="nav-bn-tab" data-bs-toggle="tab" data-bs-target="#nav-bn" type="button" role="tab" aria-controls="nav-bn" aria-selected="false">
                        বাংলা Bengali
                    </button>
                    <button class="nav-link me-2" id="nav-my-tab" data-bs-toggle="tab" data-bs-target="#nav-my" type="button" role="tab" aria-controls="nav-my" aria-selected="false">
                        မြန်မာ Myanmar
                    </button>
                    <button class="nav-link me-2" id="nav-vi-tab" data-bs-toggle="tab" data-bs-target="#nav-vi" type="button" role="tab" aria-controls="nav-vi" aria-selected="false">
                        Tiếng Việt Vietnamese
                    </button>
                </nav>
                <div class="tab-content" id="nav-tabContent">
                    <div class="tab-pane fade show active" id="nav-en" role="tabpanel" aria-labelledby="nav-en-tab" tabindex="0">
                        <section class="py-4">
                            <label class="form-label"><?=lang('Input.banner');?></label>
                            <input type="file" class="form-control" name="bannerEn" id="bannerEn">
                            <figure class="d-block mt-3 mb-0 w-75 mx-auto"><img class="w-100 rounded currentBannerEn" src=""></figure>
                        </section>
                    </div>
                    <div class="tab-pane fade" id="nav-cn" role="tabpanel" aria-labelledby="nav-cn-tab" tabindex="0">
                        <section class="py-4">
                            <label class="form-label"><?=lang('Input.banner');?></label>
                            <input type="file" class="form-control" name="bannerCn" id="bannerCn">
                            <figure class="d-block mt-3 mb-0 w-75 mx-auto"><img class="w-100 rounded currentBannerCn" src=""></figure>
                        </section>
                    </div>
                    <div class="tab-pane fade" id="nav-zh" role="tabpanel" aria-labelledby="nav-zh-tab" tabindex="0">
                        <section class="py-4">
                            <label class="form-label"><?=lang('Input.banner');?></label>
                            <input type="file" class="form-control" name="bannerZh" id="bannerZh">
                            <figure class="d-block mt-3 mb-0 w-75 mx-auto"><img class="w-100 rounded currentBannerZh" src=""></figure>
                        </section>
                    </div>
                    <div class="tab-pane fade" id="nav-ms" role="tabpanel" aria-labelledby="nav-ms-tab" tabindex="0">
                        <section class="py-4">
                            <label class="form-label"><?=lang('Input.banner');?></label>
                            <input type="file" class="form-control" name="bannerMs" id="bannerMs">
                            <figure class="d-block mt-3 mb-0 w-75 mx-auto"><img class="w-100 rounded currentBannerMs" src=""></figure>
                        </section>
                    </div>
                    <div class="tab-pane fade" id="nav-ko" role="tabpanel" aria-labelledby="nav-ko-tab" tabindex="0">
                        <section class="py-4">
                            <label class="form-label"><?=lang('Input.banner');?></label>
                            <input type="file" class="form-control" name="bannerKo" id="bannerKo">
                            <figure class="d-block mt-3 mb-0 w-75 mx-auto"><img class="w-100 rounded currentBannerKo" src=""></figure>
                        </section>
                    </div>
                    <div class="tab-pane fade" id="nav-ne" role="tabpanel" aria-labelledby="nav-ne-tab" tabindex="0">
                        <section class="py-4">
                            <label class="form-label"><?=lang('Input.banner');?></label>
                            <input type="file" class="form-control" name="bannerNe" id="bannerNe">
                            <figure class="d-block mt-3 mb-0 w-75 mx-auto"><img class="w-100 rounded currentBannerNe" src=""></figure>
                        </section>
                    </div>
                    <div class="tab-pane fade" id="nav-bn" role="tabpanel" aria-labelledby="nav-bn-tab" tabindex="0">
                        <section class="py-4">
                            <label class="form-label"><?=lang('Input.banner');?></label>
                            <input type="file" class="form-control" name="bannerBn" id="bannerBn">
                            <figure class="d-block mt-3 mb-0 w-75 mx-auto"><img class="w-100 rounded currentBannerBn" src=""></figure>
                        </section>
                    </div>
                    <div class="tab-pane fade" id="nav-my" role="tabpanel" aria-labelledby="nav-my-tab" tabindex="0">
                        <section class="py-4">
                            <label class="form-label"><?=lang('Input.banner');?></label>
                            <input type="file" class="form-control" name="bannerMy" id="bannerMy">
                            <figure class="d-block mt-3 mb-0 w-75 mx-auto"><img class="w-100 rounded currentBannerMy" src=""></figure>
                        </section>
                    </div>
                    <div class="tab-pane fade" id="nav-vi" role="tabpanel" aria-labelledby="nav-vi-tab" tabindex="0">
                        <section class="py-4">
                            <label class="form-label"><?=lang('Input.banner');?></label>
                            <input type="file" class="form-control" name="bannerVi" id="bannerVi">
                            <figure class="d-block mt-3 mb-0 w-75 mx-auto"><img class="w-100 rounded currentBannerVi" src=""></figure>
                        </section>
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
<!--- End Modify Promotion Banner --->

<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('[data-page=promotion] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=all-promotion]').addClass('active');
    $('#promotion').addClass('show');
    $('.sidebar-nav [data-page=all-promotion]').addClass('active');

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
                url: '/list-promotion-pagination',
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
        aoColumnDefs: [{
            aTargets: [3,4],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            }
        }]
    });

    // Modify Promotion Banner
    $('.modifyPromoBannerForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyPromoBannerForm [type=submit]').prop('disabled', true);

            let timestamp = Math.floor(Date.now() / 1000);
            const userstamp = '<?=isset($_SESSION['username'])?$_SESSION['username']:'';?>';

            const imgSourceEn = $('.modifyPromoBannerForm [name=bannerEn]')[0].files[0];
            const imgSourceCn = $('.modifyPromoBannerForm [name=bannerCn]')[0].files[0];
            const imgSourceMs = $('.modifyPromoBannerForm [name=bannerMs]')[0].files[0];
            const imgSourceZh = $('.modifyPromoBannerForm [name=bannerZh]')[0].files[0];
            const imgSourceKo = $('.modifyPromoBannerForm [name=bannerKo]')[0].files[0];
			const imgSourceNe = $('.modifyPromoBannerForm [name=bannerNe]')[0].files[0];
			const imgSourceBn = $('.modifyPromoBannerForm [name=bannerBn]')[0].files[0];
			const imgSourceMy = $('.modifyPromoBannerForm [name=bannerMy]')[0].files[0];
			const imgSourceVi = $('.modifyPromoBannerForm [name=bannerVi]')[0].files[0];

            // if( !imgSourceEn && !imgSourceCn && !imgSourceMy && !imgSourceZh ) 
            // if( !imgSourceEn ) 
            // {
            //     toastMsg('<?//=lang('Validation.uploadfile');?>',-1);
            //     swal.close();
            //     $('.modifyPromoBannerForm [type=submit]').prop('disabled', false);
            //     return false;
            // }

            let imgEn,extEn,filenameEn;
            if( imgSourceEn )
            {
                imgEn = $('.modifyPromoBannerForm [name=bannerEn]')[0].files[0]['name'];
                extEn = imgEn.substr( (imgEn.lastIndexOf('.') +1) );
                filenameEn = userstamp + 'En' + timestamp + '.' + extEn;
            } else {
                filenameEn = '';
            }

            let imgCn,extCn,filenameCn;
            if( imgSourceCn )
            {
                imgCn = $('.modifyPromoBannerForm [name=bannerCn]')[0].files[0]['name'];
                extCn = imgCn.substr( (imgCn.lastIndexOf('.') +1) );
                filenameCn = userstamp + 'En' + timestamp + '.' + extCn;
            } else {
                filenameCn = '';
            }

            let imgMs,extMs,filenameMs;
            if( imgSourceMs )
            {
                imgMs = $('.modifyPromoBannerForm [name=bannerMs]')[0].files[0]['name'];
                extMs = imgMs.substr( (imgMs.lastIndexOf('.') +1) );
                filenameMs = userstamp + 'En' + timestamp + '.' + extMs;
            } else {
                filenameMs = '';
            }

            let imgZh,extZh,filenameZh;
            if( imgSourceZh )
            {
                imgZh = $('.modifyPromoBannerForm [name=bannerZh]')[0].files[0]['name'];
                extZh = imgZh.substr( (imgZh.lastIndexOf('.') +1) );
                filenameZh = userstamp + 'En' + timestamp + '.' + extZh;
            } else {
                filenameZh = '';
            }

            let imgKo,extKo,filenameKo;
            if( imgSourceKo )
            {
                imgKo = $('.modifyPromoBannerForm [name=bannerKo]')[0].files[0]['name'];
                extKo = imgKo.substr( (imgKo.lastIndexOf('.') +1) );
                filenameKo = userstamp + 'Ko' + timestamp + '.' + extKo;
            } else {
                filenameKo = '';
            }

			let imgNe,extNe,filenameNe;
            if( imgSourceNe )
            {
                imgNe = $('.modifyPromoBannerForm [name=bannerNe]')[0].files[0]['name'];
                extNe = imgNe.substr( (imgNe.lastIndexOf('.') +1) );
                filenameNe = userstamp + 'Ne' + timestamp + '.' + extNe;
            } else {
                filenameNe = '';
            }

			let imgBn,extBn,filenameBn;
            if( imgSourceBn )
            {
                imgBn = $('.modifyPromoBannerForm [name=bannerBn]')[0].files[0]['name'];
                extBn = imgBn.substr( (imgBn.lastIndexOf('.') +1) );
                filenameBn = userstamp + 'Bn' + timestamp + '.' + extBn;
            } else {
                filenameBn = '';
            }

			let imgMy,extMy,filenameMy;
            if( imgSourceMy )
            {
                imgMy = $('.modifyPromoBannerForm [name=bannerMy]')[0].files[0]['name'];
                extMy = imgMy.substr( (imgMy.lastIndexOf('.') +1) );
                filenameMy = userstamp + 'My' + timestamp + '.' + extMy;
            } else {
                filenameMy = '';
            }

			let imgVi,extVi,filenameVi;
            if( imgSourceVi )
            {
                imgVi = $('.modifyPromoBannerForm [name=bannerVi]')[0].files[0]['name'];
                extVi = imgVi.substr( (imgVi.lastIndexOf('.') +1) );
                filenameVi = userstamp + 'Vi' + timestamp + '.' + extVi;
            } else {
                filenameVi = '';
            }

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
                params['bannerNameEn'] = filenameEn;
                params['bannerNameCn'] = filenameCn;
                params['bannerNameMs'] = filenameMs;
                params['bannerNameZh'] = filenameZh;
                params['bannerNameKo'] = filenameKo;
				params['bannerNameNe'] = filenameNe;
				params['bannerNameBn'] = filenameBn;
				params['bannerNameMy'] = filenameMy;
				params['bannerNameVi'] = filenameVi;
            });

            var fd = new FormData();
            fd.append('id', params.promoId);
            if( imgSourceEn ) { fd.append('banner[en]', imgSourceEn, params.bannerNameEn); }
            if( imgSourceCn ) { fd.append('banner[zh]', imgSourceCn, params.bannerNameCn); }
            if( imgSourceMs ) { fd.append('banner[ms]', imgSourceMs, params.bannerNameMs); }
            if( imgSourceZh ) { fd.append('banner[zh_hant]', imgSourceZh, params.bannerNameZh); }
            if( imgSourceKo ) { fd.append('banner[ko]', imgSourceKo, params.bannerNameKo); }
			if( imgSourceNe ) { fd.append('banner[ne]', imgSourceNe, params.bannerNameNe); }
			if( imgSourceBn ) { fd.append('banner[bn]', imgSourceBn, params.bannerNameBn); }
			if( imgSourceMy ) { fd.append('banner[my]', imgSourceMy, params.bannerNameMy); }
			if( imgSourceVi ) { fd.append('banner[vi]', imgSourceVi, params.bannerNameVi); }

            $.ajax({
                type: 'POST',
                url: '<?=$_ENV['uploadUrl'];?>/api/admin/system/promotion/banner', 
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
                        $('.modal-modifyPromoBanner').modal('hide');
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
                $('.modifyPromoBannerForm [type=submit]').prop('disabled', false);
            });
        }
    });

    const modifyPromoBannerEvent = document.getElementById('modal-modifyPromoBanner');
    modifyPromoBannerEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
        
        $(".modifyPromoBannerForm .currentBannerEn").attr("src",'');
        $(".modifyPromoBannerForm .currentBannerCn").attr("src",'');
        $(".modifyPromoBannerForm .currentBannerMy").attr("src",'');
        $(".modifyPromoBannerForm .currentBannerZh").attr("src",'');
    });
    // End Modify Promotion Banner
});

function modifyPromoBanner($promoId)
{
    generalLoading();
    
    var params = {};
        params['promoId'] = $promoId;

    $.post('/get-promotion', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifyPromoBanner').modal('toggle');

            $('.modifyPromoBannerForm [name=promoId]').val(obj.data.id);
			$('.modifyPromoBannerForm [name=title]').val(obj.data.title.en);

            $(".modifyPromoBannerForm .currentBannerEn").attr("src",obj.data.banner.en);
            $(".modifyPromoBannerForm .currentBannerCn").attr("src",obj.data.banner.zh);
            $(".modifyPromoBannerForm .currentBannerMs").attr("src",obj.data.banner.ms);
            $(".modifyPromoBannerForm .currentBannerZh").attr("src",obj.data.banner.zh_hant);
            $(".modifyPromoBannerForm .currentBannerKo").attr("src",obj.data.banner.ko);
            $(".modifyPromoBannerForm .currentBannerNe").attr("src",obj.data.banner.ne);
            $(".modifyPromoBannerForm .currentBannerBn").attr("src",obj.data.banner.bn);
            $(".modifyPromoBannerForm .currentBannerMy").attr("src",obj.data.banner.my);
            $(".modifyPromoBannerForm .currentBannerVi").attr("src",obj.data.banner.vi);
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            // swal.close();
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

function changePromoStatus(promoId,promoStatus)
{
    generalLoading();
    
    var params = {};
        params['promoId'] = promoId;
        params['status'] = promoStatus;

    $.post('/promotion/modify-status', {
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
</script>