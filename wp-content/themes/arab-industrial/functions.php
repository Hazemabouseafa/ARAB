<?php
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-lightbox');
});

add_action('wp_enqueue_scripts', function () {
    $deps = wp_style_is('woocommerce-general', 'registered') ? array('woocommerce-general') : array();
    wp_enqueue_style('arab-industrial', get_stylesheet_uri(), $deps, '1.7.0');
    if (!is_front_page()) {
        return;
    }
    wp_enqueue_script('arab-gsap', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js', array(), '3.13.0', true);
    wp_enqueue_script('arab-scrolltrigger', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js', array('arab-gsap'), '3.13.0', true);
    wp_enqueue_script('arab-lenis', 'https://cdn.jsdelivr.net/npm/lenis@1.3.11/dist/lenis.min.js', array(), '1.3.11', true);
    wp_enqueue_script('arab-site', get_theme_file_uri('assets/site.js'), array('arab-scrolltrigger','arab-lenis'), '1.7.0', true);
    foreach (array('arab-gsap','arab-scrolltrigger','arab-lenis','arab-site') as $handle) {
        wp_script_add_data($handle, 'strategy', 'defer');
    }
}, 99);

add_filter('woocommerce_output_related_products_args', function ($args) {
    $args['posts_per_page'] = 3;
    $args['columns']        = 3;
    return $args;
});

add_filter('woocommerce_currency_symbol', function ($symbol, $currency) {
    return 'EGP' === $currency ? 'ج.م' : $symbol;
}, 10, 2);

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
    $card_url = get_theme_file_uri( "assets/{$asset}-card.webp" );
    $full_url = get_theme_file_uri( "assets/{$asset}-full.webp" );
    $full_url_attr = esc_url( $full_url );
    $alt = esc_attr( $product->get_name() );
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
