(function ($) {
	'use strict';

	$(function () {
		$('.wommi-media-field').each(function () {
			var field = $(this);
			var type = field.data('type');
			var input = field.find('input[type="hidden"]');
			var name = field.find('.wommi-media-name');
			var remove = field.find('.wommi-media-remove');
			var labels = type === 'audio'
				? { title: 'Select audio file', button: 'Use audio', empty: 'No audio selected.' }
				: { title: 'Select video file', button: 'Use video', empty: 'No video selected.' };
			var frame;

			field.on('click', '.wommi-media-select', function (event) {
				event.preventDefault();
				if (!frame) {
					frame = wp.media({
						title: labels.title,
						button: { text: labels.button },
						library: { type: type },
						multiple: false
					});
					frame.on('select', function () {
						var attachment = frame.state().get('selection').first().toJSON();
						input.val(attachment.id);
						name.text(attachment.title || attachment.filename);
						remove.prop('hidden', false);
					});
				}
				frame.open();
			});

			remove.on('click', function (event) {
				event.preventDefault();
				input.val('');
				name.text(labels.empty);
				remove.prop('hidden', true);
			});
		});
	});
})(jQuery);
