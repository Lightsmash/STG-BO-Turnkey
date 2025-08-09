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
    <h4 class="card-header text-bg-primary">
        <?=lang('Label.agreflink');?>
    </h4>
    <div class="card-body">
        <!--- QR --->
        <section class="text-center">
            <figure class="qr-code d-inline-block w-auto p-3 bg-white rounded mx-auto mb-0" id="qrcode" class="w-100 p-0 m-0"></figure>
            <div class="d-block w-100 pb-3">
                <?=$_ENV['affiliate'].$_SESSION['referralCode'];?>

                <button class="btn btn-light btn-sm ms-2" onclick="copy('<?=$_ENV['affiliate'].$_SESSION['referralCode'];?>');"><i class="fi fi-sr-copy-alt"></i></button>
            </div>
        </section>

        <nav class="text-center mb-3">
            <button type="submit" class="btn btn-primary" onclick="shareReferral();">
                <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" class="me-1" width="20" fill="#fff"><path d="M19.333,14.667a4.66,4.66,0,0,0-3.839,2.024L8.985,13.752a4.574,4.574,0,0,0,.005-3.488l6.5-2.954a4.66,4.66,0,1,0-.827-2.643,4.633,4.633,0,0,0,.08.786L7.833,8.593a4.668,4.668,0,1,0-.015,6.827l6.928,3.128a4.736,4.736,0,0,0-.079.785,4.667,4.667,0,1,0,4.666-4.666ZM19.333,2a2.667,2.667,0,1,1-2.666,2.667A2.669,2.669,0,0,1,19.333,2ZM4.667,14.667A2.667,2.667,0,1,1,7.333,12,2.67,2.67,0,0,1,4.667,14.667ZM19.333,22A2.667,2.667,0,1,1,22,19.333,2.669,2.669,0,0,1,19.333,22Z"/></svg>
                <?=lang('Nav.sharelink');?>
            </button>
        </nav>
        <!--- End QR --->
    </div>
</div>

<dl class="row g-3 m-0 pb-5">
    <dd class="col-xl-6 col-lg-6 col-md-6 col-12">
        <section class="accordion" id="accordionProfile">
            <div class="accordion-item overflow-hidden">
                <button class="accordion-header accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    User Profile
                </button>
                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionProfile">
                    <article class="accordion-body">
                        <?=form_open('',['class'=>'form-validation profileForm','novalidate'=>'novalidate']);?>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.fname');?></label>
                            <input type="text" class="form-control" name="fname" readOnly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.email');?></label>
                            <input type="email" class="form-control" name="email" readOnly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.mobileno');?></label>
                            <input type="text" class="form-control" name="mobileNo" readOnly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?=lang('Input.referralcode');?></label>
                            <input type="text" class="form-control" name="referralCode" readOnly>
                        </div>
                        <?=form_close();?>
                    </article>
                </div>
            </div>
        </section>
    </dd>
    <dd class="col-xl-6 col-lg-6 col-md-6 col-12">
        
    </dd>
</dl>

<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('.sidebar .sidebar-link[data-page=myaccount]').addClass('active');

    affiliateQR('<?=$_SESSION['referralCode'];?>');
    getTheUser('<?=$_SESSION['user_id'];?>');
});

// Affiliate
function shareReferral()
{
    const affURL = '<?=$_ENV['affiliate']?>' + '<?=isset($_SESSION['referralCode']) ? $_SESSION['referralCode'] : '';?>';

    navigator.share({
        title: 'Share Link Now',
        text: '',
        url: affURL
    })
    .then(() => console.log('Successful share! 🎉'))
    .catch(err => console.error(err));
}

function affiliateQR(referral)
{
    const affURL = '<?=$_ENV['affiliate']?>' + referral;
    // $('.referralLink').val(affURL);

    // $('.referralCode').html(referral);
    // $('[name=referralCode]').val(referral);

    var qcode = new QRCode(document.getElementById("qrcode"), {
        text: affURL,
        correctLevel : QRCode.CorrectLevel.H
    });

    $('.offcanvas-share .btn-qrreg').attr('onclick', "copyRegUrl('" + affURL + "')");
}

function copyRegUrl(url)
{
    swal.fire({
        title: 'Referral Invitation Link',
        text: url,  
        showCancelButton: true,
        confirmButtonText: 'Copy',
    })
    .then((value) => {
        if (value.isConfirmed) {
            var str = $('.swal2-html-container')[0].innerText;
            // console.log(str);
            navigator.clipboard.writeText(str);
        }
    });
}
// End Affiliate

async function getTheUser(userId)
{
    generalLoading();

    var params = {};
        params['uid'] = userId;

    $.post('/get-user', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            
            $('.profileForm [name="fname"]').val(obj.data.name);
            $('.profileForm [name="email"]').val(obj.data.email);
            $('.profileForm [name="mobileNo"]').val(obj.data.mobile_code+obj.data.mobile);
            $('.profileForm [name="referralCode"]').val(obj.data.referral_code);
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