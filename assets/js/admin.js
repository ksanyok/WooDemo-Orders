/**
 * WooDemo Orders — Admin JavaScript v2
 *
 * Modal-based progress, tooltips, notice collapsing.
 *
 * @package WooDemo_Orders
 */

(function ($) {
	'use strict';

	/* ── DOM refs ────────────────────────────────────────────────── */
	var $form    = $('#woodemo-form');
	var $submit  = $('#woodemo-submit');
	var $overlay = $('#woodemo-overlay');

	/* modal parts */
	var $modalPercent = $overlay.find('.woodemo-progress-percent');
	var $modalLabel   = $overlay.find('.woodemo-progress-label');
	var $modalBar     = $overlay.find('.woodemo-progress-bar__fill');
	var $modalLog     = $overlay.find('.woodemo-modal-log');
	var $statCreated  = $('#wd-stat-created');
	var $statSpeed    = $('#wd-stat-speed');
	var $statEta      = $('#wd-stat-eta');
	var $modalDone    = $overlay.find('.woodemo-modal-done');
	var $modalProgress = $overlay.find('.woodemo-modal-progress');
	var $modalStats    = $overlay.find('.woodemo-modal-stats');

	/* Store original button text */
	$submit.data('original-text', $submit.html());

	/* ── Collapse WP notices ─────────────────────────────────────── */
	(function collapseNotices() {
		/* Notices can land in many places depending on WP version and theme:
		 * – direct children of .wrap
		 * – children of #wpbody-content
		 * – injected before or after .woodemo-wrap
		 * We grab them from all locations. */
		var sel = '.notice, .updated, .error, .update-nag, .e-notice, .e-notice--extended, [class*="notice-"]';
		var $wrap = $('.woodemo-wrap');
		var $parent = $wrap.parent();

		/* Gather from inside .wrap and from #wpbody-content siblings */
		var $notices = $wrap.children(sel)
			.add($parent.children(sel))
			.add($('#wpbody-content').children(sel))
			.not('.woodemo-notice')
			.not('.woodemo-notices-area');

		/* Deduplicate */
		var seen = [];
		$notices = $notices.filter(function () {
			if (seen.indexOf(this) !== -1) return false;
			seen.push(this);
			return true;
		});

		if ($notices.length === 0) return;

		var $area = $('<div class="woodemo-notices-area"></div>');
		var $btn  = $('<button type="button" class="woodemo-notices-toggle">' +
			'<span class="dashicons dashicons-warning"></span> ' +
			$notices.length + ' notification' + ($notices.length > 1 ? 's' : '') +
			' <span class="dashicons dashicons-arrow-down-alt2"></span></button>');
		var $box  = $('<div class="woodemo-notices-collapsed"></div>');

		$notices.detach().appendTo($box);
		$area.append($btn, $box);

		/* Insert before the header inside .wrap */
		$wrap.prepend($area);

		$btn.on('click', function () {
			$btn.toggleClass('is-open');
			$box.toggleClass('is-open');
		});
	})();

	/* ── Update pill counters ────────────────────────────────────── */
	function updatePillCount(group) {
		var $card    = $('[data-pill-group="' + group + '"]').closest('.woodemo-card');
		var total    = $card.find('.woodemo-pill input[type="checkbox"]').length;
		var checked  = $card.find('.woodemo-pill input[type="checkbox"]:checked').length;
		$card.find('.woodemo-card__count').text(checked + ' / ' + total);
	}
	$(document).on('change', '.woodemo-pill input[type="checkbox"]', function () {
		var group = $(this).attr('name') === 'countries[]' ? 'countries' : 'sources';
		updatePillCount(group);
	});
	/* init counts */
	updatePillCount('countries');
	updatePillCount('sources');

	/* ── Pill select-all / deselect-all ──────────────────────────── */
	$(document).on('click', '.woodemo-pill--action', function () {
		var action     = $(this).data('action');
		var $pills     = $(this).closest('.woodemo-pills');
		var checked    = action === 'select-all';
		$pills.find('input[type="checkbox"]').prop('checked', checked).trigger('change');
	});

	/* ── Presets — quick-fill form ────────────────────────────────── */
	$(document).on('click', '.woodemo-preset', function () {
		var $btn = $(this);
		var orders = $btn.data('orders');
		var days   = $btn.data('days');
		var min    = $btn.data('min');
		var max    = $btn.data('max');

		$('#woodemo-total').val(orders);
		$('#woodemo-min-prod').val(min);
		$('#woodemo-max-prod').val(max);

		var end = new Date();
		var start = new Date();
		start.setDate(start.getDate() - days);

		var fmt = function (d) {
			var mm = ('0' + (d.getMonth() + 1)).slice(-2);
			var dd = ('0' + d.getDate()).slice(-2);
			return d.getFullYear() + '-' + mm + '-' + dd;
		};

		$('#woodemo-start').val(fmt(start));
		$('#woodemo-end').val(fmt(end));

		/* Visual feedback */
		$('.woodemo-preset').removeClass('is-active');
		$btn.addClass('is-active');
		setTimeout(function () { $btn.removeClass('is-active'); }, 1500);
	});

	/* ── Show all / fewer countries ───────────────────────────────── */
	(function () {
		var $btn = $('#woodemo-show-all-countries');
		if (!$btn.length) return;
		var $pills = $('#woodemo-countries');
		var origHTML = $btn.html();

		$btn.on('click', function () {
			$pills.toggleClass('is-expanded');
			$btn.toggleClass('is-expanded');

			if ($pills.hasClass('is-expanded')) {
				$btn.html('<span class="dashicons dashicons-arrow-up-alt2"></span> ' + (woodemoData.i18n.showLess || 'Show less'));
			} else {
				$btn.html(origHTML);
			}
		});
	})();

	/* ── Form submit — open modal ────────────────────────────────── */
	$form.on('submit', function (e) {
		e.preventDefault();

		/* validation */
		if ($form.find('input[name="countries[]"]:checked').length === 0) {
			alert(woodemoData.i18n.noCountry || 'Please select at least one country.');
			return;
		}
		if ($form.find('input[name="sources[]"]:checked').length === 0) {
			alert(woodemoData.i18n.noSource || 'Please select at least one traffic source.');
			return;
		}

		if (!confirm(woodemoData.i18n.confirm)) return;

		/* Reset modal state */
		$modalPercent.text('0%');
		$modalLabel.text(woodemoData.i18n.preparing || 'Preparing…');
		$modalBar.css('width', '0%').addClass('is-animating');
		$modalLog.html('');
		$statCreated.text('0');
		$statSpeed.text('—');
		$statEta.text('—');
		$modalDone.hide();
		$modalProgress.show();
		$modalStats.show();

		$submit.prop('disabled', true);

		/* Show modal */
		$overlay.addClass('is-active');
		$('body').css('overflow', 'hidden');

		var formData = $form.serialize();

		$.post(woodemoData.ajaxUrl, formData + '&action=woodemo_start&nonce=' + woodemoData.nonce, function (res) {
			if (res.success) {
				processBatch();
			} else {
				logError(res.data || 'Unknown error');
				finishWithError();
			}
		}).fail(function () {
			logError('Request failed. Please try again.');
			finishWithError();
		});
	});

	/* ── Batch processing ────────────────────────────────────────── */
	function processBatch() {
		$.post(woodemoData.ajaxUrl, {
			action: 'woodemo_process',
			nonce:  woodemoData.nonce
		}, function (res) {
			if (!res.success) {
				logError(res.data || 'Unknown error');
				finishWithError();
				return;
			}

			var d = res.data;

			/* progress */
			$modalPercent.text(d.percent + '%');
			$modalBar.css('width', d.percent + '%');
			$modalLabel.text(d.order_counter + ' / ' + d.total_orders + ' ' + (woodemoData.i18n.orders || 'orders'));

			/* stats */
			$statCreated.text(d.order_counter);
			$statSpeed.text(d.speed || '—');
			$statEta.text(d.eta > 0 ? '~' + d.eta + 's' : '—');

			/* log */
			if (d.message) {
				var lines = d.message.split('\n');
				for (var i = 0; i < lines.length; i++) {
					if (lines[i].trim()) {
						var cls = lines[i].indexOf('Error') !== -1 ? 'log-error' : 'log-success';
						$modalLog.append('<div class="log-entry ' + cls + '">' + esc(lines[i]) + '</div>');
					}
				}
				$modalLog.scrollTop($modalLog[0].scrollHeight);
			}

			/* done? */
			if (d.done) {
				$modalBar.removeClass('is-animating');
				$modalProgress.hide();
				$modalStats.hide();
				$modalDone.find('.woodemo-modal-done__sub').text(
					d.total_orders + ' ' + (woodemoData.i18n.ordersCreated || 'orders created')
				);
				$modalDone.show();
				resetButton();
			} else {
				processBatch();
			}
		}).fail(function () {
			logError('AJAX request failed.');
			finishWithError();
		});
	}

	/* ── Modal close ─────────────────────────────────────────────── */
	$overlay.on('click', '.woodemo-modal__close, .wd-close-modal', function () {
		closeModal();
	});
	$overlay.on('click', function (e) {
		if ($(e.target).is('.woodemo-overlay')) closeModal();
	});
	function closeModal() {
		$overlay.removeClass('is-active');
		$('body').css('overflow', '');
	}

	/* ── Helpers ─────────────────────────────────────────────────── */
	function logError(msg) {
		$modalLog.append('<div class="log-entry log-error">' + esc(msg) + '</div>');
		$modalLog.scrollTop($modalLog[0].scrollHeight);
	}

	function finishWithError() {
		$modalBar.removeClass('is-animating').css('background', 'var(--wd-danger)');
		$modalLabel.text(woodemoData.i18n.error || 'Error');
		resetButton();
	}

	function resetButton() {
		$submit.prop('disabled', false).html($submit.data('original-text'));
	}

	function esc(str) {
		var d = document.createElement('div');
		d.appendChild(document.createTextNode(str));
		return d.innerHTML;
	}

})(jQuery);
