<section class="d-flex justify-content-between align-items-center">
    <h2 class="pageTitle"><?=$pageTitle;?></h2>
    <nav class="text-end px-3 mb-3">
        <a class="text-decoration-none btn btn-danger rounded" href="<?=base_url('rewards/fortune-wheel');?>">
            <div class="d-flex align-items-center">
                <i class="fi fi-ts-arrow-left me-1"></i>
                <?=lang('Nav.back');?>
            </div>
        </a>
    </nav>
</section>

<div class="container-fluid pb-5">
	<div class="card">
		<?=form_open('',['class'=>'form-validation modifyCampaignForm','novalidate'=>'novalidate'],['FortuneWheelId'=>$FortuneWheelId]);?>
		<div class="card-body">
			<div class="row g-3">
				<div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
					<label class="form-label"><?=lang('Input.startdate');?></label>
                    <input type="text" class="form-control" name="start" value="<?=date('Y-m-d',strtotime(date('Y-01-01')));?>" required readOnly>
				</div>
				<div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
					<label class="form-label"><?=lang('Input.enddate');?></label>
                    <input type="text" class="form-control" name="end" value="<?=date('Y-m-d', strtotime('last day of december'));?>" required readOnly>
				</div>
			</div>
			<div class="row g-3">
				<div class="col-xl-3 col-lg-3 col-md-3 col-12 mb-3">
					<label class="form-label"><?=lang('Input.numtokenperson');?> <small class="text-danger">(0=<?=lang('Label.unlimited');?>)</small></label>
                    <input type="number" min="0" class="form-control" name="numTokenPerson" value="0" required>
				</div>
				<div class="col-xl-3 col-lg-3 col-md-3 col-12 mb-3">
					<label class="form-label"><?=lang('Input.numdaytokenperson');?> <small class="text-danger">(0=<?=lang('Label.unlimited');?>)</small></label>
                    <input type="number" min="0" class="form-control" name="numDailyTokenPerson" value="0" required>
				</div>
			</div>
			<div class="row g-3">
				<div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
					<label class="form-label w-100">
						<?=lang('Input.depamount');?>
						<i class="fi fi-sr-info ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-html="true" data-bs-title="<?=lang('Validation.fortunewheeldep');?>"></i>
					</label>
					<input type="number" step="any" min="1" class="form-control" name="depAmount" value="50" required>
				</div>
			</div>

			<!--- Title --->
			<nav class="nav nav-pills mt-3" id="nav-tab" role="tablist">
				<button class="nav-link me-1 mb-1 active" id="nav-en-tab" data-bs-toggle="tab" data-bs-target="#nav-en" type="button" role="tab" aria-controls="nav-en" aria-selected="true">
					English
				</button>
				<button class="nav-link me-1 mb-1" id="nav-cn-tab" data-bs-toggle="tab" data-bs-target="#nav-cn" type="button" role="tab" aria-controls="nav-cn" aria-selected="false">
					简体中文
				</button>
				<button class="nav-link me-1 mb-1" id="nav-zh-tab" data-bs-toggle="tab" data-bs-target="#nav-zh" type="button" role="tab" aria-controls="nav-zh" aria-selected="false">
					繁体中文
				</button>
				<button class="nav-link me-1 mb-1" id="nav-ms-tab" data-bs-toggle="tab" data-bs-target="#nav-ms" type="button" role="tab" aria-controls="nav-ms" aria-selected="false">
					Bahasa Melayu
				</button>
				<button class="nav-link me-1 mb-1" id="nav-ko-tab" data-bs-toggle="tab" data-bs-target="#nav-ko" type="button" role="tab" aria-controls="nav-ko" aria-selected="false">
					한국어 Korean
				</button>
				<button class="nav-link me-1 mb-1" id="nav-ne-tab" data-bs-toggle="tab" data-bs-target="#nav-ne" type="button" role="tab" aria-controls="nav-ne" aria-selected="false">
					नेपाली Nepali
				</button>
				<button class="nav-link me-1 mb-1" id="nav-bn-tab" data-bs-toggle="tab" data-bs-target="#nav-bn" type="button" role="tab" aria-controls="nav-bn" aria-selected="false">
					বাংলা Bengali
				</button>
				<button class="nav-link me-1 mb-1" id="nav-my-tab" data-bs-toggle="tab" data-bs-target="#nav-my" type="button" role="tab" aria-controls="nav-my" aria-selected="false">
					မြန်မာ Myanmar
				</button>
				<button class="nav-link me-1 mb-1" id="nav-vi-tab" data-bs-toggle="tab" data-bs-target="#nav-vi" type="button" role="tab" aria-controls="nav-vi" aria-selected="false">
					Tiếng Việt Vietnamese
				</button>
			</nav>
			<div class="tab-content" id="nav-tabContent">
				<div class="tab-pane fade show active" id="nav-en" role="tabpanel" aria-labelledby="nav-en-tab" tabindex="0">
					<section class="p-4">
						<label class="form-label"><?=lang('Input.title');?></label>
						<textarea class="form-control" name="titleEn" required></textarea>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-cn" role="tabpanel" aria-labelledby="nav-cn-tab" tabindex="0">
					<section class="p-4">
						<label class="form-label"><?=lang('Input.title');?></label>
						<textarea class="form-control" name="titleCn"></textarea>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-zh" role="tabpanel" aria-labelledby="nav-zh-tab" tabindex="0">
					<section class="p-4">
						<label class="form-label"><?=lang('Input.title');?></label>
						<textarea class="form-control" name="titleZh"></textarea>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-ms" role="tabpanel" aria-labelledby="nav-ms-tab" tabindex="0">
					<section class="p-4">
						<label class="form-label"><?=lang('Input.title');?></label>
						<textarea class="form-control" name="titleMs"></textarea>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-ko" role="tabpanel" aria-labelledby="nav-ko-tab" tabindex="0">
					<section class="p-4">
						<label class="form-label"><?=lang('Input.title');?></label>
						<textarea class="form-control" name="titleKo"></textarea>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-ne" role="tabpanel" aria-labelledby="nav-ne-tab" tabindex="0">
					<section class="p-4">
						<label class="form-label"><?=lang('Input.title');?></label>
						<textarea class="form-control" name="titleNe"></textarea>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-bn" role="tabpanel" aria-labelledby="nav-bn-tab" tabindex="0">
					<section class="p-4">
						<label class="form-label"><?=lang('Input.title');?></label>
						<textarea class="form-control" name="titleBn"></textarea>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-my" role="tabpanel" aria-labelledby="nav-my-tab" tabindex="0">
					<section class="p-4">
						<label class="form-label"><?=lang('Input.title');?></label>
						<textarea class="form-control" name="titleMy"></textarea>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-vi" role="tabpanel" aria-labelledby="nav-vi-tab" tabindex="0">
					<section class="p-4">
						<label class="form-label"><?=lang('Input.title');?></label>
						<textarea class="form-control" name="titleVi"></textarea>
					</section>
				</div>
			</div>
			<!--- End Title --->

			<div class="card">
				<h4 class="card-header">Fortune Wheel Products</h4>
				<div class="card-body">
					<?=$spinItems;?>
				</div>
			</div>

		</div>
		<div class="card-footer text-end">
			<button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
		</div>
		<?=form_close();?>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('[data-page=commission] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=setting-dailycheckin]').addClass('active');
    $('#commission').addClass('show');
    $('.sidebar-nav [data-page=setting-dailycheckin]').addClass('active');

	getCampaign();

	// Modify Campaign
	$('.modifyCampaignForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyCampaignForm [type=submit]').prop('disabled', true);

			const itemNames = [];
            $.each($(".modifyCampaignForm [name=itemName]"), function() {
                itemNames.push($(this).val());
            });

			const types = [];
            $.each($(".modifyCampaignForm [name=type]"), function() {
                types.push($(this).val());
            });

			const prizes = [];
            $.each($(".modifyCampaignForm [name=prize]"), function() {
                prizes.push($(this).val());
            });

			const winningRates = [];
            $.each($(".modifyCampaignForm [name=winningRate]"), function() {
                winningRates.push($(this).val());
            });

			const orders = [];
            $.each($(".modifyCampaignForm [name=order]"), function() {
                orders.push($(this).val());
            });

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
				params['itemNames'] = itemNames;
				params['types'] = types;
				params['prizes'] = prizes;
				params['winningRates'] = winningRates;
				params['orders'] = orders;
            });

            $.post('/fortune-wheel/modify-campaign', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					swal.fire("", obj.message, "success").then(() => {
                        location.reload();
                    });
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyCampaignForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyCampaignForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyCampaignForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
	// End Modify Campaign
});

