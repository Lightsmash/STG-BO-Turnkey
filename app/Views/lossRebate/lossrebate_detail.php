<section class="d-flex justify-content-between align-items-center">
    <h2 class="pageTitle"><?=$pageTitle;?></h2>
    <nav class="text-end px-3 mb-3">
        <a class="text-decoration-none btn btn-danger rounded" href="<?=base_url('commission/affiliate/loss-rebate');?>">
            <div class="d-flex align-items-center">
                <i class="fi fi-ts-arrow-left me-1"></i>
                <?=lang('Nav.back');?>
            </div>
        </a>
    </nav>
</section>

<div class="card">
    <div class="card-body px-0">
        <!--- Filter --->
        <nav class="text-end px-3 mb-3">
            <a class="text-decoration-none btn btn-light-dark rounded" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#modal-addLevel">
                <div class="d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                    <?=lang('Nav.level');?>
                </div>
            </a>
        </nav>
        <!--- End Filter --->
        
        <!--- Game Category --->
        <nav class="nav nav-pills m-3" id="nav-tab" role="tablist">
            <button class="nav-link me-1 mb-1 active" id="nav-slot-tab" data-bs-toggle="tab" data-bs-target="#nav-slot" type="button" role="tab" aria-controls="nav-slot" aria-selected="true">Slot</button>
            <button class="nav-link me-1 mb-1" id="nav-casino-tab" data-bs-toggle="tab" data-bs-target="#nav-casino" type="button" role="tab" aria-controls="nav-casino" aria-selected="false">Live Casino</button>
            <button class="nav-link me-1 mb-1" id="nav-sport-tab" data-bs-toggle="tab" data-bs-target="#nav-sport" type="button" role="tab" aria-controls="nav-sport" aria-selected="false">Sport</button>
            <button class="nav-link me-1 mb-1" id="nav-fish-tab" data-bs-toggle="tab" data-bs-target="#nav-fish" type="button" role="tab" aria-controls="nav-fish" aria-selected="false">Fish</button>
            <button class="nav-link me-1 mb-1" id="nav-virtual-tab" data-bs-toggle="tab" data-bs-target="#nav-virtual" type="button" role="tab" aria-controls="nav-virtual" aria-selected="false">Virtual</button>
            <button class="nav-link me-1 mb-1" id="nav-arcade-tab" data-bs-toggle="tab" data-bs-target="#nav-arcade" type="button" role="tab" aria-controls="nav-arcade" aria-selected="false">Arcade</button>
        </nav>
        <!--- End Game Category --->

        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active" id="nav-slot" role="tabpanel" aria-labelledby="nav-slot-tab" tabindex="0">
                <!--- Slot --->
                <table id="slotTable" class="w-100 nowrap table table-hover">
                <thead>
                <tr>
                <th><?=lang('Input.level');?></th>
                <th><?=lang('Input.gprovider');?></th>
                <th><?=lang('Input.rate');?> (%)</th>
                <th><?=lang('Input.action');?></th>
                </tr>
                </thead>
                <tbody></tbody>
                </table>
                <!--- End Slot --->
            </div>
            <div class="tab-pane fade" id="nav-casino" role="tabpanel" aria-labelledby="nav-casino-tab" tabindex="0">
                <!--- Casino --->
                <table id="casinoTable" class="w-100 nowrap table table-hover">
                <thead>
                <tr>
                <th><?=lang('Input.level');?></th>
                <th><?=lang('Input.gprovider');?></th>
                <th><?=lang('Input.rate');?> (%)</th>
                <th><?=lang('Input.action');?></th>
                </tr>
                </thead>
                <tbody></tbody>
                </table>
                <!--- End Casino --->
            </div>
            <div class="tab-pane fade" id="nav-sport" role="tabpanel" aria-labelledby="nav-sport-tab" tabindex="0">
                <!--- Sport --->
                <table id="sportTable" class="w-100 nowrap table table-hover">
                <thead>
                <tr>
                <th><?=lang('Input.level');?></th>
                <th><?=lang('Input.gprovider');?></th>
                <th><?=lang('Input.rate');?> (%)</th>
                <th><?=lang('Input.action');?></th>
                </tr>
                </thead>
                <tbody></tbody>
                </table>
                <!--- End Sport --->
            </div>
            <div class="tab-pane fade" id="nav-fish" role="tabpanel" aria-labelledby="nav-fish-tab" tabindex="0">
                <!--- Fishing --->
                <table id="fishTable" class="w-100 nowrap table table-hover">
                <thead>
                <tr>
                <th><?=lang('Input.level');?></th>
                <th><?=lang('Input.gprovider');?></th>
                <th><?=lang('Input.rate');?> (%)</th>
                <th><?=lang('Input.action');?></th>
                </tr>
                </thead>
                <tbody></tbody>
                </table>
                <!--- End Fishing --->
            </div>
            <div class="tab-pane fade" id="nav-virtual" role="tabpanel" aria-labelledby="nav-virtual-tab" tabindex="0">
                <!--- Virtual --->
                <table id="virtualTable" class="w-100 nowrap table table-hover">
                <thead>
                <tr>
                <th><?=lang('Input.level');?></th>
                <th><?=lang('Input.gprovider');?></th>
                <th><?=lang('Input.rate');?> (%)</th>
                <th><?=lang('Input.action');?></th>
                </tr>
                </thead>
                <tbody></tbody>
                </table>
                <!--- End Virtual --->
            </div>
            <div class="tab-pane fade" id="nav-arcade" role="tabpanel" aria-labelledby="nav-arcade-tab" tabindex="0">
                <!--- Arcade --->
                <table id="arcadeTable" class="w-100 nowrap table table-hover">
                <thead>
                <tr>
                <th><?=lang('Input.level');?></th>
                <th><?=lang('Input.gprovider');?></th>
                <th><?=lang('Input.rate');?> (%)</th>
                <th><?=lang('Input.action');?></th>
                </tr>
                </thead>
                <tbody></tbody>
                </table>
                <!--- End Arcade --->
            </div>
        </div>

    </div>
