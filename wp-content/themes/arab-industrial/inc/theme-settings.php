<?php
/**
 * Unified Theme Settings: Admin Dashboard page, WordPress Customizer,
 * Home Page meta box sync, and dynamic CSS variables.
 */
defined( 'ABSPATH' ) || exit;

/**
 * Available Arabic font stacks selectable from WordPress Admin.
 */
function arab_theme_font_choices() {
	return array(
		'Alexandria'           => array(
			'label' => 'Alexandria (الافتراضي)',
			'stack' => '"Alexandria","Segoe UI",Tahoma,Arial,sans-serif',
			'url'   => 'Alexandria:wght@400..800',
		),
		'Cairo'                => array(
			'label' => 'Cairo (القاهرة)',
			'stack' => '"Cairo","Segoe UI",Tahoma,Arial,sans-serif',
			'url'   => 'Cairo:wght@400..800',
		),
		'Tajawal'              => array(
			'label' => 'Tajawal (تجوال)',
			'stack' => '"Tajawal","Segoe UI",Tahoma,Arial,sans-serif',
			'url'   => 'Tajawal:wght@400;500;700;800',
		),
		'IBM Plex Sans Arabic' => array(
			'label' => 'IBM Plex Sans Arabic',
			'stack' => '"IBM Plex Sans Arabic","Segoe UI",Tahoma,Arial,sans-serif',
			'url'   => 'IBM+Plex+Sans+Arabic:wght@400;500;600;700',
		),
	);
}

/**
 * Single source of truth for all editable theme settings and texts.
 */
