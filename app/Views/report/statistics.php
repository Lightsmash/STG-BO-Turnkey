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
                        <?=form_open('',['class'=>'row g-2 align-items-center filterForm','novalidate'=>'novalidate'],['parent'=>$parent]);?>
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

        <!--- Statistic --->
        <div class="p-3">
            <dl class="row g-3">
                <!--- Direct --->
                <dd class="col-xl-3 col-lg-3 col-md-3 col-12">
                    <div class="input-group">
                        <span class="input-group-text bg-success-subtle text-success-emphasis"><?=lang('Label.directmember');?></span>
                        <input type="text" class="form-control bg-white border-success-subtle" name="numDirectMembers" readOnly>
                    </div>
                </dd>
                <dd class="col-xl-3 col-lg-3 col-md-3 col-12">
                    <div class="input-group">
                        <span class="input-group-text bg-success-subtle text-success-emphasis"><?=lang('Label.directagent');?></span>
                        <input type="text" class="form-control bg-white border-success-subtle" name="numDirectAgents" readOnly>
                    </div>
                </dd>
                <!--- End Direct --->
                <!--- Downline --->
                <dd class="col-xl-3 col-lg-3 col-md-3 col-12">
                    <div class="input-group">
                        <span class="input-group-text bg-primary-subtle text-primary-emphasis"><?=lang('Label.downlinemember');?></span>
                        <input type="text" class="form-control bg-white border-success-subtle" name="numDownlineMembers" readOnly>
                    </div>
                </dd>
                <dd class="col-xl-3 col-lg-3 col-md-3 col-12">
                    <div class="input-group">
                        <span class="input-group-text bg-primary-subtle text-primary-emphasis"><?=lang('Label.downlineag');?></span>
                        <input type="text" class="form-control bg-white border-primary-subtle" name="numDownlineAgents" readOnly>
                    </div>
                </dd>
                <!--- End Downline --->
            </dl>

            <dl class="row g-3">
                <!--- Direct --->
                <dd class="col-xl-3 col-lg-3 col-md-3 col-12">
                    <div class="input-group">
                        <span class="input-group-text bg-success-subtle text-success-emphasis"><?=lang('Label.directuserdep');?></span>
                        <input type="text" class="form-control bg-white border-success-subtle" name="directDep" readOnly>
                    </div>
                </dd>
                <dd class="col-xl-3 col-lg-3 col-md-3 col-12">
                    <div class="input-group">
                        <span class="input-group-text bg-danger-subtle text-danger-emphasis"><?=lang('Label.directuserwit');?></span>
                        <input type="text" class="form-control bg-white border-danger-subtle" name="directWit" readOnly>
                    </div>
                </dd>
                <!--- End Direct --->
                <!--- Downline --->
                <dd class="col-xl-3 col-lg-3 col-md-3 col-12">
                    <div class="input-group">
                        <span class="input-group-text bg-success-subtle text-success-emphasis"><?=lang('Label.downlineuserdep');?></span>
                        <input type="text" class="form-control bg-white border-success-subtle" name="downlineDep" readOnly>
                    </div>
                </dd>
                <dd class="col-xl-3 col-lg-3 col-md-3 col-12">
                    <div class="input-group">
                        <span class="input-group-text bg-danger-subtle text-danger-emphasis"><?=lang('Label.downlineuserwit');?></span>
                        <input type="text" class="form-control bg-white border-danger-subtle" name="downlineWit" readOnly>
                    </div>
                </dd>
                <!--- End Downline --->
            </dl>
        </div>
        <!--- End Statistic --->

        <h5 class="p-3"><?=lang('Validation.topgcate',[10]);?></h5>

        <!--- Table --->
        <table id="topGameCateTable" class="w-100 nowrap table table-hover">
        <thead>
        <tr>
        <th><?=lang('Input.gcate');?></th>
        <th><?=lang('Input.betcount');?></th>
        <th><?=lang('Input.bet');?></th>
        <th><?=lang('Input.turnover');?></th>
        <th><?=lang('Input.win');?></th>
        <th><?=lang('Input.winlose');?></th>
        </tr>
        </thead>
        <tfoot>
            <tr>
            <th class="text-end"><?=lang('Label.total');?></th>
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

        <h5 class="mt-3 p-3"><?=lang('Validation.topgprovider',[10]);?></h5>

        <!--- Table --->
        <table id="topGameProviderTable" class="w-100 nowrap table table-hover">
        <thead>
        <tr>
        <th><?=lang('Input.gprovider');?></th>
        <th><?=lang('Input.betcount');?></th>
        <th><?=lang('Input.bet');?></th>
        <th><?=lang('Input.turnover');?></th>
        <th><?=lang('Input.win');?></th>
        <th><?=lang('Input.winlose');?></th>
        </tr>
        </thead>
        <tfoot>
            <tr>
            <th class="text-end"><?=lang('Label.total');?></th>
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
    $('[data-page=report] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=statistics]').addClass('active');
    $('#report').addClass('show');
    $('.sidebar-nav [data-page=statistics]').addClass('active');

    airdatepicker();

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
    const topGameCateTable = $('#topGameCateTable').DataTable({
        dom: "<'d-block'<'overflow-auto'tr>>",
        language: langs,
        ordering: false,
        paging: false,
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
            
            var payload = JSON.stringify({
                pageindex: pageindex,
                rowperpage: data.length,
                parent: parent,
                start: startdate,
                end: enddate,
            });

            $.ajax({
                url: '/list/statistic',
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
                                data: res.data.top_category
                            });

                            $('[name="numDirectMembers"]').val(res.data.user.direct_members);
                            $('[name="numDirectAgents"]').val(res.data.user.direct_agents);
                            $('[name="numDownlineMembers"]').val(res.data.user.downline_members);
                            $('[name="numDownlineAgents"]').val(res.data.user.downline_agents);

                            $('[name="directDep"]').val(parseFloat(res.data.payment.direct_users_deposit).toFixed(2));
                            $('[name="directWit"]').val(parseFloat(res.data.payment.direct_users_withdrawal).toFixed(2));
                            $('[name="downlineDep"]').val(parseFloat(res.data.payment.downline_users_deposit).toFixed(2));
                            $('[name="downlineWit"]').val(parseFloat(res.data.payment.downline_users_withdrawal).toFixed(2));
                            topGameProvider(res.data.top_provider);
                        } else {
                            callback({
                                recordsTotal: 0,
                                recordsFiltered: 0,
                                data: []
                            });

                            topGameProvider([]);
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
                    let col = 1;
                    let startCol = index + col;
                    
                    if( startCol<6 )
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
            aTargets: [2,3,4],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            },
            fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                parseFloat(sData) < 0 ? $(nTd).addClass('text-danger') :  '';
            }
        },
        {
            aTargets: [5],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            },
            fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                parseFloat(sData) < 0 ? $(nTd).addClass('text-danger') :  parseFloat(sData) > 0 ? $(nTd).addClass('text-success') : '';
            }
        }]
    });

    $('.filterForm').off().on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            topGameCateTable.draw();
        }
    });
});

function topGameProvider(dataArr)
{
    const topGameProviderTable = $('#topGameProviderTable').DataTable({
        dom: "<'row'<'col-12 overflow-auto'tr>>",
        language: langs,
        ordering: false,
        paging: false,
        deferRender: true,
        processing: true,
        destroy: true,
        data: dataArr,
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
                    let col = 1;
                    let startCol = index + col;
                    
                    if( startCol<6 )
                    {
                        var totalOverAllPage = api.column(startCol).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
                        var truncate = parseFloat(totalOverAllPage).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
                        var sum = parseFloat(truncate) < 0 ? '<span class="text-danger">'+truncate+'</span>' : truncate;
                        $(api.column(startCol).footer()).html(sum);
                    }
                });
            } 
        },
        aoColumnDefs: [{
            aTargets: [2,3,4],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            },
            fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                parseFloat(sData) < 0 ? $(nTd).addClass('text-danger') :  '';
            }
        },
        {
            aTargets: [5],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            },
            fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                parseFloat(sData) < 0 ? $(nTd).addClass('text-danger') :  parseFloat(sData) > 0 ? $(nTd).addClass('text-success') : '';
            }
        }],
    });
}
</script>