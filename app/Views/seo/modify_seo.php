<div class="container-fluid">
	<section class="d-flex justify-content-between align-items-center">
		<h2 class="pageTitle"><?=$pageTitle;?></h2>
		<nav class="text-end px-3 mb-3">
			<a class="text-decoration-none btn btn-danger rounded" href="<?=base_url('settings-seo');?>">
				<div class="d-flex align-items-center">
					<i class="fi fi-ts-arrow-left me-1"></i>
					<?=lang('Nav.back');?>
				</div>
			</a>
		</nav>
	</section>

	<div class="card">
		<?=form_open('',['class'=>'form-validation modifySeoForm','novalidate'=>'novalidate'],['seoId'=>'']);?>
		<div class="card-body p-3">
			<div class="row">
				<div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
					<label class="form-label"><?=lang('Input.code');?></label>
					<input type="text" class="form-control" name="seoCode" onkeyup="this.value=this.value.toUpperCase();" readOnly required>
				</div>
				<div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
					<label class="form-label"><?=lang('Input.order');?></label>
					<input type="number" min="0" class="form-control" name="order" required>
				</div>
			</div>
			<!--- Content --->
			<nav class="nav nav-pills mt-3" id="nav-tab" role="tablist">
				<button class="nav-link me-2 active" id="nav-en-tab" data-bs-toggle="tab" data-bs-target="#nav-en" type="button" role="tab" aria-controls="nav-en" aria-selected="true">
					English
				</button>
				<button class="nav-link me-2" id="nav-cn-tab" data-bs-toggle="tab" data-bs-target="#nav-cn" type="button" role="tab" aria-controls="nav-cn" aria-selected="false">
					简体中文
				</button>
				<button class="nav-link me-2" id="nav-zh-tab" data-bs-toggle="tab" data-bs-target="#nav-zh" type="button" role="tab" aria-controls="nav-zh" aria-selected="false">
					繁体中文
				</button>
				<button class="nav-link me-2" id="nav-ms-tab" data-bs-toggle="tab" data-bs-target="#nav-ms" type="button" role="tab" aria-controls="nav-ms" aria-selected="false">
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
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.title');?></label>
							<input type="text" class="form-control" name="titleEn" required>
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.keywords');?></label>
							<input type="text" class="form-control" name="keywordEn" required>
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.metadesc');?></label>
							<input type="text" class="form-control" name="descEn" required>
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.metacontent');?></label>
							<textarea class="form-control" rows="5" name="contentEn" id="editor-en"></textarea>
						</div>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-cn" role="tabpanel" aria-labelledby="nav-cn-tab" tabindex="0">
					<section class="p-4">
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.title');?></label>
							<input type="text" class="form-control" name="titleCn">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.keywords');?></label>
							<input type="text" class="form-control" name="keywordCn">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.metadesc');?></label>
							<input type="text" class="form-control" name="descCn">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.metacontent');?></label>
							<textarea class="form-control" rows="5" name="contentCn" id="editor-cn"></textarea>
						</div>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-zh" role="tabpanel" aria-labelledby="nav-zh-tab" tabindex="0">
					<section class="p-4">
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.title');?></label>
							<input type="text" class="form-control" name="titleZh">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.keywords');?></label>
							<input type="text" class="form-control" name="keywordZh">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.metadesc');?></label>
							<input type="text" class="form-control" name="descZh">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.metacontent');?></label>
							<textarea class="form-control" rows="5" name="contentZh" id="editor-zh"></textarea>
						</div>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-ms" role="tabpanel" aria-labelledby="nav-ms-tab" tabindex="0">
					<section class="p-4">
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.title');?></label>
							<input type="text" class="form-control" name="titleMs">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.keywords');?></label>
							<input type="text" class="form-control" name="keywordMs">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.metadesc');?></label>
							<input type="text" class="form-control" name="descMs">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.metacontent');?></label>
							<textarea class="form-control" rows="5" name="contentMs" id="editor-ms"></textarea>
						</div>
					</section>
				</div>
				<div class="tab-pane fade" id="nav-ko" role="tabpanel" aria-labelledby="nav-ko-tab" tabindex="0">
					<section class="p-4">
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.title');?></label>
							<input type="text" class="form-control" name="titleKo">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.keywords');?></label>
							<input type="text" class="form-control" name="keywordKo">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.metadesc');?></label>
							<input type="text" class="form-control" name="descKo">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.metacontent');?></label>
							<textarea class="form-control" rows="5" name="contentKo" id="editor-ko"></textarea>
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
							<label class="form-label"><?=lang('Input.keywords');?></label>
							<input type="text" class="form-control" name="keywordNe">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.metadesc');?></label>
							<input type="text" class="form-control" name="descNe">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.metacontent');?></label>
							<textarea class="form-control" rows="5" name="contentNe" id="editor-ne"></textarea>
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
							<label class="form-label"><?=lang('Input.keywords');?></label>
							<input type="text" class="form-control" name="keywordBn">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.metadesc');?></label>
							<input type="text" class="form-control" name="descBn">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.metacontent');?></label>
							<textarea class="form-control" rows="5" name="contentBn" id="editor-bn"></textarea>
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
							<label class="form-label"><?=lang('Input.keywords');?></label>
							<input type="text" class="form-control" name="keywordMy">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.metadesc');?></label>
							<input type="text" class="form-control" name="descMy">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.metacontent');?></label>
							<textarea class="form-control" rows="5" name="contentMy" id="editor-my"></textarea>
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
							<label class="form-label"><?=lang('Input.keywords');?></label>
							<input type="text" class="form-control" name="keywordVi">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.metadesc');?></label>
							<input type="text" class="form-control" name="descVi">
						</div>
						<div class="mb-3">
							<label class="form-label"><?=lang('Input.metacontent');?></label>
							<textarea class="form-control" rows="5" name="contentVi" id="editor-vi"></textarea>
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
    $('[data-page=setting] .sidebar-link').attr('aria-expanded', 'true');
    $('.sidebar .sidebar-link[data-page=settingseo]').addClass('active');
    $('#setting').addClass('show');
    $('.sidebar-nav [data-page=settingseo]').addClass('active');

    getSeo();

	// Modify SEO
	$('.modifySeoForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifySeoForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/seo/modify', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
					toastMsg(obj.message,obj.code);
                    location.reload();
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
					swal.fire("", obj.message + " (Code: "+obj.code+")", "error").then(() => { 
                        $('.modifySeoForm [type=submit]').prop('disabled', false);
                    });
                }
            })
            .done(function() {
				$('.modifySeoForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.fire("", "Sorry! Something wrong.", "error").then(() => {
					$('.modifySeoForm [type=submit]').prop('disabled', false);
                });
            });
        }
    });
	// End Modify SEO
});