</div>

<!--- Add Level --->
<section class="modal fade modal-addLevel" id="modal-addLevel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-addLevel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.addlevel');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation addAffLevelForm','novalidate'=>'novalidate'],['domTable'=>'','lossRebateId'=>$lossRebateId]);?>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.gcate');?></label>
                        <input type="text" class="form-control-plaintext" name="gameCategory" readonly>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.level');?></label>
                        <input type="text" class="form-control" name="level" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.rate');?></label>
                    <div class="input-group">
                        <input type="number" step="any" class="form-control" name="percentage" required>
                        <span class="input-group-text">%</span>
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
<!--- End Add Level --->

<!--- Modify Affiliate --->
<section class="modal fade modal-modifyAffiliate" id="modal-modifyAffiliate" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-modifyAffiliate" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.editaff');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyAffRateForm','novalidate'=>'novalidate'],['domTable'=>'','lossRebateId'=>'','gameCategory'=>'','level'=>'']);?>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.gcate');?></label>
                        <input type="text" class="form-control-plaintext input-category" readonly>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                        <label class="form-label"><?=lang('Input.level');?></label>
                        <input type="text" class="form-control-plaintext input-level" readonly>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.rate');?></label>
                    <div class="input-group">
                        <input type="number" step="any" class="form-control" name="percentage" required>
                        <span class="input-group-text">%</span>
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
<!--- End Modify Affiliate --->

