<section class="d-flex justify-content-between align-items-center">
    <h2 class="pageTitle"><?=$pageTitle;?></h2>
    <nav class="text-end px-3 mb-3">
        <a class="text-decoration-none btn btn-danger rounded" href="<?=base_url('settings/banner-list');?>">
            <div class="d-flex align-items-center">
                <i class="fi fi-ts-arrow-left me-1"></i>
                <?=lang('Nav.back');?>
            </div>
        </a>
    </nav>
</section>

<div class="container-fluid pb-5">
	<div class="card">
		<?=form_open('',['class'=>'form-validation modifyBannerForm','novalidate'=>'novalidate'],['bannerId'=>$bannerId]);?>
		<div class="card-body">
			<section class="d-block">
				<div class="alert alert-primary" role="alert">
					<i class="fi fi-br-info me-1"></i> <?=lang('Validation.suggestimgsize',[2115,625]);?>
				</div>
			</section>
			
			<div class="row gx-3">
				<div class="col-xl-3 col-lg-3 col-md-3 col-6 mb-3">
					<label class="form-label"><?=lang('Input.order');?></label>
					<input type="number" min="0" class="form-control" name="order" required>
				</div>
			</div>
			<nav class="nav nav-pills my-3" id="nav-tab" role="tablist">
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
				<section class="tab-pane fade show active" id="nav-en" role="tabpanel" aria-labelledby="nav-en-tab" tabindex="0">
					<dl class="row m-0">
						<dd class="col-xl-8 col-lg-8 col-md-8 col-12">
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.title');?></label>
								<input type="text" class="form-control" name="titleEn" required>
							</div>
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.content');?></label>
								<textarea class="form-control" rows="5" name="contentEn" id="editor-en"></textarea>
							</div>
						</dd>
						<dd class="col-xl-4 col-lg-4 col-md-4 col-12">
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.img');?></label>
								<input type="file" class="form-control" name="bannerEn">
							</div>
							<figure class="">
								<img class="w-100 input-imgEn" src="">
							</figure>
						</dd>
					</dl>
				</section>
				<section class="tab-pane fade" id="nav-cn" role="tabpanel" aria-labelledby="nav-cn-tab" tabindex="0">
					<dl class="row m-0">
						<dd class="col-xl-8 col-lg-8 col-md-8 col-12">
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.title');?></label>
								<input type="text" class="form-control" name="titleCn">
							</div>
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.content');?></label>
								<textarea class="form-control" rows="5" name="contentCn" id="editor-cn"></textarea>
							</div>
						</dd>
						<dd class="col-xl-4 col-lg-4 col-md-4 col-12">
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.img');?></label>
								<input type="file" class="form-control" name="bannerCn">
							</div>
							<figure class="">
								<img class="w-100 input-imgCn" src="">
							</figure>
						</dd>
					</dl>
				</section>
				<section class="tab-pane fade" id="nav-zh" role="tabpanel" aria-labelledby="nav-zh-tab" tabindex="0">
					<dl class="row m-0">
						<dd class="col-xl-8 col-lg-8 col-md-8 col-12">
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.title');?></label>
								<input type="text" class="form-control" name="titleZh">
							</div>
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.content');?></label>
								<textarea class="form-control" rows="5" name="contentZh" id="editor-zh"></textarea>
							</div>
						</dd>
						<dd class="col-xl-4 col-lg-4 col-md-4 col-12">
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.img');?></label>
								<input type="file" class="form-control" name="bannerZh">
							</div>
							<figure class="">
								<img class="w-100 input-imgZh" src="">
							</figure>
						</dd>
					</dl>
				</section>
				<section class="tab-pane fade" id="nav-ms" role="tabpanel" aria-labelledby="nav-ms-tab" tabindex="0">
					<dl class="row m-0">
						<dd class="col-xl-8 col-lg-8 col-md-8 col-12">
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.title');?></label>
								<input type="text" class="form-control" name="titleMs">
							</div>
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.content');?></label>
								<textarea class="form-control" rows="5" name="contentMs" id="editor-ms"></textarea>
							</div>
						</dd>
						<dd class="col-xl-4 col-lg-4 col-md-4 col-12">
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.img');?></label>
								<input type="file" class="form-control" name="bannerMs">
							</div>
							<figure class="">
								<img class="w-100 input-imgMs" src="">
							</figure>
						</dd>
					</dl>
				</section>
				<section class="tab-pane fade" id="nav-ko" role="tabpanel" aria-labelledby="nav-ko-tab" tabindex="0">
					<dl class="row m-0">
						<dd class="col-xl-8 col-lg-8 col-md-8 col-12">
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.title');?></label>
								<input type="text" class="form-control" name="titleKo">
							</div>
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.content');?></label>
								<textarea class="form-control" rows="5" name="contentKo" id="editor-ko"></textarea>
							</div>
						</dd>
						<dd class="col-xl-4 col-lg-4 col-md-4 col-12">
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.img');?></label>
								<input type="file" class="form-control" name="bannerKo">
							</div>
							<figure class="">
								<img class="w-100 input-imgKo" src="">
							</figure>
						</dd>
					</dl>
				</section>
				<section class="tab-pane fade" id="nav-ne" role="tabpanel" aria-labelledby="nav-ne-tab" tabindex="0">
					<dl class="row m-0">
						<dd class="col-xl-8 col-lg-8 col-md-8 col-12">
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.title');?></label>
								<input type="text" class="form-control" name="titleNe">
							</div>
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.content');?></label>
								<textarea class="form-control" rows="5" name="contentNe" id="editor-ne"></textarea>
							</div>
						</dd>
						<dd class="col-xl-4 col-lg-4 col-md-4 col-12">
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.img');?></label>
								<input type="file" class="form-control" name="bannerNe">
							</div>
							<figure class="">
								<img class="w-100 input-imgNe" src="">
							</figure>
						</dd>
					</dl>
				</section>
				<section class="tab-pane fade" id="nav-bn" role="tabpanel" aria-labelledby="nav-bn-tab" tabindex="0">
					<dl class="row m-0">
						<dd class="col-xl-8 col-lg-8 col-md-8 col-12">
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.title');?></label>
								<input type="text" class="form-control" name="titleBn">
							</div>
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.content');?></label>
								<textarea class="form-control" rows="5" name="contentBn" id="editor-bn"></textarea>
							</div>
						</dd>
						<dd class="col-xl-4 col-lg-4 col-md-4 col-12">
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.img');?></label>
								<input type="file" class="form-control" name="bannerBn">
							</div>
							<figure class="">
								<img class="w-100 input-imgBn" src="">
							</figure>
						</dd>
					</dl>
				</section>
				<section class="tab-pane fade" id="nav-my" role="tabpanel" aria-labelledby="nav-my-tab" tabindex="0">
					<dl class="row m-0">
						<dd class="col-xl-8 col-lg-8 col-md-8 col-12">
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.title');?></label>
								<input type="text" class="form-control" name="titleMy">
							</div>
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.content');?></label>
								<textarea class="form-control" rows="5" name="contentMy" id="editor-my"></textarea>
							</div>
						</dd>
						<dd class="col-xl-4 col-lg-4 col-md-4 col-12">
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.img');?></label>
								<input type="file" class="form-control" name="bannerMy">
							</div>
							<figure class="">
								<img class="w-100 input-imgMy" src="">
							</figure>
						</dd>
					</dl>
				</section>
				<section class="tab-pane fade" id="nav-vi" role="tabpanel" aria-labelledby="nav-vi-tab" tabindex="0">
					<dl class="row m-0">
						<dd class="col-xl-8 col-lg-8 col-md-8 col-12">
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.title');?></label>
								<input type="text" class="form-control" name="titleVi">
							</div>
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.content');?></label>
								<textarea class="form-control" rows="5" name="contentVi" id="editor-vi"></textarea>
							</div>
						</dd>
						<dd class="col-xl-4 col-lg-4 col-md-4 col-12">
							<div class="mb-3">
								<label class="form-label"><?=lang('Input.img');?></label>
								<input type="file" class="form-control" name="bannerVi">
							</div>
							<figure class="">
								<img class="w-100 input-imgVi" src="">
							</figure>
						</dd>
					</dl>
				</section>
			</div>
		</div>
		<div class="card-footer text-end">
			<button type="submit" class="btn btn-primary"><?=lang('Nav.submit');?></button>
		</div>
		<?=form_close();?>
	</div>
