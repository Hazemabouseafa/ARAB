<?php
/**
 * Plugin Name: ARAB Store Deployment Setup
 * Description: Activates WooCommerce and creates the initial store pages and products.
 */
defined( 'ABSPATH' ) || exit;

/**
 * Apply Arabic locale, Egypt store settings, and default Arabic page titles.
 */
function arab_store_apply_arabic_defaults() {
	update_option( 'WPLANG', 'ar' );

	$timezone = (string) get_option( 'timezone_string', '' );
	if ( '' === $timezone || 'UTC' === $timezone ) {
		update_option( 'timezone_string', 'Africa/Cairo' );
	}
	update_option( 'start_of_week', '6' );

	$blogname = trim( (string) get_option( 'blogname', '' ) );
	if ( '' === $blogname || in_array( $blogname, array( 'WordPress', 'My Blog' ), true ) ) {
		update_option( 'blogname', 'العربية للخدمات الصناعية' );
	}

	$tagline = trim( (string) get_option( 'blogdescription', '' ) );
	if ( '' === $tagline || 'Just another WordPress site' === $tagline ) {
		update_option( 'blogdescription', 'سيور توقيت ومكونات نقل حركة للمصانع' );
	}

	update_option( 'woocommerce_currency', 'EGP' );
	update_option( 'woocommerce_currency_pos', 'right_space' );
	update_option( 'woocommerce_default_country', 'EG' );
	update_option( 'woocommerce_allowed_countries', 'specific' );
	update_option( 'woocommerce_specific_allowed_countries', array( 'EG' ) );
	update_option( 'woocommerce_enable_guest_checkout', 'yes' );
	update_option( 'woocommerce_calc_taxes', 'no' );
	update_option( 'woocommerce_coming_soon', 'no' );
	update_option( 'woocommerce_thumbnail_cropping', 'uncropped' );

	$uncat = get_term_by( 'slug', 'uncategorized', 'product_cat' );
	if ( $uncat && 'Uncategorized' === $uncat->name ) {
		wp_update_term( $uncat->term_id, 'product_cat', array( 'name' => 'عام' ) );
	}

	$cod = get_option( 'woocommerce_cod_settings', array() );
	if ( ! is_array( $cod ) || empty( $cod['title'] ) || 'Cash on delivery' === $cod['title'] ) {
		update_option(
			'woocommerce_cod_settings',
			array(
				'enabled'            => 'yes',
				'title'              => 'الدفع عند الاستلام',
				'description'        => 'الدفع نقدًا عند استلام الطلب.',
				'instructions'       => '',
				'enable_for_methods' => array(),
				'enable_for_virtual' => 'yes',
			)
		);
	}

	$page_titles = array(
		'shop'      => array( 'المتجر', array( 'Shop' ) ),
		'cart'      => array( 'السلة', array( 'Cart' ) ),
		'checkout'  => array( 'إتمام الطلب', array( 'Checkout' ) ),
		'myaccount' => array( 'حسابي', array( 'My account', 'My Account' ) ),
	);
	foreach ( $page_titles as $key => $info ) {
		$page_id = wc_get_page_id( $key );
		if ( $page_id > 0 ) {
			$post = get_post( $page_id );
			if ( $post && in_array( $post->post_title, $info[1], true ) ) {
				wp_update_post(
					array(
						'ID'         => $page_id,
						'post_title' => $info[0],
					)
				);
			}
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
	if ( ! is_wp_error( $front_id ) && ( 'page' !== get_option( 'show_on_front' ) || ! (int) get_option( 'page_on_front' ) ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $front_id );
	}

	$template = (string) get_option( 'template', '' );
	if ( '' === $template || 0 === strpos( $template, 'twenty' ) ) {
		update_option( 'template', 'arab-industrial' );
		update_option( 'stylesheet', 'arab-industrial' );
	}

	foreach ( get_users( array( 'fields' => 'ID' ) ) as $user_id ) {
		$user_locale = get_user_meta( $user_id, 'locale', true );
		if ( in_array( $user_locale, array( 'en_US', 'en' ), true ) ) {
			delete_user_meta( $user_id, 'locale' );
		}
	}
}

add_action(
	'muplugins_loaded',
	static function () {
		if ( ! function_exists( 'is_blog_installed' ) || ! is_blog_installed() ) {
			return;
		}
		if ( '1' === get_option( 'arab_store_l10n_version' ) ) {
			return;
		}
		if ( 'ar' !== get_option( 'WPLANG' ) ) {
			update_option( 'WPLANG', 'ar' );
		}
		add_filter(
			'locale',
			static function ( $locale ) {
				return '1' === get_option( 'arab_store_l10n_version' ) ? $locale : 'ar';
			}
		);
	},
	0
);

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
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		if ( '1' !== get_option( 'arab_store_setup_version' ) ) {
			arab_store_apply_arabic_defaults();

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

			$category = term_exists( 'سيور التوقيت', 'product_cat' );
			if ( ! $category ) {
				$category = wp_insert_term( 'سيور التوقيت', 'product_cat', array( 'slug' => 'timing-belts' ) );
			}
			if ( ! is_wp_error( $category ) ) {
				$category_id = (int) ( is_array( $category ) ? $category['term_id'] : $category );
				$products    = array(
					array( 'AR-SILENTSYNC', 'ContiTech SilentSync', 'silent-sync', 'ARAB_PRICE_SILENTSYNC', 'سير توقيت بأسنان مائلة مع بكرة مطابقة.' ),
					array( 'AR-GT4', 'Gates PowerGrip GT4', 'powergrip-gt4', 'ARAB_PRICE_GT4', 'سير توقيت مسنّن لتطبيقات نقل الحركة.' ),
					array( 'AR-POLYCHAIN', 'Gates Poly Chain GT Carbon', 'poly-chain', 'ARAB_PRICE_POLYCHAIN', 'سير توقيت صناعي من عائلة Poly Chain.' ),
				);
				foreach ( $products as $details ) {
					$product_id = wc_get_product_id_by_sku( $details[0] );
					if ( $product_id ) {
						continue;
					}
					$product   = new WC_Product_Simple();
					$product->set_name( $details[1] );
					$product->set_slug( $details[2] );
					$product->set_sku( $details[0] );
					$product->set_status( 'publish' );
					$product->set_catalog_visibility( 'visible' );
					$product->set_short_description( $details[4] );
					$product->set_description( $details[4] );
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
				$zone      = new WC_Shipping_Zone( $zone_id );
				$instances = $zone->get_shipping_methods( true );
				if ( empty( $instances ) ) {
					$instance_id = $zone->add_shipping_method( 'flat_rate' );
					if ( $instance_id ) {
						update_option( 'woocommerce_flat_rate_' . $instance_id . '_settings', array( 'enabled' => 'yes', 'title' => 'توصيل', 'tax_status' => 'none', 'cost' => $shipping_cost ) );
					}
				}
			}

			update_option( 'arab_store_setup_version', '1' );
			update_option( 'arab_store_l10n_version', '1' );
		} elseif ( '1' !== get_option( 'arab_store_l10n_version' ) ) {
			arab_store_apply_arabic_defaults();
			if ( function_exists( 'switch_to_locale' ) && function_exists( 'get_locale' ) && 'ar' !== get_locale() ) {
				switch_to_locale( 'ar' );
			}
			update_option( 'arab_store_l10n_version', '1' );
		}
	},
	30
);

add_action(
	'init',
	static function () {
		if ( ! class_exists( 'WooCommerce' ) || '1' === get_option( 'arab_product_copy_version' ) ) {
			return;
		}

		$descriptions = array(
			'AR-SILENTSYNC' => array(
				'سير توقيت بأسنان مائلة لنقل الحركة المتزامنة. طابق كود السير وطوله وعرضه قبل الطلب.',
				'<h2>عن المنتج</h2><p>سير توقيت ContiTech SilentSync بأسنان مائلة، مخصص لأنظمة نقل الحركة المتزامنة.</p><h2>اختيار المقاس</h2><p>تتوفر السيور بأكواد وأطوال وعروض مختلفة. راجع الكود المطبوع على السير القديم، وأرسل صورة له للتأكد من المقاس المناسب قبل الطلب.</p>',
			),
			'AR-GT4' => array(
				'سير توقيت مسنّن من Gates لأنظمة نقل الحركة الصناعية. المقاسات تختلف حسب كود السير.',
				'<h2>عن المنتج</h2><p>سير توقيت Gates PowerGrip GT4 للاستخدام في أنظمة نقل الحركة. تتوفر منه مقاسات متعددة.</p><h2>اختيار المقاس</h2><p>طابق كود السير وعدد الأسنان والطول والعرض مع القطعة المطلوبة. أرسل صورة العلامات المطبوعة أو الكود قبل الطلب للتأكد من التوافق.</p>',
			),
			'AR-POLYCHAIN' => array(
				'سير توقيت صناعي من عائلة Gates Poly Chain GT Carbon. اختر المقاس حسب كود السير الأصلي.',
				'<h2>عن المنتج</h2><p>سير توقيت صناعي من عائلة Gates Poly Chain GT Carbon. يختلف المقاس ورقم الجزء حسب التطبيق.</p><h2>اختيار المقاس</h2><p>راجع رقم الجزء وكود السير الأصلي، ولا تعتمد على الاسم التجاري وحده. أرسل الكود أو صورة السير مع المقاس المطلوب للتأكد من التوافق والتوفر.</p>',
			),
		);
		foreach ( $descriptions as $sku => $copy ) {
			$product_id = wc_get_product_id_by_sku( $sku );
			$product    = $product_id ? wc_get_product( $product_id ) : false;
			if ( ! $product ) {
				continue;
			}
			$product->set_short_description( $copy[0] );
			$product->set_description( $copy[1] );
			$product->save();
		}
		update_option( 'arab_product_copy_version', '1' );
	},
	31
);

add_action(
	'init',
	static function () {
		if ( ! class_exists( 'WooCommerce' ) || '1' === get_option( 'arab_store_whatsapp_catalog_version' ) ) {
			return;
		}

		$front_page = get_page_by_path( 'home' );
		if ( $front_page && ( 'page' !== get_option( 'show_on_front' ) || ! (int) get_option( 'page_on_front' ) ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $front_page->ID );
		}

		foreach ( array( 'AR-SILENTSYNC', 'AR-GT4', 'AR-POLYCHAIN' ) as $sku ) {
			$product_id = wc_get_product_id_by_sku( $sku );
			$product    = $product_id ? wc_get_product( $product_id ) : false;
			if ( ! $product ) {
				continue;
			}
			if ( 'draft' === $product->get_status() ) {
				$product->set_status( 'publish' );
				$product->save();
			}
		}

		update_option( 'woocommerce_thumbnail_cropping', 'uncropped' );
		$uncat = get_term_by( 'slug', 'uncategorized', 'product_cat' );
		if ( $uncat && 'Uncategorized' === $uncat->name ) {
			wp_update_term( $uncat->term_id, 'product_cat', array( 'name' => 'عام' ) );
		}

		update_option( 'arab_store_whatsapp_catalog_version', '1' );
	},
	32
);
