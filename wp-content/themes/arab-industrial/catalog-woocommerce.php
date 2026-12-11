<?php
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'wc_get_products' ) ) {
	return;
}
$items           = wc_get_products(
	array(
		'status'     => 'publish',
		'visibility' => 'catalog',
		'limit'      => 24,
		'orderby'    => 'date',
		'order'      => 'DESC',
	)
);
$catalog_title   = arab_get_home_option( 'catalog_title', 'تصفح المنتجات' );
$catalog_sub     = arab_get_home_option( 'catalog_subtitle', 'اختر المنتج واضغط شراء للتواصل المباشر عبر واتساب.' );
$wa_fallback_url = 'https://wa.me/' . arab_get_whatsapp_number();
if ( ! $items ) {
	?>
	<section class="catalog wrap" id="catalog">
	  <div class="section-head"><div><p class="eyebrow"><i></i> الكتالوج</p><h2><?php echo esc_html( $catalog_title ); ?></h2></div></div>
	  <p>المنتجات قيد التجهيز. تواصل معنا لمعرفة المقاسات المتاحة.</p>
	  <a class="button primary" href="<?php echo esc_url( $wa_fallback_url ); ?>" target="_blank" rel="noopener noreferrer">تواصل معنا على واتساب</a>
	</section>
	<?php
	return;
}
?>
<section class="catalog wrap" id="catalog">
  <div class="section-head"><div><h2><?php echo esc_html( $catalog_title ); ?></h2></div><?php if ( '' !== $catalog_sub ) : ?><p><?php echo esc_html( $catalog_sub ); ?></p><?php endif; ?></div>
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
		  <a class="button card-buy" href="<?php echo esc_url( $buy_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( 'شراء ' . $item->get_name() . ' عبر واتساب' ); ?>">شراء ↗</a>
		  <a class="card-details" href="<?php echo esc_url( $item->get_permalink() ); ?>">التفاصيل ↖</a>
		</div>
	  </div>
	</article>
  <?php endforeach; ?>
  </div>
  <?php if ( wc_get_page_id( 'shop' ) > 0 ) : ?>
	<a class="shop-link" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">عرض كل منتجات المتجر ↖</a>
  <?php endif; ?>
</section>