</div>

<script src="<?=base_url('assets/vendors/ckeditor5/build/ckeditor.js');?>"></script>
<script src="<?=base_url('assets/vendors/ckeditor5/ckeditor5/ckeditor5.js');?>"></script>
<script>
document.addEventListener('DOMContentLoaded', (event) => {
    $('[data-page=setting] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=settingbanner]').addClass('active');
    $('#setting').addClass('show');
    $('.sidebar-nav [data-page=settingbanner]').addClass('active');

    getBanner('<?=$bannerId;?>');

	// Modify Banner
	$('.modifyBannerForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyBannerForm [type=submit]').prop('disabled', true);

            let timestamp = Math.floor(Date.now() / 1000);
            const userstamp = '<?=isset($_SESSION['username'])?$_SESSION['username']:'';?>';

            const imgSourceEn = $('.modifyBannerForm [name=bannerEn]')[0].files[0];
            const imgSourceCn = $('.modifyBannerForm [name=bannerCn]')[0].files[0];
            const imgSourceMs = $('.modifyBannerForm [name=bannerMs]')[0].files[0];
			const imgSourceZh = $('.modifyBannerForm [name=bannerZh]')[0].files[0];
			const imgSourceKo = $('.modifyBannerForm [name=bannerKo]')[0].files[0];
			const imgSourceNe = $('.modifyBannerForm [name=bannerNe]')[0].files[0];
			const imgSourceBn = $('.modifyBannerForm [name=bannerBn]')[0].files[0];
			const imgSourceMy = $('.modifyBannerForm [name=bannerMy]')[0].files[0];
			const imgSourceVi = $('.modifyBannerForm [name=bannerVi]')[0].files[0];

            // if( !imgSourceEn && !imgSourceCn && !imgSourceMy ) 
            // {
            //     toastMsg('<?//=lang('Validation.uploadfile');?>',-1);
            //     swal.close();
            //     $('.modifyBannerForm [type=submit]').prop('disabled', false);
            //     return false;
            // }

            let imgEn,extEn,filenameEn;
            if( imgSourceEn )
            {
                imgEn = $('.modifyBannerForm [name=bannerEn]')[0].files[0]['name'];
                extEn = imgEn.substr( (imgEn.lastIndexOf('.') +1) );
                filenameEn = userstamp + 'En' + timestamp + '.' + extEn;
            } else {
                filenameEn = '';
            }

            let imgCn,extCn,filenameCn;
            if( imgSourceCn )
            {
                imgCn = $('.modifyBannerForm [name=bannerCn]')[0].files[0]['name'];
                extCn = imgCn.substr( (imgCn.lastIndexOf('.') +1) );
                filenameCn = userstamp + 'Cn' + timestamp + '.' + extCn;
            } else {
                filenameCn = '';
            }

            let imgMs,extMs,filenameMs;
            if( imgSourceMs )
            {
                imgMs = $('.modifyBannerForm [name=bannerMs]')[0].files[0]['name'];
                extMs = imgMs.substr( (imgMs.lastIndexOf('.') +1) );
                filenameMs = userstamp + 'Ms' + timestamp + '.' + extMs;
            } else {
                filenameMs = '';
            }

			let imgZh,extZh,filenameZh;
            if( imgSourceZh )
            {
                imgZh = $('.modifyBannerForm [name=bannerZh]')[0].files[0]['name'];
                extZh = imgZh.substr( (imgZh.lastIndexOf('.') +1) );
                filenameZh = userstamp + 'Zh' + timestamp + '.' + extZh;
            } else {
                filenameZh = '';
            }

			let imgKo,extKo,filenameKo;
            if( imgSourceKo )
            {
                imgKo = $('.modifyBannerForm [name=bannerKo]')[0].files[0]['name'];
                extKo = imgKo.substr( (imgKo.lastIndexOf('.') +1) );
                filenameKo = userstamp + 'Ko' + timestamp + '.' + extKo;
            } else {
                filenameKo = '';
            }

			let imgNe,extNe,filenameNe;
            if( imgSourceNe )
            {
                imgNe = $('.modifyBannerForm [name=bannerNe]')[0].files[0]['name'];
                extNe = imgNe.substr( (imgNe.lastIndexOf('.') +1) );
                filenameNe = userstamp + 'Ne' + timestamp + '.' + extNe;
            } else {
                filenameNe = '';
            }

			let imgBn,extBn,filenameBn;
            if( imgSourceBn )
            {
                imgBn = $('.modifyBannerForm [name=bannerBn]')[0].files[0]['name'];
                extBn = imgBn.substr( (imgBn.lastIndexOf('.') +1) );
                filenameBn = userstamp + 'Bn' + timestamp + '.' + extBn;
            } else {
                filenameBn = '';
            }

			let imgMy,extMy,filenameMy;
            if( imgSourceMy )
            {
                imgMy = $('.modifyBannerForm [name=bannerMy]')[0].files[0]['name'];
                extMy = imgMy.substr( (imgMy.lastIndexOf('.') +1) );
                filenameMy = userstamp + 'My' + timestamp + '.' + extMy;
            } else {
                filenameMy = '';
            }

			let imgVi,extVi,filenameVi;
            if( imgSourceVi )
            {
                imgVi = $('.modifyBannerForm [name=bannerVi]')[0].files[0]['name'];
                extVi = imgVi.substr( (imgVi.lastIndexOf('.') +1) );
                filenameVi = userstamp + 'Vi' + timestamp + '.' + extVi;
            } else {
                filenameVi = '';
            }

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
                params['bannerNameEn'] = filenameEn;
                params['bannerNameCn'] = filenameCn;
                params['bannerNameMs'] = filenameMs;
				params['bannerNameZh'] = filenameZh;
				params['bannerNameKo'] = filenameKo;
				params['bannerNameNe'] = filenameNe;
				params['bannerNameBn'] = filenameBn;
				params['bannerNameMy'] = filenameMy;
				params['bannerNameVi'] = filenameVi;
            });

            var fd = new FormData();
            fd.append('id', params.bannerId);
			fd.append('sort', params.order);
			fd.append('title[en]', params.titleEn);
			fd.append('title[zh]', params.titleCn);
			fd.append('title[ms]', params.titleMs);
			fd.append('title[zh_hant]', params.titleZh);
			fd.append('title[ko]', params.titleKo);
			fd.append('title[ne]', params.titleNe);
			fd.append('title[bn]', params.titleBn);
			fd.append('title[my]', params.titleMy);
			fd.append('title[vi]', params.titleVi);
			fd.append('content[en]', params.contentEn);
			fd.append('content[zh]', params.contentCn);
			fd.append('content[ms]', params.contentMs);
			fd.append('content[zh_hant]', params.contentZh);
			fd.append('content[ko]', params.contentKo);
			fd.append('content[ne]', params.contentNe);
			fd.append('content[bn]', params.contentBn);
			fd.append('content[my]', params.contentMy);
			fd.append('content[vi]', params.contentVi);

            if( imgSourceEn ) { fd.append('image[en]', imgSourceEn, params.bannerNameEn); }
            if( imgSourceCn ) { fd.append('image[zh]', imgSourceCn, params.bannerNameCn); }
            if( imgSourceMs ) { fd.append('image[ms]', imgSourceMs, params.bannerNameMs); }
			if( imgSourceZh ) { fd.append('image[zh_hant]', imgSourceZh, params.bannerNameZh); }
			if( imgSourceKo ) { fd.append('image[ko]', imgSourceKo, params.bannerNameKo); }
			if( imgSourceNe ) { fd.append('image[ne]', imgSourceNe, params.bannerNameNe); }
			if( imgSourceBn ) { fd.append('image[bn]', imgSourceBn, params.bannerNameBn); }
			if( imgSourceMy ) { fd.append('image[my]', imgSourceMy, params.bannerNameMy); }
			if( imgSourceVi ) { fd.append('image[vi]', imgSourceVi, params.bannerNameVi); }

            $.ajax({
                type: 'POST',
                url: '<?=$_ENV['uploadUrl'];?>/api/admin/system/banner', 
                data: fd,
                contentType: false,
                enctype: 'multipart/form-data',
                processData: false,
                cache: false,
                headers: {
                    // "Accept": "application/json",
                    // "Content-Type": "application/json",
                    "Authorization": "Bearer"+" <?=$_SESSION['token'];?>"
                },
                success: function (data, status) {
                    // const obj = JSON.parse(data);
                    const obj = data;
                    if( obj.code==0 )
                    {
                        swal.close();
                        // $('.modal-modifyPromoBanner').modal('hide');
                        toastMsg(obj.message,obj.code);
						location.reload();
                    } else if( obj.code==6 || obj.code==7 ) {
                        userLogOut();
                    } else {
                        // swal.close();
                        toastMsg(obj.message,obj.code);
                    }
                },
                error: function(err){
                    console.log(err);
                },
                beforeSend: function() {}
            }).done(function() {
                $('form').removeClass('was-validated');
                $('form').trigger('reset');
                $('.modifyBannerForm [type=submit]').prop('disabled', false);
            });
        }
    });
	// End Modify Banner
});

