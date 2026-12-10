<?php
defined('ABSPATH') || exit;
if (!function_exists('wc_get_products')) {
    return;
}
$items = wc_get_products(array('status' => 'publish', 'limit' => 12));
if (!$items) {
    ?>
    <section class="catalog wrap" id="catalog">
      <div class="section-head"><div><p class="eyebrow"><i></i> الكتالوج</p><h2>تصفح المنتجات</h2></div></div>
      <p>المنتجات قيد التجهيز. تواصل معنا لمعرفة المقاسات المتاحة.</p>
      <a class="button primary" href="https://wa.me/201001690935">تواصل معنا على واتساب</a>
    </section>
    <?php
    return;
}
?>
<section class="catalog wrap" id="catalog">
  <div class="section-head"><div><h2>تصفح المنتجات</h2></div></div>
  <div class="products">
  <?php foreach ($items as $item) : ?>
    <article class="product">
      <a class="product-photo" style="display:block" href="<?php echo esc_url($item->get_permalink()); ?>"><?php echo wp_kses_post($item->get_image('woocommerce_thumbnail', array('loading' => 'lazy'))); ?></a>
      <div class="product-content">
        <h3><a href="<?php echo esc_url($item->get_permalink()); ?>"><?php echo esc_html($item->get_name()); ?></a></h3>
        <p><?php echo esc_html(wp_strip_all_tags($item->get_short_description())); ?></p>
        <span class="price-tag"><?php echo wp_kses_post($item->get_price_html()); ?></span>
        <a class="card-link" href="<?php echo esc_url($item->get_permalink()); ?>">عرض المنتج <span aria-hidden="true">↖</span></a>
      </div>
    </article>
  <?php endforeach; ?>
  </div>
  <?php if (wc_get_page_id('shop') > 0) : ?>
    <a class="shop-link" href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">عرض كل منتجات المتجر ↖</a>
  <?php endif; ?>
</section>
