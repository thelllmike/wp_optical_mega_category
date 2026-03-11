/**
 * Optical Category Mega Banner – Admin JS
 * WordPress Media Uploader integration.
 */
(function ($) {
    'use strict';

    $(document).ready(function () {
        // Media uploader for image fields.
        $(document).on('click', '.ocmb-media-btn', function (e) {
            e.preventDefault();

            var $btn     = $(this);
            var $td      = $btn.closest('td');
            var $input   = $td.find('.ocmb-media-input');
            var $preview = $td.find('.ocmb-preview');

            var frame = wp.media({
                title: 'Select Image',
                multiple: false,
                library: { type: 'image' }
            });

            frame.on('select', function () {
                var attachment = frame.state().get('selection').first().toJSON();
                $input.val(attachment.url);

                if ($preview.length) {
                    $preview.html('<img src="' + attachment.url + '" />');
                }
            });

            frame.open();
        });
    });
})(jQuery);
