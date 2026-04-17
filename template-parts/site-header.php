<?php if (!defined('ABSPATH')) exit; ?>

<header class="site-header" role="banner">
	<div class="site-branding">
		<?php if (has_custom_logo()) : ?>
			<div class="site-logo"><?php the_custom_logo(); ?></div>
		<?php endif; ?>
		<div class="site-branding-copy">
			<p class="site-title">
				<a href="<?php echo esc_url(home_url('/') ); ?>"><?php bloginfo('name'); ?></a>
			</p>
			<?php if (get_bloginfo('description')) : ?>
				<p class="site-description"><?php bloginfo( 'description' ); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<nav class="site-navigation" aria-label="<?php esc_attr_e( 'Primary menu', 'hialternance-theme' ); ?>">
		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<?php wp_nav_menu([
				'theme_location' => 'primary',
				'container'      => false,
				'fallback_cb'    => false,
				'menu_class'     => 'header-menu',
				'depth'          => 1,
			]); ?>
		<?php else : ?>
			<ul class="header-menu header-menu--fallback">
				<?php wp_list_pages([
					'title_li' => '',
					'depth'    => 1,
				]); ?>
			</ul>
		<?php endif; ?>
	</nav>
</header>
