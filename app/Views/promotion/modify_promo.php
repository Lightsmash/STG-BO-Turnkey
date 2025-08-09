<div class="container-fluid">
	<section class="d-flex justify-content-between align-items-center">
		<h2 class="pageTitle"><?=$pageTitle;?></h2>
		<nav class="text-end px-3 mb-3">
			<a class="text-decoration-none btn btn-danger rounded" href="<?=base_url('promotions');?>">
				<div class="d-flex align-items-center">
					<i class="fi fi-ts-arrow-left me-1"></i>
					<?=lang('Nav.back');?>
				</div>
			</a>
		</nav>
	</section>

	<div class="card">
		<?=form_open('',['class'=>'form-validation modifyPromoForm','novalidate'=>'novalidate'],['promoId'=>'']);?>
		<div class="card-body p-3">
			<div class="row">
				<div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
					<label class="form-label"><?=lang('Input.startdate');?></label>
					<div class="input-group">
						<span class="input-group-text"><i class="fi fi-rr-calendar-clock"></i></span>
						<input type="text" class="form-control start" placeholder="<?=lang('Input.startdate');?>" name="startdate" readOnly required>
					</div>
				</div>
				<div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
					<label class="form-label"><?=lang('Input.enddate');?></label>
					<div class="input-group">
						<span class="input-group-text"><i class="fi fi-rr-calendar-clock"></i></span>
						<input type="text" class="form-control end" placeholder="<?=lang('Input.enddate');?>" name="enddate" readOnly required>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-xl-3 col-lg-3 col-md-3 col-12 mb-3">
					<label class="form-label"><?=lang('Input.order');?></label>
					<input type="number" min="0" class="form-control" name="order" required>
				</div>
				<div class="col-xl-3 col-lg-3 col-md-3 col-12 mb-3">
					<label class="form-label"><?=lang('Input.minrstturnover');?> <small class="text-danger">(0=<?=lang('Label.nolimit');?>)</small></label>
					<input type="number" min="0" class="form-control" name="minReset" value="0" required>
				</div>
				<div class="col-xl-3 col-lg-3 col-md-3 col-12 mb-3">
					<label class="form-label w-100"><?=lang('Input.claimtype');?> <i class="fi fi-sr-info" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-html="true" data-bs-title="<?=lang('Validation.promoclaimtypes');?>"></i></label>
					<div class="form-check form-check-inline">
					<input class="form-check-input" type="radio" name="claimType" id="claimType-none" value="none" required>
						<label class="form-check-label" for="claimType-none"><?=lang('Label.none');?></label>
						</div>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="claimType" id="claimType-deposit" value="deposit">
						<label class="form-check-label" for="claimType-deposit"><?=lang('Label.deposit');?></label>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-xl-3 col-lg-3 col-md-3 col-12 mb-3">
					<label class="form-label"><?=lang('Input.maxwithdrawal');?> <small class="text-danger">(0=<?=lang('Label.nolimit');?>)</small></label>
					<input type="number" step="any" min="0" class="form-control" name="maxWithdrawal" value="0" required>
				</div>
				<div class="col-xl-3 col-lg-3 col-md-3 col-12 mb-3">
                    <label class="form-label"><?=lang('Input.dep2wallet');?></label>
                    <select class="form-select" name="depWalletTypes" id="depWallet-list" required></select>
                </div>
			</div>
			<div class="row">
				<div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
					<label class="form-label"><?=lang('Input.promocate');?></label>
					<select class="form-select" name="promoCateId" id="list-promo-category" required></select>
				</div>
				<div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
					<label class="form-label"><?=lang('Nav.membergroup');?></label>
					<div id="promo-member-group"></div>
				</div>
			</div>
			<div class="row">
				<div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
					<label class="form-label"><?=lang('Input.minmaxdeposit');?></label>
					<div class="input-group">
						<span class="input-group-text"><?=$_ENV['currency'];?></span>
						<input type="number" step="any" min="0" class="form-control" name="minDeposit" placeholder="0.00" required>
						<span class="input-group-text"><?=lang('Input.to');?></span>
						<input type="number" step="any" min="0" class="form-control" name="maxDeposit" placeholder="0.00" required>
					</div>
				</div>
				<div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
					<label class="form-label"><?=lang('Input.bonustypes');?></label>
					<div class="input-group">
						<select class="form-select" name="bonusTypes" required>
						<option value="percentage"><?=lang('Label.percentage');?></option>
						<option value="amount"><?=lang('Label.amount');?></option>
						</select>
						<input type="number" step="any" min="1" class="form-control" name="bonusAmount" placeholder="1.00" required>
					</div>
				</div>
				<div class="col-xl-2 col-lg-2 col-md-2 col-12 mb-3">
					<label class="form-label"><?=lang('Input.rollover');?></label>
					<input type="number" step="any" min="0" class="form-control" name="rollover" value="2" required>
				</div>
			</div>
			<div class="row">
				<div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
					<label class="form-label"><?=lang('Input.maxbonusperpromo');?> <small class="text-danger">(0=<?=lang('Label.unlimited');?>)</small></label>
					<input type="number" step="any" min="0" class="form-control" name="maxBonusPromo" placeholder="0.00" value="0" required>
				</div>
				<div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
					<label class="form-label"><?=lang('Input.maxbonusperuser');?> <small class="text-danger">(0=<?=lang('Label.unlimited');?>)</small></label>
					<input type="number" step="any" min="0" class="form-control" name="maxBonusUser" placeholder="0.00" value="0" required>
				</div>
			</div>
			<div class="row">
				<div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
					<label class="form-label"><?=lang('Input.resettypes');?> <i class="fi fi-sr-info" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-html="true" data-bs-title="<?=lang('Validation.promoresettypes');?>"></i></label>
					<div class="input-group">
						<select class="form-select" name="resetTypes" required>
						<option value="none"><?=lang('Label.once');?></option>
						<option value="daily"><?=lang('Label.daily');?></option>
						<option value="weekly"><?=lang('Label.weekly');?></option>
						<option value="monthly"><?=lang('Label.monthly');?></option>
						</select>
						<input type="number" step="any" min="0" class="form-control" name="resetDay" placeholder="e.g. 3">
					</div>
				</div>
				<div class="col-xl-3 col-lg-3 col-md-3 col-12 mb-3">
					<label class="form-label"><?=lang('Input.numclaim');?> <small class="text-danger">(0=<?=lang('Label.unlimited');?>)</small></label>
					<input type="number" step="any" min="0" class="form-control" name="numClaim" value="1" placeholder="0.00" required>
				</div>
			</div>
			<div class="row">
				<div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
					<label class="form-label w-100"><?=lang('Input.excludelist');?></label>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="excludeTypes" id="exclude-category" value="category" checked required>
						<label class="form-check-label" for="exclude-category"><?=lang('Label.gcate');?></label>
					</div>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="excludeTypes" id="exclude-provider" value="provider">
						<label class="form-check-label" for="exclude-provider"><?=lang('Label.gprovider');?></label>
					</div>
				</div>
				<div class="col-xl-auto col-lg-auto col-md-auto col-12 mb-3 gameCategory-group">
					<label class="form-label"><?=lang('Input.gcate');?></label>
					<div id="promo-category"></div>
				</div>
				<div class="col-xl-auto col-lg-auto col-md-auto col-12 mb-3 gameProvider-group">
					<label class="form-label"><?=lang('Input.gprovider');?></label>
					<div id="promo-gameprovider"></div>
					<!-- <select class="form-select" id="promo-gameprovider" name="gameProviderCode"></select> -->
				</div>
			</div>
			<!--- Content --->
			<nav class="nav nav-pills mt-3" id="nav-tab" role="tablist">
				<button class="nav-link me-2 active" id="nav-en-tab" data-bs-toggle="tab" data-bs-target="#nav-en" type="button" role="tab" aria-controls="nav-en" aria-selected="true">English</button>
				<button class="nav-link me-2" id="nav-cn-tab" data-bs-toggle="tab" data-bs-target="#nav-cn" type="button" role="tab" aria-controls="nav-cn" aria-selected="false">简体中文</button>
				<button class="nav-link me-2" id="nav-zh-tab" data-bs-toggle="tab" data-bs-target="#nav-zh" type="button" role="tab" aria-controls="nav-zh" aria-selected="false">繁体中文</button>
				<button class="nav-link me-2" id="nav-ms-tab" data-bs-toggle="tab" data-bs-target="#nav-ms" type="button" role="tab" aria-controls="nav-ms" aria-selected="false">Bahasa Melayu</button>
				<button class="nav-link me-2" id="nav-ko-tab" data-bs-toggle="tab" data-bs-target="#nav-ko" type="button" role="tab" aria-controls="nav-ko" aria-selected="false">한국어 Korean</button>
				<button class="nav-link me-2" id="nav-ne-tab" data-bs-toggle="tab" data-bs-target="#nav-ne" type="button" role="tab" aria-controls="nav-ne" aria-selected="false">नेपाली Nepali</button>
				<button class="nav-link me-2" id="nav-bn-tab" data-bs-toggle="tab" data-bs-target="#nav-bn" type="button" role="tab" aria-controls="nav-bn" aria-selected="false">বাংলা Bengali</button>
				<button class="nav-link me-2" id="nav-my-tab" data-bs-toggle="tab" data-bs-target="#nav-my" type="button" role="tab" aria-controls="nav-my" aria-selected="false">မြန်မာ Myanmar</button>
				<button class="nav-link me-2" id="nav-vi-tab" data-bs-toggle="tab" data-bs-target="#nav-vi" type="button" role="tab" aria-controls="nav-vi" aria-selected="false">Tiếng Việt Vietnamese</button>
			</nav>
			<div class="tab-content" id="nav-tabContent">
				<div class="tab-pane fade show active" id="nav-en" role="tabpanel" aria-labelledby="nav-en-tab" tabindex="0">
					<section class="p-4">
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.title');?></label>
							<input type="text" class="form-control" name="titleEn" required>
						</div>
						<textarea class="form-control" rows="5" name="contentEn" id="editor-en"><?//=$content_en;?></textarea>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-cn" role="tabpanel" aria-labelledby="nav-cn-tab" tabindex="0">
					<section class="p-4">
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.title');?></label>
							<input type="text" class="form-control" name="titleCn">
						</div>
						<textarea class="form-control" rows="5" name="contentCn" id="editor-cn"><?//=$content_en;?></textarea>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-zh" role="tabpanel" aria-labelledby="nav-zh-tab" tabindex="0">
					<section class="p-4">
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.title');?></label>
							<input type="text" class="form-control" name="titleZh">
						</div>
						<textarea class="form-control" rows="5" name="contentZh" id="editor-zh"><?//=$content_en;?></textarea>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-ms" role="tabpanel" aria-labelledby="nav-ms-tab" tabindex="0">
					<section class="p-4">
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.title');?></label>
							<input type="text" class="form-control" name="titleMs">
						</div>
						<textarea class="form-control" rows="5" name="contentMs" id="editor-ms"><?//=$content_en;?></textarea>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-ko" role="tabpanel" aria-labelledby="nav-ko-tab" tabindex="0">
					<section class="p-4">
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.title');?></label>
							<input type="text" class="form-control" name="titleKo">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.content');?></label>
							<textarea class="form-control" rows="5" name="contentKo" id="editor-ko"><?//=$content_en;?></textarea>
						</div>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-ne" role="tabpanel" aria-labelledby="nav-ne-tab" tabindex="0">
					<section class="p-4">
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.title');?></label>
							<input type="text" class="form-control" name="titleNe">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.content');?></label>
							<textarea class="form-control" rows="5" name="contentNe" id="editor-ne"><?//=$content_en;?></textarea>
						</div>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-bn" role="tabpanel" aria-labelledby="nav-bn-tab" tabindex="0">
					<section class="p-4">
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.title');?></label>
							<input type="text" class="form-control" name="titleBn">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.content');?></label>
							<textarea class="form-control" rows="5" name="contentBn" id="editor-bn"><?//=$content_en;?></textarea>
						</div>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-my" role="tabpanel" aria-labelledby="nav-my-tab" tabindex="0">
					<section class="p-4">
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.title');?></label>
							<input type="text" class="form-control" name="titleMy">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.content');?></label>
							<textarea class="form-control" rows="5" name="contentMy" id="editor-my"><?//=$content_en;?></textarea>
						</div>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-vi" role="tabpanel" aria-labelledby="nav-vi-tab" tabindex="0">
					<section class="p-4">
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.title');?></label>
							<input type="text" class="form-control" name="titleVi">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.content');?></label>
							<textarea class="form-control" rows="5" name="contentVi" id="editor-vi"><?//=$content_en;?></textarea>
						</div>
					</section>
				</div>
			</div>
			<!--- End Content --->
		</div>
		<div class="card-footer d-flex justify-content-end p-3">
			<a class="btn btn-light-dark btn-icon me-2" href="<?=base_url('promotions');?>"><i class="fi fi-rr-cross me-1"></i><?=lang('Nav.discard');?></a>
			<button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
		</div>
		<?=form_close();?>
	</div>

