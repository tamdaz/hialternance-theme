<?php if (!defined('ABSPATH')) exit; ?>

<footer class="site-footer" role="contentinfo">
	<div class="site-footer__panel">
		<div class="site-footer__brand">
			<div class="site-footer__mark" aria-hidden="true">HiD</div>
			<div class="site-footer__copy">
				<p class="site-footer__title"><?php bloginfo( 'name' ); ?> - <?php echo esc_html( gmdate( 'Y' ) ); ?></p>
				<p class="site-footer__meta"><?php esc_html_e( 'Nous contacter - Mentions légales', 'hialternance-theme' ); ?></p>
			</div>
		</div>

		<div class="site-footer__widgets">
			<?php if (is_active_sidebar('footer-1')): ?>
				<?php dynamic_sidebar('footer-1'); ?>
			<?php endif; ?>

			<?php if ( is_active_sidebar('footer-2')): ?>
				<?php dynamic_sidebar( 'footer-2' ); ?>
			<?php endif; ?>

			<?php if (!is_active_sidebar('footer-1') && !is_active_sidebar('footer-2')): ?>
				<nav class="widget widget_nav_menu" aria-label="<?php esc_attr_e('Footer menu', 'hialternance-theme'); ?>">
					<?php
					if (has_nav_menu('footer')) {
						wp_nav_menu([
							'theme_location' => 'footer',
							'container'      => false,
							'fallback_cb'    => false,
							'menu_class'     => 'footer-menu',
							'depth'          => 1,
						]);
					} else { ?>
						<ul>
							<li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'Nous contacter', 'hialternance-theme' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/mentions-legales' ) ); ?>"><?php esc_html_e( 'Mentions légales', 'hialternance-theme' ); ?></a></li>
						</ul>
					<?php } ?>
				</nav>
			<?php endif; ?>
		</div>
	</div>
</footer>