function arab_theme_schema() {
	$fonts = array();
	foreach ( arab_theme_font_choices() as $key => $info ) {
		$fonts[ $key ] = $info['label'];
	}

	return array(
		// Visual Theme & Layout.
		'logo_url'                 => array( 'section' => 'appearance', 'label' => 'رابط/صورة الشعار (Logo)', 'type' => 'image', 'default' => '' ),
		'hero_image_url'           => array( 'section' => 'appearance', 'label' => 'صورة قسم البداية (Hero)', 'type' => 'image', 'default' => '' ),
		'color_night'              => array( 'section' => 'appearance', 'label' => 'اللون الأساسي الداكن (الهيدر والواجهة والفوتر)', 'type' => 'color', 'default' => '#10151c' ),
		'color_gold'               => array( 'section' => 'appearance', 'label' => 'اللون المميز / الذهبي (الأزرار والعناوين المميزة)', 'type' => 'color', 'default' => '#ffc464' ),
		'color_cream'              => array( 'section' => 'appearance', 'label' => 'لون خلفية الموقع', 'type' => 'color', 'default' => '#f4f3ef' ),
		'color_ink'                => array( 'section' => 'appearance', 'label' => 'لون النصوص والعناوين الرئيسية', 'type' => 'color', 'default' => '#10141b' ),
		'color_muted'              => array( 'section' => 'appearance', 'label' => 'لون النصوص الثانوية', 'type' => 'color', 'default' => '#555e6c' ),
		'color_line'               => array( 'section' => 'appearance', 'label' => 'لون الحدود والفواصل', 'type' => 'color', 'default' => '#dcdedc' ),
		'font_family'              => array( 'section' => 'appearance', 'label' => 'خط الموقع العربي', 'type' => 'select', 'default' => 'Alexandria', 'choices' => $fonts ),
		'grid_columns'             => array( 'section' => 'appearance', 'label' => 'عدد أعمدة المنتجات على الكمبيوتر', 'type' => 'select', 'default' => '3', 'choices' => array( '2' => 'عمودان (2)', '3' => '3 أعمدة (الافتراضي)', '4' => '4 أعمدة' ) ),
		'media_ratio'              => array( 'section' => 'appearance', 'label' => 'نسبة مقاس صور المنتجات', 'type' => 'select', 'default' => '3 / 2', 'choices' => array( '3 / 2' => 'أفقي 3:2 (الافتراضي)', '4 / 3' => 'متوازن 4:3', '1 / 1' => 'مربع 1:1' ) ),
		'card_radius'              => array( 'section' => 'appearance', 'label' => 'استدارة زوايا البطاقات (بالبكسل)', 'type' => 'number', 'default' => '10', 'min' => 0, 'max' => 24 ),
		'container_width'          => array( 'section' => 'appearance', 'label' => 'أقصى عرض للمحتوى (بالبكسل)', 'type' => 'number', 'default' => '1240', 'min' => 960, 'max' => 1600 ),

		// Header, Navigation & Footer.
		'show_top_bar'             => array( 'section' => 'header_footer', 'label' => 'إظهار الشريط العلوي (العنوان والهاتف)', 'type' => 'checkbox', 'default' => '1' ),
		'company_name'             => array( 'section' => 'header_footer', 'label' => 'اسم الشركة (الهيدر والفوتر)', 'type' => 'text', 'default' => 'العربية للخدمات الصناعية' ),
		'address'                  => array( 'section' => 'header_footer', 'label' => 'العنوان (الشريط العلوي والفوتر)', 'type' => 'text', 'default' => 'الصفا مول، الأردنية، مدينة العاشر من رمضان' ),
		'phone_display'            => array( 'section' => 'header_footer', 'label' => 'رقم الهاتف المعروض', 'type' => 'text', 'default' => '01001690935' ),
		'nav_home_label'           => array( 'section' => 'header_footer', 'label' => 'نص رابط الرئيسية في القائمة', 'type' => 'text', 'default' => 'الرئيسية' ),
		'nav_catalog_label'        => array( 'section' => 'header_footer', 'label' => 'نص رابط المنتجات في القائمة', 'type' => 'text', 'default' => 'المنتجات' ),
		'nav_contact_label'        => array( 'section' => 'header_footer', 'label' => 'نص رابط تواصل معنا في القائمة', 'type' => 'text', 'default' => 'تواصل معنا' ),
		'nav_whatsapp_label'       => array( 'section' => 'header_footer', 'label' => 'نص زر الواتساب في الهيدر', 'type' => 'text', 'default' => 'واتساب ↗' ),
		'footer_note'              => array( 'section' => 'header_footer', 'label' => 'نص إضافي في الفوتر (اختياري)', 'type' => 'text', 'default' => '' ),

		// Hero & Strip.
		'show_hero'                => array( 'section' => 'hero', 'label' => 'إظهار قسم الواجهة الرئيسية (Hero)', 'type' => 'checkbox', 'default' => '1', 'home_meta' => true ),
		'hero_eyebrow'             => array( 'section' => 'hero', 'label' => 'الشارة العلوية في الواجهة', 'type' => 'text', 'default' => 'العربية للخدمات الصناعية', 'home_meta' => true ),
		'hero_title_1'             => array( 'section' => 'hero', 'label' => 'عنوان الواجهة (السطر الأول)', 'type' => 'text', 'default' => 'سيور صناعية', 'home_meta' => true ),
		'hero_title_2'             => array( 'section' => 'hero', 'label' => 'عنوان الواجهة (السطر المميز)', 'type' => 'text', 'default' => 'لخطوط الإنتاج', 'home_meta' => true ),
		'hero_intro'               => array( 'section' => 'hero', 'label' => 'النص التمهيدي في الواجهة', 'type' => 'textarea', 'default' => 'سيور توقيت ومكونات نقل حركة للمصانع.', 'home_meta' => true ),
		'hero_cta_primary'         => array( 'section' => 'hero', 'label' => 'نص زر التصفح الأساسي', 'type' => 'text', 'default' => 'تصفح المنتجات', 'home_meta' => true ),
		'hero_cta_secondary'       => array( 'section' => 'hero', 'label' => 'نص زر واتساب في الواجهة', 'type' => 'text', 'default' => 'تواصل عبر واتساب', 'home_meta' => true ),
		'show_strip'               => array( 'section' => 'hero', 'label' => 'إظهار الشريط المتحرك', 'type' => 'checkbox', 'default' => '1', 'home_meta' => true ),
		'strip_items'              => array( 'section' => 'hero', 'label' => 'عناصر الشريط المتحرك (افصل بينها بـ |)', 'type' => 'text', 'default' => 'سيور التوقيت | سيور نقل الحركة | بكرات السيور', 'home_meta' => true ),

		// Catalog, WooCommerce & WhatsApp.
		'whatsapp_number'          => array( 'section' => 'catalog', 'label' => 'رقم الواتساب بصيغة دولية (بدون +)', 'type' => 'text', 'default' => '201001690935', 'home_meta' => true ),
		'whatsapp_message_prefix'  => array( 'section' => 'catalog', 'label' => 'بادئة رسالة الشراء على واتساب', 'type' => 'text', 'default' => 'أهلاً، أرغب في شراء:' ),
		'catalog_eyebrow'          => array( 'section' => 'catalog', 'label' => 'شارة قسم المنتجات', 'type' => 'text', 'default' => 'الكتالوج' ),
		'catalog_title'            => array( 'section' => 'catalog', 'label' => 'عنوان قسم المنتجات', 'type' => 'text', 'default' => 'تصفح المنتجات', 'home_meta' => true ),
		'catalog_subtitle'         => array( 'section' => 'catalog', 'label' => 'وصف قسم المنتجات', 'type' => 'text', 'default' => 'اختر المنتج واضغط شراء للتواصل المباشر عبر واتساب.', 'home_meta' => true ),
		'catalog_limit'            => array( 'section' => 'catalog', 'label' => 'عدد المنتجات في الصفحة الرئيسية', 'type' => 'number', 'default' => '24', 'min' => 3, 'max' => 60 ),
		'buy_button_label'         => array( 'section' => 'catalog', 'label' => 'نص زر الشراء في البطاقات', 'type' => 'text', 'default' => 'شراء ↗' ),
		'details_button_label'     => array( 'section' => 'catalog', 'label' => 'نص زر تفاصيل المنتج في البطاقات', 'type' => 'text', 'default' => 'التفاصيل ↖' ),
		'single_buy_button_label'  => array( 'section' => 'catalog', 'label' => 'نص زر الشراء داخل صفحة المنتج', 'type' => 'text', 'default' => 'شراء عبر واتساب ↗' ),
		'single_buy_note'          => array( 'section' => 'catalog', 'label' => 'النص التوضيحي أسفل زر الشراء في صفحة المنتج', 'type' => 'text', 'default' => 'سيتم تحويلك مباشرة إلى واتساب لتأكيد المقاس والكمية.' ),
		'zoom_caption_text'        => array( 'section' => 'catalog', 'label' => 'النص أسفل صورة المنتج الرئيسية', 'type' => 'text', 'default' => 'اضغط لعرض الصورة بالحجم الكامل' ),
		'shop_link_label'          => array( 'section' => 'catalog', 'label' => 'نص رابط عرض كل منتجات المتجر', 'type' => 'text', 'default' => 'عرض كل منتجات المتجر ↖' ),
		'empty_catalog_text'       => array( 'section' => 'catalog', 'label' => 'نص عدم توفر منتجات منشورة', 'type' => 'text', 'default' => 'المنتجات قيد التجهيز. تواصل معنا لمعرفة المقاسات المتاحة.' ),
		'empty_catalog_cta'        => array( 'section' => 'catalog', 'label' => 'نص زر التواصل عند عدم توفر منتجات', 'type' => 'text', 'default' => 'تواصل معنا على واتساب' ),
		'related_products_title'   => array( 'section' => 'catalog', 'label' => 'عنوان قسم المنتجات ذات الصلة', 'type' => 'text', 'default' => 'منتجات ذات صلة' ),
		'related_products_count'   => array( 'section' => 'catalog', 'label' => 'عدد المنتجات ذات الصلة المعروضة', 'type' => 'number', 'default' => '3', 'min' => 1, 'max' => 12 ),

		// Contact CTA & 404 / Fallback.
		'show_contact'             => array( 'section' => 'contact', 'label' => 'إظهار قسم التواصل السفلي', 'type' => 'checkbox', 'default' => '1', 'home_meta' => true ),
		'contact_eyebrow'          => array( 'section' => 'contact', 'label' => 'شارة قسم التواصل', 'type' => 'text', 'default' => 'تواصل معنا', 'home_meta' => true ),
		'contact_title'            => array( 'section' => 'contact', 'label' => 'عنوان قسم التواصل', 'type' => 'text', 'default' => 'بتدور على مقاس معيّن؟', 'home_meta' => true ),
		'contact_text'             => array( 'section' => 'contact', 'label' => 'وصف قسم التواصل', 'type' => 'textarea', 'default' => 'ابعت كود المنتج أو صورة السير، مع المقاس والكمية المطلوبة.', 'home_meta' => true ),
		'contact_cta_label'        => array( 'section' => 'contact', 'label' => 'نص زر الواتساب في قسم التواصل', 'type' => 'text', 'default' => 'راسلنا على واتساب ↗' ),
		'not_found_title'          => array( 'section' => 'contact', 'label' => 'عنوان صفحة غير متاحة (404)', 'type' => 'text', 'default' => 'الصفحة غير متاحة' ),
		'not_found_link_label'     => array( 'section' => 'contact', 'label' => 'نص رابط العودة للرئيسية (404)', 'type' => 'text', 'default' => 'العودة للرئيسية' ),
	);
}

