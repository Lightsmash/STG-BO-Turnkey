<section class="d-flex justify-content-between align-items-center">
    <h2 class="pageTitle"><?=$pageTitle;?></h2>
    <nav class="text-end px-3 mb-3">
        <a class="text-decoration-none btn btn-danger rounded" href="<?=base_url('faqs');?>">
            <div class="d-flex align-items-center">
                <i class="fi fi-ts-arrow-left me-1"></i>
                <?=lang('Nav.back');?>
            </div>
        </a>
    </nav>
</section>

<div class="container-fluid pb-5">
	<div class="card">
		<?=form_open('',['class'=>'form-validation modifyFaqForm','novalidate'=>'novalidate'],['faqId'=>$faqId]);?>
		<div class="card-body">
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
    $('.sidebar .sidebar-link[data-page=faq]').addClass('active');

    getFaq('<?=$faqId;?>');

	// Modify FAQ
	$('.modifyFaqForm').on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            generalLoading();

            $('.modifyFaqForm [type=submit]').prop('disabled', true);

            var params = {};
            var formObj = $(this).closest("form");
            $.each($(formObj).serializeArray(), function (index, value) {
                params[value.name] = value.value;
            });

            $.post('/modify-faq', {
                params
            }, function(data, status) {
                const obj = JSON.parse(data);
                if( obj.code==0 ) {
                    swal.close();
                    toastMsg(obj.message,obj.code);
					$('form').removeClass('was-validated');
                } else if( obj.code==6 || obj.code==7 ) {
                    userLogOut();
                } else {
                    swal.close();
                    toastMsg(obj.message,obj.code);
                }
            })
            .done(function() {
                $('.modifyFaqForm [type=submit]').prop('disabled', false);
            })
            .fail(function() {
                swal.close();
                $('.modifyFaqForm [type=submit]').prop('disabled', false);
                toastMsg('Please try again later','-1');
            });
        }
    });
	// End Modify FAQ
});

function getFaq(faqId)
{
    generalLoading();
    
    var params = {};
        params['faqId'] = faqId;

    $.post('/get-faq', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            swal.close();
            $('.modifyFaqForm [name="titleEn"]').val(obj.data.title.en);
            obj.data.content.en ? editorEN.setData(obj.data.content.en) : editorEN.setData('');

            $('.modifyFaqForm [name="titleCn"]').val(obj.data.title.zh);
            obj.data.content.zh ? editorCN.setData(obj.data.content.zh) : editorCN.setData('');

			$('.modifyFaqForm [name="titleZh"]').val(obj.data.title.zh_hant);
            obj.data.content.zh_hant ? editorZH.setData(obj.data.content.zh_hant) : editorZH.setData('');

			$('.modifyFaqForm [name="titleMy"]').val(obj.data.title.ms);
            obj.data.content.ms ? editorMY.setData(obj.data.content.ms) : editorMY.setData('');

			$('.modifyFaqForm [name="titleKo"]').val(obj.data.title.ko);
			obj.data.content.ko ? editorKO.setData(obj.data.content.ko) : editorKO.setData('');

			$('.modifyFaqForm [name="titleNe"]').val(obj.data.title.ne);
			obj.data.content.ne ? editorNE.setData(obj.data.content.ne) : editorNE.setData('');

			$('.modifyFaqForm [name="titleBn"]').val(obj.data.title.bn);
			obj.data.content.bn ? editorBN.setData(obj.data.content.bn) : editorBN.setData('');

			$('.modifyFaqForm [name="titleMy"]').val(obj.data.title.my);
			obj.data.content.my ? editorMY.setData(obj.data.content.my) : editorMY.setData('');

			$('.modifyFaqForm [name="titleVi"]').val(obj.data.title.vi);
			obj.data.content.vi ? editorVI.setData(obj.data.content.vi) : editorVI.setData('');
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

let editorEN,editorCN,editorZH,editorMS,editorKO,editorNE,editorBN,editorMY,editorVI;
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