<?php
/**
 * Shared header — the demo's markup (Phase 05), in both languages.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

$nk_home    = nk_url( '' );
$nk_mobile  = nk_phone( 'mobile-karolos' );
$nk_land    = nk_phone( 'landline-1' );
$nk_cta     = nk_t( 'Επισκεφθείτε την έκθεση', 'Visit the showroom' );
$nk_el_url  = nk_alternate_url( 'el' );
$nk_en_url  = nk_alternate_url( 'en' );
?><!DOCTYPE html>
<html lang="<?php echo esc_attr( nk_lang() ); ?>" class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
	<a class="skip-link" href="#main"><?php echo esc_html( nk_t( 'Μετάβαση στο περιεχόμενο', 'Skip to content' ) ); ?></a>

	<header class="<?php echo esc_attr( nk_header_class() ); ?>" data-header>
		<div class="site-header__inner">
			<a class="brand" href="<?php echo esc_url( $nk_home ); ?>" aria-label="<?php echo esc_attr( nk_t( 'Νικοτιάν, αρχική σελίδα', 'Nikotian, home page' ) ); ?>">
				<img class="brand__logo brand__logo--on-dark" src="<?php echo esc_url( nk_asset( 'logo/nikotian-C-heritage-refined-on-dark.svg' ) ); ?>" alt="" width="150" height="41">
				<img class="brand__logo brand__logo--on-light" src="<?php echo esc_url( nk_asset( 'logo/nikotian-C-heritage-refined-light.svg' ) ); ?>" alt="<?php echo esc_attr( nk_t( 'Νικοτιάν', 'Nikotian' ) ); ?>" width="150" height="41">
			</a>

			<nav class="nav" id="site-nav" aria-label="<?php echo esc_attr( nk_t( 'Κύρια πλοήγηση', 'Main navigation' ) ); ?>">
				<ul class="nav__list">
					<li class="nav__item"><a class="nav__link" href="<?php echo esc_url( nk_url( 'about' ) ); ?>"<?php echo nk_current( 'about' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( nk_label( 'about' ) ); ?></a></li>
					<li class="nav__item"><a class="nav__link" href="<?php echo esc_url( nk_url( 'services' ) ); ?>"<?php echo nk_current( 'services' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( nk_label( 'services' ) ); ?></a></li>
					<li class="nav__item nav__item--has-sub">
						<button class="nav__parent" type="button" aria-expanded="false" aria-controls="sub-pianos"<?php echo nk_current_parent(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
							<span class="nav__link"><?php echo esc_html( nk_t( 'Πιάνα', 'Pianos' ) ); ?></span>
							<svg class="nav__chev" width="10" height="6" viewBox="0 0 10 6" aria-hidden="true" focusable="false"><path d="M1 1l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.4"/></svg>
						</button>
						<ul class="nav__sub" id="sub-pianos">
							<?php foreach ( array( 'new-pianos', 'used-pianos', 'electric-pianos' ) as $nk_key ) : ?>
								<li><a href="<?php echo esc_url( nk_url( $nk_key ) ); ?>"<?php echo nk_current( $nk_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( nk_label( $nk_key ) ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</li>
					<li class="nav__item"><a class="nav__link" href="<?php echo esc_url( nk_url( 'guitars' ) ); ?>"<?php echo nk_current( 'guitars' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( nk_label( 'guitars' ) ); ?></a></li>
					<li class="nav__item"><a class="nav__link" href="<?php echo esc_url( nk_url( 'contact' ) ); ?>"<?php echo nk_current( 'contact' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( nk_label( 'contact' ) ); ?></a></li>
				</ul>
				<div class="nav__mobile-extra">
					<a class="btn btn--primary" href="<?php echo esc_url( nk_url( 'contact' ) ); ?>"><?php echo esc_html( $nk_cta ); ?></a>
					<address class="nav__meta">
						<?php echo esc_html( nk_t( nk_business()['address']['el'], nk_business()['address']['en'] ) ); ?><br>
						<?php echo nk_phone_link( 'landline-1' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> · <?php echo nk_phone_link( 'mobile-karolos' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</address>
				</div>
			</nav>

			<div class="site-header__actions">
				<nav class="lang" aria-label="<?php echo esc_attr( nk_t( 'Γλώσσα', 'Language' ) ); ?>">
					<?php if ( nk_is_en() ) : ?>
						<a class="lang__item" href="<?php echo esc_url( $nk_el_url ); ?>" data-lang-switch="<?php echo esc_url( $nk_el_url ); ?>" lang="el" hreflang="el">EL</a>
						<span class="lang__sep" aria-hidden="true">|</span>
						<a class="lang__item" href="<?php echo esc_url( $nk_en_url ); ?>" lang="en" hreflang="en" aria-current="page">EN</a>
					<?php else : ?>
						<a class="lang__item" href="<?php echo esc_url( $nk_el_url ); ?>" lang="el" hreflang="el" aria-current="page">EL</a>
						<span class="lang__sep" aria-hidden="true">|</span>
						<a class="lang__item" href="<?php echo esc_url( $nk_en_url ); ?>" data-lang-switch="<?php echo esc_url( $nk_en_url ); ?>" lang="en" hreflang="en">EN</a>
					<?php endif; ?>
				</nav>
				<a class="btn btn--primary btn--sm header-cta" href="<?php echo esc_url( nk_url( 'contact' ) ); ?>"><?php echo esc_html( $nk_cta ); ?></a>
				<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
					<span class="menu-toggle__label"><?php echo esc_html( nk_t( 'Μενού', 'Menu' ) ); ?></span>
					<span class="menu-toggle__icon" aria-hidden="true"><span></span><span></span></span>
				</button>
			</div>
		</div>
	</header>