/**
 * Section headings for Admin Settings and WordPress Customizer.
 */
function arab_theme_sections() {
	return array(
		'appearance'    => 'المظهر والألوان والخطوط',
		'header_footer' => 'الهيدر والقائمة والفوتر',
		'hero'          => 'نصوص الواجهة الرئيسية والشريط',
		'catalog'       => 'نصوص الكتالوج والأزرار والواتساب',
		'contact'       => 'قسم التواصل السفلي والرسائل',
	);
}

/**
 * Backward-compatible list of homepage editable fields.
 */
function arab_home_field_definitions() {
	$fields = array();
	foreach ( arab_theme_schema() as $key => $def ) {
		if ( ! empty( $def['home_meta'] ) || in_array( $key, array( 'company_name', 'address', 'phone_display' ), true ) ) {
			$fields[ $key ] = $def;
		}
	}
	return $fields;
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
 * Read all saved theme settings, migrating legacy _arab_* post meta once if present.
 */
function arab_get_all_theme_settings() {
	$saved = get_option( 'arab_theme_settings', null );
	if ( is_array( $saved ) ) {
		return $saved;
	}

	$migrated = array();
	$page_id  = arab_get_front_page_id();
	if ( $page_id > 0 ) {
		foreach ( arab_theme_schema() as $key => $def ) {
			if ( metadata_exists( 'post', $page_id, '_arab_' . $key ) ) {
				$migrated[ $key ] = get_post_meta( $page_id, '_arab_' . $key, true );
			}
		}
	}
	if ( ! empty( $migrated ) ) {
		update_option( 'arab_theme_settings', $migrated );
	}
	return $migrated;
}

/**
 * Rewrite local /wp-content/ URLs to match the active domain and HTTPS scheme.
 */
function arab_normalize_local_url( $url ) {
	if ( ! is_string( $url ) || '' === $url ) {
		return $url;
	}
	if ( preg_match( '#^https?://[^/]+(/wp-content/(?:uploads|themes|plugins)/.+)$#i', $url, $m ) ) {
		return rtrim( home_url(), '/' ) . $m[1];
	}
	return $url;
}

/**
 * Read a single theme setting or text value with schema fallback.
 */
function arab_get_home_option( $key, $fallback = null ) {
	$schema  = arab_theme_schema();
	$def     = $schema[ $key ] ?? array( 'type' => 'text', 'default' => '' );
	$default = null !== $fallback ? $fallback : $def['default'];
	$all     = arab_get_all_theme_settings();

	if ( array_key_exists( $key, $all ) ) {
		$val = $all[ $key ];
		if ( 'checkbox' === $def['type'] ) {
			return '1' === (string) $val;
		}
		if ( '' !== trim( (string) $val ) || in_array( $key, array( 'catalog_subtitle', 'footer_note' ), true ) ) {
			return 'image' === $def['type'] ? arab_normalize_local_url( (string) $val ) : (string) $val;
		}
		return (string) $default;
	}

	return 'checkbox' === $def['type'] ? ( '1' === (string) $default ) : (string) $default;
}

/**
 * Sanitize a single setting value according to its schema definition.
 */
function arab_sanitize_theme_setting( $key, $raw_value, $def ) {
	switch ( $def['type'] ) {
		case 'checkbox':
			return ! empty( $raw_value ) && '0' !== (string) $raw_value ? '1' : '0';
		case 'color':
			$hex = sanitize_hex_color( (string) $raw_value );
			return $hex ? $hex : $def['default'];
		case 'image':
			return esc_url_raw( trim( (string) $raw_value ) );
		case 'textarea':
			return sanitize_textarea_field( (string) $raw_value );
		case 'number':
			$num = absint( $raw_value );
			if ( isset( $def['min'] ) && $num < (int) $def['min'] ) {
				$num = (int) $def['min'];
			}
			if ( isset( $def['max'] ) && $num > (int) $def['max'] ) {
				$num = (int) $def['max'];
			}
			return (string) $num;
		case 'select':
			$val = sanitize_text_field( (string) $raw_value );
			return isset( $def['choices'][ $val ] ) ? $val : $def['default'];
		default:
			return sanitize_text_field( (string) $raw_value );
	}
}

/**
 * Sanitize the full arab_theme_settings option array cleanly.
 */
function arab_sanitize_theme_settings_array( $input ) {
	$existing = get_option( 'arab_theme_settings', array() );
	if ( ! is_array( $existing ) ) {
		$existing = array();
	}
	if ( ! is_array( $input ) ) {
		return $existing;
	}

	$clean = $existing;
	foreach ( arab_theme_schema() as $key => $def ) {
		if ( 'checkbox' === $def['type'] ) {
			if ( array_key_exists( $key, $input ) || isset( $input['_arab_form_submitted'] ) ) {
				$clean[ $key ] = arab_sanitize_theme_setting( $key, $input[ $key ] ?? '0', $def );
			}
			continue;
		}
		if ( array_key_exists( $key, $input ) ) {
			$clean[ $key ] = arab_sanitize_theme_setting( $key, $input[ $key ], $def );
		}
	}
	return $clean;
}

/**
 * Output dynamic CSS variables based on Admin / Customizer choices.
 */
function arab_get_dynamic_theme_css() {
	$fonts      = arab_theme_font_choices();
	$font_key   = arab_get_home_option( 'font_family', 'Alexandria' );
	$font_stack = $fonts[ $font_key ]['stack'] ?? $fonts['Alexandria']['stack'];

	$night      = sanitize_hex_color( arab_get_home_option( 'color_night', '#10151c' ) ) ?: '#10151c';
	$gold       = sanitize_hex_color( arab_get_home_option( 'color_gold', '#ffc464' ) ) ?: '#ffc464';
	$cream      = sanitize_hex_color( arab_get_home_option( 'color_cream', '#f4f3ef' ) ) ?: '#f4f3ef';
	$ink        = sanitize_hex_color( arab_get_home_option( 'color_ink', '#10141b' ) ) ?: '#10141b';
	$muted      = sanitize_hex_color( arab_get_home_option( 'color_muted', '#555e6c' ) ) ?: '#555e6c';
	$line       = sanitize_hex_color( arab_get_home_option( 'color_line', '#dcdedc' ) ) ?: '#dcdedc';
	$radius     = absint( arab_get_home_option( 'card_radius', '10' ) );
	$max_width  = max( 960, min( 1600, absint( arab_get_home_option( 'container_width', '1240' ) ) ) );
	$cols       = in_array( arab_get_home_option( 'grid_columns', '3' ), array( '2', '3', '4' ), true ) ? arab_get_home_option( 'grid_columns', '3' ) : '3';
	$ratio      = in_array( arab_get_home_option( 'media_ratio', '3 / 2' ), array( '3 / 2', '4 / 3', '1 / 1' ), true ) ? arab_get_home_option( 'media_ratio', '3 / 2' ) : '3 / 2';

	return sprintf(
		':root{--night:%1$s;--gold:%2$s;--cream:%3$s;--ink:%4$s;--muted:%5$s;--line:%6$s;--font:%7$s;--card-radius:%8$dpx;--max:%9$dpx;--wc-columns:%10$s;--media-ratio:%11$s}',
		$night,
		$gold,
		$cream,
		$ink,
		$muted,
		$line,
		$font_stack,
		$radius,
		$max_width,
		$cols,
		$ratio
	);
}

/**
 * Google Fonts stylesheet URL matching the selected Arabic font.
 */
function arab_get_selected_google_font_url() {
	$fonts    = arab_theme_font_choices();
	$font_key = arab_get_home_option( 'font_family', 'Alexandria' );
	$family   = $fonts[ $font_key ]['url'] ?? $fonts['Alexandria']['url'];
	return 'https://fonts.googleapis.com/css2?family=' . $family . '&display=swap';
}

/**
 * WordPress Customizer registration (live preview for theme colors, images, and texts).
 */
add_action( 'customize_register', function ( WP_Customize_Manager $wp_customize ) {
	$wp_customize->add_panel(
		'arab_theme_panel',
		array(
			'title'       => 'إعدادات ونصوص القالب',
			'description' => 'تحكم في ألوان القالب والخطوط والصور وجميع النصوص الظاهرة في الموقع.',
			'priority'    => 25,
		)
	);

	$sections = arab_theme_sections();
	$priority = 10;
	foreach ( $sections as $sec_id => $sec_title ) {
		$wp_customize->add_section(
			'arab_sec_' . $sec_id,
			array(
				'title'    => $sec_title,
				'panel'    => 'arab_theme_panel',
				'priority' => $priority,
			)
		);
		$priority += 10;
	}

	foreach ( arab_theme_schema() as $key => $def ) {
		$setting_id = 'arab_theme_settings[' . $key . ']';
		$wp_customize->add_setting(
			$setting_id,
			array(
				'type'              => 'option',
				'capability'        => 'edit_theme_options',
				'default'           => $def['default'],
				'sanitize_callback' => static function ( $val ) use ( $key, $def ) {
					return arab_sanitize_theme_setting( $key, $val, $def );
				},
			)
		);

		$args = array(
			'label'    => $def['label'],
			'section'  => 'arab_sec_' . $def['section'],
			'settings' => $setting_id,
		);

		if ( 'color' === $def['type'] ) {
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'arab_ctrl_' . $key, $args ) );
		} elseif ( 'image' === $def['type'] ) {
			$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'arab_ctrl_' . $key, $args ) );
		} else {
			$args['type'] = $def['type'];
			if ( isset( $def['choices'] ) ) {
				$args['choices'] = $def['choices'];
			}
			if ( isset( $def['min'] ) || isset( $def['max'] ) ) {
				$args['input_attrs'] = array(
					'min' => $def['min'] ?? 0,
					'max' => $def['max'] ?? 9999,
				);
			}
			$wp_customize->add_control( 'arab_ctrl_' . $key, $args );
		}
	}
} );

