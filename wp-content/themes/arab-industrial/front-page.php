<?php
get_header();

$wa_url        = 'https://wa.me/' . arab_get_whatsapp_number();
$phone_display = arab_get_home_option( 'phone_display', '01001690935' );
$phone_digits  = preg_replace( '/\D+/', '', $phone_display );
$phone_href    = 'tel:+' . ( 0 === strpos( $phone_digits, '20' ) ? $phone_digits : '2' . $phone_digits );

$strip_raw   = arab_get_home_option( 'strip_items', 'سيور التوقيت | سيور نقل الحركة | بكرات السيور' );
$strip_items = array_values( array_filter( array_map( 'trim', explode( '|', $strip_raw ) ) ) );
if ( ! $strip_items ) {
	$strip_items = array( 'سيور التوقيت', 'سيور نقل الحركة', 'بكرات السيور' );
}
$front_id     = arab_get_front_page_id();
$hero_opt_url = arab_get_home_option( 'hero_image_url', '' );
$hero_img_url = '' !== $hero_opt_url
	? $hero_opt_url
	: ( ( $front_id > 0 && has_post_thumbnail( $front_id ) )
		? get_the_post_thumbnail_url( $front_id, 'large' )
		: get_theme_file_uri( 'assets/gt4-hero-transparent.webp' ) );
$buy_label    = arab_get_home_option( 'buy_button_label', 'شراء ↗' );
?>
<main id="main">
<?php if ( arab_get_home_option( 'show_hero', '1' ) ) : ?>
<section class="hero hero-wordmark" aria-labelledby="hero-title">
  <div class="wrap">
	<p class="eyebrow"><i></i> <?php echo esc_html( arab_get_home_option( 'hero_eyebrow', 'العربية للخدمات الصناعية' ) ); ?></p>
	<div class="title-reveal">
	  <h1 id="hero-title"><span class="title-first"><?php echo esc_html( arab_get_home_option( 'hero_title_1', 'سيور صناعية' ) ); ?></span> <em class="title-last"><?php echo esc_html( arab_get_home_option( 'hero_title_2', 'لخطوط الإنتاج' ) ); ?></em></h1>
	  <div class="title-photo" aria-hidden="true"><img src="<?php echo esc_url( $hero_img_url ); ?>" width="1100" height="583" alt="" fetchpriority="high"></div>
	</div>
	<p class="intro"><?php echo esc_html( arab_get_home_option( 'hero_intro', 'سيور توقيت ومكونات نقل حركة للمصانع.' ) ); ?></p>
	<div class="actions"><a class="button primary" href="#catalog"><?php echo esc_html( arab_get_home_option( 'hero_cta_primary', 'تصفح المنتجات' ) ); ?> <span aria-hidden="true">↙</span></a><a class="button ghost" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( arab_get_home_option( 'hero_cta_secondary', 'تواصل عبر واتساب' ) ); ?></a></div>
  </div>
</section>
<?php endif; ?>

<?php if ( arab_get_home_option( 'show_strip', '1' ) ) : ?>
<div class="strip"><div class="strip-track">
  <div class="strip-set"><?php foreach ( $strip_items as $strip_item ) : ?><span><?php echo esc_html( $strip_item ); ?></span><?php endforeach; ?></div>
  <div class="strip-set" aria-hidden="true"><?php foreach ( $strip_items as $strip_item ) : ?><span><?php echo esc_html( $strip_item ); ?></span><?php endforeach; ?></div>
</div></div>
<?php endif; ?>

<?php
if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();
		$raw_content = trim( (string) get_the_content() );
		if ( '' !== $raw_content ) :
			?>
			<section class="home-editor-content wrap">
			  <?php the_content(); ?>
			</section>
			<?php
		endif;
	endwhile;
endif;
?>

