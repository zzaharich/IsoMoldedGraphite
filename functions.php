<?php
/**
 * IsoMolded — functions.php
 *
 * У блочній темі цей файл маленький: дизайн задає theme.json,
 * а розмітку — HTML-шаблони в /templates і /parts.
 * Тут будуть «хуки» — точки, де ми під'єднуємо свій PHP-код до WordPress.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Заборона прямого відкриття файлу.
}

/**
 * Підключаємо style.css на сайті.
 * add_action( 'хук', 'функція' ) = «коли WordPress дійде до цього хука — виклич мою функцію».
 */
function isomolded_enqueue_styles() {
	wp_enqueue_style(
		'isomolded-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'isomolded_enqueue_styles' );

// Етап 5: тут з'явиться register_post_type( 'material', ... ) — каталог матеріалів.
