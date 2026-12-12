<?php
/**
 * Theme setup, unified admin settings integration, WhatsApp catalog mode, and starter media.
 */
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/inc/theme-settings.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 74,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-lightbox' );

	register_nav_menus(
		array(
			'primary' => 'القائمة الرئيسية في الهيدر',
			'footer'  => 'قائمة روابط الفوتر',
		)
	);
} );

/**
 * Return digits-only WhatsApp number configured for the store.
 */
function arab_get_whatsapp_number() {
	$digits = preg_replace( '/\D+/', '', arab_get_home_option( 'whatsapp_number', '201001690935' ) );
	return '' !== $digits ? $digits : '201001690935';
}

/**
 * Build a direct WhatsApp purchase link for a WooCommerce product or product title.
 */
function arab_get_whatsapp_buy_url( $product_or_name, $sku = '', $permalink = '' ) {
	if ( $product_or_name instanceof WC_Product ) {
		$name      = $product_or_name->get_name();
		$sku       = $product_or_name->get_sku();
		$permalink = $product_or_name->get_permalink();
	} else {
		$name = (string) $product_or_name;
	}

	$prefix  = arab_get_home_option( 'whatsapp_message_prefix', 'أهلاً، أرغب في شراء:' );
	$message = trim( $prefix ) . ' ' . $name;
	if ( '' !== (string) $sku ) {
		$message .= ' (كود: ' . $sku . ')';
	}
	if ( '' !== (string) $permalink ) {
		$message .= "\n" . $permalink;
	}

	return 'https://wa.me/' . arab_get_whatsapp_number() . '?text=' . rawurlencode( $message );
}

add_filter( 'wp_get_attachment_url', 'arab_normalize_local_url', 20 );
add_filter( 'wp_calculate_image_srcset', static function ( $sources ) {
	if ( is_array( $sources ) ) {
		foreach ( $sources as &$source ) {
			if ( isset( $source['url'] ) ) {
				$source['url'] = arab_normalize_local_url( $source['url'] );
			}
		}
	}
	return $sources;
}, 20 );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'arab-fonts', arab_get_selected_google_font_url(), array(), null );

	$deps = array_values(
		array_filter(
			array( 'woocommerce-layout', 'woocommerce-smallscreen', 'woocommerce-general' ),
			static function ( $handle ) {
				return wp_style_is( $handle, 'registered' );
			}
		)
	);
	wp_enqueue_style( 'arab-industrial', get_stylesheet_uri(), $deps, '1.9.0' );
	wp_add_inline_style( 'arab-industrial', arab_get_dynamic_theme_css() );

	if ( ! is_front_page() ) {
		return;
	}
	wp_enqueue_script( 'arab-gsap', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js', array(), '3.13.0', true );
	wp_enqueue_script( 'arab-scrolltrigger', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js', array( 'arab-gsap' ), '3.13.0', true );
	wp_enqueue_script( 'arab-lenis', 'https://cdn.jsdelivr.net/npm/lenis@1.3.11/dist/lenis.min.js', array(), '1.3.11', true );
	wp_enqueue_script( 'arab-site', get_theme_file_uri( 'assets/site.js' ), array( 'arab-scrolltrigger', 'arab-lenis' ), '1.9.0', true );
	foreach ( array( 'arab-gsap', 'arab-scrolltrigger', 'arab-lenis', 'arab-site' ) as $handle ) {
		wp_script_add_data( $handle, 'strategy', 'defer' );
	}
}, 99 );

// Remove prices, sale badges, and Add to Cart; replace with direct WhatsApp Buy buttons.
add_filter( 'woocommerce_get_price_html', '__return_empty_string', 99 );
add_filter( 'woocommerce_variable_price_html', '__return_empty_string', 99 );
add_filter( 'woocommerce_cart_item_price', '__return_empty_string', 99 );
add_filter( 'woocommerce_cart_item_subtotal', '__return_empty_string', 99 );

add_filter( 'woocommerce_catalog_orderby', function ( $options ) {
	unset( $options['price'], $options['price-desc'] );
	return $options;
} );
add_filter( 'woocommerce_default_catalog_orderby_options', function ( $options ) {
	unset( $options['price'], $options['price-desc'] );
	return $options;
} );

add_action( 'init', function () {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
	remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
	remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
}, 20 );

