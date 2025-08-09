<h2 class="pageTitle"><?=$pageTitle;?></h2>

<dl class="row g-3">
    <dd class="col-xl-4 col-lg-4 col-md-6 col-12">
        <section class="card bg-white">
            <div class="card-body">
                <h5 class="card-title pb-3 d-flex align-items-center">
                    Kiosk Balance
                </h5>

                <?=form_open('',['class'=>'form-validation modifyKioskBalanceForm','novalidate'=>'novalidate']);?>
                <div class="mb-3">
                    <label class="form-label">Amount</label>
                    <div class="input-group">
                        <span class="input-group-text"><?=$_ENV['currency'];?></span>
                        <input type="number" step="any" class="form-control" name="amount" required>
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
    // Modify Withdrawal Pin
    $('.modifyKioskBalanceForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyKioskBalanceForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/admin/kiosk-balance/transfer-in-out', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => { 
                        kioskBalance();
                        $('form').removeClass('was-validated');
                        $('form').trigger('reset');
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyKioskBalanceForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyKioskBalanceForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyKioskBalanceForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
    // End Modify Withdrawal Pin
});
</script>