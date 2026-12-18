jQuery(function ($) {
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