function getCampaign()
{
    generalLoading();
    
    var params = {};
        params['FortuneWheelId'] = '<?=$FortuneWheelId;?>';

    $.post('/get-fortune-wheel-campaign', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modifyCampaignForm [name="FortuneWheelId"]').val(obj.data.id);

            $('.modifyCampaignForm [name="start"]').val(obj.data.start_date);
			$('.modifyCampaignForm [name="end"]').val(obj.data.end_date);

			// Spin Conditions
			$('.modifyCampaignForm [name="numTokenPerson"]').val(obj.data.spin_setting.claim_limit);
			$('.modifyCampaignForm [name="numDailyTokenPerson"]').val(obj.data.spin_setting.claim_limit_per_day);
			// End Spin Conditions

			// Claim Conditions
			var depAmount = parseFloat(obj.data.spin_setting.claim_setting.claim_deposit_amount).toFixed(2);
			$('.modifyCampaignForm [name="depAmount"]').val(depAmount);
			// End Claim Conditions

			$('.modifyCampaignForm [name="titleEn"]').val(obj.data.title.en);
			$('.modifyCampaignForm [name="titleCn"]').val(obj.data.title.zh);
			$('.modifyCampaignForm [name="titleZh"]').val(obj.data.title.zh_hant);
			$('.modifyCampaignForm [name="titleMs"]').val(obj.data.title.ms);
			$('.modifyCampaignForm [name="titleKo"]').val(obj.data.title.ko);
			$('.modifyCampaignForm [name="titleNe"]').val(obj.data.title.ne);
			$('.modifyCampaignForm [name="titleBn"]').val(obj.data.title.bn);
			$('.modifyCampaignForm [name="titleMy"]').val(obj.data.title.my);
			$('.modifyCampaignForm [name="titleVi"]').val(obj.data.title.vi);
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