async function getSeo()
{
    generalLoading();
    
    var params = {};
        params['seoId'] = '<?=$seoId;?>';

    $.post('/get-seo', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modifySeoForm [name=seoId]').val(obj.data.id);

			$('.modifySeoForm [name=seoCode]').val(obj.data.code);
			$('.modifySeoForm [name=order]').val(obj.data.order);

			$('.modifySeoForm [name="titleEn"]').val(obj.data.title.en);
			$('.modifySeoForm [name="keywordEn"]').val(obj.data.keyword.en);
			$('.modifySeoForm [name="descEn"]').val(obj.data.description.en);
			obj.data.content.en ? editorEN.setData(obj.data.content.en) : editorEN.setData('');

			$('.modifySeoForm [name="titleCn"]').val(obj.data.title.zh);
			$('.modifySeoForm [name="keywordCn"]').val(obj.data.keyword.zh);
			$('.modifySeoForm [name="descCn"]').val(obj.data.description.zh);
			obj.data.content.zh ? editorCN.setData(obj.data.content.zh) : editorCN.setData('');

			$('.modifySeoForm [name="titleMs"]').val(obj.data.title.ms);
			$('.modifySeoForm [name="keywordMs"]').val(obj.data.keyword.ms);
			$('.modifySeoForm [name="descMs"]').val(obj.data.description.ms);
			obj.data.content.ms ? editorMS.setData(obj.data.content.ms) : editorMS.setData('');

			$('.modifySeoForm [name="titleZh"]').val(obj.data.title.zh_hant);
			$('.modifySeoForm [name="keywordZh"]').val(obj.data.keyword.zh_hant);
			$('.modifySeoForm [name="descZh"]').val(obj.data.description.zh_hant);
			obj.data.content.zh_hant ? editorZH.setData(obj.data.content.zh_hant) : editorZH.setData('');

			$('.modifySeoForm [name="titleKo"]').val(obj.data.title.ko);
			$('.modifySeoForm [name="keywordKo"]').val(obj.data.keyword.ko);
			$('.modifySeoForm [name="descKo"]').val(obj.data.description.ko);
			obj.data.content.ko ? editorKO.setData(obj.data.content.ko) : editorKO.setData('');

			$('.modifySeoForm [name="titleNe"]').val(obj.data.title.ne);
			$('.modifySeoForm [name="keywordNe"]').val(obj.data.keyword.ne);
			$('.modifySeoForm [name="descNe"]').val(obj.data.description.ne);
			obj.data.content.ne ? editorNE.setData(obj.data.content.ne) : editorNE.setData('');

			$('.modifySeoForm [name="titleBn"]').val(obj.data.title.bn);
			$('.modifySeoForm [name="keywordBn"]').val(obj.data.keyword.bn);
			$('.modifySeoForm [name="descBn"]').val(obj.data.description.bn);
			obj.data.content.bn ? editorBN.setData(obj.data.content.bn) : editorBN.setData('');

			$('.modifySeoForm [name="titleMy"]').val(obj.data.title.my);
			$('.modifySeoForm [name="keywordMy"]').val(obj.data.keyword.my);
			$('.modifySeoForm [name="descMy"]').val(obj.data.description.my);
			obj.data.content.my ? editorMY.setData(obj.data.content.my) : editorMY.setData('');

			$('.modifySeoForm [name="titleVi"]').val(obj.data.title.vi);
			$('.modifySeoForm [name="keywordVi"]').val(obj.data.keyword.vi);
			$('.modifySeoForm [name="descVi"]').val(obj.data.description.vi);
			obj.data.content.vi ? editorVI.setData(obj.data.content.vi) : editorVI.setData('');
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