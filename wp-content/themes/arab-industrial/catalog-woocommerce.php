<?php
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'wc_get_products' ) ) {
	return;
}
$catalog_limit   = max( 3, min( 60, absint( arab_get_home_option( 'catalog_limit', '24' ) ) ) );
$items           = wc_get_products(
	array(
		'status'     => 'publish',
		'visibility' => 'catalog',
		'limit'      => $catalog_limit,
		'orderby'    => 'date',
		'order'      => 'DESC',
	)
);
$catalog_eyebrow = arab_get_home_option( 'catalog_eyebrow', 'الكتالوج' );
$catalog_title   = arab_get_home_option( 'catalog_title', 'تصفح المنتجات' );
$catalog_sub     = arab_get_home_option( 'catalog_subtitle', 'اختر المنتج واضغط شراء للتواصل المباشر عبر واتساب.' );
$buy_label       = arab_get_home_option( 'buy_button_label', 'شراء ↗' );
$details_label   = arab_get_home_option( 'details_button_label', 'التفاصيل ↖' );
$shop_link_label = arab_get_home_option( 'shop_link_label', 'عرض كل منتجات المتجر ↖' );
$wa_fallback_url = 'https://wa.me/' . arab_get_whatsapp_number();

if ( ! $items ) {
	?>
	<section class="catalog wrap" id="catalog">
	  <div class="section-head"><div><p class="eyebrow"><i></i> <?php echo esc_html( $catalog_eyebrow ); ?></p><h2><?php echo esc_html( $catalog_title ); ?></h2></div></div>
	  <p><?php echo esc_html( arab_get_home_option( 'empty_catalog_text', 'المنتجات قيد التجهيز. تواصل معنا لمعرفة المقاسات المتاحة.' ) ); ?></p>
	  <a class="button primary" href="<?php echo esc_url( $wa_fallback_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( arab_get_home_option( 'empty_catalog_cta', 'تواصل معنا على واتساب' ) ); ?></a>
	</section>
	<?php
	return;
}
?>
<section class="catalog wrap" id="catalog">
  <div class="section-head"><div><?php if ( '' !== trim( $catalog_eyebrow ) ) : ?><p class="eyebrow"><i></i> <?php echo esc_html( $catalog_eyebrow ); ?></p><?php endif; ?><h2><?php echo esc_html( $catalog_title ); ?></h2></div><?php if ( '' !== trim( $catalog_sub ) ) : ?><p><?php echo esc_html( $catalog_sub ); ?></p><?php endif; ?></div>
  <div class="products">
  <?php foreach ( $items as $item ) : ?>
	<?php
	$buy_url    = arab_get_whatsapp_buy_url( $item );
	$short_desc = trim( wp_strip_all_tags( $item->get_short_description() ) );
	?>
	<article class="product">
	  <a class="product-photo" style="display:block" href="<?php echo esc_url( $item->get_permalink() ); ?>"><?php echo wp_kses_post( $item->get_image( 'medium_large', array( 'loading' => 'lazy' ) ) ); ?></a>
	  <div class="product-content">
		<h3><a href="<?php echo esc_url( $item->get_permalink() ); ?>"><?php echo esc_html( $item->get_name() ); ?></a></h3>
		<?php if ( '' !== $short_desc ) : ?><p><?php echo esc_html( $short_desc ); ?></p><?php endif; ?>
		<div class="card-actions">
		  <a class="button card-buy" href="<?php echo esc_url( $buy_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( 'شراء ' . $item->get_name() . ' عبر واتساب' ); ?>"><?php echo esc_html( $buy_label ); ?></a>
		  <a class="card-details" href="<?php echo esc_url( $item->get_permalink() ); ?>"><?php echo esc_html( $details_label ); ?></a>
		</div>
	  </div>
	</article>
  <?php endforeach; ?>
  </div>
  <?php if ( wc_get_page_id( 'shop' ) > 0 && '' !== trim( $shop_link_label ) ) : ?>
	<a class="shop-link" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php echo esc_html( $shop_link_label ); ?></a>
  <?php endif; ?>
</section>
