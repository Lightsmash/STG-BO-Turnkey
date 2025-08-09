<h2 class="pageTitle"><?=$pageTitle;?></h2>

<dl class="row g-3">
    <dd class="col-xl-4 col-lg-4 col-md-4 col-12">
        
        <section class="card bg-white">
            <div class="card-body">
                <?=form_open('',['class'=>'form-validation modifyWithdrawalRiskForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.dailymaxnumwit');?></label>
                    <div class="input-group">
                        <input type="number" min="1" class="form-control" name="dailyMaxNum" required>
                        <span class="input-group-text"><?=lang('Label.times');?></span>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.dailymaxwitamount');?></label>
                    <div class="input-group">
                        <span class="input-group-text"><?=$_ENV['currency'];?></span>
                        <input type="number" min="1" step="any" class="form-control" name="dailyMaxAmount" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?=lang('Input.witcharges');?></label>
                    <div class="input-group">
                        <input type="number" min="0"class="form-control" name="withdrawalCharge" required>
                        <span class="input-group-text">%</span>
                    </div>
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
    $('[data-page=riskcontrol] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=risk-withdrawal]').addClass('active');
    $('#riskcontrol').addClass('show');
    $('.sidebar-nav [data-page=risk-withdrawal]').addClass('active');

    getWithdrawalList();

    // Modify Withdrawal Limit
    $('.modifyWithdrawalRiskForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyWithdrawalRiskForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/risk/withdrawal-limit/modify', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    $('form').removeClass('was-validated');
                    $('form').trigger('reset');
					swal.fire("", obj.message, "success").then(() => { 
                        getWithdrawalList();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyWithdrawalRiskForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyWithdrawalRiskForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyWithdrawalRiskForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Withdrawal Limit
});

async function getWithdrawalList()
{
    generalLoading();

    $.get('/list/risk-withdrawal', function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modifyWithdrawalRiskForm [name="dailyMaxNum"]').val(obj.data.count);
            $('.modifyWithdrawalRiskForm [name="dailyMaxAmount"]').val(obj.data.amount);
            $('.modifyWithdrawalRiskForm [name="withdrawalCharge"]').val(obj.data.charge_percentage);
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