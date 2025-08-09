<h2 class="pageTitle"><?=$pageTitle;?></h2>

<div class="card">
    <div class="card-body px-0">
        <!--- Filter --->
        <section class="accordion px-3 mb-3" id="accordionFilterForm">
            <div class="accordion-item border-0 bg-transparent">
                <nav class="text-end mb-2">
                    <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded" data-bs-toggle="modal" data-bs-target=".modal-newMember">
                        <div class="d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#0047BA" class="me-1" width="15" height="15"><path d="M23,11H13V1a1,1,0,0,0-1-1h0a1,1,0,0,0-1,1V11H1a1,1,0,0,0-1,1H0a1,1,0,0,0,1,1H11V23a1,1,0,0,0,1,1h0a1,1,0,0,0,1-1V13H23a1,1,0,0,0,1-1h0A1,1,0,0,0,23,11Z"/></svg>
                            <?=lang('Nav.member');?>
                        </div>
                    </a>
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
                        <!---
                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                            <select class="form-select" name="roleMode">
                            <option value="pf"><?//=lang('Label.ps');?></option>
                            <option value="pt"><?//=lang('Label.pt');?></option>
                            </select>
                        </div>
                        --->
                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                            <input type="text" class="form-control" placeholder="<?=lang('Input.username');?>" name="username">
                        </div>
                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                            <input type="tel" class="form-control" pattern="^[0-9]{9,}$" placeholder="<?=lang('Input.mobileno');?>" name="mobileNo">
                        </div>
                        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                            <select class="form-select" name="status">
                            <option value="" selected><?=lang('Input.selectstatus');?></option>
                            <option value="active"><?=lang('Label.active');?></option>
                            <option value="deactivated"><?=lang('Label.inactive');?></option>
                            </select>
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
        <table id="userTable" class="w-100 nowrap table table-sm table-bordered table-hover">
        <thead>
        <tr>
            <th>&nbsp;</th>
            <th>&nbsp;</th>
            <!-- <th>&nbsp;</th> -->
            <th>&nbsp;</th>
            <th>&nbsp;</th>
            <th>&nbsp;</th>
            <th>&nbsp;</th>
            <th><?=lang('Label.deposit');?></th>
            <th><?=lang('Label.withdrawal');?></th>
            <th><?=lang('Input.game');?></th>
            <th>&nbsp;</th>
            <th>&nbsp;</th>
            <th>&nbsp;</th>
            <th>&nbsp;</th>
            <th>&nbsp;</th>
            <th>&nbsp;</th>
        </tr>
        <tr>
            <th><?=lang('Input.createddate');?></th>
            <th><?=lang('Input.username');?></th>
            <!-- <th><?//=lang('Input.fname');?></th> -->
            <th><?=lang('Input.mobileno');?></th>
            <th><?=lang('Input.balance');?></th>
            <th><?=lang('Label.chip');?></th>
            <th><?=lang('Input.action');?></th>
            <th><?=lang('Input.totaldep');?></th>
            <th><?=lang('Input.totalwit');?></th>
            <th><?=lang('Label.totalturnover');?></th>
            <th>
                <?=lang('Input.totalpromo');?>
                <i class="fi fi-sr-info ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Promotion Bonus ONLY"></i>
            </th>
            <th>
                <?=lang('Input.totaladjust');?>
                <i class="fi fi-sr-info ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Exclude Settlement and Replenishment"></i>
            </th>
            <th>
                <?=lang('Input.totalchip');?>
                <i class="fi fi-sr-info ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Free Score, Reg.FreeChip"></i>
            </th>
            <th>
                <?=lang('Input.totalchip2cash');?>
                <i class="fi fi-sr-info ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Converted from Chip"></i>
            </th>
            <th>
                <?=lang('Input.totalrebate');?>
                <i class="fi fi-sr-info ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Affiliate, VIP, Daily Check-In"></i>
            </th>
            <th><?=lang('Input.lastlogin');?></th>
        </tr>
        </thead>
        <tbody></tbody>
        </table>
        <!--- End Table --->
    </div>
