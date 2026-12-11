<?php
/**
 * Theme setup, editable homepage fields, WhatsApp catalog mode, and starter media.
 */
defined( 'ABSPATH' ) || exit;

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
} );

/**
 * Editable home page field definitions (shared across admin meta box and frontend).
 */
function arab_home_field_definitions() {
	return array(
		'show_hero'          => array( 'label' => 'إظهار قسم الواجهة الرئيسية (Hero)', 'type' => 'checkbox', 'default' => '1' ),
		'hero_eyebrow'       => array( 'label' => 'الشارة العلوية في الواجهة', 'type' => 'text', 'default' => 'العربية للخدمات الصناعية' ),
		'hero_title_1'       => array( 'label' => 'عنوان الواجهة (السطر الأول)', 'type' => 'text', 'default' => 'سيور صناعية' ),
		'hero_title_2'       => array( 'label' => 'عنوان الواجهة (السطر المميز)', 'type' => 'text', 'default' => 'لخطوط الإنتاج' ),
		'hero_intro'         => array( 'label' => 'النص التمهيدي في الواجهة', 'type' => 'textarea', 'default' => 'سيور توقيت ومكونات نقل حركة للمصانع.' ),
		'hero_cta_primary'   => array( 'label' => 'نص زر التصفح الأساسي', 'type' => 'text', 'default' => 'تصفح المنتجات' ),
		'hero_cta_secondary' => array( 'label' => 'نص زر واتساب في الواجهة', 'type' => 'text', 'default' => 'تواصل عبر واتساب' ),
		'show_strip'         => array( 'label' => 'إظهار الشريط المتحرك', 'type' => 'checkbox', 'default' => '1' ),
		'strip_items'        => array( 'label' => 'عناصر الشريط المتحرك (افصل بينها بـ |)', 'type' => 'text', 'default' => 'سيور التوقيت | سيور نقل الحركة | بكرات السيور' ),
		'catalog_title'      => array( 'label' => 'عنوان قسم المنتجات', 'type' => 'text', 'default' => 'تصفح المنتجات' ),
		'catalog_subtitle'   => array( 'label' => 'وصف قسم المنتجات', 'type' => 'text', 'default' => 'اختر المنتج واضغط شراء للتواصل المباشر عبر واتساب.' ),
		'show_contact'       => array( 'label' => 'إظهار قسم التواصل السفلي', 'type' => 'checkbox', 'default' => '1' ),
		'contact_eyebrow'    => array( 'label' => 'شارة قسم التواصل', 'type' => 'text', 'default' => 'تواصل معنا' ),
		'contact_title'      => array( 'label' => 'عنوان قسم التواصل', 'type' => 'text', 'default' => 'بتدور على مقاس معيّن؟' ),
		'contact_text'       => array( 'label' => 'وصف قسم التواصل', 'type' => 'textarea', 'default' => 'ابعت كود المنتج أو صورة السير، مع المقاس والكمية المطلوبة.' ),
		'company_name'       => array( 'label' => 'اسم الشركة (الهيدر والفوتر)', 'type' => 'text', 'default' => 'العربية للخدمات الصناعية' ),
		'address'            => array( 'label' => 'العنوان (الشريط العلوي والفوتر)', 'type' => 'text', 'default' => 'الصفا مول، الأردنية، مدينة العاشر من رمضان' ),
		'phone_display'      => array( 'label' => 'رقم الهاتف المعروض', 'type' => 'text', 'default' => '01001690935' ),
		'whatsapp_number'    => array( 'label' => 'رقم الواتساب بصيغة دولية (بدون +)', 'type' => 'text', 'default' => '201001690935' ),
	);
}

/**
 * Resolve the configured front page ID (or fallback to the 'home' page slug).
 */
function arab_get_front_page_id() {
	$front_id = (int) get_option( 'page_on_front', 0 );
	if ( $front_id > 0 && 'page' === get_post_type( $front_id ) ) {
		return $front_id;
	}
	$home_page = get_page_by_path( 'home' );
	return $home_page ? (int) $home_page->ID : 0;
}

/**
 * Read a home page editable field with default fallback.
 */
function arab_get_home_option( $key, $fallback = null ) {
	$defs    = arab_home_field_definitions();
	$def     = $defs[ $key ] ?? array( 'type' => 'text', 'default' => '' );
	$default = null !== $fallback ? $fallback : $def['default'];
	$page_id = arab_get_front_page_id();

	if ( $page_id <= 0 || ! metadata_exists( 'post', $page_id, '_arab_' . $key ) ) {
		return 'checkbox' === $def['type'] ? ( '1' === (string) $default ) : (string) $default;
	}

	$value = get_post_meta( $page_id, '_arab_' . $key, true );
	if ( 'checkbox' === $def['type'] ) {
		return '1' === (string) $value;
	}
	return '' !== trim( (string) $value ) ? (string) $value : (string) $default;
}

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

	$message = 'أهلاً، أرغب في شراء: ' . $name;
	if ( '' !== (string) $sku ) {
		$message .= ' (كود: ' . $sku . ')';
	}
	if ( '' !== (string) $permalink ) {
		$message .= "\n" . $permalink;
	}

	return 'https://wa.me/' . arab_get_whatsapp_number() . '?text=' . rawurlencode( $message );
}

