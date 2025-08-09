<section class="d-flex justify-content-between align-items-center">
    <h2 class="pageTitle"><?=$pageTitle;?></h2>
    <!---
    <nav class="text-end px-3 mb-3">
        <a class="text-decoration-none btn btn-danger rounded" href="<?//=base_url('game-providers');?>">
            <div class="d-flex align-items-center">
                <i class="fi fi-ts-arrow-left me-1"></i>
                <?//=lang('Nav.back');?>
            </div>
        </a>
    </nav>
    --->
</section>

<div class="card">
    <div class="card-body px-0">
        <!--- Filter --->
        <section class="accordion px-3 mb-3" id="accordionFilterForm">
            <div class="accordion-item border-0 bg-transparent">
                <nav class="text-end mb-2">
                    <a href="javascript:void(0);" class="text-decoration-none btn btn-light-dark rounded btn-refresh">
                        <div class="d-flex align-items-center">
                            Refresh
                        </div>
                    </a>
                </nav>
            </div>
        </section>
        <!--- End Filter --->

        <!--- Table --->
        <table id="chatTable" class="w-100 nowrap table table-hover">
        <thead class="d-none">
        <tr>
        <th>1</th>
        </tr>
        </thead>
        <tbody></tbody>
        </table>
        <!--- End Table --->

    </div>
</div>

<!--- Chat Room --->
<section class="modal fade modal-chatRoom" id="modal-chatRoom" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal-chatRoom" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-dark"></h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?=form_open('',['class'=>'form-validation newMessageForm','novalidate'=>'novalidate'],['chatId'=>'','username'=>'']);?>
                <article class="p-2" id="inner-chart" style="min-height:500px;"></article>
                <div class="input-group">
                    <input type="text" class="form-control" name="newMsg" required>
                    <button type="submit" class="btn btn-primary icon-link"><i class="fi fi-ss-paper-plane"></i></button>
                </div>
                <?=form_close();?>
            </div>
        </div>
    </div>
</section>
<!--- End Chat Room --->

<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('.sidebar .sidebar-link[data-page=otplist]').addClass('active');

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
    const chatTable = $('#chatTable').DataTable({
        dom: "<'row'<'col-12'tr>>",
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
        paging: false,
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
                url: '/list/all-chats',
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

            $('#chatTable tbody tr td.dataTables_empty').removeClass('text-end');
            $('#chatTable tbody tr td').addClass('p-0');
        }
    });

    $('.filterForm').off().on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            chatTable.draw();
        }
    });

    $('.btn-refresh').off().on('click', function(e) {
        e.preventDefault();
        chatTable.draw();
    });

    // Chat Room
    const chatRoomEvent = document.getElementById('modal-chatRoom');
    chatRoomEvent.addEventListener('hidden.bs.modal', function (event) {
        $('form').removeClass('was-validated');
        $('form').trigger('reset');
        document.getElementById('inner-chart').innerHTML='';
    });
    // End Chat Room

    // Send New Message
    $('.newMessageForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.newMessageForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/live-chat/send-message', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    $('#chatTable').DataTable().ajax.reload(null,false);
                    // document.getElementById('inner-chart').innerHTML='';

                    // let username = $('.modal-chatRoom [name="username"]').val();
                    // getChatRoom(obj.data._id,username,obj.data.createdAt)
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                }
            })
            .done(function() {
                kioskBalance();
                $('.newMessageForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.newMessageForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });
    // End Send New Message
});

function getChatRoom(chatId,username,createDate)
{
    generalLoading();
    
    var params = {};
        params['chatId'] = chatId;

    $.post('/get-chat', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modal-chatRoom').modal('show');
            $('.modal-chatRoom .modal-title').html(username);
            $('.modal-chatRoom [name="chatId"]').val(chatId);
            $('.modal-chatRoom [name="username"]').val(username);

            const msg = obj.data.messages;
            msg.forEach(function(item, index) {
                var node = document.createElement("div");
                var node2 = document.createElement("div");
                var textnode = document.createTextNode(item.content);

                node.classList.add('d-block','position-relative','overflow-hidden');

                if( item.adminId===undefined )
                {
                    // Client
                    node2.classList.add('float-start','text-bg-primary','p-2','border','rounded','mb-2');
                } else {
                    // Sender
                    node2.classList.add('float-end','text-bg-light','p-2','border','rounded','mb-2');
                }

                node2.appendChild(textnode);
                node.appendChild(node2);
                var elm = document.getElementById('inner-chart').appendChild(node);
            });
            
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.close();
            toastMsg(obj.message,obj.code);
        }
    })
    .done(function() {
    })
    .fail(function() {
        swal.close();
        toastMsg('Please try again later','-1');
    });
}

const socket = new WebSocket('ws://192.168.20.2:8888');

socket.onopen = function(event) {
  // Handle connection open
  console.log('open connection');
};

socket.onmessage = function(event) {
  // Handle received message
};

socket.onclose = function(event) {
  // Handle connection close
};

function sendMessage(message) {
  socket.send(message);
}
</script>