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
        <nav class="text-end px-3 mb-3">
            <?php 
            if( 
                $_SESSION['username']==$_ENV['masterAdmin'] || 
                ( $_SESSION['role']=='admin' && (isset($_SESSION['addAnnc']) && $_SESSION['addAnnc']==1) )
            ): 
            ?>
            <a class="text-decoration-none btn btn-light-dark rounded" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#modal-marqueeAnnouncement">
                <div class="d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                    <?=lang('Nav.addmarqueeannc');?>
                </div>
            </a>
            <a class="text-decoration-none btn btn-light-dark rounded" href="<?=base_url('add-announcement');?>">
                <div class="d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                    <?=lang('Nav.addpopupannc');?>
                </div>
            </a>
            <?php endif; ?>
        </nav>
        <!--- End Filter --->

        <!--- Table --->
        <table id="anncTable" class="w-100 nowrap table table-hover">
        <thead>
        <tr>
        <th><?=lang('Input.createddate');?></th>
        <th><?=lang('Input.types');?></th>
        <th><?=lang('Input.title');?></th>
        <th><?=lang('Input.img');?></th>
        <th><?=lang('Input.updateddate');?></th>
        <th><?=lang('Input.action');?></th>
        </tr>
        </thead>
        <tbody></tbody>
        </table>
        <!--- End Table --->

    </div>
</div>

<!--- Add Marquee Announcement --->
<section class="modal fade modal-marqueeAnnouncement" id="modal-marqueeAnnouncement" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-marqueeAnnouncement" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Nav.addpopupannc');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation addMarqueeAnncForm','novalidate'=>'novalidate']);?>
            <div class="modal-body">
                <nav class="nav nav-pills mb-3" id="nav-tab" role="tablist">
                    <button class="nav-link me-1 mb-1 active" id="nav-en-tab" data-bs-toggle="tab" data-bs-target="#nav-en" type="button" role="tab" aria-controls="nav-en" aria-selected="true">
                        English
                    </button>
                    <button class="nav-link me-1 mb-1" id="nav-cn-tab" data-bs-toggle="tab" data-bs-target="#nav-cn" type="button" role="tab" aria-controls="nav-cn" aria-selected="false">
                        简体中文
                    </button>
                    <button class="nav-link me-1 mb-1" id="nav-zh-tab" data-bs-toggle="tab" data-bs-target="#nav-zh" type="button" role="tab" aria-controls="nav-zh" aria-selected="false">
                        繁体中文
                    </button>
                    <button class="nav-link me-1 mb-1" id="nav-ms-tab" data-bs-toggle="tab" data-bs-target="#nav-ms" type="button" role="tab" aria-controls="nav-ms" aria-selected="false">
                        Bahasa Melayu
                    </button>
                    <button class="nav-link me-1 mb-1" id="nav-ko-tab" data-bs-toggle="tab" data-bs-target="#nav-ko" type="button" role="tab" aria-controls="nav-ko" aria-selected="false">
                        한국어 Korean
                    </button>
                    <button class="nav-link me-1 mb-1" id="nav-ne-tab" data-bs-toggle="tab" data-bs-target="#nav-ne" type="button" role="tab" aria-controls="nav-ne" aria-selected="false">
                        नेपाली Nepali
                    </button>
                    <button class="nav-link me-1 mb-1" id="nav-bn-tab" data-bs-toggle="tab" data-bs-target="#nav-bn" type="button" role="tab" aria-controls="nav-bn" aria-selected="false">
                        বাংলা Bengali
                    </button>
                    <button class="nav-link me-1 mb-1" id="nav-my-tab" data-bs-toggle="tab" data-bs-target="#nav-my" type="button" role="tab" aria-controls="nav-my" aria-selected="false">
                        မြန်မာ Myanmar
                    </button>
                    <button class="nav-link me-1 mb-1" id="nav-vi-tab" data-bs-toggle="tab" data-bs-target="#nav-vi" type="button" role="tab" aria-controls="nav-vi" aria-selected="false">
                        Tiếng Việt Vietnamese
                    </button>
                </nav>

                <div class="tab-content" id="nav-tabContent">
                    <section class="tab-pane fade show active" id="nav-en" role="tabpanel" aria-labelledby="nav-en-tab" tabindex="0">
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.title');?></label>
                            <input type="text" class="form-control" name="titleEn" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.content');?></label>
                            <textarea class="form-control" rows="5" name="contentEn"></textarea>
                        </div>
                    </section>
                    <section class="tab-pane fade" id="nav-cn" role="tabpanel" aria-labelledby="nav-cn-tab" tabindex="0">
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.title');?></label>
                            <input type="text" class="form-control" name="titleCn">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.content');?></label>
                            <textarea class="form-control" rows="5" name="contentCn"></textarea>
                        </div>
                    </section>
                    <section class="tab-pane fade" id="nav-zh" role="tabpanel" aria-labelledby="nav-zh-tab" tabindex="0">
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.title');?></label>
                            <input type="text" class="form-control" name="titleZh">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.content');?></label>
                            <textarea class="form-control" rows="5" name="contentZh"></textarea>
                        </div>
                    </section>
                    <section class="tab-pane fade" id="nav-ms" role="tabpanel" aria-labelledby="nav-ms-tab" tabindex="0">
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.title');?></label>
                            <input type="text" class="form-control" name="titleMs">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.content');?></label>
                            <textarea class="form-control" rows="5" name="contentMs"></textarea>
                        </div>
                    </section>
                    <section class="tab-pane fade" id="nav-ko" role="tabpanel" aria-labelledby="nav-ko-tab" tabindex="0">
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.title');?></label>
                            <input type="text" class="form-control" name="titleKo">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.content');?></label>
                            <textarea class="form-control" rows="5" name="contentKo"></textarea>
                        </div>
                    </section>
                    <section class="tab-pane fade" id="nav-ne" role="tabpanel" aria-labelledby="nav-ne-tab" tabindex="0">
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.title');?></label>
                            <input type="text" class="form-control" name="titleNe">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.content');?></label>
                            <textarea class="form-control" rows="5" name="contentNe"></textarea>
                        </div>
                    </section>
                    <section class="tab-pane fade" id="nav-bn" role="tabpanel" aria-labelledby="nav-bn-tab" tabindex="0">
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.title');?></label>
                            <input type="text" class="form-control" name="titleBn">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.content');?></label>
                            <textarea class="form-control" rows="5" name="contentBn"></textarea>
                        </div>
                    </section>
                    <section class="tab-pane fade" id="nav-my" role="tabpanel" aria-labelledby="nav-my-tab" tabindex="0">
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.title');?></label>
                            <input type="text" class="form-control" name="titleMy">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.content');?></label>
                            <textarea class="form-control" rows="5" name="contentMy"></textarea>
                        </div>
                    </section>
                    <section class="tab-pane fade" id="nav-vi" role="tabpanel" aria-labelledby="nav-vi-tab" tabindex="0">
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.title');?></label>
                            <input type="text" class="form-control" name="titleVi">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.content');?></label>
                            <textarea class="form-control" rows="5" name="contentVi"></textarea>
                        </div>
                    </section>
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
<!--- End Add Marquee Announcement --->