add_action( 'add_meta_boxes_page', function ( $post ) {
	$front_id = arab_get_front_page_id();
	if ( (int) $post->ID !== $front_id && 'home' !== $post->post_name ) {
		return;
	}

	add_meta_box(
		'arab_home_sections',
		'محتوى وأقسام الصفحة الرئيسية',
		function ( $current_post ) {
			wp_nonce_field( 'arab_save_home_fields', 'arab_home_fields_nonce' );
			echo '<p class="description">عدّل نصوص الواجهة والشريط وقسم التواصل وبيانات الواتساب هنا ثم اضغط تحديث. يمكنك أيضًا إضافة أي نصوص أو صور في محرر الصفحة بالأعلى لتظهر في الصفحة الرئيسية.</p>';
			echo '<table class="form-table" role="presentation"><tbody>';
			foreach ( arab_home_field_definitions() as $key => $field ) {
				$meta_exists = metadata_exists( 'post', $current_post->ID, '_arab_' . $key );
				$val         = $meta_exists ? get_post_meta( $current_post->ID, '_arab_' . $key, true ) : $field['default'];
				$input_id    = 'arab_field_' . $key;
				echo '<tr><th scope="row"><label for="' . esc_attr( $input_id ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';
				if ( 'checkbox' === $field['type'] ) {
					echo '<input type="checkbox" id="' . esc_attr( $input_id ) . '" name="arab_home[' . esc_attr( $key ) . ']" value="1"' . checked( '1', (string) $val, false ) . '>';
				} elseif ( 'textarea' === $field['type'] ) {
					echo '<textarea class="large-text" rows="2" id="' . esc_attr( $input_id ) . '" name="arab_home[' . esc_attr( $key ) . ']">' . esc_textarea( (string) $val ) . '</textarea>';
				} else {
					echo '<input type="text" class="regular-text" id="' . esc_attr( $input_id ) . '" name="arab_home[' . esc_attr( $key ) . ']" value="' . esc_attr( (string) $val ) . '">';
				}
				echo '</td></tr>';
			}
			echo '</tbody></table>';
		},
		'page',
		'normal',
		'high'
	);
} );

add_action( 'save_post_page', function ( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( empty( $_POST['arab_home_fields_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['arab_home_fields_nonce'] ) ), 'arab_save_home_fields' ) ) {
		return;
	}

	$posted = isset( $_POST['arab_home'] ) && is_array( $_POST['arab_home'] ) ? wp_unslash( $_POST['arab_home'] ) : array();
	foreach ( arab_home_field_definitions() as $key => $field ) {
		if ( 'checkbox' === $field['type'] ) {
			update_post_meta( $post_id, '_arab_' . $key, isset( $posted[ $key ] ) ? '1' : '0' );
			continue;
		}
		if ( ! array_key_exists( $key, $posted ) ) {
			continue;
		}
		$clean = 'textarea' === $field['type']
			? sanitize_textarea_field( (string) $posted[ $key ] )
			: sanitize_text_field( (string) $posted[ $key ] );
		update_post_meta( $post_id, '_arab_' . $key, $clean );
	}
} );

add_action( 'wp_enqueue_scripts', function () {
	$deps = array_values(
		array_filter(
			array( 'woocommerce-layout', 'woocommerce-smallscreen', 'woocommerce-general' ),
			static function ( $handle ) {
				return wp_style_is( $handle, 'registered' );
			}
		)
	);
	wp_enqueue_style( 'arab-industrial', get_stylesheet_uri(), $deps, '1.8.1' );
	if ( ! is_front_page() ) {
		return;
	}
	wp_enqueue_script( 'arab-gsap', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js', array(), '3.13.0', true );
	wp_enqueue_script( 'arab-scrolltrigger', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js', array( 'arab-gsap' ), '3.13.0', true );
	wp_enqueue_script( 'arab-lenis', 'https://cdn.jsdelivr.net/npm/lenis@1.3.11/dist/lenis.min.js', array(), '1.3.11', true );
	wp_enqueue_script( 'arab-site', get_theme_file_uri( 'assets/site.js' ), array( 'arab-scrolltrigger', 'arab-lenis' ), '1.8.1', true );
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
	$url = arab_get_whatsapp_buy_url( $product );
	echo '<a class="button arab-whatsapp-buy" href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( 'شراء ' . $product->get_name() . ' عبر واتساب' ) . '">شراء ↗</a>';
}
add_action( 'woocommerce_after_shop_loop_item', 'arab_render_loop_whatsapp_buy_button', 10 );

function arab_render_single_whatsapp_buy_button() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$url = arab_get_whatsapp_buy_url( $product );
	echo '<div class="arab-buy-box"><a class="button primary arab-whatsapp-buy-main" href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">شراء عبر واتساب ↗</a><p class="arab-buy-note">سيتم تحويلك مباشرة إلى واتساب لتأكيد المقاس والكمية.</p></div>';
}
add_action( 'woocommerce_single_product_summary', 'arab_render_single_whatsapp_buy_button', 30 );

add_filter( 'single_product_archive_thumbnail_size', static function () {
	return 'medium_large';
} );

add_filter( 'woocommerce_gallery_image_size', static function () {
	return 'large';
} );

add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
	$args['posts_per_page'] = 3;
	$args['columns']        = 3;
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
		return '<div class="woocommerce-product-gallery__image buy-photo"><a href="' . $full_url_attr . '"><img src="' . $full_url_attr
			. '" srcset="' . esc_url( $card_url ) . ' 600w, ' . $full_url_attr
			. ' 1440w" sizes="(max-width: 768px) 100vw, 50vw" width="1440" height="960" alt="' . $alt
			. '"></a><p class="buy-photo-caption">اضغط لعرض الصورة بالحجم الكامل</p></div>';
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
