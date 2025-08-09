<section class="d-flex justify-content-between align-items-center">
    <h2 class="pageTitle"><?=$pageTitle;?></h2>
    <!-- <nav class="text-end px-3 mb-3">
        <a class="text-decoration-none btn btn-danger rounded" href="<?//=base_url('');?>">
            <div class="d-flex align-items-center">
                <i class="fi fi-ts-arrow-left me-1"></i>
                <?//=lang('Nav.back');?>
            </div>
        </a>
    </nav> -->
</section>

<nav class="nav nav-pills my-3" id="nav-tab" role="tablist">
    <button class="nav-link me-2 mb-1 active" id="nav-summary-tab" data-bs-toggle="tab" data-bs-target="#nav-summary" type="button" role="tab" aria-controls="nav-summary" aria-selected="true"><?=lang('Label.summary');?></button>
    <button class="nav-link me-2 mb-1" id="nav-customSummary-tab" data-bs-toggle="tab" data-bs-target="#nav-customSummary" type="button" role="tab" aria-controls="nav-customSummary" aria-selected="false"><?=lang('Label.customsummary');?></button>
</nav>

<div class="tab-content" id="nav-tabContent">
    <div class="tab-pane fade show active" id="nav-summary" role="tabpanel" aria-labelledby="nav-summary-tab" tabindex="0">
        <!--- Summary --->
        <div class="card">
            <div class="card-body px-0">
                <!--- Table --->
                <table id="bankSummaryTable" class="w-100 table table-hover">
                <thead>
                <tr>
                <th><?=lang('Input.bank');?></th>
                <th><?=lang('Input.accno');?></th>
                <th><?=lang('Input.accholder');?></th>
                <th><?=lang('Input.startbalance');?></th>
                <th><?=lang('Input.totaldep');?></th>
                <th><?=lang('Input.totalwit');?></th>
                <th><?=lang('Input.totalnet');?></th>
                <th><?=lang('Input.action');?></th>
                </tr>
                </thead>
                <tbody></tbody>
                </table>
                <!--- End Table --->
            </div>
        </div>
        <!--- End Summary --->
    </div>
    <div class="tab-pane fade" id="nav-customSummary" role="tabpanel" aria-labelledby="nav-customSummary-tab" tabindex="0">
        <!--- Custom Summary --->
        <div class="card">
            <div class="card-body px-0">
                <!--- Filter --->
                <section class="accordion px-3 mb-3" id="accordionFilterForm">
                    <div class="accordion-item border-0 bg-transparent">
                        <nav class="text-end mb-2">
                            <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="collapse" data-bs-target="#filterForm" aria-expanded="true" aria-controls="filterForm">
                                <div class="d-flex align-items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" data-name="Layer 1" viewBox="0 0 24 24" fill="#343a40" class="me-1" width="15" height="15"><path d="m18,5.92c0-2.162-1.758-3.92-3.92-3.92H3.92C1.758,2,0,3.758,0,5.92c0,.935.335,1.841.944,2.551l5.056,5.899v3.63c0,.315.148.611.4.8l4,3c.177.132.388.2.6.2.152,0,.306-.035.447-.105.339-.169.553-.516.553-.895v-6.63l5.056-5.899c.609-.71.944-1.616.944-2.551Zm-2.462,1.25l-5.297,6.18c-.155.181-.241.412-.241.651v5l-2-1.5v-3.5c0-.239-.085-.47-.241-.651L2.462,7.169c-.298-.348-.462-.792-.462-1.25,0-1.059.861-1.92,1.92-1.92h10.16c1.059,0,1.92.861,1.92,1.92,0,.458-.164.902-.462,1.25Zm8.462,12.831c0,.552-.448,1-1,1h-8c-.552,0-1-.448-1-1s.448-1,1-1h8c.552,0,1,.448,1,1Zm0-4c0,.552-.448,1-1,1h-8c-.552,0-1-.448-1-1s.448-1,1-1h8c.552,0,1,.448,1,1Zm-6-5h5c.552,0,1,.448,1,1s-.448,1-1,1h-5c-.552,0-1-.448-1-1s.448-1,1-1Z"/></svg>
                                    <?=lang('Nav.filter');?>
                                </div>
                            </a>
                        </nav>

                        <div id="filterForm" class="accordion-collapse collapse show" data-bs-parent="#accordionFilterForm">
                            <div class="accordion-body p-0">
                                <?=form_open('',['class'=>'row g-2 align-items-center filterForm','novalidate'=>'novalidate']);?>
                                <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fi fi-rr-calendar-clock"></i></span>
                                        <input type="text" class="form-control start" placeholder="<?=lang('Input.startdate');?>" name="startdate" value="<?=date('Y-m-d');?>" readOnly>
                                    </div>
                                </div>
                                <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fi fi-rr-calendar-clock"></i></span>
                                        <input type="text" class="form-control end" placeholder="<?=lang('Input.enddate');?>" name="enddate" value="<?=date('Y-m-d');?>" readOnly>
                                    </div>
                                </div>
                                <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#FFF" class="me-1" width="15" height="15"><path d="M23.707,22.293l-5.969-5.969a10.016,10.016,0,1,0-1.414,1.414l5.969,5.969a1,1,0,0,0,1.414-1.414ZM10,18a8,8,0,1,1,8-8A8.009,8.009,0,0,1,10,18Z"/></svg>
                                        <?=lang('Nav.search');?>
                                    </button>
                                </div>
                                <?=form_close();?>
                            </div>
                        </div>
                    </div>
                </section>
                <!--- End Filter --->

                <!--- Table --->
                <table id="customSummaryTable" class="w-100 table table-hover">
                <thead>
                <tr>
                <th><?=lang('Input.bank');?></th>
                <th><?=lang('Input.accno');?></th>
                <th><?=lang('Input.accholder');?></th>
                <th><?=lang('Input.totaldep');?></th>
                <th><?=lang('Input.totalwit');?></th>
                <th><?=lang('Input.totalnet');?></th>
                </tr>
                </thead>
                <tbody></tbody>
                </table>
                <!--- End Table --->
            </div>
        </div>
        <!--- End Custom Summary --->
    </div>
