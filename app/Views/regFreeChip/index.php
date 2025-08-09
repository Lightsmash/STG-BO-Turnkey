<h2 class="pageTitle"><?=$pageTitle;?></h2>

<dl class="row g-3">
    <dd class="col-xl-4 col-lg-4 col-md-4 col-12">
        
        <section class="card bg-white mb-3">
            <div class="card-body">
                <?=form_open('',['class'=>'form-validation modifyRegFreeChipAmountForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.manualclaim');?></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="manualClaimStatus" id="manualClaim-true" value="true" required>
                        <label class="form-check-label" for="manualClaim-true"><?=lang('Label.yes');?></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="manualClaimStatus" id="manualClaim-false" value="false" checked>
                        <label class="form-check-label" for="manualClaim-false"><?=lang('Label.no');?></label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.chipamount');?></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fi fi-sr-chip"></i></span>
                        <input type="number" min="0" step="any" class="form-control" name="chipAmount" required>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>

        <section class="card bg-white">
            <div class="card-body">
                <?=form_open('',['class'=>'form-validation modifyRegFreeChipMaxWitForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.maxwithdrawal');?> <i class="fi fi-sr-info" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-html="true" data-bs-title="<?=lang('Validation.regfcmaxwit');?>"></i></label>
                    <div class="input-group">
                        <span class="input-group-text"><?=$_ENV['currency'];?></span>
                        <input type="number" min="0" step="any" class="form-control" name="maxWithdrawal" required>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>
        
    </dd>
    <dd class="col-xl-4 col-lg-4 col-md-4 col-12">

        <section class="card bg-white">
            <div class="card-body">
                <?=form_open('',['class'=>'form-validation modifyRegFreeChipProviderForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label w-100"><?=lang('Input.gprovider');?></label>
                    <div class="" id="vendors-list"></div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
                </div>
                <?=form_close();?>
            </div>
        </section>

    </dd>
</dl>

<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('[data-page=commission] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=setting-regfreechip]').addClass('active');
    $('#commission').addClass('show');
    $('.sidebar-nav [data-page=setting-regfreechip]').addClass('active');

    getGameProvidersInCheckbox('vendors-list');
    setTimeout( function(){
        getRegFreeChip();
    }, 1000);

    // Modify Register FreeChip
    $('.modifyRegFreeChipAmountForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyRegFreeChipAmountForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/register-free-chip/modify-chip', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.fire("", obj.message , "success").then(() => {
                        $('form').removeClass('was-validated');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyRegFreeChipAmountForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyRegFreeChipAmountForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyRegFreeChipAmountForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Register FreeChip

    // Modify Max Withdrawal
    $('.modifyRegFreeChipMaxWitForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyRegFreeChipMaxWitForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/register-free-chip/modify-max-withdrawal', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.fire("", obj.message , "success").then(() => {
                        $('form').removeClass('was-validated');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyRegFreeChipMaxWitForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyRegFreeChipMaxWitForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyRegFreeChipMaxWitForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Max Withdrawal

    // Modify Register FreeChip Providers
    $('.modifyRegFreeChipProviderForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyRegFreeChipProviderForm [type=submit]').prop('disabled',false);

            const vendors = [];
            $.each($(".modifyRegFreeChipProviderForm [name=gameProviderCode]:checked"), function() {
                vendors.push($(this).val());
            });

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
                params['vendors'] = vendors;
            });

            $.post('/register-free-chip/modify-providers', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.fire("", obj.message , "success").then(() => {
                        $('form').removeClass('was-validated');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyRegFreeChipAmountForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
                $('.modifyRegFreeChipProviderForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Please try again later.", "error").then(() => {
                    $('.modifyRegFreeChipProviderForm [type=submit]').prop('disabled',false);
                });
            });
        }
    });
    // End Modify Register FreeChip Providers
});

async function getRegFreeChip()
{
    generalLoading();

    $.get('/list-providers/registration-free-chip', function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modifyRegFreeChipAmountForm [name="manualClaimStatus"]#manualClaim-'+obj.data.manual_claim[0]).prop("checked", true);
            $('.modifyRegFreeChipAmountForm [name="chipAmount"]').val(obj.data.bonus_amount);

            $('.modifyRegFreeChipMaxWitForm [name="maxWithdrawal"]').val(obj.data.max_withdraw_without_deposit);

            if( obj.data.providers!='' )
            {
                const vendorList = obj.data.providers;
                setTimeout( function(){
                    vendorList.forEach(function(item, index) {
                        $('.modifyRegFreeChipProviderForm [name="gameProviderCode"]#gameProvider-'+item.id).prop("checked", true);
                    });
                }, 1000);
            }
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