<?php if ( function_exists( 'wc_get_products' ) ) { get_template_part( 'catalog', 'woocommerce' ); } else { ?>
<section class="catalog wrap" id="catalog"><div class="section-head" data-reveal><div><p class="eyebrow"><i></i> <?php echo esc_html( arab_get_home_option( 'catalog_eyebrow', 'الكتالوج' ) ); ?></p><h2><?php echo esc_html( arab_get_home_option( 'catalog_title', 'تصفح المنتجات' ) ); ?></h2></div><p><?php echo esc_html( arab_get_home_option( 'catalog_subtitle', 'اختر المنتج واضغط شراء للتواصل المباشر عبر واتساب.' ) ); ?></p></div><div class="controls"><label class="search"><span aria-hidden="true">⌕</span><input type="search" id="search" aria-label="ابحث في المنتجات" placeholder="ابحث عن منتج…"></label><div class="filters" role="group" aria-label="فلترة حسب العلامة"><button aria-pressed="true" data-filter="all">الكل</button><button aria-pressed="false" data-filter="gates">Gates</button><button aria-pressed="false" data-filter="contitech">ContiTech</button></div></div>
<div class="products"><article class="product" data-brand="contitech" data-reveal><div class="product-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/silent-card.webp' ) ); ?>" alt="ContiTech SilentSync" width="600" height="400" loading="lazy" decoding="async"></div><div class="product-content"><small>ContiTech</small><h3 dir="ltr" style="text-align:start" lang="en">SilentSync</h3><p>سير توقيت بأسنان مائلة مع بكرة مطابقة.</p><a class="button card-buy" href="<?php echo esc_url( arab_get_whatsapp_buy_url( 'ContiTech SilentSync', 'AR-SILENTSYNC' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="شراء ContiTech SilentSync عبر واتساب"><?php echo esc_html( $buy_label ); ?></a></div></article>
<article class="product" data-brand="gates" data-reveal><div class="product-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/gt4-card.webp' ) ); ?>" alt="Gates PowerGrip GT4" width="600" height="400" loading="lazy" decoding="async"></div><div class="product-content"><small>Gates</small><h3 dir="ltr" style="text-align:start" lang="en">PowerGrip GT4</h3><p>سير توقيت مسنّن لتطبيقات نقل الحركة.</p><a class="button card-buy" href="<?php echo esc_url( arab_get_whatsapp_buy_url( 'Gates PowerGrip GT4', 'AR-GT4' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="شراء Gates PowerGrip GT4 عبر واتساب"><?php echo esc_html( $buy_label ); ?></a></div></article>
<article class="product" data-brand="gates" data-reveal><div class="product-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/poly-card.webp' ) ); ?>" alt="Gates Poly Chain GT Carbon" width="600" height="400" loading="lazy" decoding="async"></div><div class="product-content"><small>Gates</small><h3 dir="ltr" style="text-align:start" lang="en">Poly Chain GT Carbon</h3><p>سير توقيت صناعي من عائلة Poly Chain.</p><a class="button card-buy" href="<?php echo esc_url( arab_get_whatsapp_buy_url( 'Gates Poly Chain GT Carbon', 'AR-POLYCHAIN' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="شراء Gates Poly Chain GT Carbon عبر واتساب"><?php echo esc_html( $buy_label ); ?></a></div></article></div><p id="empty" role="status" hidden>مفيش منتجات مطابقة للبحث.</p><?php if ( function_exists( 'wc_get_page_permalink' ) && wc_get_page_id( 'shop' ) > 0 ) : ?>
<a class="shop-link" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php echo esc_html( arab_get_home_option( 'shop_link_label', 'عرض كل منتجات المتجر ↖' ) ); ?></a>
<?php endif; ?></section><?php } ?>

<?php if ( arab_get_home_option( 'show_contact', '1' ) ) : ?>
<section class="quote" id="contact"><div class="wrap quote-inner" data-reveal><div><p class="eyebrow"><i></i> <?php echo esc_html( arab_get_home_option( 'contact_eyebrow', 'تواصل معنا' ) ); ?></p><h2><?php echo esc_html( arab_get_home_option( 'contact_title', 'بتدور على مقاس معيّن؟' ) ); ?></h2><p><?php echo esc_html( arab_get_home_option( 'contact_text', 'ابعت كود المنتج أو صورة السير، مع المقاس والكمية المطلوبة.' ) ); ?></p></div><div class="actions"><a class="button primary" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( arab_get_home_option( 'contact_cta_label', 'راسلنا على واتساب ↗' ) ); ?></a><a class="button ghost" href="<?php echo esc_url( $phone_href ); ?>" dir="ltr"><?php echo esc_html( $phone_display ); ?></a></div></div></section>
<?php endif; ?>
</main>
<?php get_footer(); ?>