</div>

<!--- Modify Start Balance --->
<section class="modal fade modal-setStartBalance" id="modal-setStartBalance" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-setStartBalance" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.editbcstartbalance');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation modifyStartBalanceForm','novalidate'=>'novalidate'],['bankId'=>'']);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.accholder');?></label>
                    <input type="text" class="form-control" name="bankName" readOnly required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.accholder');?></label>
                    <input type="text" class="form-control" name="accHolder" readOnly required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.accno');?></label>
                    <input type="text" class="form-control" name="accNo" readOnly required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.startbalance');?></label>
                    <input type="number" step="any" class="form-control" name="startBalance" required>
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
<!--- End Modify Start Balance --->

<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('.sidebar .sidebar-link[data-page=bankSummary]').addClass('active');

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

    airdatepicker();
    compBankSummary();

    const tabSummaryEvent = document.querySelector('[data-bs-target="#nav-summary"]');
    tabSummaryEvent.addEventListener('shown.bs.tab', function (event) {
        compBankSummary();
    });

    const tabCustomSummaryEvent = document.querySelector('[data-bs-target="#nav-customSummary"]');
    tabCustomSummaryEvent.addEventListener('shown.bs.tab', function (event) {
        compCustomBankSummary();
    });

    // Adjust Start Balance
    $('.modifyStartBalanceForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyStartBalanceForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/company/bank-summary/set-start-balance', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    $('.modal-setStartBalance').modal('hide');
                    toastMsg(obj.message,obj.code);
                    $('#bankSummaryTable').DataTable().ajax.reload(null,false);
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                }
            })
            .done(function() {
                $('.modifyStartBalanceForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.modifyStartBalanceForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });

    const setStartBalanceEvent = document.getElementById('modal-setStartBalance');
    setStartBalanceEvent.addEventListener('hidden.bs.modal', event => {
        $('.modifyStartBalanceForm').removeClass('was-validated');
        $('.modifyStartBalanceForm').trigger('reset');
    });
    // End Adjust Start Balance
});

async function compCustomBankSummary()
{
    var pageindex = 1, debug = false;
    const customSummaryTable = $('#customSummaryTable').DataTable({
        dom: "<'d-block'<''tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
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
        pageLength: 15,
        ajax: function(data, callback, settings) {
            if (settings._iRecordsTotal == 0) {
                pageindex = 1;
            } else {
                var pageindex = settings._iDisplayStart/settings._iDisplayLength + 1;
            }

            const startdate = $('.filterForm [name=startdate]').val();
            const enddate = $('.filterForm [name=enddate]').val();
            
            var payload = JSON.stringify({
                pageindex: pageindex,
                rowperpage: data.length,
                start: startdate,
                end: enddate,
            });

            $.ajax({
                url: '/company/list-custom-bank-summary',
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
        },
        aoColumnDefs: [{
            aTargets: [3],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            },
            fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                parseFloat(sData) < 0 ? $(nTd).addClass('text-danger') :  parseFloat(sData) > 0 ? $(nTd).addClass('text-success') : '';
            }
        }, {
            aTargets: [5],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            },
            fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                parseFloat(sData) < 0 ? $(nTd).addClass('text-danger') :  parseFloat(sData) > 0 ? $(nTd).addClass('text-success') : '';
            }
        }, {
            aTargets: [4],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            },
            fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                parseFloat(sData) > 0 ? $(nTd).addClass('text-danger') : '';
            }
        }]
    });

    $('#nav-customSummary .filterForm').off().on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            customSummaryTable.draw();
        }
    });
}

async function compBankSummary()
{
    var pageindex = 1, debug = false;
    const bankSummaryTable = $('#bankSummaryTable').DataTable({
        dom: "<'d-block'<''tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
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
                url: '/company/list-bank-summary',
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
        },
        aoColumnDefs: [{
            aTargets: [3],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            }
        }, {
            aTargets: [4,6],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            },
            fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                parseFloat(sData) < 0 ? $(nTd).addClass('text-danger') :  parseFloat(sData) > 0 ? $(nTd).addClass('text-success') : '';
            }
        }, {
            aTargets: [5],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            },
            fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                parseFloat(sData) > 0 ? $(nTd).addClass('text-danger') : '';
            }
        }]
    });

    $('#nav-summary .filterForm').off().on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            bankSummaryTable.draw();
        }
    });
}

function setStartBalance(bankId,bankName,accNo,accHolder)
{
    $('.modal-setStartBalance').modal('toggle');
    $('.modal-setStartBalance [name=bankId]').val(bankId);
    $('.modal-setStartBalance [name=bankName]').val(bankName);
    $('.modal-setStartBalance [name=accNo]').val(accNo);
    $('.modal-setStartBalance [name=accHolder]').val(accHolder);
}
</script>