function arab_render_loop_whatsapp_buy_button() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$url   = arab_get_whatsapp_buy_url( $product );
	$label = arab_get_home_option( 'buy_button_label', 'شراء ↗' );
	echo '<a class="button arab-whatsapp-buy" href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( 'شراء ' . $product->get_name() . ' عبر واتساب' ) . '">' . esc_html( $label ) . '</a>';
}
add_action( 'woocommerce_after_shop_loop_item', 'arab_render_loop_whatsapp_buy_button', 10 );

function arab_render_single_whatsapp_buy_button() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$url   = arab_get_whatsapp_buy_url( $product );
	$label = arab_get_home_option( 'single_buy_button_label', 'شراء عبر واتساب ↗' );
	$note  = arab_get_home_option( 'single_buy_note', 'سيتم تحويلك مباشرة إلى واتساب لتأكيد المقاس والكمية.' );
	echo '<div class="arab-buy-box"><a class="button primary arab-whatsapp-buy-main" href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $label ) . '</a>';
	if ( '' !== trim( $note ) ) {
		echo '<p class="arab-buy-note">' . esc_html( $note ) . '</p>';
	}
	echo '</div>';
}
add_action( 'woocommerce_single_product_summary', 'arab_render_single_whatsapp_buy_button', 30 );

add_filter( 'single_product_archive_thumbnail_size', static function () {
	return 'medium_large';
} );

add_filter( 'woocommerce_gallery_image_size', static function () {
	return 'large';
} );

add_filter( 'woocommerce_product_related_products_heading', static function ( $heading ) {
	$custom = arab_get_home_option( 'related_products_title', 'منتجات ذات صلة' );
	return '' !== trim( $custom ) ? $custom : $heading;
} );

add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
	$count = max( 1, min( 12, absint( arab_get_home_option( 'related_products_count', '3' ) ) ) );
	$cols  = max( 2, min( 4, absint( arab_get_home_option( 'grid_columns', '3' ) ) ) );
	$args['posts_per_page'] = $count;
	$args['columns']        = $cols;
	return $args;
} );

// Provide bundled photography for the three starter SKUs until the store assigns media.
function arab_starter_photo_id( $product ) {
	if ( ! $product instanceof WC_Product || ! $product->is_type( 'simple' ) || $product->get_image_id() ) {
		return '';
	}
	$assets = array(
		'AR-SILENTSYNC' => 'silent',
		'AR-GT4'        => 'gt4',
		'AR-POLYCHAIN'  => 'poly',
	);
	return $assets[ $product->get_sku() ] ?? '';
}

function arab_starter_photo_markup( $product, $asset, $full ) {
	$card_url      = get_theme_file_uri( "assets/{$asset}-card.webp" );
	$full_url      = get_theme_file_uri( "assets/{$asset}-full.webp" );
	$full_url_attr = esc_url( $full_url );
	$alt           = esc_attr( $product->get_name() );
	if ( $full ) {
		$caption = arab_get_home_option( 'zoom_caption_text', 'اضغط لعرض الصورة بالحجم الكامل' );
		$markup  = '<div class="woocommerce-product-gallery__image buy-photo"><a href="' . $full_url_attr . '"><img src="' . $full_url_attr
			. '" srcset="' . esc_url( $card_url ) . ' 600w, ' . $full_url_attr
			. ' 1440w" sizes="(max-width: 768px) 100vw, 50vw" width="1440" height="960" alt="' . $alt . '"></a>';
		if ( '' !== trim( $caption ) ) {
			$markup .= '<p class="buy-photo-caption">' . esc_html( $caption ) . '</p>';
		}
		return $markup . '</div>';
	}
	return '<img src="' . esc_url( $card_url ) . '" width="600" height="400" loading="lazy" decoding="async" alt="' . $alt . '">';
}

add_filter( 'woocommerce_product_get_image', function ( $html, $product ) {
	$asset = arab_starter_photo_id( $product );
	return $asset ? arab_starter_photo_markup( $product, $asset, false ) : $html;
}, 10, 2 );

add_filter( 'woocommerce_single_product_image_thumbnail_html', function ( $html, $attachment_id ) {
	global $product;
	if ( $attachment_id || ! is_product() ) {
		return $html;
	}
	$asset = arab_starter_photo_id( $product );
	return $asset ? arab_starter_photo_markup( $product, $asset, true ) : $html;
}, 10, 2 );
