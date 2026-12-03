/**
 * 2007-2026 PrestaShop
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License (AFL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/afl-3.0.php
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize PrestaShop for your
 * needs please refer to http://www.prestashop.com for more information.
 *
 * @author    AWebVision
 * @copyright 2007-2026 PrestaShop
 * @license   http://opensource.org/licenses/afl-3.0.php Academic Free License (AFL 3.0)
 */

(function ($) {
    'use strict';

    var $messages = null;

    function showMessage(message, success) {
        $messages.empty().append(
            $('<p class="alert"></p>').addClass(success ? 'alert-success' : 'alert-danger').text(message)
        );
    }

    function send(data, onDone) {
        return $.ajax({
            url: $messages.attr('data-url'),
            method: 'POST',
            data: data,
            dataType: 'json'
        }).done(function (response) {
            showMessage(response.message, response.success);
            onDone(response);
        }).fail(function () {
            showMessage($messages.attr('data-error'), false);
        });
    }

    function refreshList(response) {
        if (response.html) {
            $('#btm-rules-lists').html(response.html);
        }
    }

    function markBlocked($button) {
        var type = $button.attr('data-rule-type');
        var value = $button.attr('data-rule-value');
        var label = $button.attr('data-blocked-label');

        $('.btm-block').filter(function () {
            return $(this).attr('data-rule-type') === type && $(this).attr('data-rule-value') === value;
        }).each(function () {
            $(this).replaceWith(
                $('<span class="label label-danger btm-blocked"></span>')
                    .attr({'data-rule-type': type, 'data-rule-value': value})
                    .append('<i class="icon-ban"></i> ')
                    .append(document.createTextNode(label))
            );
        });
    }

    function updatePlaceholder($form) {
        var isIp = $form.find('[name="btm_rule_type"]').val() === 'ip';
        var $value = $form.find('.btm-value-input');

        $value.attr('placeholder', $value.attr(isIp ? 'data-placeholder-ip' : 'data-placeholder-ua'));
        $form.find('.btm-regex-label').toggle(!isIp);
        if (isIp) {
            $form.find('[name="btm_rule_regex"]').prop('checked', false);
        }
    }

    $(function () {
        $messages = $('#btm-messages');
        if (!$messages.length) {
            return;
        }

        $('.btm-add-form').each(function () {
            updatePlaceholder($(this));
        });

        $(document).on('change', '.btm-add-form [name="btm_rule_type"]', function () {
            updatePlaceholder($(this).closest('form'));
        });

        $(document).on('click', '.btm-confirm', function (event) {
            if (!window.confirm($(this).attr('data-confirm'))) {
                event.preventDefault();
            }
        });

        $(document).on('click.btmDashboard', '#btm-dashboard .btm-period a', function (event) {
            var $link = $(this);
            var $dashboard = $('#btm-dashboard');

            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.which > 1) {
                return;
            }
            event.preventDefault();
            if ($dashboard.attr('aria-busy') === 'true' || $link.parent().hasClass('active')) {
                return;
            }
            $dashboard.attr('aria-busy', 'true');
            $dashboard.find('.btm-period a').attr('aria-disabled', 'true');
            $.ajax({
                url: $messages.attr('data-url'),
                method: 'POST',
                dataType: 'json',
                data: {
                    btm_action: 'dashboard',
                    btm_granularity: $link.attr('data-granularity'),
                    btm_days: $link.attr('data-days')
                }
            }).done(function (response) {
                if (!response.success || !response.html) {
                    showMessage(response.message || $messages.attr('data-error'), false);
                    return;
                }
                $messages.empty();
                $dashboard.replaceWith(response.html);
                if (window.history && window.history.replaceState) {
                    window.history.replaceState(window.history.state, '', $link.attr('href'));
                }
            }).fail(function () {
                showMessage($messages.attr('data-error'), false);
            }).always(function () {
                $dashboard.removeAttr('aria-busy');
                $dashboard.find('.btm-period a').removeAttr('aria-disabled');
            });
        });

        $(document).on('submit', '.btm-add-form', function (event) {
            var $form = $(this);
            var $submit = $form.find('button[type="submit"]');

            event.preventDefault();
            $submit.prop('disabled', true);
            send($form.serialize() + '&btm_action=add_rule&btm_list=1', function (response) {
                refreshList(response);
                if (response.success) {
                    $form.find('.btm-value-input').val('');
                }
            }).always(function () {
                $submit.prop('disabled', false);
            });
        });

        $(document).on('click', '.btm-rule-action', function () {
            var $button = $(this);

            if ($button.attr('data-confirm') && !window.confirm($button.attr('data-confirm'))) {
                return;
            }
            $button.prop('disabled', true);
            send({
                btm_action: $button.attr('data-action'),
                btm_rule_id: $button.attr('data-id'),
                btm_list: 1
            }, refreshList).fail(function () {
                $button.prop('disabled', false);
            });
        });

        $(document).on('click', '.btm-block', function () {
            var $button = $(this);

            if (!window.confirm($button.attr('data-confirm'))) {
                return;
            }
            $button.prop('disabled', true);
            send({
                btm_action: 'add_rule',
                btm_rule_action: 'block',
                btm_rule_type: $button.attr('data-rule-type'),
                btm_rule_value: $button.attr('data-rule-value')
            }, function (response) {
                if (response.success) {
                    markBlocked($button);
                } else {
                    $button.prop('disabled', false);
                }
            }).fail(function () {
                $button.prop('disabled', false);
            });
        });
    });
}(jQuery));
