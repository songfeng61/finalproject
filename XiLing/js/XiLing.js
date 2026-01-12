

$(document).ready(function () {
    $(window).scroll(function() {
        var sh = $(window).scrollTop();
        if (sh > 500) {
            $('.top').addClass('top_show');
            $('.go-buy').addClass('buy_show');
        } else {
            $('.top').removeClass('top_show');
            $('.go-buy').removeClass('buy_show');
        }
    });
});