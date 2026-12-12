<?php
$arab_company  = arab_get_home_option( 'company_name', 'العربية للخدمات الصناعية' );
$arab_address  = arab_get_home_option( 'address', 'الصفا مول، الأردنية، مدينة العاشر من رمضان' );
$arab_phone    = arab_get_home_option( 'phone_display', '01001690935' );
$arab_phone_id = preg_replace( '/\D+/', '', $arab_phone );
$arab_note     = arab_get_home_option( 'footer_note', '' );
?>
<footer class="footer"><div class="wrap"><strong><?php echo esc_html( $arab_company ); ?></strong><span><?php echo esc_html( $arab_address ); ?></span><a href="<?php echo esc_url( 'tel:+' . ( 0 === strpos( $arab_phone_id, '20' ) ? $arab_phone_id : '2' . $arab_phone_id ) ); ?>" dir="ltr"><?php echo esc_html( $arab_phone ); ?></a><?php
if ( has_nav_menu( 'footer' ) ) {
	wp_nav_menu(
		array(
			'theme_location' => 'footer',
			'container'      => false,
			'menu_class'     => 'footer-links',
			'depth'          => 1,
		)
	);
}
if ( '' !== trim( $arab_note ) ) :
	?><span class="footer-note"><?php echo esc_html( $arab_note ); ?></span><?php
endif;
?></div></footer>
<?php wp_footer(); ?></body></html>
