<?php
/**
 * Plugin Name: ARAB Store Deployment Setup
 * Description: Activates WooCommerce and creates the initial store pages and products.
 */
defined( 'ABSPATH' ) || exit;

add_action(
	'plugins_loaded',
	static function () {
		if ( class_exists( 'WooCommerce' ) || ! is_blog_installed() ) {
			return;
		}

		require_once ABSPATH . 'wp-admin/includes/plugin.php';
		if ( ! is_plugin_active( 'woocommerce/woocommerce.php' ) ) {
			activate_plugin( 'woocommerce/woocommerce.php', '', false, true );
		}
	},
	1
);

add_action(
	'init',
	static function () {
		if ( ! class_exists( 'WooCommerce' ) || get_option( 'arab_store_setup_version' ) === '1' ) {
			return;
		}

		update_option( 'woocommerce_currency', 'EGP' );
		update_option( 'woocommerce_default_country', 'EG' );
		update_option( 'woocommerce_allowed_countries', 'specific' );
		update_option( 'woocommerce_specific_allowed_countries', array( 'EG' ) );
		update_option( 'woocommerce_enable_guest_checkout', 'yes' );
		update_option( 'woocommerce_calc_taxes', 'no' );
		update_option( 'woocommerce_coming_soon', 'no' );
		update_option(
			'woocommerce_cod_settings',
			array(
				'enabled'                => 'yes',
				'title'                  => 'الدفع عند الاستلام',
				'description'            => 'الدفع نقدًا عند استلام الطلب.',
				'instructions'           => '',
				'enable_for_methods'     => array(),
				'enable_for_virtual'     => 'yes',
			)
		);

		$pages = array(
			'shop'      => array( 'المتجر', 'shop', '' ),
			'cart'      => array( 'السلة', 'cart', '[woocommerce_cart]' ),
			'checkout'  => array( 'إتمام الطلب', 'checkout', '[woocommerce_checkout]' ),
			'myaccount' => array( 'حسابي', 'my-account', '[woocommerce_my_account]' ),
		);
		foreach ( $pages as $key => $page ) {
			$page_id = wc_get_page_id( $key );
			if ( $page_id > 0 ) {
				continue;
			}
			$page_id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $page[0],
					'post_name'    => $page[1],
					'post_content' => $page[2],
				),
				true
			);
			if ( ! is_wp_error( $page_id ) ) {
				update_option( 'woocommerce_' . $key . '_page_id', $page_id );
			}
		}

		$front_page = get_page_by_path( 'home' );
		if ( ! $front_page ) {
			$front_id = wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => 'الرئيسية',
					'post_name'   => 'home',
				),
				true
			);
		} else {
			$front_id = $front_page->ID;
		}
		if ( ! is_wp_error( $front_id ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $front_id );
		}

		$category = term_exists( 'سيور التوقيت', 'product_cat' );
		if ( ! $category ) {
			$category = wp_insert_term( 'سيور التوقيت', 'product_cat', array( 'slug' => 'timing-belts' ) );
		}
		if ( ! is_wp_error( $category ) ) {
			$category_id = (int) ( is_array( $category ) ? $category['term_id'] : $category );
			$products = array(
				array( 'AR-SILENTSYNC', 'ContiTech SilentSync', 'silent-sync', 'ARAB_PRICE_SILENTSYNC', 'سير توقيت بأسنان مائلة مع بكرة مطابقة.' ),
				array( 'AR-GT4', 'Gates PowerGrip GT4', 'powergrip-gt4', 'ARAB_PRICE_GT4', 'سير توقيت مسنّن لتطبيقات نقل الحركة.' ),
				array( 'AR-POLYCHAIN', 'Gates Poly Chain GT Carbon', 'poly-chain', 'ARAB_PRICE_POLYCHAIN', 'سير توقيت صناعي من عائلة Poly Chain.' ),
			);
			foreach ( $products as $details ) {
				$product_id = wc_get_product_id_by_sku( $details[0] );
				if ( $product_id ) {
					continue;
				}
				$price = getenv( $details[3] );
				$has_price = is_string( $price ) && preg_match( '/^\d+(\.\d{1,2})?$/', $price );
				$product = new WC_Product_Simple();
				$product->set_name( $details[1] );
				$product->set_slug( $details[2] );
				$product->set_sku( $details[0] );
				$product->set_status( $has_price ? 'publish' : 'draft' );
				$product->set_catalog_visibility( 'visible' );
				$product->set_short_description( $details[4] );
				$product->set_description( $details[4] );
				if ( $has_price ) {
					$product->set_regular_price( $price );
				}
				$product->set_stock_status( 'instock' );
				$product->set_category_ids( array( $category_id ) );
				$product->save();
			}
		}

		$shipping_cost = getenv( 'ARAB_SHIPPING_COST' );
		if ( is_string( $shipping_cost ) && preg_match( '/^\d+(\.\d{1,2})?$/', $shipping_cost ) ) {
			$zone_id = 0;
			foreach ( WC_Shipping_Zones::get_zones() as $zone_data ) {
				if ( 'التوصيل داخل مصر' === $zone_data['zone_name'] ) {
					$zone_id = (int) $zone_data['id'];
					break;
				}
			}
			if ( ! $zone_id ) {
				$zone = new WC_Shipping_Zone();
				$zone->set_zone_name( 'التوصيل داخل مصر' );
				$zone->add_location( 'EG', 'country' );
				$zone->save();
				$zone_id = $zone->get_id();
			}
			$zone = new WC_Shipping_Zone( $zone_id );
			$instances = $zone->get_shipping_methods( true );
			if ( empty( $instances ) ) {
				$instance_id = $zone->add_shipping_method( 'flat_rate' );
				if ( $instance_id ) {
					update_option( 'woocommerce_flat_rate_' . $instance_id . '_settings', array( 'enabled' => 'yes', 'title' => 'توصيل', 'tax_status' => 'none', 'cost' => $shipping_cost ) );
				}
			}
		}

		if ( get_option( 'template' ) !== 'arab-industrial' ) {
			update_option( 'template', 'arab-industrial' );
			update_option( 'stylesheet', 'arab-industrial' );
		}
		update_option( 'WPLANG', 'ar' );
		update_option( 'arab_store_setup_version', '1' );
	},
	30
);
