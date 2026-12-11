<?php
defined('ABSPATH') || exit;

/**
 * Register REST route for Zeno payment webhook.
 * Public by design (Zeno POSTs here); auth via verificationToken in callback.
 */
function znccedd_register_webhook_route()
{
	add_action(
		'rest_api_init',
		function () {
			register_rest_route(
				'znccedd/v1',
				'/webhook',
				array(
					'methods'             => 'POST',
					'callback'            => 'znccedd_handle_webhook',
					'permission_callback' => '__return_true',
				)
			);
		}
	);
}

// Statuses in which a payment can still be applied to the order.
const ZNCCEDD_PAYABLE_STATUSES = array('pending', 'processing', 'failed', 'abandoned');

/**
 * Handle Zeno webhook. Auth via verificationToken; amount, currency and status come from the Zeno API.
 *
 * Zeno retries an event on any non-2xx answer, so events that are not for this store are answered 200 and ignored.
 */
function znccedd_handle_webhook(WP_REST_Request $request)
{
	$order_id    = znccedd_webhook_checkout_field($request, 'orderId');
	$checkout_id = znccedd_webhook_checkout_field($request, 'id');

	if ('COMPLETED' !== strtoupper(znccedd_webhook_checkout_field($request, 'status'))) {
		return znccedd_webhook_ignored();
	}

	// EDD order IDs are always numeric.
	if (! ctype_digit($order_id)) {
		return znccedd_webhook_ignored();
	}

	if (! znccedd_lock_payment($order_id)) {
		return znccedd_webhook_answer(409, array('ok' => false, 'error' => 'order_busy'));
	}

	try {
		return znccedd_process_webhook($request, $order_id, $checkout_id);
	} finally {
		znccedd_unlock_payment($order_id);
	}
}

// Runs under the order lock, so the order is read after any other event of it was applied.
function znccedd_process_webhook(WP_REST_Request $request, $order_id, $checkout_id)
{
	$payment = edd_get_payment((int) $order_id);
	if (empty($payment) || ZNCCEDD_GATEWAY_ID !== $payment->gateway) {
		return znccedd_webhook_ignored();
	}

	$secret = edd_get_option('znccedd_secret_live', '');
	if (empty($secret)) {
		return znccedd_webhook_answer(500, array('ok' => false, 'error' => 'secret_not_configured'));
	}

	$expected_token = hash_hmac('sha256', $order_id, $secret);
	if (! hash_equals($expected_token, znccedd_webhook_checkout_field($request, 'verificationToken'))) {
		return znccedd_webhook_answer(403, array('ok' => false, 'error' => 'invalid_token'));
	}

	$checkout_ids = znccedd_get_payment_checkout_ids($payment->ID);
	if ($checkout_ids && ! in_array($checkout_id, $checkout_ids, true)) {
		return znccedd_webhook_ignored();
	}

	$checkout = znccedd_get_checkout($checkout_id);
	if (is_wp_error($checkout)) {
		return znccedd_webhook_answer(503, array('ok' => false, 'error' => 'zeno_api_unavailable'));
	}

	if (! $checkout || (string) ($checkout['orderId'] ?? '') !== $order_id || 'COMPLETED' !== ($checkout['status'] ?? '')) {
		return znccedd_webhook_ignored();
	}

	znccedd_complete_payment($payment, $checkout_id, $checkout);

	return znccedd_webhook_answer(200, array('ok' => true, 'order_id' => $payment->ID, 'status' => 'COMPLETED'));
}

// False when another request is already processing an event of this order.
function znccedd_lock_payment($order_id)
{
	global $wpdb;

	return '1' === (string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', znccedd_payment_lock_name($order_id)));
}

function znccedd_unlock_payment($order_id)
{
	global $wpdb;

	$wpdb->query($wpdb->prepare('SELECT RELEASE_LOCK(%s)', znccedd_payment_lock_name($order_id)));
}

// MySQL locks are shared by every database of the server, and their names are limited to 64 characters.
function znccedd_payment_lock_name($order_id)
{
	global $wpdb;

	return 'znccedd_' . md5(DB_NAME . ':' . $wpdb->prefix . $order_id);
}

function znccedd_complete_payment(EDD_Payment $payment, $checkout_id, array $checkout)
{
	// The transaction ID of a paid order is the checkout that paid it, so this event was already applied.
	if ($payment->transaction_id === $checkout_id) {
		return;
	}

	if (! in_array($payment->status, ZNCCEDD_PAYABLE_STATUSES, true)) {
		/* translators: 1: Zeno checkout ID, 2: order status. */
		edd_insert_payment_note($payment->ID, sprintf(__('Zeno checkout %1$s was paid, but the order is "%2$s", so its status was not changed. Review it before delivering.', 'zeno-crypto-checkout-for-easy-digital-downloads'), $checkout_id, $payment->status));
		return;
	}

	$checkout_amount   = sanitize_text_field((string) ($checkout['priceAmount'] ?? ''));
	$checkout_currency = sanitize_text_field((string) ($checkout['priceCurrency'] ?? ''));

	// The customer may have paid an older checkout of this order, created before the cart changed.
	if (! znccedd_checkout_covers_payment($payment, $checkout_amount, $checkout_currency)) {
		/* translators: 1: Zeno checkout ID, 2: checkout amount, 3: checkout currency, 4: order total, 5: order currency. */
		edd_insert_payment_note($payment->ID, sprintf(__('Zeno checkout %1$s was paid for %2$s %3$s, but the order total is %4$s %5$s, so it was not completed. Review it before delivering.', 'zeno-crypto-checkout-for-easy-digital-downloads'), $checkout_id, $checkout_amount, $checkout_currency, $payment->total, $payment->currency));
		return;
	}

	edd_set_payment_transaction_id($payment->ID, $checkout_id);
	edd_update_payment_status($payment->ID, 'complete');
	/* translators: %s: Zeno checkout ID. */
	edd_insert_payment_note($payment->ID, sprintf(__('Payment confirmed via Zeno webhook. Zeno checkout: %s', 'zeno-crypto-checkout-for-easy-digital-downloads'), $checkout_id));
}

function znccedd_checkout_covers_payment(EDD_Payment $payment, $checkout_amount, $checkout_currency)
{
	$decimals       = edd_currency_decimal_filter();
	$checkout_price = round((float) $checkout_amount, $decimals);
	$order_total    = round((float) $payment->total, $decimals);
	$same_currency  = strtoupper($checkout_currency) === strtoupper($payment->currency);

	return $same_currency && $checkout_price >= $order_total;
}

// A field of the checkout sent in the webhook body, e.g. orderId.
function znccedd_webhook_checkout_field(WP_REST_Request $request, $field)
{
	$webhook_checkout = $request->get_json_params()['data'] ?? array();
	$value            = is_array($webhook_checkout) ? ($webhook_checkout[$field] ?? '') : '';

	return is_scalar($value) ? sanitize_text_field((string) $value) : '';
}

function znccedd_webhook_ignored()
{
	return znccedd_webhook_answer(200, array('ok' => true, 'ignored' => true));
}

function znccedd_webhook_answer($http_status, array $body)
{
	return new WP_REST_Response($body, $http_status);
}
