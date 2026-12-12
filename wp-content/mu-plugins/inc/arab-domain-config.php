<?php
/**
 * Dynamic domain and reverse-proxy HTTPS detection for Coolify / Cloudflare.
 * Loaded early from wp-config.php via WORDPRESS_CONFIG_EXTRA.
 */
if ( defined( 'ARAB_DOMAIN_CONFIG_LOADED' ) ) {
	return;
}
define( 'ARAB_DOMAIN_CONFIG_LOADED', true );

$arab_raw_host = '';
if ( ! empty( $_SERVER['HTTP_X_FORWARDED_HOST'] ) ) {
	$arab_hosts    = explode( ',', (string) $_SERVER['HTTP_X_FORWARDED_HOST'] );
	$arab_raw_host = trim( $arab_hosts[0] );
	if ( '' !== $arab_raw_host ) {
		$_SERVER['HTTP_HOST'] = $arab_raw_host;
	}
} elseif ( ! empty( $_SERVER['HTTP_HOST'] ) ) {
	$arab_raw_host = (string) $_SERVER['HTTP_HOST'];
}

$arab_clean_host = '' !== $arab_raw_host
	? preg_replace( '/[^a-zA-Z0-9.\-:\[\]]/', '', $arab_raw_host )
	: '';

$arab_is_https = false;
if ( ! empty( $_SERVER['HTTPS'] ) && 'off' !== strtolower( (string) $_SERVER['HTTPS'] ) ) {
	$arab_is_https = true;
} elseif ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && false !== stripos( (string) $_SERVER['HTTP_X_FORWARDED_PROTO'], 'https' ) ) {
	$arab_is_https = true;
} elseif ( isset( $_SERVER['HTTP_X_FORWARDED_SSL'] ) && 'on' === strtolower( (string) $_SERVER['HTTP_X_FORWARDED_SSL'] ) ) {
	$arab_is_https = true;
} elseif ( isset( $_SERVER['HTTP_CF_VISITOR'] ) && false !== strpos( (string) $_SERVER['HTTP_CF_VISITOR'], '"https"' ) ) {
	$arab_is_https = true;
} elseif ( isset( $_SERVER['REQUEST_SCHEME'] ) && 'https' === strtolower( (string) $_SERVER['REQUEST_SCHEME'] ) ) {
	$arab_is_https = true;
} elseif ( isset( $_SERVER['SERVER_PORT'] ) && 443 === (int) $_SERVER['SERVER_PORT'] ) {
	$arab_is_https = true;
} elseif ( '' !== $arab_clean_host ) {
	$arab_service_url = (string) getenv( 'SERVICE_URL_WORDPRESS' );
	if ( '' !== $arab_service_url && 0 === strpos( $arab_service_url, 'https://' ) ) {
		$arab_service_host = (string) parse_url( explode( ',', $arab_service_url )[0], PHP_URL_HOST );
		$arab_req_hostname = strtolower( (string) preg_replace( '/:\d+$/', '', $arab_clean_host ) );
		if ( '' !== $arab_service_host && strtolower( $arab_service_host ) === $arab_req_hostname ) {
			$arab_is_https = true;
		}
	}
}

if ( $arab_is_https ) {
	$_SERVER['HTTPS']       = 'on';
	$_SERVER['SERVER_PORT'] = 443;
}

$arab_resolved_url = '';
if ( '' !== $arab_clean_host ) {
	$arab_scheme       = $arab_is_https ? 'https' : 'http';
	$arab_resolved_url = $arab_scheme . '://' . $arab_clean_host;
} else {
	$arab_env_url = getenv( 'SITE_URL' ) ?: getenv( 'SERVICE_URL_WORDPRESS' );
	if ( is_string( $arab_env_url ) && '' !== trim( $arab_env_url ) ) {
		$arab_parts        = explode( ',', $arab_env_url );
		$arab_resolved_url = rtrim( trim( $arab_parts[0] ), '/' );
	} elseif ( is_string( getenv( 'SERVICE_FQDN_WORDPRESS' ) ) && '' !== trim( (string) getenv( 'SERVICE_FQDN_WORDPRESS' ) ) ) {
		$arab_fqdn         = trim( explode( ',', (string) getenv( 'SERVICE_FQDN_WORDPRESS' ) )[0] );
		$arab_resolved_url = 0 === strpos( $arab_fqdn, 'http' ) ? rtrim( $arab_fqdn, '/' ) : 'https://' . $arab_fqdn;
	}
}

if ( '' !== $arab_resolved_url ) {
	if ( ! defined( 'WP_HOME' ) ) {
		define( 'WP_HOME', $arab_resolved_url );
	}
	if ( ! defined( 'WP_SITEURL' ) ) {
		define( 'WP_SITEURL', WP_HOME );
	}
	if ( ! defined( 'FORCE_SSL_ADMIN' ) && 0 === strpos( WP_HOME, 'https://' ) ) {
		define( 'FORCE_SSL_ADMIN', true );
	}
}
