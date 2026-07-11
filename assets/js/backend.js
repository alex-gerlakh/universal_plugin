jQuery(document).ready(function($) {

    // --- ЛОГІКА ТАБІВ ---
    $('.nav-tab').on('click', function(e) {
        e.preventDefault();
        const target = $(this).attr('href');

        // Активна кнопка
        $('.nav-tab').removeClass('nav-tab-active');
        $(this).addClass('nav-tab-active');

        // Активний контент
        $('.tab-content').hide();
        $(target).show();

        // Зберігаємо таб в URL, щоб не злітав при оновленні
        window.location.hash = target;
    });

    // Відкриваємо таб з хешу URL при завантаженні
    if (window.location.hash) {
        $(`.nav-tab[href="${window.location.hash}"]`).trigger('click');
    }

    function initFields(container) {
        $(container).find('.wp-color-picker-field').wpColorPicker();

        // Зображення
        $(container).find('.select-img').off('click').on('click', function(e) {
            e.preventDefault();
            const $wrapper = $(this).closest('.img-picker-wrapper');
            const frame = wp.media({
                title: 'Оберіть зображення',
                multiple: false
            });
            frame.on('select', function() {
                const attachment = frame.state().get('selection').first().toJSON();
                $wrapper.find('.img-id').val(attachment.id);
                $wrapper.find('.img-prev').html(`<img src="${attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url}" width="50">`);
                $wrapper.find('.remove-img').show();
            }).open();
        });

        // Файл
        $(container).find('.select-file').off('click').on('click', function(e) {
            e.preventDefault();
            const $btn = $(this);
            const $wrapper = $btn.closest('.file-picker-wrapper');
            const frame = wp.media({
                title: 'Оберіть файл',
                library: $btn.data('mimes') ? { type: $btn.data('mimes').split(',') } : {}
            });
            frame.on('select', function() {
                const attachment = frame.state().get('selection').first().toJSON();
                $wrapper.find('.file-id').val(attachment.id);
                $wrapper.find('.file-info').text(attachment.filename);
                $wrapper.find('.remove-file').show();
            }).open();
        });

        // Видалення
// Видалення
        $(container).find('.remove-img, .remove-file').on('click', function(e) {
            e.stopPropagation();
            const $wrapper = $(this).closest('.img-picker-wrapper, .file-picker-wrapper');
            $wrapper.find('input[type="hidden"]').val('');

            if($(this).hasClass('remove-img')) {
                $wrapper.find('.img-prev img').remove();
            }
            if($(this).hasClass('remove-file')) {
                $wrapper.find('.file-info').text('Файл');
            }

            $(this).hide();
        });
    }

    initFields('.wrap');

    $('.add-repeater-item').on('click', function(e) {
        e.preventDefault();
        const $wrapper = $(this).closest('.pluginslug-repeater');
        const index = Date.now();
        const html = $wrapper.find('.repeater-template').html().replace(/__INDEX__/g, index);
        const $newNode = $(html);
        $wrapper.find('.repeater-items').append($newNode);
        initFields($newNode);
    });

    $(document).on('click', '.remove-repeater-item', function() {
        if(confirm('Видалити?')) $(this).closest('.repeater-item').remove();
    });
});