</div>

<script src="<?=base_url('assets/vendors/ckeditor5/build/ckeditor.js');?>"></script>
<script src="<?=base_url('assets/vendors/ckeditor5/ckeditor5/ckeditor5.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('[data-page=promotion] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=all-promotion]').addClass('active');
    $('#promotion').addClass('show');
    $('.sidebar-nav [data-page=all-promotion]').addClass('active');

    airdatepicker();
	getWalletTypes('depWallet-list');
    getPromoCategoryInSelect('list-promo-category');
    // getGameCategoriesInCheckbox('promo-category');
	setTimeout(getPromotionDetails(), 5000);

    $('.gameProvider-group').hide();
    const radioExcludeTypes = document.querySelectorAll('.modifyPromoForm input[type=radio][name=excludeTypes]');
    radioExcludeTypes.forEach(excludeTypes => excludeTypes.addEventListener('change', () => {
        // triggerWallet.value==1 ? $('.specialPromo-group').show() : $('.specialPromo-group').hide();

        var isAllCheck = true;
        if( excludeTypes.value=='provider' )
        {
            $('.gameProvider-group').show();
            getGameProvidersInCheckbox('promo-gameprovider');
        } else {
            $('.gameProvider-group').hide();
            $('.gameProvider-group #promo-gameprovider').html(' ');
        }

        if( excludeTypes.value=='category' )
        {
            $('.gameCategory-group').show();
            getGameCategoriesInCheckbox('promo-category');
        } else {
            $('.gameCategory-group').hide();
            $('.gameCategory-group #promo-category').html(' ');
        }
    }));

	// Add Promotion
	$('.modifyPromoForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyPromoForm [type=submit]').prop('disabled', true);

			const memberGroups = [];
            $.each($(".modifyPromoForm [name=memberGroupId]:checked"), function() {
                memberGroups.push($(this).val());
            });

			const gameProviders = [];
            $.each($(".modifyPromoForm [name=gameProviderCode]:checked"), function() {
                gameProviders.push($(this).val());
            });

			const gameCategories = [];
            $.each($(".modifyPromoForm [name=gameCategoryId]:checked"), function() {
                gameCategories.push($(this).val());
            });

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
				params['memberGroupId'] = memberGroups;
				params['gameCategoryId'] = gameCategories;
				params['gameProviderCode'] = gameProviders;
            });

			if( params['resetTypes']!='daily' )
			{
				$('.modifyPromoForm [name="resetDay"]').attr("required", "required");
			}

            $.post('/promotion/modify', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					toastMsg(obj.message,obj.code);
                    window.location.replace("<?=base_url('promotions');?>");
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifyPromoForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifyPromoForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifyPromoForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
	// End Add Promotion
});

