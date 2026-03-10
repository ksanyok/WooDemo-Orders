<?php
/**
 * Admin page, scripts, AJAX handlers for WooDemo Orders.
 *
 * @package WooDemo_Orders
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WooDemo_Admin {

	/* ---------------------------------------------------------------
	 * Bootstrap
	 * ------------------------------------------------------------- */

	public static function init(): void {
		add_action( 'admin_menu', [ __CLASS__, 'register_menu' ] );
		add_action( 'admin_enqueue_scripts', [ __CLASS__, 'enqueue_assets' ] );

		// AJAX
		add_action( 'wp_ajax_woodemo_start',   [ __CLASS__, 'ajax_start' ] );
		add_action( 'wp_ajax_woodemo_process', [ __CLASS__, 'ajax_process' ] );
	}

	/* ---------------------------------------------------------------
	 * Menu
	 * ------------------------------------------------------------- */

	public static function register_menu(): void {
		add_submenu_page(
			'woocommerce',
			__( 'Demo Orders', 'woodemo-orders' ),
			__( 'Demo Orders', 'woodemo-orders' ),
			'manage_woocommerce',
			'woodemo-orders',
			[ __CLASS__, 'render_page' ]
		);
	}

	/* ---------------------------------------------------------------
	 * Assets
	 * ------------------------------------------------------------- */

	public static function enqueue_assets( string $hook ): void {
		if ( false === strpos( $hook, 'woodemo-orders' ) ) {
			return;
		}

		wp_enqueue_style( 'dashicons' );

		wp_enqueue_style(
			'woodemo-admin',
			WOODEMO_PLUGIN_URL . 'assets/css/admin.css',
			[],
			WOODEMO_VERSION
		);

		wp_enqueue_script(
			'woodemo-admin',
			WOODEMO_PLUGIN_URL . 'assets/js/admin.js',
			[ 'jquery' ],
			WOODEMO_VERSION,
			true
		);

		wp_localize_script( 'woodemo-admin', 'woodemoData', [
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'woodemo_nonce' ),
			'i18n'    => [
				'generating'    => __( 'Generating orders…', 'woodemo-orders' ),
				'complete'      => __( 'Generation complete!', 'woodemo-orders' ),
				'error'         => __( 'Error', 'woodemo-orders' ),
				'preparing'     => __( 'Preparing…', 'woodemo-orders' ),
				'orders'        => __( 'orders', 'woodemo-orders' ),
				'ordersCreated' => __( 'orders created', 'woodemo-orders' ),
				'confirm'       => __( 'Start generating orders? This will create real WooCommerce orders.', 'woodemo-orders' ),
				'noCountry'     => __( 'Please select at least one country.', 'woodemo-orders' ),
				'noSource'      => __( 'Please select at least one traffic source.', 'woodemo-orders' ),
				'showLess'      => __( 'Show less', 'woodemo-orders' ),
			],
		] );
	}

	/* ---------------------------------------------------------------
	 * Store statistics
	 * ------------------------------------------------------------- */

	private static function get_store_stats(): array {
		$products = (int) wp_count_posts( 'product' )->publish;

		$order_count = 0;
		if ( function_exists( 'wc_orders_count' ) ) {
			foreach ( wc_get_order_statuses() as $status_slug => $label ) {
				$order_count += (int) wc_orders_count( str_replace( 'wc-', '', $status_slug ) );
			}
		}

		$customers = (int) count_users()['total_users'];

		return compact( 'products', 'order_count', 'customers' );
	}

	/* ---------------------------------------------------------------
	 * Render page
	 * ------------------------------------------------------------- */

	public static function render_page(): void {
		$countries = WooDemo_Customers::get_available_countries();
		$sources   = WooDemo_Generator::get_traffic_sources();
		$stats     = self::get_store_stats();

		$end_default   = wp_date( 'Y-m-d' );
		$start_default = wp_date( 'Y-m-d', strtotime( '-30 days' ) );

		?>
		<div class="wrap woodemo-wrap">

			<!-- ── Header with stats ──────────────────────────────── -->
			<div class="woodemo-header">
				<div class="woodemo-header__left">
					<h1><span class="dashicons dashicons-cart"></span> <?php esc_html_e( 'WooDemo Orders', 'woodemo-orders' ); ?></h1>
					<p class="woodemo-subtitle"><?php esc_html_e( 'Generate realistic demo orders for WooCommerce testing and development.', 'woodemo-orders' ); ?></p>
				</div>
				<div class="woodemo-header__right">
					<span class="woodemo-badge">
						<span class="dashicons dashicons-archive"></span>
						<?php esc_html_e( 'Products:', 'woodemo-orders' ); ?> <strong><?php echo esc_html( number_format_i18n( $stats['products'] ) ); ?></strong>
					</span>
					<span class="woodemo-badge">
						<span class="dashicons dashicons-list-view"></span>
						<?php esc_html_e( 'Orders:', 'woodemo-orders' ); ?> <strong><?php echo esc_html( number_format_i18n( $stats['order_count'] ) ); ?></strong>
					</span>
					<span class="woodemo-badge">
						<span class="dashicons dashicons-groups"></span>
						<?php esc_html_e( 'Users:', 'woodemo-orders' ); ?> <strong><?php echo esc_html( number_format_i18n( $stats['customers'] ) ); ?></strong>
					</span>
				</div>
			</div>

			<hr class="wp-header-end" />

			<!-- ── Info strip ──────────────────────────────────────── -->
			<div class="woodemo-infostrip">
				<span class="woodemo-infostrip__item"><span class="dashicons dashicons-randomize"></span> <?php esc_html_e( 'Statuses:', 'woodemo-orders' ); ?> <strong>68%</strong> completed, <strong>18%</strong> processing, 6% on-hold</span>
				<span class="woodemo-infostrip__item"><span class="dashicons dashicons-groups"></span> <strong>18%</strong> <?php esc_html_e( 'repeat customers', 'woodemo-orders' ); ?></span>
				<span class="woodemo-infostrip__item"><span class="dashicons dashicons-smartphone"></span> 55 / 35 / 10% — desktop / mobile / tablet</span>
				<span class="woodemo-infostrip__item"><span class="dashicons dashicons-clock"></span> ~5 <?php esc_html_e( 'orders/sec', 'woodemo-orders' ); ?></span>
			</div>

			<form id="woodemo-form" class="woodemo-form">
			<div class="woodemo-grid">

				<!-- ── General ────────────────────────────────────── -->
				<div class="woodemo-card woodemo-card--tall">
					<div class="woodemo-card__header">
						<div class="woodemo-card__icon woodemo-card__icon--purple"><span class="dashicons dashicons-admin-settings"></span></div>
						<div class="woodemo-card__titles">
							<h2 class="woodemo-card__title"><?php esc_html_e( 'General', 'woodemo-orders' ); ?></h2>
							<p class="woodemo-card__desc"><?php esc_html_e( 'Quantity, dates, products per order.', 'woodemo-orders' ); ?></p>
						</div>
					</div>
					<div class="woodemo-card__body">

						<div class="woodemo-info">
							<span class="dashicons dashicons-info"></span>
							<?php esc_html_e( 'Orders are distributed evenly across the selected date range with realistic daily variation (±30%).', 'woodemo-orders' ); ?>
						</div>

						<div class="woodemo-presets">
							<span class="woodemo-presets__label"><?php esc_html_e( 'Quick:', 'woodemo-orders' ); ?></span>
							<button type="button" class="woodemo-preset" data-orders="5" data-days="7" data-min="1" data-max="2">
								<span class="dashicons dashicons-controls-play"></span> <?php esc_html_e( 'Test (5)', 'woodemo-orders' ); ?>
							</button>
							<button type="button" class="woodemo-preset" data-orders="50" data-days="14" data-min="1" data-max="3">
								<span class="dashicons dashicons-calendar"></span> <?php esc_html_e( '2 Weeks (50)', 'woodemo-orders' ); ?>
							</button>
							<button type="button" class="woodemo-preset" data-orders="200" data-days="30" data-min="1" data-max="4">
								<span class="dashicons dashicons-calendar-alt"></span> <?php esc_html_e( 'Month (200)', 'woodemo-orders' ); ?>
							</button>
							<button type="button" class="woodemo-preset" data-orders="1000" data-days="90" data-min="1" data-max="5">
								<span class="dashicons dashicons-chart-line"></span> <?php esc_html_e( 'Heavy (1000)', 'woodemo-orders' ); ?>
							</button>
						</div>

						<div class="woodemo-row">
							<div class="woodemo-field">
								<label for="woodemo-total">
									<?php esc_html_e( 'Number of Orders', 'woodemo-orders' ); ?>
									<span class="woodemo-tip"><span class="dashicons dashicons-editor-help"></span><span class="woodemo-tip__content"><?php esc_html_e( 'Total orders to generate. Large numbers (1 000+) will be processed in batches of 5.', 'woodemo-orders' ); ?></span></span>
								</label>
								<input type="number" id="woodemo-total" name="total_orders" value="20" min="1" max="10000" required>
							</div>
						</div>

						<div class="woodemo-row">
							<div class="woodemo-field">
								<label for="woodemo-start"><?php esc_html_e( 'Start Date', 'woodemo-orders' ); ?></label>
								<input type="date" id="woodemo-start" name="start_date" value="<?php echo esc_attr( $start_default ); ?>" required>
							</div>
							<div class="woodemo-field">
								<label for="woodemo-end"><?php esc_html_e( 'End Date', 'woodemo-orders' ); ?></label>
								<input type="date" id="woodemo-end" name="end_date" value="<?php echo esc_attr( $end_default ); ?>" required>
							</div>
						</div>

						<div class="woodemo-row">
							<div class="woodemo-field">
								<label for="woodemo-min-prod"><?php esc_html_e( 'Min Products', 'woodemo-orders' ); ?>
									<span class="woodemo-tip"><span class="dashicons dashicons-editor-help"></span><span class="woodemo-tip__content"><?php esc_html_e( 'Minimum number of line items per order. Products are picked randomly from your catalog.', 'woodemo-orders' ); ?></span></span>
								</label>
								<input type="number" id="woodemo-min-prod" name="min_products" value="1" min="1" max="50">
							</div>
							<div class="woodemo-field">
								<label for="woodemo-max-prod"><?php esc_html_e( 'Max Products', 'woodemo-orders' ); ?></label>
								<input type="number" id="woodemo-max-prod" name="max_products" value="4" min="1" max="50">
							</div>
							<div class="woodemo-field">
								<label for="woodemo-max-total"><?php esc_html_e( 'Max Total', 'woodemo-orders' ); ?> <span class="woodemo-hint">(0 = ∞)</span>
									<span class="woodemo-tip"><span class="dashicons dashicons-editor-help"></span><span class="woodemo-tip__content"><?php esc_html_e( 'Cap the order total. If products exceed this amount, excess items are removed. Set 0 for no limit.', 'woodemo-orders' ); ?></span></span>
								</label>
								<input type="number" id="woodemo-max-total" name="max_order_total" value="0" min="0" step="0.01">
							</div>
						</div>

						<div class="woodemo-row">
							<div class="woodemo-field woodemo-field--toggle">
								<label class="woodemo-toggle">
									<input type="checkbox" name="disable_emails" value="1" checked>
									<span class="woodemo-toggle__track"></span>
									<span class="woodemo-toggle__text">
										<?php esc_html_e( 'Suppress WooCommerce emails', 'woodemo-orders' ); ?>
										<small><?php esc_html_e( 'Prevents sending real emails to generated customers.', 'woodemo-orders' ); ?></small>
									</span>
								</label>
							</div>
						</div>
					</div>
				</div>

				<!-- ── Traffic Sources ────────────────────────────── -->
				<div class="woodemo-card">
					<div class="woodemo-card__header">
						<div class="woodemo-card__icon woodemo-card__icon--blue"><span class="dashicons dashicons-chart-area"></span></div>
						<div class="woodemo-card__titles">
							<h2 class="woodemo-card__title"><?php esc_html_e( 'Traffic Sources', 'woodemo-orders' ); ?></h2>
							<p class="woodemo-card__desc"><?php esc_html_e( 'Attributed in WooCommerce Analytics.', 'woodemo-orders' ); ?></p>
						</div>
						<span class="woodemo-card__count" id="wd-sources-count">0 / 0</span>
					</div>
					<div class="woodemo-card__body">
						<div class="woodemo-pills" data-pill-group="sources" id="woodemo-sources">
							<button type="button" class="woodemo-pill--action" data-action="select-all"><?php esc_html_e( 'All', 'woodemo-orders' ); ?></button>
							<button type="button" class="woodemo-pill--action" data-action="deselect-all"><?php esc_html_e( 'None', 'woodemo-orders' ); ?></button>
							<?php foreach ( $sources as $key => $src ) : ?>
								<label class="woodemo-pill">
									<input type="checkbox" name="sources[]" value="<?php echo esc_attr( $key ); ?>"
										<?php checked( in_array( $key, [ 'google_ads', 'facebook_ads', 'google_organic', 'direct' ], true ) ); ?>>
									<span class="woodemo-pill__text"><?php echo esc_html( $src['label'] ); ?></span>
								</label>
							<?php endforeach; ?>
						</div>
					</div>
				</div>

				<!-- ── Countries ──────────────────────────────────── -->
				<div class="woodemo-card">
					<div class="woodemo-card__header">
						<div class="woodemo-card__icon woodemo-card__icon--green"><span class="dashicons dashicons-admin-site-alt3"></span></div>
						<div class="woodemo-card__titles">
							<h2 class="woodemo-card__title"><?php esc_html_e( 'Customer Countries', 'woodemo-orders' ); ?></h2>
							<p class="woodemo-card__desc"><?php esc_html_e( 'Realistic addresses & names per country.', 'woodemo-orders' ); ?></p>
						</div>
						<span class="woodemo-card__count" id="wd-countries-count">0 / 0</span>
					</div>
					<div class="woodemo-card__body">
						<div class="woodemo-pills woodemo-pills--collapsed" data-pill-group="countries" id="woodemo-countries">
							<button type="button" class="woodemo-pill--action" data-action="select-all"><?php esc_html_e( 'All', 'woodemo-orders' ); ?></button>
							<button type="button" class="woodemo-pill--action" data-action="deselect-all"><?php esc_html_e( 'None', 'woodemo-orders' ); ?></button>
							<?php foreach ( $countries as $code => $name ) : ?>
								<label class="woodemo-pill">
									<input type="checkbox" name="countries[]" value="<?php echo esc_attr( $code ); ?>"
										<?php checked( in_array( $code, [ 'US', 'GB', 'DE' ], true ) ); ?>>
									<span class="woodemo-pill__text"><?php echo esc_html( $code ); ?> — <?php echo esc_html( $name ); ?></span>
								</label>
							<?php endforeach; ?>
						</div>
						<button type="button" class="woodemo-show-all" id="woodemo-show-all-countries">
							<span class="dashicons dashicons-arrow-down-alt2"></span>
							<?php
							/* translators: %d: number of countries */
							printf( esc_html__( 'Show all %d countries', 'woodemo-orders' ), count( $countries ) );
							?>
						</button>
					</div>
				</div>

				<!-- ── Submit ─────────────────────────────────────── -->
				<div class="woodemo-actions">
					<button type="submit" id="woodemo-submit" class="woodemo-btn">
						<span class="dashicons dashicons-controls-play"></span>
						<?php esc_html_e( 'Generate Orders', 'woodemo-orders' ); ?>
					</button>
				</div>

			</div><!-- .woodemo-grid -->
			</form>

		</div><!-- .woodemo-wrap -->

		<!-- ── Modal overlay (outside form) ───────────────────────── -->
		<div id="woodemo-overlay" class="woodemo-overlay">
			<div class="woodemo-modal">
				<div class="woodemo-modal__header">
					<h2><span class="dashicons dashicons-update"></span> <?php esc_html_e( 'Generating Orders', 'woodemo-orders' ); ?></h2>
					<button type="button" class="woodemo-modal__close" title="<?php esc_attr_e( 'Close', 'woodemo-orders' ); ?>">&times;</button>
				</div>
				<div class="woodemo-modal__body">

					<!-- progress area -->
					<div class="woodemo-modal-progress">
						<div class="woodemo-progress-bar">
							<div class="woodemo-progress-bar__fill" style="width:0%"></div>
						</div>
						<div class="woodemo-progress-percent">0%</div>
						<div class="woodemo-progress-label"><?php esc_html_e( 'Preparing…', 'woodemo-orders' ); ?></div>
					</div>

					<!-- stats -->
					<div class="woodemo-modal-stats">
						<div class="woodemo-stat-box">
							<div class="woodemo-stat-box__value" id="wd-stat-created">0</div>
							<div class="woodemo-stat-box__label"><?php esc_html_e( 'Created', 'woodemo-orders' ); ?></div>
						</div>
						<div class="woodemo-stat-box">
							<div class="woodemo-stat-box__value" id="wd-stat-speed">—</div>
							<div class="woodemo-stat-box__label"><?php esc_html_e( 'Orders / sec', 'woodemo-orders' ); ?></div>
						</div>
						<div class="woodemo-stat-box">
							<div class="woodemo-stat-box__value" id="wd-stat-eta">—</div>
							<div class="woodemo-stat-box__label"><?php esc_html_e( 'ETA', 'woodemo-orders' ); ?></div>
						</div>
					</div>

					<!-- log -->
					<div class="woodemo-modal-log"></div>

					<!-- done state (hidden) -->
					<div class="woodemo-modal-done" style="display:none;">
						<div class="woodemo-modal-done__icon"><span class="dashicons dashicons-yes-alt"></span></div>
						<div class="woodemo-modal-done__text"><?php esc_html_e( 'Generation complete!', 'woodemo-orders' ); ?></div>
						<div class="woodemo-modal-done__sub"></div>
						<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=shop_order' ) ); ?>" class="woodemo-btn--outline">
							<span class="dashicons dashicons-list-view"></span>
							<?php esc_html_e( 'View Orders', 'woodemo-orders' ); ?>
						</a>
						&nbsp;
						<button type="button" class="woodemo-btn--outline wd-close-modal">
							<?php esc_html_e( 'Close', 'woodemo-orders' ); ?>
						</button>
					</div>

				</div>
			</div>
		</div><!-- .woodemo-overlay -->
		<?php
	}

	/* ---------------------------------------------------------------
	 * AJAX: Start
	 * ------------------------------------------------------------- */

	public static function ajax_start(): void {
		check_ajax_referer( 'woodemo_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_send_json_error( __( 'Insufficient permissions.', 'woodemo-orders' ) );
		}

		$result = WooDemo_Generator::prepare( $_POST );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( $result->get_error_message() );
		}

		wp_send_json_success( $result );
	}

	/* ---------------------------------------------------------------
	 * AJAX: Process batch
	 * ------------------------------------------------------------- */

	public static function ajax_process(): void {
		check_ajax_referer( 'woodemo_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_send_json_error( __( 'Insufficient permissions.', 'woodemo-orders' ) );
		}

		@set_time_limit( 120 );

		$result = WooDemo_Generator::process_batch( 5 );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( $result->get_error_message() );
		}

		wp_send_json_success( $result );
	}
}
