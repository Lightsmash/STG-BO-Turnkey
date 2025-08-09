<main class="auth-container d-flex">
    <div class="container mx-auto align-self-center">

        <div class="row">
            <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-8 col-12 d-flex flex-column align-self-center mx-auto">

                <section class="card mt-3 mb-3">
                    <div class="card-body">
                        <?=form_open('',['class'=>'form-validation userLoginForm','novalidate'=>'novalidate']);?>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <h2 class="d-flex align-items-center">
                                    <img class="rounded shadow-sm me-2" src="<?=base_url('assets/img/logo/192x192.png?v='.rand());?>" alt="<?=$_ENV['company'];?>" height="40">
                                    <?=lang('Nav.signin');?>
                                </h2>
                                <p><?=lang('Validation.signin');?></p>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label"><?=lang('Input.username');?></label>
                                    <input type="text" class="form-control" autocomplete="off" pattern="^[a-zA-Z0-9]{4,}$" name="loginUsername" id="loginUsername" required>
                                    <small class="form-text"><?=lang('Validation.username',[5]);?></small>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-4">
                                    <label class="form-label"><?=lang('Input.password');?></label>
                                    <div class="position-relative">
                                        <a href="javascript:void(0);" class="text-decoration-none showhide" onclick="showHidePass('loginPass','showhide')"><i class="fi fi-rr-eye"></i></a>
                                        <input type="password" class="form-control" autocomplete="off" pattern="^[a-zA-Z0-9]{6,}$" name="loginPass" id="loginPass" required>
                                        <small class="form-text"><?=lang('Validation.password',[6]);?></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <div class="form-check form-check-primary form-check-inline">
                                        <input class="form-check-input me-2" type="checkbox" value="isRememberMe" id="rememberMe">
                                        <label class="form-check-label" for="rememberMe"><?=lang('Input.rememberme');?></label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-4">
                                    <button type="submit" class="btn btn-secondary w-100 text-uppercase" onclick="isRememberMe()"><?=lang('Nav.signin');?></button>
                                </div>
                            </div>
                            <div class="col-12 mb-4">
                                <div class="seperator">
                                    <hr>
                                    <div class="seperator-text"> <span><?=lang('Label.furtherassist');?></span></div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-6 mx-auto">
                                <a class="btn btn-light-dark w-100 d-flex justify-content-center align-items-center" target="_blank" href="https://t.me/harryford19">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="me-1" width="14" height="14"><g id="_01_align_center" data-name="01 align center"><path d="M24,12a11.944,11.944,0,0,0-2.845-7.741l.86-.86L20.6,1.985l-.86.86a11.954,11.954,0,0,0-15.482,0l-.86-.86L1.985,3.4l.86.86a11.954,11.954,0,0,0,0,15.482l-.86.86L3.4,22.015l.86-.86a11.954,11.954,0,0,0,15.482,0l.86.86L22.015,20.6l-.86-.86A11.944,11.944,0,0,0,24,12Zm-2,0a9.949,9.949,0,0,1-2.262,6.324l-3.571-3.571a4.966,4.966,0,0,0,0-5.506l3.571-3.571A9.949,9.949,0,0,1,22,12ZM9,12a3,3,0,1,1,3,3A3,3,0,0,1,9,12ZM12,2a9.949,9.949,0,0,1,6.324,2.262L14.753,7.833a4.966,4.966,0,0,0-5.506,0L5.676,4.262A9.949,9.949,0,0,1,12,2ZM2,12A9.949,9.949,0,0,1,4.262,5.676L7.833,9.247a4.966,4.966,0,0,0,0,5.506L4.262,18.324A9.949,9.949,0,0,1,2,12ZM12,22a9.949,9.949,0,0,1-6.324-2.262l3.571-3.571a4.966,4.966,0,0,0,5.506,0l3.571,3.571A9.949,9.949,0,0,1,12,22Z"/></g></svg>
                                    <span class="btn-text-inner"><?=lang('Nav.support');?></span>
                                </a>
                            </div>
                        </div>
                        <?=form_close();?>
                    </div>
                </section>

            </div>
        </div>
        
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', (event) => {
    // Login
    $('.userLoginForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            // generalLoading();

            $('.userLoginForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/user-login', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    toastMsg(obj.message,obj.code);

                    if( obj.role=='shareholder' )
                    {
                        window.location.replace("<?=base_url('pt-agent/pl-report');?>");
                    }
                    else
                    {
                        window.location.replace("<?=base_url('dashboard');?>");
                    }
                } else {
                    toastMsg(obj.message,obj.code);
                }
            })
            .done(function() {
                swal.close();
                $('.userLoginForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.userLoginForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });
    // End Login
});

// Remember Me
const rmCheck = document.getElementById("rememberMe"),
	usernameInput = document.getElementById("loginUsername"),
    passInput = document.getElementById("loginPass");

if (localStorage.checkbox && localStorage.checkbox !== "") {
	rmCheck.setAttribute("checked", "checked");
	usernameInput.value = localStorage.username;
    passInput.value = localStorage.password;
} else {
	rmCheck.removeAttribute("checked");
	usernameInput.value = "";
    passInput.value = "";
}

function isRememberMe()
{
    if (rmCheck.checked && usernameInput.value!=="" && passInput.value!=="") {
        localStorage.username = usernameInput.value;
        localStorage.password = passInput.value;
        localStorage.checkbox = rmCheck.value;
    } else {
        localStorage.username = "";
        localStorage.password = "";
        localStorage.checkbox = "";
    }
}
// End Remember Me
</script>