<!--- Modify Marquee Announcement --->
<section class="modal fade modal-modifyMarquee" id="modal-modifyMarquee" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyMarquee" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Nav.addpopupannc');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyMarqueeAnncForm','novalidate'=>'novalidate'],['announcementId'=>'']);?>
            <div class="modal-body">
                <nav class="nav nav-pills mb-3" id="nav-tab" role="tablist">
                    <button class="nav-link me-1 mb-1 active" id="nav-en2-tab" data-bs-toggle="tab" data-bs-target="#nav-en2" type="button" role="tab" aria-controls="nav-en2" aria-selected="true">
                        English
                    </button>
                    <button class="nav-link me-1 mb-1" id="nav-cn2-tab" data-bs-toggle="tab" data-bs-target="#nav-cn2" type="button" role="tab" aria-controls="nav-cn2" aria-selected="false">
                        简体中文
                    </button>
                    <button class="nav-link me-1 mb-1" id="nav-zh2-tab" data-bs-toggle="tab" data-bs-target="#nav-zh2" type="button" role="tab" aria-controls="nav-zh2" aria-selected="false">
                        繁体中文
                    </button>
                    <button class="nav-link me-1 mb-1" id="nav-ms2-tab" data-bs-toggle="tab" data-bs-target="#nav-ms2" type="button" role="tab" aria-controls="nav-ms2" aria-selected="false">
                        Bahasa Melayu
                    </button>
                    <button class="nav-link me-1 mb-1" id="nav-ko2-tab" data-bs-toggle="tab" data-bs-target="#nav-ko2" type="button" role="tab" aria-controls="nav-ko2" aria-selected="false">
                        한국어 Korean
                    </button>
                    <button class="nav-link me-1 mb-1" id="nav-ne2-tab" data-bs-toggle="tab" data-bs-target="#nav-ne2" type="button" role="tab" aria-controls="nav-ne2" aria-selected="false">
                        नेपाली Nepali
                    </button>
                    <button class="nav-link me-1 mb-1" id="nav-bn2-tab" data-bs-toggle="tab" data-bs-target="#nav-bn2" type="button" role="tab" aria-controls="nav-bn2" aria-selected="false">
                        বাংলা Bengali
                    </button>
                    <button class="nav-link me-1 mb-1" id="nav-my2-tab" data-bs-toggle="tab" data-bs-target="#nav-my2" type="button" role="tab" aria-controls="nav-my2" aria-selected="false">
                        မြန်မာ Myanmar
                    </button>
                    <button class="nav-link me-1 mb-1" id="nav-vi2-tab" data-bs-toggle="tab" data-bs-target="#nav-vi2" type="button" role="tab" aria-controls="nav-vi2" aria-selected="false">
                        Tiếng Việt Vietnamese
                    </button>
                </nav>

                <div class="tab-content" id="nav-tabContent">
                    <section class="tab-pane fade show active" id="nav-en2" role="tabpanel" aria-labelledby="nav-en2-tab" tabindex="0">
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.title');?></label>
                            <input type="text" class="form-control" name="titleEn" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.content');?></label>
                            <textarea class="form-control" rows="5" name="contentEn"></textarea>
                        </div>
                    </section>
                    <section class="tab-pane fade" id="nav-cn2" role="tabpanel" aria-labelledby="nav-cn2-tab" tabindex="0">
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.title');?></label>
                            <input type="text" class="form-control" name="titleCn">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.content');?></label>
                            <textarea class="form-control" rows="5" name="contentCn"></textarea>
                        </div>
                    </section>
                    <section class="tab-pane fade" id="nav-zh2" role="tabpanel" aria-labelledby="nav-zh2-tab" tabindex="0">
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.title');?></label>
                            <input type="text" class="form-control" name="titleZh">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.content');?></label>
                            <textarea class="form-control" rows="5" name="contentZh"></textarea>
                        </div>
                    </section>
                    <section class="tab-pane fade" id="nav-ms2" role="tabpanel" aria-labelledby="nav-ms2-tab" tabindex="0">
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.title');?></label>
                            <input type="text" class="form-control" name="titleMs">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.content');?></label>
                            <textarea class="form-control" rows="5" name="contentMs"></textarea>
                        </div>
                    </section>
                    <section class="tab-pane fade" id="nav-ko2" role="tabpanel" aria-labelledby="nav-ko2-tab" tabindex="0">
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.title');?></label>
                            <input type="text" class="form-control" name="titleKo">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.content');?></label>
                            <textarea class="form-control" rows="5" name="contentKo"></textarea>
                        </div>
                    </section>
                    <section class="tab-pane fade" id="nav-ne2" role="tabpanel" aria-labelledby="nav-ne2-tab" tabindex="0">
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.title');?></label>
                            <input type="text" class="form-control" name="titleNe">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.content');?></label>
                            <textarea class="form-control" rows="5" name="contentNe"></textarea>
                        </div>
                    </section>
                    <section class="tab-pane fade" id="nav-bn2" role="tabpanel" aria-labelledby="nav-bn2-tab" tabindex="0">
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.title');?></label>
                            <input type="text" class="form-control" name="titleBn">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.content');?></label>
                            <textarea class="form-control" rows="5" name="contentBn"></textarea>
                        </div>
                    </section>
                    <section class="tab-pane fade" id="nav-my2" role="tabpanel" aria-labelledby="nav-my2-tab" tabindex="0">
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.title');?></label>
                            <input type="text" class="form-control" name="titleMy">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.content');?></label>
                            <textarea class="form-control" rows="5" name="contentMy"></textarea>
                        </div>
                    </section>
                    <section class="tab-pane fade" id="nav-vi2" role="tabpanel" aria-labelledby="nav-vi2-tab" tabindex="0">
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.title');?></label>
                            <input type="text" class="form-control" name="titleVi">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.content');?></label>
                            <textarea class="form-control" rows="5" name="contentVi"></textarea>
                        </div>
                    </section>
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
<!--- End Modify Marquee Announcement --->