/**
 * Admin Dashboard settings page ("إعدادات القالب").
 */
add_action( 'admin_menu', function () {
	add_menu_page(
		'إعدادات القالب والنصوص',
		'إعدادات القالب',
		'edit_theme_options',
		'arab-theme-settings',
		'arab_render_theme_settings_page',
		'dashicons-admin-customizer',
		59
	);
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( 'toplevel_page_arab-theme-settings' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_script( 'wp-color-picker' );
} );

add_action( 'admin_post_arab_save_theme_settings', function () {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( 'غير مصرح لك بتنفيذ هذا الإجراء.' );
	}
	check_admin_referer( 'arab_theme_settings_save', 'arab_theme_settings_nonce' );

	if ( ! empty( $_POST['arab_reset_defaults'] ) ) {
		delete_option( 'arab_theme_settings' );
		wp_safe_redirect( add_query_arg( array( 'page' => 'arab-theme-settings', 'reset' => '1' ), admin_url( 'admin.php' ) ) );
		exit;
	}

	$posted = isset( $_POST['arab_theme_settings'] ) && is_array( $_POST['arab_theme_settings'] ) ? wp_unslash( $_POST['arab_theme_settings'] ) : array();
	$posted['_arab_form_submitted'] = '1';
	$clean  = arab_sanitize_theme_settings_array( $posted );
	update_option( 'arab_theme_settings', $clean );

	wp_safe_redirect( add_query_arg( array( 'page' => 'arab-theme-settings', 'updated' => '1' ), admin_url( 'admin.php' ) ) );
	exit;
} );

