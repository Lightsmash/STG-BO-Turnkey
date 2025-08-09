<h2 class="pageTitle"><?=$pageTitle;?></h2>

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
                            <input type="text" class="form-control" placeholder="<?=lang('Input.payid');?>" name="payId">
                        </div>
                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                            <input type="text" class="form-control" placeholder="<?=lang('Input.merchantref');?>" name="merchantRef">
                        </div>
                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                            <input type="text" class="form-control" placeholder="<?=lang('Input.username');?>" name="username" value="<?=$parent?>">
                        </div>
                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                            <select class="form-select" name="transactionType" id="list-transactionType"></select>
                        </div>
                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                            <select class="form-select" name="payMethod">
                            <option value=""><?=lang('Input.selectpaymethod');?></option>
                            <option value="bank_deposit"><?=lang('Label.banktransfer');?></option>
                            <option value="payment_gateway"><?=lang('Label.paygateway');?></option>
                            </select>
                        </div>
                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                            <select class="form-select" name="walletType" id="list-walletType"></select>
                        </div>
                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                            <select class="form-select" name="status">
                            <option value="" selected><?=lang('Input.selectstatus');?></option>
                            <option value="Approved"><?=lang('Label.success');?></option>
                            <option value="Rejected"><?=lang('Label.fail');?></option>
                            <option value="Pending"><?=lang('Label.pending');?></option>
                            </select>
                        </div>
                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                            <input type="text" class="form-control" placeholder="<?=lang('Input.approveby');?>" name="approvedBy">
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

        <!--- Total --->
        <!---
        <section class="mt-3 p-3">
            <label class="d-inline-flex m-0 px-2 py-1 fw-normal text-primary-emphasis bg-primary-subtle border border-primary-subtle rounded">
                <?//=lang('Input.totaladjust');?>: <span class="ms-1 totalAdjustment">0.00</span>
            </label>
        </section>
        --->
        <!--- End Total --->

        <!--- Table --->
        <table id="historyTable" class="w-100 nowrap table table-hover">
        <thead>
            <tr>
            <th><?=lang('Input.createddate');?></th>
            <th><?=lang('Input.payid');?></th>
            <th><?=lang('Input.merchantref');?></th>
            <th><?=lang('Input.status');?></th>
            <th><?=lang('Input.username');?></th>
            <th><?=lang('Input.fname');?></th>
            <th><?=lang('Input.tranxtypes');?></th>
            <th><?=lang('Input.currency');?></th>
            <th><?=lang('Input.be4balance');?></th>
            <th><?=lang('Input.amount');?></th>
            <th><?=lang('Input.charges');?></th>
            <th><?=lang('Input.actualamt');?></th>
            <th><?=lang('Input.convertamt');?></th>
            <th><?=lang('Input.afterbalance');?></th>
            <th><?=lang('Input.excludelist');?></th>
            <th><?=lang('Input.remark');?></th>
            <th><?=lang('Input.approveby');?></th>
            <th><?=lang('Input.updatedby');?></th>
            </tr>
        </thead>
        <tfoot>
            <tr>
            <th class="text-end" colspan="8"><?=lang('Label.total');?></th>
            <th class="text-end">&nbsp;</th>
            <th class="text-end">&nbsp;</th>
            <th class="text-end">&nbsp;</th>
            <th class="text-end">&nbsp;</th>
            <th class="text-end">&nbsp;</th>
            <th class="text-end">&nbsp;</th>
            <th class="text-end">&nbsp;</th>
            <th class="text-end">&nbsp;</th>
            <th class="text-end">&nbsp;</th>
            <th class="text-end">&nbsp;</th>
            </tr>
        </tfoot>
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
    $('.sidebar .sidebar-link[data-page=history]').addClass('active');

    airdatepicker();
    getTransactionTypes('list-transactionType');
    getWalletTypes('list-walletType');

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

    var pageindex = 1, debug = false;
    const historyTable = $('#historyTable').DataTable({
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
        pageLength: 20,
        ajax: function(data, callback, settings) {
            if (settings._iRecordsTotal == 0) {
                pageindex = 1;
            } else {
                var pageindex = settings._iDisplayStart/settings._iDisplayLength + 1;
            }

            const parent = $('.filterForm [name=parent]').val();
            const startdate = $('.filterForm [name=startdate]').val();
            const enddate = $('.filterForm [name=enddate]').val();
            const payId = $('.filterForm [name=payId]').val();
            const username = $('.filterForm [name=username]').val();
            const transactionType = $('.filterForm [name=transactionType] option:selected').val();
            const walletType = $('.filterForm [name=walletType] option:selected').val();
            const status = $('.filterForm [name=status] option:selected').val();
            const merchantRef = $('.filterForm [name=merchantRef]').val();
            const payMethod = $('.filterForm [name=payMethod]').val();
            const approvedBy = $('.filterForm [name=approvedBy]').val();
            
            var payload = JSON.stringify({
                pageindex: pageindex,
                rowperpage: data.length,
                parent: parent,
                start: startdate,
                end: enddate,
                payId: payId,
                username: username,
                transactionType: transactionType,
                walletType: walletType,
                status: status,
                merchantRef: merchantRef,
                payMethod: payMethod,
                approvedBy: approvedBy,
            });

            $.ajax({
                url: '/list-transaction-history',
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
        footerCallback: function ( row, data, start, end, display ) {
            var api = this.api(), data;
            var intVal = function(i){ return typeof i === 'string' ? i.replace(/[\$,]/g, '')*1 : typeof i === 'number' ? i : 0; };

            // var grandtotal = api.column(4).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // var subtotal = api.column(4, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // $(api.column(4).footer()).html('<span class="text-primary">' + subtotal.toFixed(2) +' ('+ grandtotal.toFixed(2) +')</span>');

            if( data!='' )
            {
                var totalLength = data[0].length;
                data[0].forEach( (item, index) => {
                    let col = 8;
                    let startCol = index + col;
                    
                    if( startCol<11 )
                    {
                        var totalOverAllPage = api.column(startCol).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
                        var truncate = parseFloat(totalOverAllPage).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
                        var sum = parseFloat(truncate) < 0 ? '<span class="text-danger">'+truncate+'</span>' : truncate;
                        $(api.column(startCol).footer()).html(sum);
                    }
                });
            }
        },
        drawCallback: function() {
            // $('[data-bs-toggle="tooltip"]').tooltip();
            $('[data-bs-toggle="tooltip"]').tooltip('hide').tooltip();
        },
        aoColumnDefs: [{
            aTargets: [8,9,10,11,12,13],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            },
            fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                parseFloat(sData) < 0 ? $(nTd).addClass('text-danger') : '';
            }
        }]
    });

    $('.filterForm').off().on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            historyTable.draw();
        }
    });
});
</script>