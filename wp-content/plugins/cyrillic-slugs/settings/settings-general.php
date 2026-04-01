<?php
add_filter( 'wpsf_register_settings_cyr_slugs_settings_general', 'cyr_slugs_settings_general' );
function cyr_slugs_settings_general( $wpsf_settings ) {
	// General Settings section
	$wpsf_settings[] = array(
		'section_id'    => 'general',
		'section_title' => 'Cyrillic Permalinks Settings',
		'section_order' => 1,
		'fields'        => array(
			array(
				'id'      => 'language',
				'title'   => 'Language',
				'desc'    => __(
					'Choose the language preset to use when converting Cyrillic to Latin.',
					'cyrillic-slugs'
				),
				'type'    => 'select',
				'default' => 'RU',
				'choices' => array(
					'BE' => __( 'Belarussian', 'cyrillic-slugs' ),
					'BS' => __( 'Bosnian', 'cyrillic-slugs' ),
					'BG' => __( 'Bulgarian', 'cyrillic-slugs' ),
					'KK' => __( 'Kazakh', 'cyrillic-slugs' ),
					'KY' => __( 'Kyrgyz', 'cyrillic-slugs' ),
					'MK' => __( 'Macedonian', 'cyrillic-slugs' ),
					'MN' => __( 'Mongolian', 'cyrillic-slugs' ),
					'RU' => __( 'Russian', 'cyrillic-slugs' ),
					'SR' => __( 'Serbian', 'cyrillic-slugs' ),
					'TG' => __( 'Tajik', 'cyrillic-slugs' ),
					'UK' => __( 'Ukrainian', 'cyrillic-slugs' ),
				),
			),
		),
	);
	return $wpsf_settings;
}
