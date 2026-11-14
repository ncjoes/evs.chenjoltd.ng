$(function () {
    toastr.options.timeOut = 10 * 1000;
    window.currentUrl = ((window.location.href.split('?')[0]).split('#')[0]).replace(/\/$/, "");

    window.submitAjaxForm = function (settings, form) {
        var $this = form;
        var ajaxCallSettings = {
            url: $this.attr('action'),
            method: $this.attr('method').toUpperCase(),
            data: $this.serialize(),
            onSuccess: function (response) {
                notify(response);
            },
            onFailure: function (xhr) {
                handleHttpErrors(xhr, $this);
            },
            onComplete: function (response) {
                if (typeof response['redirect'] === 'string') {
                    setTimeout(function () {
                        window.location = response['redirect'];
                    }, 1500);
                } else {
                    $('button[type=submit]', $this).removeAttr('disabled');
                }
            }
        };
        $('button[type=submit]', $this).attr('disabled', true);
        ajaxCall($.extend(ajaxCallSettings, settings));
    };
    window.numberFormat = new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: window.userCurrency,
        currencyDisplay: 'narrowSymbol',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

    $('a').each(function () {
        var anchor = $(this);
        var href = anchor.attr('href');
        try {
            href = href.replace(/\/$/, "");
            if (href === window.currentUrl || (window.currentUrl.indexOf(href) >= 0 && href !== (window.location.protocol + '//' + window.location.hostname))) {
                anchor.addClass('active');
                anchor.parent('li').addClass('active');
            }
        } catch (error) {

        }
    });

    /* Checkbox toggling */
    $("input.toggle-btn").on('click', function () {
        var toggleBtn = $(this);
        var checkBoxes = $(toggleBtn.data('toggle'));
        checkBoxes.prop("checked", !toggleBtn.prop("checked"));
        checkBoxes.trigger('change');
    });

    /* Ajax Form Submission */
    $('form.ajax-form').submit(function (e) {
        e.preventDefault();
        var $this = $(this);
        window.submitAjaxForm({}, $this);
    });

    $('.logout-button').on('click', function () {
        $('#logout-form').submit();
    });


    $('form.ajax-form-add-to-cart').submit(function (e) {
        e.preventDefault();
        var $this = $(this);
        var btn = $(e.target);

        window.submitAjaxForm({
            onSuccess: function (response) {
                notify(response);
                btn.addClass('focus active');
                $('[data-cart-items]').attr('data-cart-items', response.data.products_count)
            }
        }, $this);
    });

    $('[data-action=remove-from-cart]').on('click', function () {
        var btn = $(this);

        window.ajaxCall({
            url: window.endpoints.removeFromCart,
            method: 'POST',
            dataType: 'json',
            data: {product_id: btn.data('id')},
            onSuccess: function (response) {
                notify(response);
                btn.addClass('focus active');
                $('[data-cart-items]').attr('data-cart-items', response.data.products_count)
            },
            onFailure: function (xhr) {
                handleHttpErrors(xhr, btn);
            },
            onComplete: function (response) {
                if (typeof response['redirect'] === 'string') {
                    window.location = response['redirect'];
                }
            }
        });
    });
});
