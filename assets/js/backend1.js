jQuery(document).ready(function($) {
    function initFields(container) {
        console.log('Init fields for:', container);

        // Колір
        $(container).find('.wp-color-picker-field').wpColorPicker();

        // ЗОБРАЖЕННЯ (ваше робоче)
        $(container).find('.select-img').off('click').on('click', function(e) {
            e.preventDefault();
            const $wrapper = $(this).closest('.img-picker-wrapper');
            const frame = wp.media({ title: 'Оберіть фото', multiple: false });
            frame.on('select', function() {
                const attachment = frame.state().get('selection').first().toJSON();
                $wrapper.find('.img-id').val(attachment.id);
                $wrapper.find('.img-prev').html(`<img src="${attachment.url}" width="50">`);
                $wrapper.find('.remove-img').show();
            }).open();
        });

        // ФАЙЛ (додано алєрти для відладки)
        $(container).find('.select-file').off('click').on('click', function(e) {
            e.preventDefault();
            alert('Кнопка "Обрати файл" натиснута!'); // АЛЕРТ 1

            if (typeof wp.media === 'undefined') {
                alert('Помилка: wp.media не завантажено. Перевірте enqueue_media() в PHP.');
                return;
            }

            const $wrapper = $(this).closest('.file-picker-wrapper');
            const frame = wp.media({
                title: 'Оберіть файл',
                multiple: false
            });

            frame.on('select', function() {
                alert('Файл обрано у медіабібліотеці!'); // АЛЕРТ 2
                const attachment = frame.state().get('selection').first().toJSON();

                console.log('Attachment data:', attachment);

                $wrapper.find('.file-id').val(attachment.id);
                $wrapper.find('.file-info').text(attachment.filename);
                $wrapper.find('.remove-file').show();

                alert('ID файлу (' + attachment.id + ') записано в інпут!'); // АЛЕРТ 3
            });

            frame.on('open', function() {
                console.log('Media frame opened');
            });

            frame.open();
        });

        // Видалення
        $(container).find('.remove-file').on('click', function() {
            const $wrapper = $(this).closest('.file-picker-wrapper');
            $wrapper.find('.file-id').val('');
            $wrapper.find('.file-info').text('Файл не обрано');
            $(this).hide();
            alert('Файл видалено з вибору');
        });
    }

    initFields('.wrap');

    $('.add-repeater-item').on('click', function(e) {
        alert('!!!');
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