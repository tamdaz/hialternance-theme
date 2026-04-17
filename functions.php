<?php

if (!defined('ABSPATH')) exit;

function hialternance_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-logo', array(
		'height'      => 160,
		'width'       => 320,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'post-thumbnails' );

	register_nav_menus( array(
		'primary' => esc_html__( 'Primary menu', 'hialternance-theme' ),
		'footer'  => esc_html__( 'Footer menu', 'hialternance-theme' ),
	) );
}

add_action( 'after_setup_theme', 'hialternance_theme_setup' );

function hialternance_theme_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Footer column 1', 'hialternance-theme' ),
		'id'            => 'footer-1',
		'description'   => esc_html__( 'First footer widget area.', 'hialternance-theme' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Footer column 2', 'hialternance-theme' ),
		'id'            => 'footer-2',
		'description'   => esc_html__( 'Second footer widget area.', 'hialternance-theme' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
}

add_action( 'widgets_init', 'hialternance_theme_widgets_init' );

function hialternance_theme_enqueue_assets() {
	wp_enqueue_style(
		'hialternance-theme-inter-font',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'hialternance-theme-style',
		get_stylesheet_uri(),
		array( 'hialternance-theme-inter-font' ),
		wp_get_theme()->get( 'Version' )
	);
}

add_action( 'wp_enqueue_scripts', 'hialternance_theme_enqueue_assets' );
