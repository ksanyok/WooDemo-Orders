<?php
/**
 * Order generation engine — creates WooCommerce demo orders
 * with realistic attribution, dates, statuses and customer data.
 *
 * @package WooDemo_Orders
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WooDemo_Generator {

	/** Transient key prefix. */
	const TRANSIENT_PREFIX = 'woodemo_gen_';

	/* ---------------------------------------------------------------
	 * Traffic sources
	 * ------------------------------------------------------------- */

	/**
	 * All available traffic sources with WooCommerce Order Attribution data.
	 */
	public static function get_traffic_sources(): array {
		return [
			'google_ads' => [
				'label'        => __( 'Google Ads', 'woodemo-orders' ),
				'source_type'  => 'utm',
				'origin'       => 'Google (cpc)',
				'utm_source'   => 'google',
				'utm_medium'   => 'cpc',
				'utm_campaign' => 'google_ads_campaign',
				'referrer'     => 'https://www.google.com/',
			],
			'facebook_ads' => [
				'label'        => __( 'Facebook Ads', 'woodemo-orders' ),
				'source_type'  => 'utm',
				'origin'       => 'Facebook (paid-social)',
				'utm_source'   => 'facebook',
				'utm_medium'   => 'paid-social',
				'utm_campaign' => 'facebook_ads_campaign',
				'referrer'     => 'https://www.facebook.com/',
			],
			'instagram_ads' => [
				'label'        => __( 'Instagram Ads', 'woodemo-orders' ),
				'source_type'  => 'utm',
				'origin'       => 'Instagram (paid-social)',
				'utm_source'   => 'instagram',
				'utm_medium'   => 'paid-social',
				'utm_campaign' => 'instagram_ads_campaign',
				'referrer'     => 'https://www.instagram.com/',
			],
			'tiktok_ads' => [
				'label'        => __( 'TikTok Ads', 'woodemo-orders' ),
				'source_type'  => 'utm',
				'origin'       => 'TikTok (paid-social)',
				'utm_source'   => 'tiktok',
				'utm_medium'   => 'paid-social',
				'utm_campaign' => 'tiktok_ads_campaign',
				'referrer'     => 'https://www.tiktok.com/',
			],
			'youtube_ads' => [
				'label'        => __( 'YouTube Ads', 'woodemo-orders' ),
				'source_type'  => 'utm',
				'origin'       => 'YouTube (cpc)',
				'utm_source'   => 'youtube',
				'utm_medium'   => 'cpc',
				'utm_campaign' => 'youtube_ads_campaign',
				'referrer'     => 'https://www.youtube.com/',
			],
			'google_organic' => [
				'label'        => __( 'Google Organic', 'woodemo-orders' ),
				'source_type'  => 'organic',
				'origin'       => 'Google (organic)',
				'utm_source'   => 'google',
				'utm_medium'   => 'organic',
				'utm_campaign' => '',
				'referrer'     => 'https://www.google.com/',
			],
			'bing_organic' => [
				'label'        => __( 'Bing Organic', 'woodemo-orders' ),
				'source_type'  => 'organic',
				'origin'       => 'Bing (organic)',
				'utm_source'   => 'bing',
				'utm_medium'   => 'organic',
				'utm_campaign' => '',
				'referrer'     => 'https://www.bing.com/',
			],
			'direct' => [
				'label'        => __( 'Direct', 'woodemo-orders' ),
				'source_type'  => 'typein',
				'origin'       => 'Direct',
				'utm_source'   => '(direct)',
				'utm_medium'   => '(none)',
				'utm_campaign' => '',
				'referrer'     => '',
			],
			'referral' => [
				'label'        => __( 'Referral', 'woodemo-orders' ),
				'source_type'  => 'referral',
				'origin'       => 'Web referral',
				'utm_source'   => '',
				'utm_medium'   => 'referral',
				'utm_campaign' => '',
				'referrer'     => '',
			],
			'email_campaign' => [
				'label'        => __( 'Email Campaign', 'woodemo-orders' ),
				'source_type'  => 'utm',
				'origin'       => 'Newsletter (email)',
				'utm_source'   => 'newsletter',
				'utm_medium'   => 'email',
				'utm_campaign' => 'monthly_newsletter',
				'referrer'     => '',
			],
			'social_organic' => [
				'label'        => __( 'Social Organic', 'woodemo-orders' ),
				'source_type'  => 'referral',
				'origin'       => 'Facebook (social)',
				'utm_source'   => 'facebook.com',
				'utm_medium'   => 'social',
				'utm_campaign' => '',
				'referrer'     => 'https://www.facebook.com/',
			],
		];
	}

	/* ---------------------------------------------------------------
	 * User-agent / device pools
	 * ------------------------------------------------------------- */

	private static function get_user_agents(): array {
		return [
			'Desktop' => [
				'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
				'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
				'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:123.0) Gecko/20100101 Firefox/123.0',
				'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.3 Safari/605.1.15',
				'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
			],
			'Mobile' => [
				'Mozilla/5.0 (iPhone; CPU iPhone OS 17_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.3 Mobile/15E148 Safari/604.1',
				'Mozilla/5.0 (Linux; Android 14; Pixel 8 Pro) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Mobile Safari/537.36',
				'Mozilla/5.0 (Linux; Android 14; SM-S918B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Mobile Safari/537.36',
				'Mozilla/5.0 (iPhone; CPU iPhone OS 17_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/122.0.6261.62 Mobile/15E148 Safari/604.1',
			],
			'Tablet' => [
				'Mozilla/5.0 (iPad; CPU OS 17_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.3 Mobile/15E148 Safari/604.1',
				'Mozilla/5.0 (Linux; Android 14; SM-X810) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
			],
		];
	}

	/**
	 * Referral domain pool for "referral" traffic source.
	 */
	private static function get_referral_domains(): array {
		return [
			'https://www.reddit.com/',
			'https://medium.com/',
			'https://www.quora.com/',
			'https://www.pinterest.com/',
			'https://www.blogspot.com/',
			'https://www.tumblr.com/',
			'https://news.ycombinator.com/',
			'https://www.producthunt.com/',
			'https://slickdeals.net/',
			'https://www.trustpilot.com/',
		];
	}

	/* ---------------------------------------------------------------
	 * Transient helpers
	 * ------------------------------------------------------------- */

	private static function transient_key(): string {
		return self::TRANSIENT_PREFIX . get_current_user_id();
	}

	/* ---------------------------------------------------------------
	 * Prepare generation
	 * ------------------------------------------------------------- */

	/**
	 * Validate parameters and store generation state in a transient.
	 *
	 * @param array $params Sanitised POST data.
	 * @return array|WP_Error
	 */
	public static function prepare( array $params ) {
		$total_orders = absint( $params['total_orders'] ?? 0 );
		if ( $total_orders <= 0 ) {
			return new WP_Error( 'invalid', __( 'Number of orders must be greater than 0.', 'woodemo-orders' ) );
		}

		$start = DateTime::createFromFormat( 'Y-m-d', sanitize_text_field( $params['start_date'] ?? '' ) );
		$end   = DateTime::createFromFormat( 'Y-m-d', sanitize_text_field( $params['end_date'] ?? '' ) );
		if ( ! $start || ! $end ) {
			return new WP_Error( 'invalid', __( 'Invalid date format.', 'woodemo-orders' ) );
		}
		if ( $end < $start ) {
			return new WP_Error( 'invalid', __( 'End date must be on or after start date.', 'woodemo-orders' ) );
		}

		$days_count = $start->diff( $end )->days + 1;

		// Countries
		$countries = array_map( 'sanitize_text_field', (array) ( $params['countries'] ?? [] ) );
		$available = WooDemo_Customers::get_available_countries();
		$countries = array_values( array_intersect( $countries, array_keys( $available ) ) );
		if ( empty( $countries ) ) {
			return new WP_Error( 'invalid', __( 'Select at least one country.', 'woodemo-orders' ) );
		}

		// Traffic sources
		$sources   = array_map( 'sanitize_key', (array) ( $params['sources'] ?? [] ) );
		$all_src   = self::get_traffic_sources();
		$sources   = array_values( array_intersect( $sources, array_keys( $all_src ) ) );
		if ( empty( $sources ) ) {
			return new WP_Error( 'invalid', __( 'Select at least one traffic source.', 'woodemo-orders' ) );
		}

		// Products
		$product_ids = get_posts( [
			'post_type'   => 'product',
			'numberposts' => -1,
			'post_status' => 'publish',
			'fields'      => 'ids',
		] );
		if ( empty( $product_ids ) ) {
			return new WP_Error( 'invalid', __( 'No published products found.', 'woodemo-orders' ) );
		}

		// Payment gateways — use all enabled (get_available_payment_gateways needs cart context)
		$all_gateways = WC()->payment_gateways()->payment_gateways();
		$payment      = [];
		foreach ( $all_gateways as $gw_id => $gw ) {
			if ( 'yes' === $gw->enabled ) {
				$payment[] = [ 'id' => $gw_id, 'title' => $gw->get_title() ];
			}
		}
		if ( empty( $payment ) ) {
			$payment[] = [ 'id' => 'cod', 'title' => __( 'Cash on delivery', 'woodemo-orders' ) ];
		}

		// Shipping zones → country-to-methods map
		$shipping_map = self::build_shipping_map();

		// Distribute orders across days with ±30 % variance
		$base         = $total_orders / $days_count;
		$orders_daily = [];
		$sum          = 0;
		for ( $i = 0; $i < $days_count; $i++ ) {
			$variation      = 1 + ( wp_rand( -30, 30 ) / 100 );
			$count          = max( 0, (int) round( $base * $variation ) );
			$orders_daily[] = $count;
			$sum           += $count;
		}
		// Correct rounding drift
		$diff = $total_orders - $sum;
		while ( $diff !== 0 ) {
			$idx = array_rand( $orders_daily );
			if ( $diff > 0 ) {
				$orders_daily[ $idx ]++;
				$diff--;
			} elseif ( $orders_daily[ $idx ] > 0 ) {
				$orders_daily[ $idx ]--;
				$diff++;
			}
		}

		$state = [
			'total_orders'       => $total_orders,
			'order_counter'      => 0,
			'start_date'         => $start->format( 'Y-m-d' ),
			'end_date'           => $end->format( 'Y-m-d' ),
			'days_count'         => $days_count,
			'orders_daily'       => $orders_daily,
			'current_day'        => 0,
			'current_order_day'  => 0,
			'countries'          => $countries,
			'sources'            => $sources,
			'product_ids'        => $product_ids,
			'payment_gateways'   => $payment,
			'shipping_map'       => $shipping_map,
			'min_products'       => max( 1, absint( $params['min_products'] ?? 1 ) ),
			'max_products'       => max( 1, absint( $params['max_products'] ?? 5 ) ),
			'max_order_total'    => floatval( $params['max_order_total'] ?? 0 ),
			'disable_emails'     => ! empty( $params['disable_emails'] ),
			'start_time'         => time(),
			// Track unique/repeat customers
			'used_emails'        => [],
			'repeat_pool'        => [],
			'max_repeats'        => max( 1, (int) floor( $total_orders * 0.18 ) ),
			'repeat_count'       => 0,
		];

		set_transient( self::transient_key(), $state, HOUR_IN_SECONDS * 4 );

		return [ 'total' => $total_orders ];
	}

	/* ---------------------------------------------------------------
	 * Process a batch
	 * ------------------------------------------------------------- */

	/**
	 * Create the next batch of orders. Returns progress data or WP_Error.
	 *
	 * @param int $batch_size Orders per AJAX call.
	 * @return array|WP_Error
	 */
	public static function process_batch( int $batch_size = 5 ) {
		$key  = self::transient_key();
		$data = get_transient( $key );
		if ( ! $data ) {
			return new WP_Error( 'expired', __( 'Generation session expired. Please start again.', 'woodemo-orders' ) );
		}

		// Already done?
		if ( $data['order_counter'] >= $data['total_orders'] ) {
			delete_transient( $key );
			return [
				'percent'       => 100,
				'message'       => __( 'All orders created.', 'woodemo-orders' ),
				'order_counter' => $data['order_counter'],
				'total_orders'  => $data['total_orders'],
				'speed'         => 0,
				'eta'           => 0,
				'done'          => true,
			];
		}

		// Suppress emails
		if ( $data['disable_emails'] ) {
			$email_types = [
				'new_order', 'cancelled_order', 'failed_order',
				'customer_on_hold_order', 'customer_processing_order',
				'customer_completed_order', 'customer_refunded_order',
				'customer_invoice', 'customer_note',
			];
			foreach ( $email_types as $type ) {
				add_filter( "woocommerce_email_enabled_{$type}", '__return_false', 999 );
			}
		}

		$messages  = [];
		$processed = 0;
		$all_sources = self::get_traffic_sources();

		while ( $processed < $batch_size && $data['order_counter'] < $data['total_orders'] ) {
			// Advance to next day if needed
			if ( $data['current_day'] >= $data['days_count'] ) {
				break;
			}
			$today_target = $data['orders_daily'][ $data['current_day'] ] ?? 0;
			if ( $data['current_order_day'] >= $today_target ) {
				$data['current_day']++;
				$data['current_order_day'] = 0;
				continue;
			}

			try {
				$result = self::create_single_order( $data, $all_sources );
				$data['order_counter']++;
				$data['current_order_day']++;
				$processed++;

				$messages[] = sprintf(
					/* translators: 1: order ID, 2: date, 3: current index, 4: total */
					__( 'Order #%1$s — %2$s (%3$d/%4$d)', 'woodemo-orders' ),
					$result['order_id'],
					$result['date'],
					$data['order_counter'],
					$data['total_orders']
				);
			} catch ( Exception $e ) {
				$data['order_counter']++;
				$data['current_order_day']++;
				$processed++;
				$messages[] = __( 'Error: ', 'woodemo-orders' ) . $e->getMessage();
			}
		}

		set_transient( $key, $data, HOUR_IN_SECONDS * 4 );

		$percent   = $data['total_orders'] > 0 ? round( ( $data['order_counter'] / $data['total_orders'] ) * 100 ) : 100;
		$elapsed   = max( 1, time() - $data['start_time'] );
		$speed     = round( $data['order_counter'] / $elapsed, 2 );
		$remaining = $data['total_orders'] - $data['order_counter'];
		$eta       = $speed > 0 ? round( $remaining / $speed ) : 0;

		return [
			'percent'       => min( $percent, 100 ),
			'message'       => implode( "\n", $messages ),
			'order_counter' => $data['order_counter'],
			'total_orders'  => $data['total_orders'],
			'speed'         => $speed,
			'eta'           => $eta,
			'done'          => $data['order_counter'] >= $data['total_orders'],
		];
	}

	/* ---------------------------------------------------------------
	 * Single order creation
	 * ------------------------------------------------------------- */

	/**
	 * @throws Exception On failure.
	 */
	private static function create_single_order( array &$data, array $all_sources ): array {
		$order = wc_create_order();
		if ( ! $order ) {
			throw new Exception( 'wc_create_order() returned false.' );
		}

		// ---------- Date ----------
		$base_date = new DateTime( $data['start_date'] );
		$base_date->modify( '+' . $data['current_day'] . ' days' );
		// Random time weighted toward business hours (8-22)
		if ( wp_rand( 0, 100 ) < 80 ) {
			$hour = wp_rand( 8, 22 );
		} else {
			$hour = wp_rand( 0, 7 );
		}
		$base_date->setTime( $hour, wp_rand( 0, 59 ), wp_rand( 0, 59 ) );
		$order_date = $base_date->format( 'Y-m-d H:i:s' );
		$order->set_date_created( $order_date );

		// ---------- Customer ----------
		$country_code = $data['countries'][ array_rand( $data['countries'] ) ];

		// ~18 % chance of repeat customer
		$customer = null;
		if (
			! empty( $data['repeat_pool'] ) &&
			$data['repeat_count'] < $data['max_repeats'] &&
			wp_rand( 1, 100 ) <= 18
		) {
			$customer = $data['repeat_pool'][ array_rand( $data['repeat_pool'] ) ];
			$data['repeat_count']++;
		}

		if ( ! $customer ) {
			$customer = WooDemo_Customers::generate( $country_code );
			// Ensure unique email (append random suffix if collision)
			$attempts = 0;
			while ( in_array( $customer['email'], $data['used_emails'], true ) && $attempts < 5 ) {
				$customer['email'] = preg_replace( '/@/', wp_rand( 10, 999 ) . '@', $customer['email'], 1 );
				$attempts++;
			}
			$data['used_emails'][]  = $customer['email'];
			$data['repeat_pool'][]  = $customer;
		}

		// ---------- Address ----------
		$address = [
			'first_name' => $customer['first_name'],
			'last_name'  => $customer['last_name'],
			'email'      => $customer['email'],
			'phone'      => $customer['phone'],
			'address_1'  => $customer['address_1'],
			'city'       => $customer['city'],
			'state'      => $customer['state'],
			'postcode'   => $customer['postcode'],
			'country'    => $customer['country'],
		];
		$order->set_address( $address, 'billing' );
		$order->set_address( $address, 'shipping' );

		// ---------- Products ----------
		$num_products  = wp_rand( $data['min_products'], $data['max_products'] );
		$current_total = 0;
		$added         = 0;

		for ( $i = 0; $i < $num_products; $i++ ) {
			$pid     = $data['product_ids'][ array_rand( $data['product_ids'] ) ];
			$product = wc_get_product( $pid );
			if ( ! $product || ! $product->is_purchasable() ) {
				continue;
			}
			$price = (float) $product->get_price();
			if ( $price <= 0 ) {
				continue;
			}

			$qty_roll = wp_rand( 1, 100 );
			if ( $qty_roll <= 70 ) {
				$qty = 1;
			} elseif ( $qty_roll <= 92 ) {
				$qty = 2;
			} else {
				$qty = wp_rand( 3, 5 );
			}

			if ( $data['max_order_total'] > 0 ) {
				$remaining = $data['max_order_total'] - $current_total;
				if ( $price > $remaining ) {
					continue;
				}
				$max_qty = (int) floor( $remaining / $price );
				$qty     = min( $qty, max( 1, $max_qty ) );
			}

			$order->add_product( $product, $qty );
			$current_total += $price * $qty;
			$added++;
		}

		// Ensure at least one product
		if ( 0 === $added ) {
			$pid     = $data['product_ids'][ array_rand( $data['product_ids'] ) ];
			$product = wc_get_product( $pid );
			if ( $product ) {
				$order->add_product( $product, 1 );
			}
		}

		// ---------- Payment (weighted: online 70 %, offline 30 %) ----------
		$online_pg  = [];
		$offline_pg = [];
		$offline_ids = [ 'cod', 'bacs', 'cheque' ];
		foreach ( $data['payment_gateways'] as $pg_item ) {
			if ( in_array( $pg_item['id'], $offline_ids, true ) ) {
				$offline_pg[] = $pg_item;
			} else {
				$online_pg[] = $pg_item;
			}
		}
		if ( ! empty( $online_pg ) && ! empty( $offline_pg ) ) {
			$pg_pool = wp_rand( 1, 100 ) <= 70 ? $online_pg : $offline_pg;
		} else {
			$pg_pool = ! empty( $online_pg ) ? $online_pg : $offline_pg;
		}
		if ( empty( $pg_pool ) ) {
			$pg_pool = $data['payment_gateways'];
		}
		$pg = $pg_pool[ array_rand( $pg_pool ) ];
		$order->set_payment_method( $pg['id'] );
		$order->set_payment_method_title( $pg['title'] );

		// ---------- Shipping (zone-aware, warehouse-aware) ----------
		$ship_methods = [];
		if ( ! empty( $data['shipping_map'][ $country_code ] ) ) {
			$ship_methods = $data['shipping_map'][ $country_code ];
		} elseif ( ! empty( $data['shipping_map']['__fallback'] ) ) {
			$ship_methods = $data['shipping_map']['__fallback'];
		}

		if ( ! empty( $ship_methods ) ) {
			$sh   = $ship_methods[ array_rand( $ship_methods ) ];
			$item = new WC_Order_Item_Shipping();
			$item->set_method_title( $sh['title'] );
			$item->set_method_id( $sh['instance_id'] );

			$ship_cost = $sh['cost'];
			if ( $ship_cost <= 0 && ! in_array( $sh['method_id'], [ 'free_shipping', 'local_pickup' ], true ) ) {
				$ship_cost = wp_rand( 40, 350 ) / 10;
			}
			$item->set_total( $ship_cost );
			$order->add_item( $item );

			// Warehouse-based delivery (Nova Poshta, Meest, Justin, etc.)
			if ( self::is_warehouse_shipping( $sh['method_id'] ) ) {
				$order->set_shipping_address_1( self::generate_warehouse_address( $sh['method_id'] ) );
				$order->set_shipping_address_2( '' );
			}
		} else {
			// No zone matched — add generic flat rate so order has shipping.
			$item = new WC_Order_Item_Shipping();
			$item->set_method_title( __( 'Flat rate', 'woocommerce' ) );
			$item->set_method_id( 'flat_rate' );
			$item->set_total( wp_rand( 40, 200 ) / 10 );
			$order->add_item( $item );
		}

		// ---------- Traffic source attribution ----------
		$src_key = $data['sources'][ array_rand( $data['sources'] ) ];
		$src     = $all_sources[ $src_key ] ?? $all_sources['direct'];

		$order->set_created_via( 'checkout' );

		$referrer = $src['referrer'];
		if ( 'referral' === $src_key && empty( $referrer ) ) {
			$domains  = self::get_referral_domains();
			$referrer = $domains[ array_rand( $domains ) ];
			$src['utm_source'] = wp_parse_url( $referrer, PHP_URL_HOST ) ?: 'referral';
		}

		$order->update_meta_data( '_wc_order_attribution_source_type',         $src['source_type'] );
		$order->update_meta_data( '_wc_order_attribution_utm_source',          $src['utm_source'] );
		$order->update_meta_data( '_wc_order_attribution_utm_medium',          $src['utm_medium'] );
		if ( ! empty( $src['utm_campaign'] ) ) {
			$order->update_meta_data( '_wc_order_attribution_utm_campaign',    $src['utm_campaign'] );
		}
		$order->update_meta_data( '_wc_order_attribution_referrer',            $referrer );

		// Origin — display label used by WooCommerce Analytics
		$origin = $src['origin'] ?? '';
		if ( 'referral' === $src_key && ! empty( $referrer ) ) {
			$host   = wp_parse_url( $referrer, PHP_URL_HOST ) ?: 'referral';
			$origin = 'Referral: ' . $host;
		}
		if ( ! empty( $origin ) ) {
			$order->update_meta_data( '_wc_order_attribution_origin', $origin );
		}

		// Session data
		$site_url = home_url( '/' );
		$pages    = [ '', 'shop/', 'product/demo/', 'cart/', 'about/', 'contact/', 'category/sale/' ];
		$entry    = $site_url . $pages[ array_rand( $pages ) ];
		$order->update_meta_data( '_wc_order_attribution_session_entry',       $entry );
		$order->update_meta_data( '_wc_order_attribution_session_start_time',  $order_date );
		$order->update_meta_data( '_wc_order_attribution_session_pages',       wp_rand( 2, 15 ) );
		$order->update_meta_data( '_wc_order_attribution_session_count',       wp_rand( 1, 4 ) );

		// Device
		$agents      = self::get_user_agents();
		$device_rand = wp_rand( 1, 100 );
		if ( $device_rand <= 55 ) {
			$device_type = 'Mobile';
		} elseif ( $device_rand <= 95 ) {
			$device_type = 'Desktop';
		} else {
			$device_type = 'Tablet';
		}
		$ua_pool = $agents[ $device_type ];
		$order->update_meta_data( '_wc_order_attribution_user_agent',  $ua_pool[ array_rand( $ua_pool ) ] );
		$order->update_meta_data( '_wc_order_attribution_device_type', $device_type );

		// ---------- Totals ----------
		$order->calculate_totals();

		// ---------- Status ----------
		$order_ts = strtotime( $order_date );
		$now_ts   = time();

		if ( $order_ts >= $now_ts ) {
			// Future / today → processing or pending
			$status = wp_rand( 1, 100 ) <= 80 ? 'processing' : 'pending';
		} else {
			// Past order → realistic distribution
			$roll = wp_rand( 1, 100 );
			if ( $roll <= 78 ) {
				$status = 'completed';
			} elseif ( $roll <= 90 ) {
				$status = 'processing';
			} elseif ( $roll <= 95 ) {
				$status = 'on-hold';
			} elseif ( $roll <= 98 ) {
				$status = 'cancelled';
			} else {
				$status = 'refunded';
			}
		}

		$order->set_status( $status, __( 'Demo order generated by WooDemo Orders.', 'woodemo-orders' ) );
		$order->save();

		return [
			'order_id' => $order->get_id(),
			'date'     => $order_date,
			'source'   => $src_key,
		];
	}

	/* ---------------------------------------------------------------
	 * Shipping zone helpers
	 * ------------------------------------------------------------- */

	/**
	 * Build a map of country_code → [ shipping methods ] from WC zones.
	 * Key '__fallback' holds methods for "rest of the world" (zone 0).
	 */
	private static function build_shipping_map(): array {
		$map = [];

		if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
			return $map;
		}

		$zones = WC_Shipping_Zones::get_zones();

		foreach ( $zones as $zone_data ) {
			$zone    = new WC_Shipping_Zone( $zone_data['id'] );
			$methods = $zone->get_shipping_methods( true );

			if ( empty( $methods ) ) {
				continue;
			}

			$method_list = [];
			foreach ( $methods as $m ) {
				$cost = 0;
				$raw  = $m->get_option( 'cost', '' );
				if ( is_numeric( $raw ) ) {
					$cost = (float) $raw;
				}
				$method_list[] = [
					'instance_id' => $m->id . ':' . $m->get_instance_id(),
					'method_id'   => $m->id,
					'title'       => $m->get_title(),
					'cost'        => $cost,
				];
			}

			$countries = [];
			foreach ( $zone->get_zone_locations() as $loc ) {
				if ( 'country' === $loc->type ) {
					$countries[] = $loc->code;
				} elseif ( 'state' === $loc->type ) {
					$parts = explode( ':', $loc->code );
					if ( ! empty( $parts[0] ) ) {
						$countries[] = $parts[0];
					}
				} elseif ( 'continent' === $loc->type ) {
					$continents = WC()->countries->get_continents();
					if ( isset( $continents[ $loc->code ]['countries'] ) ) {
						$countries = array_merge( $countries, $continents[ $loc->code ]['countries'] );
					}
				}
			}

			$countries = array_unique( $countries );

			foreach ( $countries as $cc ) {
				if ( ! isset( $map[ $cc ] ) ) {
					$map[ $cc ] = [];
				}
				$map[ $cc ] = array_merge( $map[ $cc ], $method_list );
			}
		}

		// Zone 0 — rest of the world
		$zone_zero    = new WC_Shipping_Zone( 0 );
		$zero_methods = $zone_zero->get_shipping_methods( true );
		$fallback     = [];
		foreach ( $zero_methods as $m ) {
			$cost = 0;
			$raw  = $m->get_option( 'cost', '' );
			if ( is_numeric( $raw ) ) {
				$cost = (float) $raw;
			}
			$fallback[] = [
				'instance_id' => $m->id . ':' . $m->get_instance_id(),
				'method_id'   => $m->id,
				'title'       => $m->get_title(),
				'cost'        => $cost,
			];
		}
		$map['__fallback'] = $fallback;

		return $map;
	}

	/**
	 * Check if a shipping method is warehouse/branch-based (Nova Poshta, Meest, etc.).
	 */
	private static function is_warehouse_shipping( string $method_id ): bool {
		$patterns = [ 'nova_poshta', 'novaposhta', 'novapost', 'meest', 'justin', 'ukrposhta', 'pickup_point' ];
		$lower    = strtolower( $method_id );
		foreach ( $patterns as $p ) {
			if ( false !== strpos( $lower, $p ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Generate a realistic warehouse/branch address string for Ukrainian carriers.
	 */
	private static function generate_warehouse_address( string $method_id ): string {
		$lower = strtolower( $method_id );

		if ( false !== strpos( $lower, 'nova_poshta' ) || false !== strpos( $lower, 'novaposhta' ) || false !== strpos( $lower, 'novapost' ) ) {
			if ( wp_rand( 1, 100 ) <= 65 ) {
				return 'Відділення Nova Poshta №' . wp_rand( 1, 50 );
			}
			return 'Поштомат Nova Poshta №' . wp_rand( 1000, 9999 );
		}

		if ( false !== strpos( $lower, 'meest' ) ) {
			return 'Відділення Meest №' . wp_rand( 1, 30 );
		}

		if ( false !== strpos( $lower, 'justin' ) ) {
			return 'Відділення Justin №' . wp_rand( 1, 50 );
		}

		if ( false !== strpos( $lower, 'ukrposhta' ) ) {
			return 'Відділення Укрпошта №' . wp_rand( 1, 30 );
		}

		return 'Пункт видачі №' . wp_rand( 1, 50 );
	}
}
