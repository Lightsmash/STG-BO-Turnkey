<h2 class="pageTitle"><?=$pageTitle;?></h2>

<div class="card mb-3">
    <div class="card-body">
        <?=form_open('',['class'=>'form-validation row g-2 align-items-center modifyAffLossRebateEffectiveForm','novalidate'=>'novalidate']);?>
        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="activeLossRebate" name="activeLossRebate" value="true" switch>
                <label class="form-check-label m-0" for="activeLossRebate"><?=lang('Input.activelb');?></label>
            </div>
        </div>
        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
            <div class="input-group">
                <span class="input-group-text"><?=lang('Input.maxday');?></span>
                <input type="number" min="1" class="form-control" name="effectDays">
            </div>
        </div>
        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
            <div class="input-group">
                <span class="input-group-text"><?=lang('Input.maxpayout');?></span>
                <input type="number" min="0" class="form-control" name="maxRebate">
            </div>
        </div>
        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="levelGroup" name="levelGroup" value="true" switch>
                <label class="form-check-label m-0" for="levelGroup"><?=lang('Input.lvlgroup');?></label>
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
        <table id="commTable" class="w-100 nowrap table table-hover">
        <thead>
        <tr>
        <th><?=lang('Input.gprovider');?></th>
        <th><?=lang('Input.action');?></th>
        </tr>
        </thead>
        <tbody></tbody>
        </table>
        <!--- End Table --->

    </div>
</div>

<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('[data-page=commission] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=setting-affiliate-lossRebate]').addClass('active');
    $('#commission').addClass('show');
    $('.sidebar-nav [data-page=setting-affiliate-lossRebate]').addClass('active');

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

    const commTable = $('#commTable').DataTable({
        dom: "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'l><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'f>>" + "<'row'<'col-12 overflow-auto'tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
        ajax: {
            type : "GET",
            contentType: "application/json; charset=utf-8",
            url: "/list/affiliate-loss-rebate",
            dataSrc: function(res) {
                // if(res == "no data") {
                //     return [];
                // } else {
                //     return res.data;
                // }
                if( res.code==0 )
                {
                    if( res.data!="no data" ) {
                        // alert(res.effectDays);
                        $('.modifyAffLossRebateEffectiveForm [name="activeLossRebate"]#activeLossRebate').prop("checked", res.status);
                        $('.modifyAffLossRebateEffectiveForm [name="levelGroup"]#levelGroup').prop("checked", res.level_group);

                        $('.modifyAffLossRebateEffectiveForm [name="effectDays"]').val(res.effectDays);
                        $('.modifyAffLossRebateEffectiveForm [name="maxRebate"]').val(res.max_payout);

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
        deferRender: true
    });

    // Modify Loss Rebate
    $('.modifyAffLossRebateEffectiveForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyAffLossRebateEffectiveForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/affiliate-loss-rebate/set-settings', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#commTable').DataTable().ajax.reload(null,false);
                        $('form').removeClass('was-validated');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyAffLossRebateEffectiveForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyAffLossRebateEffectiveForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyAffLossRebateEffectiveForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Loss Rebate
});
</script>