/**
 * Render the unified WordPress Admin Theme Settings page.
 */
function arab_render_theme_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$values   = arab_get_all_theme_settings();
	$sections = arab_theme_sections();
	$schema   = arab_theme_schema();
	?>
	<div class="wrap" dir="rtl">
	  <h1>إعدادات القالب والنصوص</h1>
	  <p>تحكم بالكامل في ألوان القالب، الخطوط، الشعار، الصور، وجميع النصوص الظاهرة في الموقع وأزرار الواتساب من مكان واحد (أو عبر <a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>">المظهر ← تخصيص</a> للمعاينة المباشرة).</p>

	  <?php if ( isset( $_GET['updated'] ) ) : ?>
		<div class="notice notice-success is-dismissible"><p>تم حفظ إعدادات القالب والنصوص بنجاح.</p></div>
	  <?php elseif ( isset( $_GET['reset'] ) ) : ?>
		<div class="notice notice-info is-dismissible"><p>تمت استعادة الإعدادات الافتراضية للقالب.</p></div>
	  <?php endif; ?>

	  <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="arab_save_theme_settings">
		<?php wp_nonce_field( 'arab_theme_settings_save', 'arab_theme_settings_nonce' ); ?>

		<?php foreach ( $sections as $sec_id => $sec_title ) : ?>
		  <div class="postbox" style="margin-top:18px;">
			<h2 class="hndle" style="padding:12px 16px;margin:0;border-bottom:1px solid #dcdcde;"><span><?php echo esc_html( $sec_title ); ?></span></h2>
			<div class="inside">
			  <table class="form-table" role="presentation">
				<tbody>
				  <?php foreach ( $schema as $key => $field ) : ?>
					<?php if ( $field['section'] !== $sec_id ) { continue; } ?>
					<?php
					$val      = array_key_exists( $key, $values ) ? $values[ $key ] : $field['default'];
					$input_id = 'arab_opt_' . $key;
					$name     = 'arab_theme_settings[' . $key . ']';
					?>
					<tr>
					  <th scope="row"><label for="<?php echo esc_attr( $input_id ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th>
					  <td>
						<?php if ( 'checkbox' === $field['type'] ) : ?>
						  <input type="checkbox" id="<?php echo esc_attr( $input_id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="1" <?php checked( '1', (string) $val ); ?>>
						<?php elseif ( 'color' === $field['type'] ) : ?>
						  <input type="text" class="arab-color-field" id="<?php echo esc_attr( $input_id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $val ); ?>" data-default-color="<?php echo esc_attr( $field['default'] ); ?>">
						<?php elseif ( 'image' === $field['type'] ) : ?>
						  <div class="arab-media-control" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
							<input type="url" class="regular-text" id="<?php echo esc_attr( $input_id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $val ); ?>" placeholder="اتركه فارغًا لاستخدام الصورة الافتراضية">
							<button type="button" class="button arab-media-pick" data-target="<?php echo esc_attr( $input_id ); ?>">اختيار / رفع صورة</button>
							<button type="button" class="button arab-media-clear" data-target="<?php echo esc_attr( $input_id ); ?>">مسح</button>
						  </div>
						<?php elseif ( 'select' === $field['type'] ) : ?>
						  <select id="<?php echo esc_attr( $input_id ); ?>" name="<?php echo esc_attr( $name ); ?>">
							<?php foreach ( $field['choices'] as $opt_val => $opt_label ) : ?>
							  <option value="<?php echo esc_attr( (string) $opt_val ); ?>" <?php selected( (string) $val, (string) $opt_val ); ?>><?php echo esc_html( $opt_label ); ?></option>
							<?php endforeach; ?>
						  </select>
						<?php elseif ( 'textarea' === $field['type'] ) : ?>
						  <textarea class="large-text" rows="2" id="<?php echo esc_attr( $input_id ); ?>" name="<?php echo esc_attr( $name ); ?>"><?php echo esc_textarea( (string) $val ); ?></textarea>
						<?php elseif ( 'number' === $field['type'] ) : ?>
						  <input type="number" class="small-text" id="<?php echo esc_attr( $input_id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $val ); ?>" min="<?php echo esc_attr( (string) ( $field['min'] ?? 0 ) ); ?>" max="<?php echo esc_attr( (string) ( $field['max'] ?? 9999 ) ); ?>">
						<?php else : ?>
						  <input type="text" class="regular-text" id="<?php echo esc_attr( $input_id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $val ); ?>">
						<?php endif; ?>
					  </td>
					</tr>
				  <?php endforeach; ?>
				</tbody>
			  </table>
			</div>
		  </div>
		<?php endforeach; ?>

		<p class="submit" style="display:flex;gap:12px;align-items:center;">
		  <button type="submit" class="button button-primary button-large">حفظ التعديلات</button>
		  <button type="submit" name="arab_reset_defaults" value="1" class="button button-secondary" onclick="return confirm('هل أنت متأكد من استعادة الإعدادات والنصوص الافتراضية؟');">استعادة الافتراضي</button>
		</p>
	  </form>
	</div>
	<script>
	jQuery(function($){
	  $('.arab-color-field').wpColorPicker();
	  $('.arab-media-pick').on('click', function(e){
		e.preventDefault();
		var target = $('#' + $(this).data('target'));
		var frame = wp.media({ title: 'اختر صورة', button: { text: 'استخدام الصورة' }, multiple: false });
		frame.on('select', function(){
		  var att = frame.state().get('selection').first().toJSON();
		  target.val(att.url).trigger('change');
		});
		frame.open();
	  });
	  $('.arab-media-clear').on('click', function(){
		$('#' + $(this).data('target')).val('').trigger('change');
	  });
	});
	</script>
	<?php
}

