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
                                <input type="text" class="form-control start" placeholder="<?=lang('Input.startdate');?>" name="startdate" value="<?=date('Y/m/d');?>" readOnly>
                            </div>
                        </div>
                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fi fi-rr-calendar-clock"></i></span>
                                <input type="text" class="form-control end" placeholder="<?=lang('Input.enddate');?>" name="enddate" value="<?=date('Y/m/d');?>" readOnly>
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

        <!--- Breadcrumb --->
        <section class="px-4 py-3">
            <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='currentColor'/%3E%3C/svg%3E&#34;);" aria-label="breadcrumb">
                <ol class="breadcrumb m-0" id="breadcrumb">
                    <li class="breadcrumb-item"><a class="text-decoration-none txt-rapid" href="javascript:void(0);" data-index="0" onclick="loadparent()"><i class="fi fi-sr-home"></i></a></li>
                </ol>
            </nav>
        </section>
        <!--- End Breadcrumb --->

        <!--- Table --->
        <table id="winLoseTable" class="w-100 nowrap table table-hover">
        <thead>
        <tr>
        <th>&nbsp;</th>
        <th colspan="2">&nbsp;</th>
        <th colspan="5" class="text-center"><?=lang('Label.downline');?></th>
        <th colspan="5" class="text-center"><?=lang('Label.self');?></th>
        <th colspan="5" class="text-center"><?=lang('Label.upline');?></th>
        </tr>
        <tr>
        <th>&nbsp;</th>
        <th><?=lang('Input.username');?></th>
        <th><?=lang('Input.fname');?></th>
        <th><?=lang('Input.turnover');?></th>
        <th><?=lang('Input.win');?></th>
        <th><?=lang('Input.winlose');?></th>
        <th><?=lang('Input.expenses');?></th>
        <th><?=lang('Input.plprofit');?></th>
        <th><?=lang('Input.turnover');?></th>
        <th><?=lang('Input.win');?></th>
        <th><?=lang('Input.winlose');?></th>
        <th><?=lang('Input.expenses');?></th>
        <th><?=lang('Input.plprofit');?></th>
        <th><?=lang('Input.turnover');?></th>
        <th><?=lang('Input.win');?></th>
        <th><?=lang('Input.winlose');?></th>
        <th><?=lang('Input.expenses');?></th>
        <th><?=lang('Input.plprofit');?></th>
        </tr>
        </thead>
        <tfoot>
            <tr>
            <th>&nbsp;</th>
            <th class="text-end" colspan="2"><?=lang('Label.total');?></th>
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
    $('.sidebar .sidebar-link[data-page=agentpl]').addClass('active');
    $('#report').addClass('show');
    $('.sidebar-nav [data-page=agentpl]').addClass('active');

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

            const parent = $('.filterForm [name=parent]').val();
            const startdate = $('.filterForm [name=startdate]').val();
            const enddate = $('.filterForm [name=enddate]').val();
            
            var payload = JSON.stringify({
                pageindex: pageindex,
                rowperpage: data.length,
                start: startdate,
                end: enddate,
                parent: parent,
            });

            $.ajax({
                url: '/list-report/agent-pl',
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
        columns: [
            {
                "className": 'details-control',
                "orderable": false,
                "data": null,
                "defaultContent": ''
            },
            { "data": "0" },
            { "data": "1" },
            { "data": "2", render: $.fn.dataTable.render.number(',','.',2) },
            { "data": "3" },
            { "data": "4" },
            { "data": "5" },
            { "data": "6" },

            { "data": "7" },
            { "data": "8" },
            { "data": "9" },
            { "data": "10" },
            { "data": "11" },

            { "data": "12" },
            { "data": "13" },
            { "data": "14" },
            { "data": "15" },
            { "data": "16" },
        ],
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
                    let col = 3;
                    let startCol = index + col;
                    
                    if( startCol<18 )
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
            aTargets: [4,8,9,13,14],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            }
        }, {
            aTargets: [5,6,7,10,11,12,15,16,17],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            },
            fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                parseFloat(sData) < 0 ? $(nTd).addClass('text-danger') :  parseFloat(sData) > 0 ? $(nTd).addClass('text-success') : '';
            }
        }]
    });

    $('#winLoseTable tbody').on('click', 'td.details-control', function() {
        var tr = $(this).closest('tr');
        var row = winLoseTable.row( tr );
 
        if(row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
            // Open this row
            row.child(format(row.data())).show();
            tr.addClass('shown');

            $('.responseTable tbody tr').find('td').not('td:first-child').addClass('text-right');
        }
    });

    $('.filterForm').off().on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            winLoseTable.draw();
        }
    });
    
});