function getBanner(bannerId)
{
    generalLoading();
    
    var params = {};
        params['bannerId'] = bannerId;

    $.post('/get-banner', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            // $('.modal-editBank').modal('toggle');
            // $('.modifyBankForm [name="bankId"]').val(obj.data.id);
			$('.modifyBannerForm [name="order"]').val(obj.data.sort);

            $('.modifyBannerForm [name="titleEn"]').val(obj.data.title.en);
            obj.data.content.en ? editorEN.setData(obj.data.content.en) : editorEN.setData('');
            $('.modifyBannerForm .input-imgEn').attr('src',obj.data.images.en);

            $('.modifyBannerForm [name="titleCn"]').val(obj.data.title.zh);
            obj.data.content.zh ? editorCN.setData(obj.data.content.zh) : editorCN.setData('');
            $('.modifyBannerForm .input-imgCn').attr('src',obj.data.images.zh);

			$('.modifyBannerForm [name="titleZh"]').val(obj.data.title.zh_hant);
            obj.data.content.zh_hant ? editorCN.setData(obj.data.content.zh_hant) : editorZH.setData('');
            $('.modifyBannerForm .input-imgZh').attr('src',obj.data.images.zh_hant);

			$('.modifyBannerForm [name="titleMs"]').val(obj.data.title.ms);
            obj.data.content.ms ? editorMS.setData(obj.data.content.ms) : editorMS.setData('');
            $('.modifyBannerForm .input-imgMs').attr('src',obj.data.images.ms);

			$('.modifyBannerForm [name="titleKo"]').val(obj.data.title.ko);
            obj.data.content.ko ? editorKO.setData(obj.data.content.ko) : editorKO.setData('');
            $('.modifyBannerForm .input-imgKo').attr('src',obj.data.images.ko);

			$('.modifyBannerForm [name="titleNe"]').val(obj.data.title.ne);
            obj.data.content.ne ? editorNE.setData(obj.data.content.ne) : editorNE.setData('');
            $('.modifyBannerForm .input-imgNe').attr('src',obj.data.images.ne);

			$('.modifyBannerForm [name="titleBn"]').val(obj.data.title.bn);
            obj.data.content.bn ? editorBN.setData(obj.data.content.bn) : editorBN.setData('');
            $('.modifyBannerForm .input-imgBn').attr('src',obj.data.images.bn);

			$('.modifyBannerForm [name="titleMy"]').val(obj.data.title.my);
            obj.data.content.my ? editorMY.setData(obj.data.content.my) : editorMY.setData('');
            $('.modifyBannerForm .input-imgMy').attr('src',obj.data.images.my);

			$('.modifyBannerForm [name="titleVi"]').val(obj.data.title.vi);
            obj.data.content.vi ? editorVI.setData(obj.data.content.vi) : editorVI.setData('');
            $('.modifyBannerForm .input-imgVi').attr('src',obj.data.images.vi);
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