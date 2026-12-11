<?php
$arab_company  = arab_get_home_option( 'company_name', 'العربية للخدمات الصناعية' );
$arab_address  = arab_get_home_option( 'address', 'الصفا مول، الأردنية، مدينة العاشر من رمضان' );
$arab_phone    = arab_get_home_option( 'phone_display', '01001690935' );
$arab_phone_id = preg_replace( '/\D+/', '', $arab_phone );
$arab_wa_url   = 'https://wa.me/' . arab_get_whatsapp_number();
$arab_logo_id  = get_theme_mod( 'custom_logo' );
$arab_logo_url = $arab_logo_id ? wp_get_attachment_image_url( $arab_logo_id, 'medium' ) : get_theme_file_uri( 'assets/logo-transparent.png' );
?><!doctype html>
<html lang="ar" dir="rtl"><head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Alexandria:wght@400..800&amp;display=swap"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<div class="top"><div class="wrap"><span><?php echo esc_html( $arab_address ); ?></span><a href="<?php echo esc_url( 'tel:+' . ( 0 === strpos( $arab_phone_id, '20' ) ? $arab_phone_id : '2' . $arab_phone_id ) ); ?>" dir="ltr"><?php echo esc_html( $arab_phone ); ?></a></div></div><header class="site-header"><div class="wrap nav"><a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $arab_company . '، الرئيسية' ); ?>"><img src="<?php echo esc_url( $arab_logo_url ); ?>" alt="ARAB" width="110" height="37"><span class="brand-name" aria-hidden="true"><?php echo esc_html( $arab_company ); ?></span></a><nav aria-label="القائمة الرئيسية"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">الرئيسية</a><a href="<?php echo esc_url( home_url( '/' ) ); ?>#catalog">المنتجات</a><a href="<?php echo esc_url( home_url( '/' ) ); ?>#contact">تواصل معنا</a></nav><a class="nav-call" href="<?php echo esc_url( $arab_wa_url ); ?>" target="_blank" rel="noopener noreferrer">واتساب ↗</a></div></header>