</div>

<!--- New Member --->
<section class="modal fade modal-newMember" id="modal-newMember" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-newMember" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5"><?=lang('Label.newmember');?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?=form_open('',['class'=>'form-validation newMemberForm','novalidate'=>'novalidate'],['countryCode'=>$_ENV['country']]);?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.username');?></label>
                    <input type="text" pattern="^[a-zA-Z0-9]{6,12}$" class="form-control" name="username" required>
                    <small class="form-text"><?=lang('Validation.username',[4]);?></small>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.password');?></label>
                    <input type="password" pattern="^[a-zA-Z0-9]{6,}$" class="form-control" name="password" required>
                    <small class="form-text"><?=lang('Validation.password',[6]);?></small>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.fname');?></label>
                    <input type="text" class="form-control" name="fname" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.mobileno');?></label>
                    <div class="input-group">
                        <span class="input-group-btn me-2">
                            <select class="form-select" name="phoneCountryCode" id="phoneCountryCode-list"></select>
                        </span>
                        <input type="tel" pattern="^[0-9]{8,}$" class="form-control rounded" name="mobileNo" placeholder="115639874" required>
                    </div>
                    <small class="form-text"><?=lang('Validation.eg');?>: <?=$_ENV['sampleMobile'];?></small>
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
<!--- End New Member --->

<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('[data-page=users] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=member]').addClass('active');
    $('#users').addClass('show');
    $('.sidebar-nav [data-page=member]').addClass('active');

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
    const userTable = $('#userTable').DataTable({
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

            const parent = $('.filterForm [name=parent]').val();
            // const roleMode = $('.filterForm [name=roleMode] option:selected').val();
            const username = $('.filterForm [name=username]').val();
            const status = $('.filterForm [name=status] option:selected').val();
            const mobileNo = $('.filterForm [name=mobileNo]').val();
            
            var payload = JSON.stringify({
                pageindex: pageindex,
                rowperpage: data.length,
                parent: parent,
                // roleMode: roleMode,
                username: username,
                status: status,
                mobileNo: mobileNo
            });

            $.ajax({
                url: '/list-member-pagination2',
                type: 'post',
                data: payload,
                contentType:"application/json; charset=utf-8",
                dataType:"json",
                success: function(res){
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
            aTargets: [3,4,8,9,10,11,12],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(5).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            }
        },
        {
            aTargets: [5],
            fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                $(nTd).addClass('text-success');
            }
        },{
            aTargets: [6],
            fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                $(nTd).addClass('text-danger');
            }
        },{
            aTargets: [7],
            render: function ( data, type, row ) {
                return parseFloat(data).toFixed(2).replace(/(\.\d{2})\d*/, "$1").replace(/(\d)(?=(\d{3})+\b)/g, "$1,");
            },
            fnCreatedCell: function (nTd, sData, oData, iRow, iCol) {
                $(nTd).addClass('text-primary');
            }
        }]
    });

    $('.filterForm').off().on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            userTable.draw();
        }
    });

    // Add Agent
    $('.newMemberForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.newMemberForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/user/add-member', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('#userTable').DataTable().ajax.reload(null,false);
                        $('.modal-newMember').modal('hide');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.newMemberForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.newMemberForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.newMemberForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });

    const selectPhoneCode = document.querySelectorAll('.newMemberForm [name=phoneCountryCode]');
    selectPhoneCode.forEach(phoneCode => phoneCode.addEventListener('change', () => {
        // console.log(decision.value);
        // console.log(currency.options[currency.selectedIndex].dataset.currencies);
        $('.newMemberForm [name=countryCode]').val(phoneCode.options[phoneCode.selectedIndex].dataset.countrycode);
    }));

    const newMemberEvent = document.getElementById('modal-newMember');
    newMemberEvent.addEventListener('shown.bs.modal', function (event) {
        getCountryCodeInSelect('phoneCountryCode-list');
    });
    newMemberEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
    });
    // End Add Agent
});
</script>