/**
 * Keep the Home Page edit screen meta box synced with arab_theme_settings.
 */
add_action( 'add_meta_boxes_page', function ( $post ) {
	$front_id = arab_get_front_page_id();
	if ( (int) $post->ID !== $front_id && 'home' !== $post->post_name ) {
		return;
	}

	add_meta_box(
		'arab_home_sections',
		'محتوى وأقسام الصفحة الرئيسية',
		function () {
			wp_nonce_field( 'arab_save_home_fields', 'arab_home_fields_nonce' );
			echo '<p class="description">يمكنك تعديل نصوص الصفحة الرئيسية هنا، وللتحكم الكامل في ألوان القالب والخطوط وجميع النصوص افتح <a href="' . esc_url( admin_url( 'admin.php?page=arab-theme-settings' ) ) . '">إعدادات القالب</a> أو <a href="' . esc_url( admin_url( 'customize.php' ) ) . '">المظهر ← تخصيص</a>.</p>';
			echo '<table class="form-table" role="presentation"><tbody>';
			foreach ( arab_home_field_definitions() as $key => $field ) {
				$val      = arab_get_home_option( $key, $field['default'] );
				$input_id = 'arab_field_' . $key;
				echo '<tr><th scope="row"><label for="' . esc_attr( $input_id ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';
				if ( 'checkbox' === $field['type'] ) {
					echo '<input type="checkbox" id="' . esc_attr( $input_id ) . '" name="arab_home[' . esc_attr( $key ) . ']" value="1"' . checked( true, (bool) $val, false ) . '>';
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
	$all    = arab_get_all_theme_settings();
	foreach ( arab_home_field_definitions() as $key => $field ) {
		if ( 'checkbox' === $field['type'] ) {
			$all[ $key ] = isset( $posted[ $key ] ) ? '1' : '0';
		} elseif ( array_key_exists( $key, $posted ) ) {
			$all[ $key ] = arab_sanitize_theme_setting( $key, $posted[ $key ], $field );
		}
	}
	update_option( 'arab_theme_settings', $all );
} );