<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('.sidebar .sidebar-link[data-page=announcement]').addClass('active');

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
    const anncTable = $('#anncTable').DataTable({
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
                url: '/list/all-announcements',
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

    $('.filterForm').off().on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            anncTable.draw();
        }
    });

    // Add Marquee Announcement
    $('.addMarqueeAnncForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.addMarqueeAnncForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/announcement/add-popup-announcement', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    $('.modal-marqueeAnnouncement').modal('hide');
                    toastMsg(obj.message,obj.code);
                    $('#anncTable').DataTable().ajax.reload(null,false);
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                }
            })
            .done(function() {
                $('.addMarqueeAnncForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.addMarqueeAnncForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });

    const marqueeAnnouncementEvent = document.getElementById('modal-marqueeAnnouncement');
    marqueeAnnouncementEvent.addEventListener('shown.bs.modal', event => {
    });
    marqueeAnnouncementEvent.addEventListener('hidden.bs.modal', event => {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Add Marquee Announcement

    // Modify Marquee Announcement
    $('.modifyMarqueeAnncForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyMarqueeAnncForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/announcement/modify-popup-announcement', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    $('.modal-modifyMarquee').modal('hide');
                    toastMsg(obj.message,obj.code);
                    $('#anncTable').DataTable().ajax.reload(null,false);
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                }
            })
            .done(function() {
                $('.modifyMarqueeAnncForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.modifyMarqueeAnncForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });

    const modifyMarqueeEvent = document.getElementById('modal-modifyMarquee');
    modifyMarqueeEvent.addEventListener('shown.bs.modal', event => {
    });
    modifyMarqueeEvent.addEventListener('hidden.bs.modal', event => {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify Marquee Announcement
});

function getMarquee(announcementId)
{
    generalLoading();
    
    var params = {};
        params['announcementId'] = announcementId;

    $.post('/get-announcement', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-modifyMarquee').modal('toggle');
            $('.modifyMarqueeAnncForm [name="announcementId"]').val(obj.data.id);

            var titleEn,contentEn;
            titleEn = obj.data.title.en==='undefined' ? '' : obj.data.title.en;
            contentEn = obj.data.content.en==='undefined' ? '' : obj.data.content.en;
            $('.modifyMarqueeAnncForm [name="titleEn"]').val(titleEn);
            $('.modifyMarqueeAnncForm [name="contentEn"]').val(contentEn);

            var titleCn,contentCn;
            titleCn = obj.data.title.zh==='undefined' ? '' : obj.data.title.zh;
            contentCn = obj.data.content.zh==='undefined' ? '' : obj.data.content.zh;
            $('.modifyMarqueeAnncForm [name="titleCn"]').val(titleCn);
            $('.modifyMarqueeAnncForm [name="contentCn"]').val(contentCn);

            var titleZh,contentZh;
            titleZh = obj.data.title.zh_hant==='undefined' ? '' : obj.data.title.zh_hant;
            contentZh = obj.data.content.zh_hant==='undefined' ? '' : obj.data.content.zh_hant;
            $('.modifyMarqueeAnncForm [name="titleZh"]').val(titleZh);
            $('.modifyMarqueeAnncForm [name="contentZh"]').val(contentZh);

            var titleKo,contentKo;
            titleKo = obj.data.title.ko==='undefined' ? '' : obj.data.title.ko;
            contentKo = obj.data.content.ko==='undefined' ? '' : obj.data.content.ko;
            $('.modifyMarqueeAnncForm [name="titleKo"]').val(titleKo);
            $('.modifyMarqueeAnncForm [name="contentKo"]').val(contentKo);

            var titleNe,contentNe;
            titleNe = obj.data.title.ne==='undefined' ? '' : obj.data.title.ne;
            contentNe = obj.data.content.ne==='undefined' ? '' : obj.data.content.ne;
            $('.modifyMarqueeAnncForm [name="titleNe"]').val(titleNe);
            $('.modifyMarqueeAnncForm [name="contentNe"]').val(contentNe);

            var titleBn,contentBn;
            titleBn = obj.data.title.bn==='undefined' ? '' : obj.data.title.bn;
            contentBn = obj.data.content.bn==='undefined' ? '' : obj.data.content.bn;
            $('.modifyMarqueeAnncForm [name="titleBn"]').val(titleBn);
            $('.modifyMarqueeAnncForm [name="contentBn"]').val(contentBn);

            var titleMy,contentMy;
            titleMy = obj.data.title.my==='undefined' ? '' : obj.data.title.my;
            contentMy = obj.data.content.my==='undefined' ? '' : obj.data.content.my;
            $('.modifyMarqueeAnncForm [name="titleMy"]').val(titleMy);
            $('.modifyMarqueeAnncForm [name="contentMy"]').val(contentMy);

            var titleVi,contentVi;
            titleVi = obj.data.title.vi==='undefined' ? '' : obj.data.title.vi;
            contentVi = obj.data.content.vi==='undefined' ? '' : obj.data.content.vi;
            $('.modifyMarqueeAnncForm [name="titleVi"]').val(titleVi);
            $('.modifyMarqueeAnncForm [name="contentVi"]').val(contentVi);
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

function changeAnnouncementStatus(announcementId,anncStatus)
{
    generalLoading();
    
    var params = {};
        params['announcementId'] = announcementId;
        params['status'] = anncStatus;

    $.post('/announcement/modify-status', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            toastMsg(obj.message,obj.code);
            $('#anncTable').DataTable().ajax.reload(null,false);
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