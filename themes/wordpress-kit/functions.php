<?php
/**
 * Theme setup for WordPress Kit.
 *
 * @package WordPressKit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	static function (): void {
		add_theme_support( 'editor-styles' );
		add_editor_style( 'style.css' );
	}
);

/**
 * Register a pattern from a theme file.
 *
 * @param string $slug  Pattern slug without the theme namespace.
 * @param string $title Pattern title.
 */
function wordpress_kit_register_pattern_file( string $slug, string $title ): void {
	$file = get_theme_file_path( "patterns/{$slug}.php" );

	if ( ! file_exists( $file ) ) {
		return;
	}

	ob_start();
	require $file;
	$content = (string) ob_get_clean();

	register_block_pattern(
		"wordpress-kit/{$slug}",
		array(
			'title'      => $title,
			'categories' => array( 'wordpress-kit' ),
			'content'    => $content,
		)
	);
}

/**
 * Render a reusable filter toolbar for demo directories.
 *
 * @param array{
 *     scope:string,
 *     search_placeholder?:string,
 *     search_label?:string,
 *     search_position?:string,
 *     class?:string,
 *     filters?:array<int,array{field:string,label:string,current:string,options:array<int,array{value:string,label:string}>}>
 * } $args Filter toolbar arguments.
 */
function wordpress_kit_render_filter_bar( array $args ): void {
	$scope              = isset( $args['scope'] ) ? (string) $args['scope'] : '';
	$search_placeholder = isset( $args['search_placeholder'] ) ? (string) $args['search_placeholder'] : '';
	$search_label       = isset( $args['search_label'] ) ? (string) $args['search_label'] : $search_placeholder;
	$search_position    = isset( $args['search_position'] ) ? (string) $args['search_position'] : 'start';
	$filters            = isset( $args['filters'] ) && is_array( $args['filters'] ) ? $args['filters'] : array();
	$class              = isset( $args['class'] ) ? (string) $args['class'] : '';

	if ( '' === $scope ) {
		return;
	}

	$classes = trim( 'fk-filter-bar ' . $class . ( 'end' === $search_position ? ' fk-filter-bar--search-end' : '' ) );
	?>
	<div class="<?php echo esc_attr( $classes ); ?>" data-fk-search="<?php echo esc_attr( $scope ); ?>">
		<?php if ( '' !== $search_placeholder ) : ?>
			<label class="fk-search-control">
				<span class="fk-search-control__icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" focusable="false"><path d="M10.8 5.2a5.6 5.6 0 1 1 0 11.2 5.6 5.6 0 0 1 0-11.2Zm0 2.2a3.4 3.4 0 1 0 0 6.8 3.4 3.4 0 0 0 0-6.8Zm4.8 7.1 3.2 3.2-1.6 1.6-3.2-3.2 1.6-1.6Z"/></svg>
				</span>
				<input type="search" placeholder="<?php echo esc_attr( $search_placeholder ); ?>" aria-label="<?php echo esc_attr( $search_label ); ?>">
			</label>
		<?php endif; ?>

		<?php foreach ( $filters as $filter ) : ?>
			<?php
			$field   = isset( $filter['field'] ) ? (string) $filter['field'] : '';
			$label   = isset( $filter['label'] ) ? (string) $filter['label'] : '';
			$current = isset( $filter['current'] ) ? (string) $filter['current'] : '';
			$options = isset( $filter['options'] ) && is_array( $filter['options'] ) ? $filter['options'] : array();

			if ( '' === $field || '' === $label || array() === $options ) {
				continue;
			}
			?>
			<details class="fk-custom-select" data-fk-custom-select data-fk-filter-field="<?php echo esc_attr( $field ); ?>" data-fk-value="">
				<summary><span class="fk-custom-select__label"><?php echo esc_html( $label ); ?></span><strong data-fk-select-current><?php echo esc_html( $current ); ?></strong></summary>
				<div class="fk-custom-select__menu" role="listbox" aria-label="<?php echo esc_attr( $label ); ?>">
					<?php foreach ( $options as $option ) : ?>
						<?php
						$value       = isset( $option['value'] ) ? (string) $option['value'] : '';
						$option_text = isset( $option['label'] ) ? (string) $option['label'] : '';

						if ( '' === $option_text ) {
							continue;
						}
						?>
						<button type="button" data-fk-select-value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $option_text ); ?></button>
					<?php endforeach; ?>
				</div>
			</details>
		<?php endforeach; ?>
	</div>
	<?php
}

add_action(
	'init',
	static function (): void {
		register_block_pattern_category(
			'wordpress-kit',
			array( 'label' => __( 'WordPress Kit', 'wordpress-kit' ) )
		);

		wordpress_kit_register_pattern_file( 'medical-ru-hero', 'Medical RU Hero' );
		wordpress_kit_register_pattern_file( 'medical-ru-services', 'Medical RU Services' );
		wordpress_kit_register_pattern_file( 'medical-ru-doctors', 'Medical RU Doctors' );
		wordpress_kit_register_pattern_file( 'medical-ru-prices', 'Medical RU Prices' );
		wordpress_kit_register_pattern_file( 'medical-ru-contact-faq', 'Medical RU Contact FAQ' );
		wordpress_kit_register_pattern_file( 'medical-ru-doctors-directory', 'Medical RU Doctors Directory' );
		wordpress_kit_register_pattern_file( 'medical-ru-prices-directory', 'Medical RU Prices Directory' );
		wordpress_kit_register_pattern_file( 'switch-cards', 'Offer Carousel: 3 Variants' );
		wordpress_kit_register_pattern_file( 'medical-hero', 'Medical Hero' );
		wordpress_kit_register_pattern_file( 'medical-trust-bar', 'Medical Trust Bar' );
		wordpress_kit_register_pattern_file( 'medical-services', 'Medical Services' );
		wordpress_kit_register_pattern_file( 'medical-specialists', 'Medical Specialists' );
		wordpress_kit_register_pattern_file( 'medical-care-path', 'Medical Care Path' );
		wordpress_kit_register_pattern_file( 'medical-pricing', 'Medical Pricing' );
		wordpress_kit_register_pattern_file( 'medical-reviews-faq', 'Medical Reviews FAQ' );
		wordpress_kit_register_pattern_file( 'medical-contact', 'Medical Contact' );
	}
);

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		wp_enqueue_style(
			'wordpress-kit-style',
			get_stylesheet_uri(),
			array(),
			wp_get_theme()->get( 'Version' )
		);

		wp_enqueue_script(
			'wordpress-kit-frontend',
			get_theme_file_uri( 'assets/js/frontend.js' ),
			array(),
			wp_get_theme()->get( 'Version' ),
			true
		);
	}
);
