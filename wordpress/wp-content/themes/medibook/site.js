jQuery(function ($) {
    $('.schedule, .reserve').on('submit', function () {
        const btn = $(this).find('button');
        btn.data('label', btn.text()).prop('disabled', true)
            .text($(this).is('.reserve') ? 'Confirming…' : 'Checking times…');
        $(this).attr('aria-busy','true');
    });
    $(window).on('pageshow', function () {
        $('.schedule, .reserve').removeAttr('aria-busy').find('button').each(function () {
            if ($(this).data('label')) $(this).prop('disabled', false).text($(this).data('label'));
        });
    });
    const button = $('.toggle');
    function expand(open) {
        button.attr('aria-expanded', String(open)).text(open ? 'Close' : 'Menu');
        $('#navigation').toggleClass('open', open);
    }
    button.on('click', () => expand(button.attr('aria-expanded') !== 'true'));
    $(document).on('keydown', function (event) {
        if (event.key === 'Escape' && $('#navigation').hasClass('open')) {
            expand(false);
            button.trigger('focus');
        }
    });
});
