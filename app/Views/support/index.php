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

<dl class="row g-3">
    <dd class="col-xl-4 col-lg-4 col-md-4 col-12">
        
        <section class="card">
            <div class="card-body">
                <?=form_open('',['class'=>'form-validation modifySupportChannelForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.livechat');?></label>
                    <input type="text" class="form-control" name="liveChat">
                </div>
                <div class="mb-3">
                    <label class="form-label">Whatsapp</label>
                    <input type="text" class="form-control" name="whatsapp">
                </div>
                <div class="mb-3">
                    <label class="form-label">Telegram</label>
                    <input type="text" class="form-control" name="telegram">
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>
        
    </dd>
</dl>

<link rel="stylesheet" href="<?=base_url('assets/vendors/datatable/datatables.min.css');?>">
<script src="<?=base_url('assets/vendors/datatable/datatables.min.js');?>"></script>
<script type="text/javascript" src="<?=base_url('assets/js/table_lang.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('.sidebar .sidebar-link[data-page=support]').addClass('active');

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

    getSocialList();

    // Modify Support Channel
    $('.modifySupportChannelForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifySupportChannelForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/support/set-social-channel', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        $('form').removeClass('was-validated');
                        getSocialList();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifySupportChannelForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifySupportChannelForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifySupportChannelForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Support Channel
});

async function getSocialList()
{
    generalLoading();

    $.get('/list/social-links', function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modifySupportChannelForm [name="liveChat"]').val(obj.data.livechat);
            $('.modifySupportChannelForm [name="whatsapp"]').val(obj.data.whatsapp);
            $('.modifySupportChannelForm [name="telegram"]').val(obj.data.telegram);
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
</script>