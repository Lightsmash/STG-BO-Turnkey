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
                                <input type="text" class="form-control start" placeholder="<?=lang('Input.startdate');?>" name="startdate" value="<?=date('Y-m-d',strtotime("-1 days"));?>" readOnly>
                            </div>
                        </div>
                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fi fi-rr-calendar-clock"></i></span>
                                <input type="text" class="form-control end" placeholder="<?=lang('Input.enddate');?>" name="enddate" value="<?=date('Y-m-d',strtotime("-1 days"));?>" readOnly>
                            </div>
                        </div>
                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                            <select class="form-select" name="gameProviderId" id="list-gameProviderId"></select>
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
        <table id="winLoseTable" class="w-100 nowrap table table-hover">
        <thead>
        <tr>
        <th><?=lang('Input.gprovider');?></th>
        <th><?=lang('Input.numuser');?></th>
        <th><?=lang('Input.numbet');?></th>
        <th><?=lang('Input.bet');?></th>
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
    $('.sidebar .sidebar-link[data-page=gsummary]').addClass('active');
    $('#report').addClass('show');
    $('.sidebar-nav [data-page=gsummary]').addClass('active');

    airdatepicker();
    getGameProvidersInSelect('list-gameProviderId');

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
    const winLoseTable = $('#winLoseTable').DataTable({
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

            const startdate = $('.filterForm [name=startdate]').val();
            const enddate = $('.filterForm [name=enddate]').val();
            const gameProviderId = $('.filterForm [name=gameProviderId] option:selected').val();
            
            var payload = JSON.stringify({
                pageindex: pageindex,
                rowperpage: data.length,
                start: startdate,
                end: enddate,
                gameProviderId: gameProviderId,
            });

            $.ajax({
                url: '/list-report/games-summary',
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

            // var grandtotal = api.column(4).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // var subtotal = api.column(4, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // let grand = parseFloat(grandtotal).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // let sub = parseFloat(subtotal).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // // $(api.column(4).footer()).html(sub + ' (' + grand + ')');
            // $(api.column(4).footer()).html(sub);

            // var grandtotal2 = api.column(5).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // var subtotal2 = api.column(5, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // let grand2 = parseFloat(grandtotal2).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // let sub2 = parseFloat(subtotal2).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // $(api.column(5).footer()).html(sub2);

            // var grandtotal3 = api.column(6).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // var subtotal3 = api.column(6, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // let grand3 = parseFloat(grandtotal3).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // let sub3 = parseFloat(subtotal3).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // $(api.column(6).footer()).html(sub3);

            // var grandtotal4 = api.column(7).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // var subtotal4 = api.column(7, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // let grand4 = parseFloat(grandtotal4).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // let sub4 = parseFloat(subtotal4).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // $(api.column(7).footer()).html(sub4);

            // var grandtotal5 = api.column(8).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // var subtotal5 = api.column(8, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // let grand5 = parseFloat(grandtotal5).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // let sub5 = parseFloat(subtotal5).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // $(api.column(8).footer()).html(sub5);

            // var grandtotal6 = api.column(9).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // let truncate6 = parseFloat(grandtotal6).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // let sum6 = grandtotal6 < 0 ? '<span class="text-danger">'+truncate6+'</span>' : truncate6;
            // var subtotal6 = api.column(9, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // let sub6 = parseFloat(subtotal6).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // $(api.column(9).footer()).html(sub6);

            // var grandtotal7 = api.column(10).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // var subtotal7 = api.column(10, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // let grand7 = parseFloat(grandtotal7).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // let sub7 = parseFloat(subtotal7).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // $(api.column(10).footer()).html(sub7);

            // var grandtotal8 = api.column(11).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // var subtotal8 = api.column(11, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // let grand8 = parseFloat(grandtotal8).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // let sub8 = parseFloat(subtotal8).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // $(api.column(11).footer()).html(sub8);

            // var grandtotal9 = api.column(12).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // let truncate9 = parseFloat(grandtotal9).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // let sum9 = grandtotal9 < 0 ? '<span class="text-danger">'+truncate9+'</span>' : truncate9;
            // var subtotal9 = api.column(12, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // let sub9 = parseFloat(subtotal9).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // $(api.column(12).footer()).html(sub9);

            // var grandtotal10 = api.column(13).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // var subtotal10 = api.column(13, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // let grand10 = parseFloat(grandtotal10).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // let sub10 = parseFloat(subtotal10).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // $(api.column(13).footer()).html(sub10);

            // var grandtotal11 = api.column(14).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // var subtotal11 = api.column(14, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // let grand11 = parseFloat(grandtotal11).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // let sub11 = parseFloat(subtotal11).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // $(api.column(14).footer()).html(sub11);

            // var grandtotal12 = api.column(15).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // let truncate12 = parseFloat(grandtotal12).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // let sum12 = grandtotal12 < 0 ? '<span class="text-danger">'+truncate12+'</span>' : truncate12;
            // var subtotal12 = api.column(15, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // let sub12 = parseFloat(subtotal12).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // $(api.column(15).footer()).html(sub12);

            // var grandtotal13 = api.column(16).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // var subtotal13 = api.column(16, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // let grand13 = parseFloat(grandtotal13).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // let sub13 = parseFloat(subtotal13).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // $(api.column(16).footer()).html(sub13);

            // var grandtotal14 = api.column(17).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // var subtotal14 = api.column(17, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // let grand14 = parseFloat(grandtotal14).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // let sub14 = parseFloat(subtotal14).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // $(api.column(17).footer()).html(sub14);

            // var grandtotal15 = api.column(18).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // let truncate15 = parseFloat(grandtotal15).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // let sum15 = grandtotal15 < 0 ? '<span class="text-danger">'+truncate15+'</span>' : truncate15;
            // var subtotal15 = api.column(18, {page: 'current'}).data().reduce(function(a, b){ return intVal(a) + intVal(b); }, 0);
            // let sub15 = parseFloat(subtotal15).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            // $(api.column(18).footer()).html(sub15); 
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
        }, {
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
            winLoseTable.draw();
        }
    });
    
});
</script>