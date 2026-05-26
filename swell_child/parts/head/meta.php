<?php
/**
 * head メタタグ出力
 *
 * @var array|null $variable SWELL_Theme::get_parts() から渡されるメタ情報
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$meta = ( is_array( $variable ?? null ) && $variable !== [] )
	? $variable
	: okuyuko_get_head_meta( 'career' );
?>
<meta charset="<?php echo esc_attr( $meta['charset'] ?? 'utf-8' ); ?>">
<?php if ( ! empty( $meta['robots'] ) ) : ?>
<meta name="robots" content="<?php echo esc_attr( $meta['robots'] ); ?>">
<?php endif; ?>
<meta name="format-detection" content="<?php echo esc_attr( $meta['format_detection'] ?? 'telephone=no' ); ?>">
<meta http-equiv="X-UA-Compatible" content="<?php echo esc_attr( $meta['x_ua_compatible'] ?? 'IE=edge' ); ?>">
<meta name="viewport" content="<?php echo esc_attr( $meta['viewport'] ?? 'width=device-width, viewport-fit=cover' ); ?>">
<title><?php echo esc_html( $meta['title'] ?? '' ); ?></title>
<?php if ( ! empty( $meta['description'] ) ) : ?>
<meta name="description" content="<?php echo esc_attr( $meta['description'] ); ?>">
<?php endif; ?>
<?php if ( ! empty( $meta['keywords'] ) ) : ?>
<meta name="keywords" content="<?php echo esc_attr( $meta['keywords'] ); ?>">
<?php endif; ?>
<?php if ( ! empty( $meta['author'] ) ) : ?>
<meta name="author" content="<?php echo esc_attr( $meta['author'] ); ?>">
<?php endif; ?>
<?php if ( ! empty( $meta['og_title'] ) ) : ?>
<meta name="og:title" content="<?php echo esc_attr( $meta['og_title'] ); ?>">
<?php endif; ?>
<?php if ( ! empty( $meta['og_description'] ) ) : ?>
<meta name="og:description" content="<?php echo esc_attr( $meta['og_description'] ); ?>">
<?php endif; ?>
<?php if ( ! empty( $meta['og_type'] ) ) : ?>
<meta name="og:type" content="<?php echo esc_attr( $meta['og_type'] ); ?>">
<?php endif; ?>
<?php if ( ! empty( $meta['og_url'] ) ) : ?>
<meta name="og:url" content="<?php echo esc_url( $meta['og_url'] ); ?>">
<?php endif; ?>
<?php if ( ! empty( $meta['og_image'] ) ) : ?>
<meta name="og:image" content="<?php echo esc_url( $meta['og_image'] ); ?>">
<?php endif; ?>
<?php if ( ! empty( $meta['og_site_name'] ) ) : ?>
<meta name="og:site_name" content="<?php echo esc_attr( $meta['og_site_name'] ); ?>">
<?php endif; ?>
<?php if ( ! empty( $meta['og_locale'] ) ) : ?>
<meta name="og:locale" content="<?php echo esc_attr( $meta['og_locale'] ); ?>">
<?php endif; ?>
