<?php

function like_get_faq_items( int $post_id ): array {
    static $cache = [];

    if ( isset( $cache[ $post_id ] ) ) {
        return $cache[ $post_id ];
    }

    $raw   = get_post_meta( $post_id, 't1_faq_items', true );
    $items = $raw ? json_decode( $raw, true ) : [];

    $cache[ $post_id ] = array_values( array_filter(
        is_array( $items ) ? $items : [],
        fn( $item ) => ( $item['q'] ?? '' ) !== '' || ( $item['a'] ?? '' ) !== ''
    ) );

    return $cache[ $post_id ];
}

// Runs on wp_head — outputs JSON-LD if the current page has FAQ items
add_action( 'wp_head', 'like_faq_json_ld' );
function like_faq_json_ld(): void {
    $post_id = get_the_ID();
    if ( ! $post_id ) return;

    $valid_items = like_get_faq_items( $post_id );

    if ( empty( $valid_items ) ) return;

    $schema = [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => array_map( fn( $item ) => [
            '@type'          => 'Question',
            'name'           => $item['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => $item['a'],
            ],
        ], $valid_items ),
    ];

    echo '<script type="application/ld+json">'
        . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES )
        . '</script>' . "\n";
}

function like_render_faq_block( array $attributes ): string {
	$post_id = get_the_ID();
    if ( ! $post_id ) return '';

    $valid_items = like_get_faq_items( $post_id );

    if ( empty( $valid_items ) ) return '';

    ob_start();
	?>
	<div class="t1-faq">
		<?php if ( ! empty( $attributes['title'] ) ) : ?>
			<h2 class="t1-faq__title"><?php echo esc_html( $attributes['title'] ); ?></h2>
		<?php endif; ?>

		<dl class="t1-faq__list">
			<?php foreach ( $valid_items as $item ) :
				$q = $item['q'] ?? '';
				$a = $item['a'] ?? '';
				if ( $q === '' && $a === '' ) continue;
			?>
				<div class="t1-faq__item">
					<dt class="t1-faq__question"><?php echo esc_html( $q ); ?></dt>
					<dd class="t1-faq__answer"><?php echo wp_kses_post( $a ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
	<?php
	return ob_get_clean();
}