<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('[data-page=commission] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=setting-affiliate-lossRebate]').addClass('active');
    $('#commission').addClass('show');
    $('.sidebar-nav [data-page=setting-affiliate-lossRebate]').addClass('active');

    airdatepicker();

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

    const slotTable = $('#slotTable').DataTable({
        dom: "<'d-block'<''tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
        ajax: {
            type : "GET",
            contentType: "application/json; charset=utf-8",
            url: "/list/affiliate-loss-rebate-percentage/<?=$lossRebateId;?>/slot",
            dataSrc: function(json) {
                if(json == "no data") {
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
        pageLength: 15,
    });

    // Category
    const tabSlotEvent = document.querySelector('[data-bs-target="#nav-slot"]');
    tabSlotEvent.addEventListener('shown.bs.tab', function (event) {
        commTable("<?=$lossRebateId;?>","slot","slotTable");
        $('.addAffLevelForm [name="domTable"]').val('slotTable');
        $('.addAffLevelForm [name=gameCategory]').val('slot');
    });

    const tabCasinoEvent = document.querySelector('[data-bs-target="#nav-casino"]');
    tabCasinoEvent.addEventListener('shown.bs.tab', function (event) {
        commTable("<?=$lossRebateId;?>","live_casino","casinoTable");
        $('.addAffLevelForm [name="domTable"]').val('casinoTable');
        $('.addAffLevelForm [name=gameCategory]').val('live_casino');
    });

    const tabSportEvent = document.querySelector('[data-bs-target="#nav-sport"]');
    tabSportEvent.addEventListener('shown.bs.tab', function (event) {
        commTable("<?=$lossRebateId;?>","sport","sportTable");
        $('.addAffLevelForm [name="domTable"]').val('sportTable');
        $('.addAffLevelForm [name=gameCategory]').val('sport');
    });

    const tabFishEvent = document.querySelector('[data-bs-target="#nav-fish"]');
    tabFishEvent.addEventListener('shown.bs.tab', function (event) {
        commTable("<?=$lossRebateId;?>","fishing","fishTable");
        $('.addAffLevelForm [name="domTable"]').val('fishTable');
        $('.addAffLevelForm [name=gameCategory]').val('fishing');
    });

    const tabVirtualEvent = document.querySelector('[data-bs-target="#nav-virtual"]');
    tabVirtualEvent.addEventListener('shown.bs.tab', function (event) {
        commTable("<?=$lossRebateId;?>","virtual","virtualTable");
        $('.addAffLevelForm [name="domTable"]').val('virtualTable');
        $('.addAffLevelForm [name=gameCategory]').val('virtual');
    });

    const tabArcadeEvent = document.querySelector('[data-bs-target="#nav-arcade"]');
    tabArcadeEvent.addEventListener('shown.bs.tab', function (event) {
        commTable("<?=$lossRebateId;?>","arcade","arcadeTable");
        $('.addAffLevelForm [name="domTable"]').val('arcadeTable');
        $('.addAffLevelForm [name=gameCategory]').val('arcade');
    });
    // End Category

    // Add Level
    $('.addAffLevelForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.addAffLevelForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/affiliate-loss-rebate/add-level', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => {
                        $('#'+params['domTable']).DataTable().ajax.reload(null,false);
                        $('.modal-addLevel').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.addAffLevelForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.addAffLevelForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.addAffLevelForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const addLevelEvent = document.getElementById('modal-addLevel');
    addLevelEvent.addEventListener('shown.bs.modal', event => {
    });
    addLevelEvent.addEventListener('hidden.bs.modal', event => {
        $('form').removeClass('was-validated');
        $('.addAffLevelForm [name=level]').val('');
        $('.addAffLevelForm [name=percentage]').val('');
        // $('form').trigger('reset');
    });
    // End Add Level

    // Modify Affiliate
    $('.modifyAffRateForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyAffRateForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/affiliate-loss-rebate/set-percentage', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => {
                        $('#'+params['domTable']).DataTable().ajax.reload(null,false);
                        $('.modal-modifyAffiliate').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyAffRateForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyAffRateForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyAffRateForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const modifyAffiliateEvent = document.getElementById('modal-modifyAffiliate');
    modifyAffiliateEvent.addEventListener('shown.bs.modal', event => {
    });
    modifyAffiliateEvent.addEventListener('hidden.bs.modal', event => {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Modify Affiliate
});

function getAffiliateProvider(lossRebateId,level,gameCategory,percentage)
{
    // generalLoading();
    $('.modal-modifyAffiliate').modal('toggle');
    $('.modifyAffRateForm .input-category').val(gameCategory);
    $('.modifyAffRateForm .input-level').val(level);

    $('.modifyAffRateForm [name="lossRebateId"]').val(lossRebateId);
    $('.modifyAffRateForm [name="gameCategory"]').val(gameCategory);
    $('.modifyAffRateForm [name="level"]').val(level);
    $('.modifyAffRateForm [name="percentage"]').val(percentage);
    
    if( gameCategory=='slot' )
    {
        $('.modifyAffRateForm [name="domTable"]').val('slotTable');
    }
    else if( gameCategory=='live_casino' )
    {
        $('.modifyAffRateForm [name="domTable"]').val('casinoTable');
    }
    else if( gameCategory=='sport' )
    {
        $('.modifyAffRateForm [name="domTable"]').val('sportTable');
    }
    else if( gameCategory=='fishing' )
    {
        $('.modifyAffRateForm [name="domTable"]').val('fishTable');
    }
    else if( gameCategory=='virtual' )
    {
        $('.modifyAffRateForm [name="domTable"]').val('virtualTable');
    }
    else if( gameCategory=='arcade' )
    {
        $('.modifyAffRateForm [name="domTable"]').val('arcadeTable');
    }
}

async function commTable(lossRebateId,gameCategory,dom)
{
    const commTable = $('#'+dom).DataTable({
        dom: "<'d-block'<''tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
        ajax: {
            type : "GET",
            contentType: "application/json; charset=utf-8",
            url: "/list/affiliate-loss-rebate-percentage/"+lossRebateId+"/"+gameCategory,
            dataSrc: function(res) {
                // console.log(res.code);
                if( res.code==0 && res.data!="no data" ) {
                    return res.data;
                }
                else if( res.code==88 && res.data!="no data" ) {
                    // commTable(lossRebateId,gameCategory,dom);
                    $('#'+dom).DataTable().ajax.reload(null,false);
                }
                else {
                    return [];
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
        pageLength: 15,
    });

    commTable.draw();
}
</script>