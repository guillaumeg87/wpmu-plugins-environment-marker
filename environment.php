<?php

/**
 * Plugin Name: Environment Marker
 * Add custom background color on Wordpress Admin bar according the environment
 */

function getCurrentEnv(): string
{
	return WP_ENV;
}
function getEnvColor(): string
{
	return match (getCurrentEnv()) {
		'local' => '#2e7d32',
		'staging' => '#1565c0',
		'preprod' => '#ef6c00',
		'prod' => "red",
		default => '#444444',
	};
}

function customAdminBarInfo(): void
{

//	if (envIsProd()) {
//		return;
//	}

	$color = esc_attr(getEnvColor());
	$label = esc_html(strtoupper(getCurrentEnv()));

	echo "
    <style>
        #wpadminbar,
        #adminmenuwrap, #adminmenu, #adminmenuback,
        .elementor-editor-section,
        #wpadminbar .ab-top-menu > li,
        #wpadminbar .ab-top-secondary,
        #wpadminbar .ab-item,
        #wpadminbar .ab-empty-item {
            background: {$color} !important;
        }

        #wpadminbar::after {
            content: 'ENV : {$label}';
            display: inline-block;
            padding: 0 12px;
            color: #fff;
            font-weight: 700;
            line-height: 32px;
        }
    </style>
    ";
}

// Front
add_action('wp_head', 'customAdminBarInfo', 999);

// Back-office
add_action('admin_head', 'customAdminBarInfo', 999);