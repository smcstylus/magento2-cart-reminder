/**
 * SMCstylus_CartReminder – Reminder popup.
 *
 * Opens once per visit, after the visitor spent `delay` seconds on the site with products in the
 * cart (counted across pages) or, on computers, when the mouse leaves the page. After it is closed,
 * or after "finish the order", it stays away `pauseMinutes`, unless the cart changes.
 * The cart comes from the "cart" customer-data section; the right to the newsletter offer from
 * "smc-cart-reminder". State lives in this browser only.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-cart-reminder
 */
define(['jquery', 'Magento_Customer/js/customer-data', 'mage/cookies'], function ($, customerData) {
    'use strict';

    var PAUSE_KEY = 'smcCartReminder',          // localStorage: {until, cart}
        VISIT_KEY = 'smcCartReminderVisit',     // sessionStorage: {since, shown, offer}
        NLC_KEY = 'smcNewsletterCoupon',        // Newsletter Coupon popup's own state, see its popup.js
        NLC_QUIET = 30 * 60000;                 // keeps that popup closed this long after the last page seen

    function read(storage, key) {
        try {
            return JSON.parse(window[storage].getItem(key) || '{}') || {};
        } catch (e) {
            return {};
        }
    }

    function write(storage, key, value) {
        try {
            window[storage].setItem(key, JSON.stringify(value));
        } catch (e) {
            // private window: the reminder may simply come back
        }
    }

    // Magento sends product names escaped and prices as markup: only their text is used
    function plain(html) {
        return new DOMParser().parseFromString('<body>' + (html || '') + '</body>', 'text/html').body.textContent.trim();
    }

    function cartKey(cart) {
        return $.map(cart.items || [], function (item) {
            return item.item_id + ':' + item.qty;
        }).sort().join(',') + '|' + (cart.subtotalAmount || 0);
    }

    // Newsletter Coupon's popup counts as closed while `closed` is younger than its repeatDays:
    // set it so that this lasts NLC_QUIET from now, never shortening a pause it already has
    function quietNewsletterPopup(repeatDays) {
        var state = read('localStorage', NLC_KEY);

        if (state.done) {
            return;
        }
        state.closed = Math.max(state.closed || 0, Date.now() - repeatDays * 86400000 + NLC_QUIET);
        write('localStorage', NLC_KEY, state);
    }

    return function (config, element) {
        var root = $(element),
            panel = root.find('.smc-cr__panel'),
            cartData = customerData.get('cart'),
            offerData = customerData.get('smc-cart-reminder'),
            timer = null,
            pageStart = Date.now(),
            lastFocus = null,
            isOpen = false;

        function cart() {
            return cartData() || {};
        }

        function visit() {
            return read('sessionStorage', VISIT_KEY);
        }

        if (config.offer && visit().offer) {
            quietNewsletterPopup(config.offerRepeatDays);
        }

        function paused(current) {
            var state = read('localStorage', PAUSE_KEY);

            return visit().shown || (state.until > Date.now() && state.cart === cartKey(current));
        }

        function offerAllowed() {
            var data = offerData() || {};

            return Boolean(config.offer && data.offer && !read('localStorage', NLC_KEY).done);
        }

        function render(current) {
            var all = current.items || [],
                shown = all.slice(0, config.items),
                more = all.length - shown.length,
                list = root.find('[data-role="items"]').empty();

            $.each(shown, function (i, item) {
                var row = $('<li class="smc-cr__item"></li>'),
                    image = item.product_image || {},
                    name = $('<span class="smc-cr__name"></span>').text(plain(item.product_name));

                if (image.src) {
                    row.append($('<img class="smc-cr__thumb" width="56" height="56" loading="lazy">')
                        .attr({src: image.src, alt: plain(image.alt)}));
                } else {
                    row.append('<span class="smc-cr__thumb"></span>');
                }
                name.append($('<small></small>').text(config.qtyText.replace('%1', item.qty)));
                row.append(name, $('<span class="smc-cr__price"></span>').text(plain(item.product_price)));
                list.append(row);
            });
            // ponytail: counts the lines the cart section sends (Magento's mini cart limit, 10 by default)
            root.find('[data-role="more"]')
                .text(more === 1 ? config.moreOne : config.moreMany.replace('%1', more))
                .prop('hidden', more < 1);
            root.find('[data-role="subtotal"]').text(plain(current.subtotal));
        }

        function pause() {
            write('localStorage', PAUSE_KEY, {until: Date.now() + config.pauseMinutes * 60000, cart: cartKey(cart())});
        }

        function close() {
            root.removeClass('is-open').prop('hidden', true);
            $(document).off('keydown.smcCr');
            isOpen = false;
            pause();
            if (lastFocus) {
                lastFocus.focus();
            }
        }

        function open() {
            var current = cart(),
                withOffer,
                state,
                wait;

            if (isOpen || !(current.items || []).length || paused(current)) {
                return;
            }
            // never together with the newsletter popup: wait until it had its moment on this page,
            // then until it is closed
            wait = config.newsletterDelay === null || !$('.smc-nlc').length ? 0
                : (config.newsletterDelay + 1) * 1000 - (Date.now() - pageStart);
            if (wait > 0 || $('.smc-nlc.is-open').length) {
                window.clearTimeout(timer);
                timer = window.setTimeout(open, wait > 0 ? wait : 3000);
                return;
            }
            render(current);
            withOffer = offerAllowed();
            root.find('[data-role="offer"]').prop('hidden', !withOffer);
            state = visit();
            state.shown = 1;
            state.offer = withOffer ? 1 : 0;
            write('sessionStorage', VISIT_KEY, state);
            if (withOffer) {
                quietNewsletterPopup(config.offerRepeatDays);
            }
            lastFocus = document.activeElement;
            root.prop('hidden', false).addClass('is-open');
            isOpen = true;
            // the dialog, not a field: on phones a focused field opens the keyboard at once
            panel.trigger('focus');
            $(document).on('keydown.smcCr', function (event) {
                if (event.key === 'Escape') {
                    close();
                }
            });
        }

        function schedule() {
            var state = visit(),
                hasItems = (cart().items || []).length > 0;

            window.clearTimeout(timer);
            if (!hasItems) {
                if (state.since) {
                    delete state.since;
                    write('sessionStorage', VISIT_KEY, state);
                }
                return;
            }
            if (state.shown) {
                return;
            }
            if (!state.since) {
                state.since = Date.now();
                write('sessionStorage', VISIT_KEY, state);
            }
            // the offer section is only fetched for visitors with a cart
            if (config.offer && (offerData() || {}).offer === undefined) {
                customerData.reload(['smc-cart-reminder'], false);
            }
            timer = window.setTimeout(open, Math.max(0, config.delay * 1000 - (Date.now() - state.since)));
        }

        root.on('click', '[data-role="close"]', close);
        root.on('click', function (event) {
            if (event.target === element) {
                close();
            }
        });
        root.on('click', '[data-role="finish"]', pause);
        root.find('form').on('submit', function (event) {
            var form = $(this),
                offer = root.find('[data-role="offer"]'),
                button = form.find('button[type="submit"]'),
                message = root.find('[data-role="message"]');

            event.preventDefault();
            button.prop('disabled', true);
            message.text('').removeClass('is-error');
            // Newsletter Coupon's own endpoint, as its popup calls it
            $.ajax({
                url: config.offerUrl,
                type: 'POST',
                dataType: 'json',
                data: form.serialize() + '&form_key=' + encodeURIComponent($.mage.cookies.get('form_key') || '')
            }).done(function (reply) {
                message.text(reply.message || '').toggleClass('is-error', !reply.success);
                if (reply.success) {
                    offer.addClass('is-done');
                    form.prop('hidden', true);
                    write('localStorage', NLC_KEY, {done: 1});
                }
            }).fail(function (xhr) {
                message.text((xhr.responseJSON && xhr.responseJSON.message) || config.errorText).addClass('is-error');
            }).always(function () {
                form.find('input[name="token"], [name="g-recaptcha-response"]').val('');
                button.prop('disabled', false);
            });
        });

        if (config.exitIntent && window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            $(document).on('mouseout.smcCrExit', function (event) {
                var original = event.originalEvent || event;

                if (!original.relatedTarget && original.clientY <= 0) {
                    open();
                }
            });
        }

        cartData.subscribe(schedule);
        schedule();
    };
});
