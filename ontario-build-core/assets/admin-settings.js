jQuery(function ($) {
	$('.ob-color-field').wpColorPicker();

	// Single image media picker for Brand & Settings
	$(document).on('click', '.ob-upload-btn', function (e) {
		e.preventDefault();
		var $wrap = $(this).closest('.ob-media-picker');
		var frame = wp.media({
			title: 'Select or Upload Image',
			button: { text: 'Use Selected Image' },
			multiple: false
		});
		frame.on('select', function () {
			var attachment = frame.state().get('selection').first().toJSON();
			$wrap.find('.ob-media-id').val(attachment.id);
			var url = (attachment.sizes && attachment.sizes.medium) ? attachment.sizes.medium.url : attachment.url;
			$wrap.find('.ob-media-preview').html('<img src="' + url + '" alt="" />');
			$wrap.find('.ob-remove-btn').show();
		});
		frame.open();
	});

	$(document).on('click', '.ob-remove-btn', function (e) {
		e.preventDefault();
		var $wrap = $(this).closest('.ob-media-picker');
		$wrap.find('.ob-media-id').val('');
		$wrap.find('.ob-media-preview').html('<span class="ob-media-empty">No image selected (using theme default architectural asset)</span>');
		$(this).hide();
	});

	// Multi-image gallery picker for Projects CPT
	$(document).on('click', '.ob-gallery-add', function (e) {
		e.preventDefault();
		var frame = wp.media({
			title: 'Select Project Gallery Images',
			button: { text: 'Add to Project Gallery' },
			multiple: true
		});
		frame.on('select', function () {
			var selection = frame.state().get('selection');
			var ids = $('#ob_gallery_ids').val() ? $('#ob_gallery_ids').val().split(',').filter(Boolean) : [];
			selection.each(function (attachment) {
				var att = attachment.toJSON();
				var idStr = String(att.id);
				if (ids.indexOf(idStr) === -1) {
					ids.push(idStr);
					var thumb = (att.sizes && att.sizes.thumbnail) ? att.sizes.thumbnail.url : att.url;
					$('#ob_gallery_preview').append('<span class="ob-gal-item" data-id="' + att.id + '"><img src="' + thumb + '" alt="" /></span>');
				}
			});
			$('#ob_gallery_ids').val(ids.join(','));
		});
		frame.open();
	});

	$(document).on('click', '.ob-gallery-clear', function (e) {
		e.preventDefault();
		$('#ob_gallery_ids').val('');
		$('#ob_gallery_preview').empty();
	});
});