async function getPromotionDetails()
{
    generalLoading();
    
    var params = {};
        params['promoId'] = '<?=$promoId;?>';

    $.post('/get-promotion', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            // swal.close();
            $('.modifyPromoForm [name=promoId]').val(obj.data.id);

			var date = new Date(obj.data.start_date),
			month = date.getMonth()+1,
			yyyy = date.getFullYear(),
			mm = month < 10 ? '0' + month : month,
			dd = date.getDate()  < 10 ? '0' + date.getDate()  : date.getDate(),
			startDate = yyyy + '/' + mm + '/' + dd;
			$('.modifyPromoForm [name=startdate]').val(startDate);

			var date2 = new Date(obj.data.end_date),
			month2 = date2.getMonth()+1,
			yyyy2 = date2.getFullYear(),
			mm2 = month2 < 10 ? '0' + month2 : month2,
			dd2 = date2.getDate()  < 10 ? '0' + date2.getDate()  : date2.getDate(),
			endDate = yyyy2 + '/' + mm2 + '/' + dd2;
			$('.modifyPromoForm [name=enddate]').val(endDate);

			$('.modifyPromoForm [name="promoCateId"] option[value="'+obj.data.promotion_category_id+'"]').attr("selected", "selected");
			$('.modifyPromoForm [name=minDeposit]').val(parseFloat(obj.data.min_deposit).toFixed(2));
			$('.modifyPromoForm [name=maxDeposit]').val(parseFloat(obj.data.max_deposit).toFixed(2));
			$('.modifyPromoForm [name="bonusTypes"] option[value="'+obj.data.bonus_type+'"]').attr("selected", "selected");
			$('.modifyPromoForm [name=bonusAmount]').val(parseFloat(obj.data.bonus_amount).toFixed(2));
			$('.modifyPromoForm [name=rollover]').val(obj.data.rollover);
			$('.modifyPromoForm [name=maxBonusPromo]').val(parseFloat(obj.data.max_bonus_per_promo).toFixed(2));
			$('.modifyPromoForm [name=maxBonusUser]').val(parseFloat(obj.data.max_bonus_per_user).toFixed(2));
			$('.modifyPromoForm [name="resetTypes"] option[value="'+obj.data.claim_reset_type+'"]').attr("selected", "selected");
			$('.modifyPromoForm [name=numClaim]').val(obj.data.claim_limit);
			$('.modifyPromoForm [name="excludeTypes"]#exclude-'+obj.data.exclude_type).prop("checked", true);
			$('.modifyPromoForm [name=order]').val(obj.data.sort);
			$('.modifyPromoForm [name=minReset]').val(parseFloat(obj.data.close_min_balance).toFixed(2));
			$('.modifyPromoForm [name="claimType"]#claimType-'+obj.data.claim_type).prop("checked", true);
			$('.modifyPromoForm [name=maxWithdrawal]').val(parseFloat(obj.data.max_withdrawal).toFixed(2));
			$('.modifyPromoForm [name="depWalletTypes"] option[value="'+obj.data.wallet_type+'"]').attr("selected", "selected");

			if( obj.data.user_groups_list!='' )
			{
				const memberGroup = JSON.parse(obj.data.user_groups_list);
				$('.promo-member-group').html('');
				getMemberGroupsInCheckbox('promo-member-group');

				setTimeout( function(){
					memberGroup.forEach(function(item, index) {
						$('.modifyPromoForm [name="memberGroupId"]#memberGroup-'+item).prop("checked", true);
					});
				}, 1000);
			}

			if( obj.data.exclude_list!='' )
            {
				const excludeList = JSON.parse(obj.data.exclude_list);
				if( obj.data.exclude_type=='provider' )
				{
					$('.gameProvider-group').show();
					$('.gameCategory-group').hide();
					$('.gameCategory-group #promo-category').html(' ');
					getGameProvidersInCheckbox('promo-gameprovider');

					setTimeout( function(){
						excludeList.forEach(function(item, index) {
							$('.modifyPromoForm [name="gameProviderCode"]#gameProvider-'+item).prop("checked", true);
						});
					}, 3000);
				} else if( obj.data.exclude_type=='category' ) {
					$('.gameProvider-group').hide();
					$('.gameCategory-group').show();
					$('.gameProvider-group #promo-gameprovider').html(' ');
					getGameCategoriesInCheckbox('promo-category');

					setTimeout( function(){
						excludeList.forEach(function(item, index) {
							$('.modifyPromoForm [name="gameCategoryId"]#gameCategory-'+item).prop("checked", true);
						});
					}, 3000);
				}
            }

			obj.data.title.en ? $('.modifyPromoForm [name=titleEn]').val(obj.data.title.en) : $('.modifyPromoForm [name=titleEn]').val('');
			obj.data.sub_content.en ? editorEN.setData(obj.data.sub_content.en) : editorEN.setData('');

			obj.data.title.zh ? $('.modifyPromoForm [name=titleCn]').val(obj.data.title.zh) : $('.modifyPromoForm [name=titleCn]').val('');
			obj.data.sub_content.zh ? editorCN.setData(obj.data.sub_content.zh) : editorCN.setData('');
			
			obj.data.title.ms ? $('.modifyPromoForm [name=titleMs]').val(obj.data.title.ms) : $('.modifyPromoForm [name=titleMs]').val('');
			obj.data.sub_content.ms ? editorMS.setData(obj.data.sub_content.ms) : editorMS.setData('');

			obj.data.title.zh_hant ? $('.modifyPromoForm [name=titleZh]').val(obj.data.title.zh_hant) : $('.modifyPromoForm [name=titleZh]').val('');
			obj.data.sub_content.zh_hant ? editorZH.setData(obj.data.sub_content.zh_hant) : editorZH.setData('');

			obj.data.title.ko ? $('.modifyPromoForm [name=titleKo]').val(obj.data.title.ko) : $('.modifyPromoForm [name=titleKo]').val('');
			obj.data.sub_content.ko ? editorKO.setData(obj.data.sub_content.ko) : editorKO.setData('');

			obj.data.title.ne ? $('.modifyPromoForm [name=titleNe]').val(obj.data.title.ne) : $('.modifyPromoForm [name=titleNe]').val('');
			obj.data.sub_content.ne ? editorNE.setData(obj.data.sub_content.ne) : editorNE.setData('');

			obj.data.title.bn ? $('.modifyPromoForm [name=titleBn]').val(obj.data.title.bn) : $('.modifyPromoForm [name=titleBn]').val('');
			obj.data.sub_content.bn ? editorBN.setData(obj.data.sub_content.bn) : editorBN.setData('');

			obj.data.title.my ? $('.modifyPromoForm [name=titleMy]').val(obj.data.title.my) : $('.modifyPromoForm [name=titleMy]').val('');
			obj.data.sub_content.my ? editorMY.setData(obj.data.sub_content.my) : editorMY.setData('');

			obj.data.title.vi ? $('.modifyPromoForm [name=titleVi]').val(obj.data.title.vi) : $('.modifyPromoForm [name=titleVi]').val('');
			obj.data.sub_content.vi ? editorVI.setData(obj.data.sub_content.vi) : editorVI.setData('');

			setTimeout( function(){
				swal.close();
			}, 4000);
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            // swal.close();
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

let editorEN,editorMS,editorCN,editorZH,editorKO,editorNE,editorBN,editorMY,editorVI;
const editorConfig = {
	toolbar: {
		items: [
			'undo',
			'redo',
			'|',
			'sourceEditing',
			'showBlocks',
			'findAndReplace',
			'|',
			'heading',
			'style',
			'|',
			'fontSize',
			'fontFamily',
			'fontColor',
			'fontBackgroundColor',
			'|',
			'bold',
			'italic',
			'underline',
			'strikethrough',
			'subscript',
			'superscript',
			'code',
			'removeFormat',
			'|',
			'specialCharacters',
			'horizontalLine',
			'link',
			'insertTable',
			'highlight',
			'blockQuote',
			'codeBlock',
			'htmlEmbed',
			'|',
			'alignment',
			'|',
			'outdent',
			'indent'
		],
		shouldNotGroupWhenFull: false
	},
	balloonToolbar: ['bold', 'italic', '|', 'link'],
	fontFamily: {
		supportAllValues: true
	},
	fontSize: {
		options: [10, 12, 14, 'default', 18, 20, 22],
		supportAllValues: true
	},
	heading: {
		options: [
			{
				model: 'paragraph',
				title: 'Paragraph',
				class: 'ck-heading_paragraph'
			},
			{
				model: 'heading1',
				view: 'h1',
				title: 'Heading 1',
				class: 'ck-heading_heading1'
			},
			{
				model: 'heading2',
				view: 'h2',
				title: 'Heading 2',
				class: 'ck-heading_heading2'
			},
			{
				model: 'heading3',
				view: 'h3',
				title: 'Heading 3',
				class: 'ck-heading_heading3'
			},
			{
				model: 'heading4',
				view: 'h4',
				title: 'Heading 4',
				class: 'ck-heading_heading4'
			},
			{
				model: 'heading5',
				view: 'h5',
				title: 'Heading 5',
				class: 'ck-heading_heading5'
			},
			{
				model: 'heading6',
				view: 'h6',
				title: 'Heading 6',
				class: 'ck-heading_heading6'
			}
		]
	},
	htmlSupport: {
		allow: [
			{
				name: /^.*$/,
				styles: true,
				attributes: true,
				classes: true
			}
		]
	},
	// initialData:
	// 	'<h2>Congratulations on setting up CKEditor 5! 🎉</h2>\n<p>\n    You\'ve successfully created a CKEditor 5 project. This powerful text editor will enhance your application, enabling rich text editing\n    capabilities that are customizable and easy to use.\n</p>\n<h3>What\'s next?</h3>\n<ol>\n    <li>\n        <strong>Integrate into your app</strong>: time to bring the editing into your application. Take the code you created and add to your\n        application.\n    </li>\n    <li>\n        <strong>Explore features:</strong> Experiment with different plugins and toolbar options to discover what works best for your needs.\n    </li>\n    <li>\n        <strong>Customize your editor:</strong> Tailor the editor\'s configuration to match your application\'s style and requirements. Or even\n        write your plugin!\n    </li>\n</ol>\n<p>\n    Keep experimenting, and don\'t hesitate to push the boundaries of what you can achieve with CKEditor 5. Your feedback is invaluable to us\n    as we strive to improve and evolve. Happy editing!\n</p>\n<h3>Helpful resources</h3>\n<ul>\n    <li>📝 <a href="https://orders.ckeditor.com/trial/premium-features">Trial sign up</a>,</li>\n    <li>📕 <a href="https://ckeditor.com/docs/ckeditor5/latest/installation/index.html">Documentation</a>,</li>\n    <li>⭐️ <a href="https://github.com/ckeditor/ckeditor5">GitHub</a> (star us if you can!),</li>\n    <li>🏠 <a href="https://ckeditor.com">CKEditor Homepage</a>,</li>\n    <li>🧑‍💻 <a href="https://ckeditor.com/ckeditor-5/demo/">CKEditor 5 Demos</a>,</li>\n</ul>\n<h3>Need help?</h3>\n<p>\n    See this text, but the editor is not starting up? Check the browser\'s console for clues and guidance. It may be related to an incorrect\n    license key if you use premium features or another feature-related requirement. If you cannot make it work, file a GitHub issue, and we\n    will help as soon as possible!\n</p>\n',
	link: {
		addTargetToExternalLinks: true,
		defaultProtocol: 'https://',
		decorators: {
			toggleDownloadable: {
				mode: 'manual',
				label: 'Downloadable',
				attributes: {
					download: 'file'
				}
			}
		}
	},
	menuBar: {
		isVisible: true
	},
	placeholder: 'Type or paste your content here!',
	style: {
		definitions: [
			{
				name: 'Article category',
				element: 'h3',
				classes: ['category']
			},
			{
				name: 'Title',
				element: 'h2',
				classes: ['document-title']
			},
			{
				name: 'Subtitle',
				element: 'h3',
				classes: ['document-subtitle']
			},
			{
				name: 'Info box',
				element: 'p',
				classes: ['info-box']
			},
			{
				name: 'Side quote',
				element: 'blockquote',
				classes: ['side-quote']
			},
			{
				name: 'Marker',
				element: 'span',
				classes: ['marker']
			},
			{
				name: 'Spoiler',
				element: 'span',
				classes: ['spoiler']
			},
			{
				name: 'Code (dark)',
				element: 'pre',
				classes: ['fancy-code', 'fancy-code-dark']
			},
			{
				name: 'Code (bright)',
				element: 'pre',
				classes: ['fancy-code', 'fancy-code-bright']
			}
		]
	},
	table: {
		contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells', 'tableProperties', 'tableCellProperties']
	},
	updateSourceElementOnDestroy: true
};

ClassicEditor.create(document.querySelector('#editor-en'), editorConfig)
.then( editor => {
    // window.editor = editor;
    editorEN = editor;
})
.catch( error => {
    console.error( error );
});

ClassicEditor.create(document.querySelector('#editor-cn'), editorConfig)
.then( editor => {
    // window.editor = editor;
    editorCN = editor;
})
.catch( error => {
    console.error( error );
});

ClassicEditor.create(document.querySelector('#editor-zh'), editorConfig)
.then( editor => {
    // window.editor = editor;
    editorZH = editor;
})
.catch( error => {
    console.error( error );
});

ClassicEditor.create(document.querySelector('#editor-ms'), editorConfig)
.then( editor => {
    // window.editor = editor;
    editorMS = editor;
})
.catch( error => {
    console.error( error );
});

ClassicEditor.create(document.querySelector('#editor-ko'), editorConfig)
.then( editor => {
    // window.editor = editor;
    editorKO = editor;
})
.catch( error => {
    console.error( error );
});

ClassicEditor.create(document.querySelector('#editor-ne'), editorConfig)
.then( editor => {
    // window.editor = editor;
    editorNE = editor;
})
.catch( error => {
    console.error( error );
});

ClassicEditor.create(document.querySelector('#editor-bn'), editorConfig)
.then( editor => {
    // window.editor = editor;
    editorBN = editor;
})
.catch( error => {
    console.error( error );
});

ClassicEditor.create(document.querySelector('#editor-my'), editorConfig)
.then( editor => {
    // window.editor = editor;
    editorMY = editor;
})
.catch( error => {
    console.error( error );
});

ClassicEditor.create(document.querySelector('#editor-vi'), editorConfig)
.then( editor => {
    // window.editor = editor;
    editorVI = editor;
})
.catch( error => {
    console.error( error );
});
</script>