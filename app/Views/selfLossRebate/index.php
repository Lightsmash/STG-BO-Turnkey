<h2 class="pageTitle"><?=$pageTitle;?></h2>

<div class="card mb-3">
    <div class="card-body">
        <?=form_open('',['class'=>'form-validation row g-2 align-items-center modifySelfLossRebateForm','novalidate'=>'novalidate']);?>
        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="activeSelfLossRebate" name="activeSelfLossRebate" value="true" switch>
                <label class="form-check-label m-0" for="activeSelfLossRebate"><?=lang('Input.activeselflb');?></label>
            </div>
        </div>
        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
            <div class="input-group">
                <span class="input-group-text"><?=lang('Input.maxday');?></span>
                <input type="number" min="1" class="form-control" name="effectDays">
            </div>
        </div>
        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
            <div class="input-group">
                <span class="input-group-text"><?=lang('Input.selflossrebate');?></span>
                <input type="number" min="0" class="form-control" name="rebatePercentage">
                <span class="input-group-text">%</span>
            </div>
        </div>
        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
            <div class="input-group">
                <span class="input-group-text"><?=lang('Input.maxpayout');?></span>
                <input type="number" min="0" class="form-control" name="maxRebate">
            </div>
        </div>
        <div class="col-xl-auto col-lg-auto col-md-auto col-12">
            <button type="submit" class="btn btn-primary w-100">
                <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" fill="#FFF" class="me-1" width="15" height="15"><path d="M23.707,22.293l-5.969-5.969a10.016,10.016,0,1,0-1.414,1.414l5.969,5.969a1,1,0,0,0,1.414-1.414ZM10,18a8,8,0,1,1,8-8A8.009,8.009,0,0,1,10,18Z"/></svg>
                <?=lang('Nav.submit');?>
            </button>
        </div>
        <?=form_close();?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('[data-page=commission] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=setting-self-lossRebate]').addClass('active');
    $('#commission').addClass('show');
    $('.sidebar-nav [data-page=setting-self-lossRebate]').addClass('active');

    getSelfLossRebate();

    // Modify Self-Loss Rebate
    $('.modifySelfLossRebateForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifySelfLossRebateForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/self-loss-rebate/set-settings', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        getSelfLossRebate();
                        $('form').removeClass('was-validated');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifySelfLossRebateForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifySelfLossRebateForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifySelfLossRebateForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Self-Loss Rebate
});

async function getSelfLossRebate()
{
    generalLoading();

    $.get('/list/self-loss-rebate', function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            
            $('.modifySelfLossRebateForm [name="activeSelfLossRebate"]#activeSelfLossRebate').prop("checked", obj.data.on);

            $('.modifySelfLossRebateForm [name="effectDays"]').val(obj.data.effective_days);
            $('.modifySelfLossRebateForm [name="maxRebate"]').val(obj.data.max_payout);
            $('.modifySelfLossRebateForm [name="rebatePercentage"]').val(obj.data.percentage);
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