function format(d)
{
    let obj = String(d).split(',').slice(17);

    var tbl='', res='', game='', value='', value2='', value3='', value4='';
    obj.forEach(function(item, index) {
        if( index % 7 === 0 ) {
            game = '<td>' + item + '</td>';
        } else {
            value6 = (parseFloat(item) < 0 ? '<td class="text-danger">' + parseFloat(item).toFixed(2) + '</td>' :  parseFloat(item) > 0 ? '<td class="text-success">' + parseFloat(item).toFixed(2) + '</td>' : '<td>' + parseFloat(item).toFixed(2) + '</td>');
        }

        index % 7 === 1 ? value = '<td>' + parseFloat(item).toFixed(2) + '</td>' : '';
        index % 7 === 2 ? value2 = '<td>' + parseFloat(item).toFixed(2) + '</td>' : '';
        index % 7 === 3 ? value3 = '<td>' + parseFloat(item).toFixed(2) + '</td>' : '';
        index % 7 === 4 ? value4 = (parseFloat(item) < 0 ? '<td class="text-danger">' + parseFloat(item).toFixed(2) + '</td>' :  parseFloat(item) > 0 ? '<td class="text-success">' + parseFloat(item).toFixed(2) + '</td>' : '<td>' + item + '</td>') : '';
        index % 7 === 5 ? value5 = '<td>' + parseFloat(item).toFixed(2) + '</td>' : '';

        index % 7 === 6 ? res += '<tr>' + game + value.replace(/\d(?=(\d{3})+\.)/g, '$&,') + value2.replace(/\d(?=(\d{3})+\.)/g, '$&,') + value3.replace(/\d(?=(\d{3})+\.)/g, '$&,') + value4.replace(/\d(?=(\d{3})+\.)/g, '$&,') + value5.replace(/\d(?=(\d{3})+\.)/g, '$&,') + value6.replace(/\d(?=(\d{3})+\.)/g, '$&,') + '</tr>' : '';
    });

    tbl = '<table class="w-auto nowrap table table-sm table-bordered table-hover responseTable">';
    tbl += '<thead><tr>'
    tbl += '<th><?=lang('Input.gprovider');?></th>';
    tbl += '<th><?=lang('Input.turnover');?></th>';
    tbl += '<th><?=lang('Input.effectbet');?></th>';
    tbl += '<th><?=lang('Input.win');?></th>';
    tbl += '<th><?=lang('Input.winlose');?></th>';
    tbl += '<th><?=lang('Input.jpwin');?></th>';
    tbl += '<th><?=lang('Input.jpshare');?></th>';
    tbl += '</tr></thead>';
    tbl += '<tbody>' + res + '</tbody>';
    tbl += '</table>';
    return tbl;
}

function loadparent()
{
    $('.filterForm [name=parent]').val('<?=$parent;?>');
    $('#winLoseTable').DataTable().draw();
    
    const fakeImages = document.querySelectorAll(".breadcrumb-item");
    fakeImages.forEach(function(item, index) {
        if( index > 0 ) {
            item.remove();
        }
	});
}

function reload(user)
{
    var refer = user.split("+");
    var userId = refer[0];
    var username = refer[1];

    $('.filterForm [name=parent]').val(username);
    $('#winLoseTable').DataTable().draw();

    breadcrumb(userId,username);
}

function breadcrumb(userId,username)
{
    var count = document.getElementById("breadcrumb").children.length;

    var node = document.createElement("li");
    var nodeHref = document.createElement("a");
    var textnode = document.createTextNode(username);
    node.setAttribute("class", 'breadcrumb-item');
    nodeHref.setAttribute("class", 'text-decoration-none text-default');
    nodeHref.setAttribute("data-index", count);
    nodeHref.setAttribute("href", "javascript:reloadCustom(" + count + ",'"+username+"')");
    nodeHref.appendChild(textnode);
    node.appendChild(nodeHref);
    document.getElementById("breadcrumb").appendChild(node);
    // console.log(count);
}

function reloadCustom(gene,username)
{
    var hh = document.getElementById("breadcrumb");
    var count = document.getElementById("breadcrumb").children;

    $('.filterForm [name=parent]').val(username);
    $('#winLoseTable').DataTable().draw();

    const fakeImages = document.querySelectorAll(".breadcrumb-item");
    fakeImages.forEach(function(item, index) {
        // if( index==gene ) {
	    //     console.log(item);
        // }

        if( index > gene ) {
            item.remove();
        }
	});
}
</script>