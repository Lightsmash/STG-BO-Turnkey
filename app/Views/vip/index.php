<h2 class="pageTitle"><?=$pageTitle;?></h2>

<div class="card">
    <div class="card-body px-0">
        <!--- Filter --->
        <section class="accordion px-3 mb-3" id="accordionFilterForm">
            <div class="accordion-item border-0 bg-transparent">
                <nav class="text-end mb-2">
                    <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="modal" data-bs-target=".modal-addVipLevel">
                        <div class="d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                            <?=lang('Nav.level');?>
                        </div>
                    </a>
                </nav>
            </div>
        </section>
        <!--- End Filter --->

        <!--- Table --->
        <table id="commTable" class="w-100 nowrap table table-hover">
        <thead>
        <tr>
        <th><?=lang('Input.level');?></th>
        <th><?=lang('Input.depreq');?> (<?=$_ENV['currency'];?>)</th>
        <th><?=lang('Input.reward');?> (<?=$_ENV['currency'];?>)</th>
        <th><?=lang('Input.gcate');?> (%)</th>
        <th><?=lang('Input.action');?></th>
        </tr>
        </thead>
        <tbody></tbody>
        </table>
        <!--- End Table --->

    </div>
</div>

<!--- Add VIP Level --->
<section class="modal fade modal-addVipLevel" id="modal-addVipLevel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-addVipLevel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.addlevel');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation addVipLevelForm','novalidate'=>'novalidate']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.types');?></label>
                    <input type="text" class="form-control" name="vipTypes" value="Deposit" readOnly>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.level');?></label>
                    <input type="number" min="1" class="form-control" name="level" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.depreq');?></label>
                    <div class="input-group">
                        <span class="input-group-text"><?=$_ENV['currency'];?></span>
                        <input type="number" step="any" min="0" pattern="^[0-9]$" class="form-control" name="depReq" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.reward');?></label>
                    <div class="input-group">
                        <span class="input-group-text"><?=$_ENV['currency'];?></span>
                        <input type="number" step="any" min="0" pattern="^[0-9]$" class="form-control" name="reward" required>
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
<!--- End Add VIP Level --->

<!--- Modify VIP --->
<section class="modal fade modal-modifyVip" id="modal-modifyVip" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyVip" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.editvip');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyVipForm','novalidate'=>'novalidate'],['level'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.level');?></label>
                    <input type="number" min="1" class="form-control input-level" readOnly>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.depreq');?></label>
                    <div class="input-group">
                        <span class="input-group-text"><?=$_ENV['currency'];?></span>
                        <input type="number" step="any" min="0" pattern="^[0-9]$" class="form-control" name="depReq" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.reward');?></label>
                    <div class="input-group">
                        <span class="input-group-text"><?=$_ENV['currency'];?></span>
                        <input type="number" step="any" min="0" pattern="^[0-9]$" class="form-control" name="reward" required>
                    </div>
                </div>
                <div class="row gx-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Label.slot');?></label>
                        <div class="input-group">
                            <input type="number" step="any" min="0" pattern="^[0-9]$" class="form-control" name="slotRebate" required>
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Label.casino');?></label>
                        <div class="input-group">
                            <input type="number" step="any" min="0" pattern="^[0-9]$" class="form-control" name="casinoRebate" required>
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Label.sport');?></label>
                        <div class="input-group">
                            <input type="number" step="any" min="0" pattern="^[0-9]$" class="form-control" name="sportRebate" required>
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Label.fishing');?></label>
                        <div class="input-group">
                            <input type="number" step="any" min="0" pattern="^[0-9]$" class="form-control" name="fishRebate" required>
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Label.arcade');?></label>
                        <div class="input-group">
                            <input type="number" step="any" min="0" pattern="^[0-9]$" class="form-control" name="arcadeRebate" required>
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Label.esport');?></label>
                        <div class="input-group">
                            <input type="number" step="any" min="0" pattern="^[0-9]$" class="form-control" name="virtualRebate" required>
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Label.lottery');?></label>
                        <div class="input-group">
                            <input type="number" step="any" min="0" pattern="^[0-9]$" class="form-control" name="lotteryRebate" required>
                            <span class="input-group-text">%</span>
                        </div>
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
<!--- End Modify VIP --->

<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('[data-page=commission] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=setting-vip]').addClass('active');
    $('#commission').addClass('show');
    $('.sidebar-nav [data-page=setting-vip]').addClass('active');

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

    const commTable = $('#commTable').DataTable({
        dom: "<'row'<'col-12 overflow-auto'tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
        ajax: {
            type : "GET",
            contentType: "application/json; charset=utf-8",
            url: "/list/vip-ranking",
            dataSrc: function(res) {
                // if(res == "no data") {
                //     return [];
                // } else {
                //     return res.data;
                // }
                if( res.code==0 )
                {
                    if( res.data!="no data" ) {
                        return res.data;
                    } else {
                        return [];
                    }
                } else {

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
        pageLength: 20,
        aoColumnDefs: [{
            aTargets: [1,2],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            },
            fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                parseFloat(sData) < 0 ? $(nTd).addClass('text-danger') :  '';
            }
        }]
    });

    // Add VIP Level
    $('.addVipLevelForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.addVipLevelForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/vip-ranking/add-vip-level', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#commTable').DataTable().ajax.reload(null,false);
                        $('.modal-addVipLevel').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.addVipLevelForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.addVipLevelForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.addVipLevelForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const addVipLevelEvent = document.getElementById('modal-addVipLevel');
    addVipLevelEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Add VIP Level

    // Modify VIP
    $('.modifyVipForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyVipForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/vip-ranking/modify-vip', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#commTable').DataTable().ajax.reload(null,false);
                        $('.modal-modifyVip').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyVipForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyVipForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyVipForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifyVipEvent = document.getElementById('modal-modifyVip');
    modifyVipEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify VIP
});

function modifyVip(level,depReq,reward,category)
{
    $('.modal-modifyVip').modal('toggle');
    $('.modifyVipForm .input-level').val(level);

    $('.modifyVipForm [name="level"]').val(level);
    $('.modifyVipForm [name="depReq"]').val(depReq);
    $('.modifyVipForm [name="reward"]').val(reward);

    const categoryRate = atob(category);
    const obj = JSON.parse(categoryRate);
    $('.modifyVipForm [name="slotRebate"]').val(obj.slot);
    $('.modifyVipForm [name="casinoRebate"]').val(obj.live_casino);
    $('.modifyVipForm [name="sportRebate"]').val(obj.sport);
    $('.modifyVipForm [name="fishRebate"]').val(obj.fishing);
    $('.modifyVipForm [name="arcadeRebate"]').val(obj.arcade);
    $('.modifyVipForm [name="virtualRebate"]').val(obj.virtual);
    $('.modifyVipForm [name="lotteryRebate"]').val(obj.lottery);
}
</script>