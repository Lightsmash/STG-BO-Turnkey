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
                                <input type="text" class="form-control start" placeholder="<?=lang('Input.startdate');?>" name="startdate" readOnly>
                            </div>
                        </div>
                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fi fi-rr-calendar-clock"></i></span>
                                <input type="text" class="form-control end" placeholder="<?=lang('Input.enddate');?>" name="enddate" readOnly>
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
        <table id="currencyTable" class="w-100 nowrap table table-hover table-bordered">
        <thead>
        <tr>
        <th>&nbsp;</th>
        <th colspan="4" class="text-center text-dark"><?=lang('Label.user');?></th>
        <th colspan="6" class="text-center text-success"><?=lang('Label.deposit');?></th>
        <th colspan="6" class="text-center text-danger"><?=lang('Label.withdrawal');?></th>
        <th colspan="4" class="text-center text-primary"><?=lang('Label.promotion');?></th>
        <th colspan="4" class="text-center text-primary"><?=lang('Label.adjustment');?></th>
        <th colspan="4" class="text-center text-primary"><?=lang('Label.chip2cash');?></th>
        <th colspan="4" class="text-center text-primary"><?=lang('Label.chip');?></th>
        </tr>
        <tr>
        <th>&nbsp;</th>
        <th colspan="2" class="text-center text-primary"><?=lang('Label.today');?></th>
        <th colspan="2" class="text-center">
            <?=lang('Label.total');?>
            <i class="fi fi-sr-info ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Effected by Filters"></i>
        </th>
        <th colspan="3" class="text-center text-success"><?=lang('Label.today');?></th>
        <th colspan="3" class="text-center">
            <?=lang('Label.total');?>
            <i class="fi fi-sr-info ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Effected by Filters"></i>
        </th>
        <th colspan="3" class="text-center text-danger"><?=lang('Label.today');?></th>
        <th colspan="3" class="text-center">
            <?=lang('Label.total');?>
            <i class="fi fi-sr-info ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Effected by Filters"></i>
        </th>
        <th colspan="2" class="text-center text-primary"><?=lang('Label.today');?></th>
        <th colspan="2" class="text-center">
            <?=lang('Label.total');?>
            <i class="fi fi-sr-info ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Effected by Filters"></i>
        </th>
        <th colspan="2" class="text-center text-primary"><?=lang('Label.today');?></th>
        <th colspan="2" class="text-center">
            <?=lang('Label.total');?>
            <i class="fi fi-sr-info ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Effected by Filters"></i>
        </th>
        <th colspan="2" class="text-center text-primary"><?=lang('Label.today');?></th>
        <th colspan="2" class="text-center">
            <?=lang('Label.total');?>
            <i class="fi fi-sr-info ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Effected by Filters"></i>
        </th>
        <th colspan="2" class="text-center text-primary"><?=lang('Label.today');?></th>
        <th colspan="2" class="text-center">
            <?=lang('Label.total');?>
            <i class="fi fi-sr-info ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Effected by Filters"></i>
        </th>
        </tr>
        <tr>
        <th><?=lang('Input.currency');?></th>

        <th class="text-primary"><?=lang('Input.numtotalreg');?></th>
        <th class="text-primary"><?=lang('Input.numtotallogin');?></th>
        <th><?=lang('Input.numtotalreg');?></th>
        <th><?=lang('Input.numtotallogin');?></th>

        <th class="text-success"><?=lang('Input.numdepuser');?></th>
        <th class="text-success"><?=lang('Input.numtotaldep');?></th>
        <th class="text-success"><?=lang('Input.totaldep');?></th>
        <th><?=lang('Input.numdepuser');?></th>
        <th><?=lang('Input.numtotaldep');?></th>
        <th><?=lang('Input.totaldep');?></th>

        <th class="text-danger"><?=lang('Input.numwituser');?></th>
        <th class="text-danger"><?=lang('Input.numtotalwit');?></th>
        <th class="text-danger"><?=lang('Input.totalwit');?></th>
        <th><?=lang('Input.numwituser');?></th>
        <th><?=lang('Input.numtotalwit');?></th>
        <th><?=lang('Input.totalwit');?></th>

        <th class="text-primary"><?=lang('Input.numtotalpromo');?></th>
        <th class="text-primary"><?=lang('Input.totalpromo');?></th>
        <th><?=lang('Input.numtotalpromo');?></th>
        <th><?=lang('Input.totalpromo');?></th>

        <th class="text-primary"><?=lang('Input.numtotaladjust');?></th>
        <th class="text-primary"><?=lang('Input.totaladjust');?></th>
        <th><?=lang('Input.numtotaladjust');?></th>
        <th><?=lang('Input.totaladjust');?></th>

        <th class="text-primary"><?=lang('Input.numtotalconvertcash');?></th>
        <th class="text-primary"><?=lang('Input.totalchip2cash');?></th>
        <th><?=lang('Input.numtotalconvertcash');?></th>
        <th><?=lang('Input.totalchip2cash');?></th>

        <th class="text-primary"><?=lang('Input.numtotalchip');?></th>
        <th class="text-primary"><?=lang('Input.totalchip');?></th>
        <th><?=lang('Input.numtotalchip');?></th>
        <th><?=lang('Input.totalchip');?></th>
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
    $('.sidebar .sidebar-link[data-page=currencyPerformance]').addClass('active');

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

    const fromdate = $('.filterForm [name=startdate]').val();
    const todate = $('.filterForm [name=enddate]').val();
    currencyPerformance(fromdate,todate);

    $('.filterForm').off().on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            // currencyTable.draw();
            const fromdate = $('.filterForm [name=startdate]').val();
            const todate = $('.filterForm [name=enddate]').val();
            currencyPerformance(fromdate,todate);
        }
    });
});

async function currencyPerformance(start,end)
{
    const currencyTable = $('#currencyTable').DataTable({
        dom: "<'d-block'<'overflow-auto'tr>>" + "<'row p-3 pb-0'<'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-start text-lg-start text-md-start text-center'i><'col-xl-6 col-lg-6 col-md-6 col-12 text-xl-end text-lg-end text-md-end text-center'p>>",
        ajax: {
            type : "POST",
            // contentType: "application/json; charset=utf-8",
            url: "/list-report/currrency-performance",
            data: {"start": start, "end": end},
            dataSrc: function(json) {
                if(json == "no data") {
                    return [];
                } else {
                    return json.data;
                }
            }
        },
        // responsive: {
        //     details: {
        //         renderer: $.fn.dataTable.Responsive.renderer.tableAll({
        //             tableClass: 'w-100 nowrap table table-sm table-bordered table-hover'
        //         })
        //     }
        // },
        language: langs,
        processing: true,
        stateSave: true,
        deferRender: true,
        ordering: false,
        destroy: true,
        // aoColumnDefs: [{
        //     aTargets: [2,4,6,8,10,12,14,16,18,20,22,24],
        //     render: function ( data, type, row ) {
        //         return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
        //     }
        // }]
    });

    currencyTable.draw();
}
</script>