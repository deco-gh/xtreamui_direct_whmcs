<?php
/**
 * XtreamUI Direct - WHMCS Addon Module
 * Companion addon for the xtreamui_direct server module
 * Provides global settings and email templates
 */

use WHMCS\Database\Capsule;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

function xtreamui_direct_config()
{
    return [
        'name' => 'XtreamUI Direct',
        'description' => 'Settings and email templates for the XtreamUI Direct server module.',
        'author' => 'Decobus',
        'language' => 'english',
        'version' => '1.0',
        'fields' => [
            'limit' => [
                'FriendlyName' => 'Limit Products',
                'Type' => 'yesno',
                'SimpleMode' => true,
                'Description' => 'Limit to only 1 active product per customer to prevent multiple lines.',
                'Default' => ''
            ],
            'allow_edit' => [
                'FriendlyName' => 'Allow User Edit',
                'Type' => 'yesno',
                'SimpleMode' => true,
                'Description' => 'Allow users to edit their credentials or MAC address in the client area.',
                'Default' => 'on'
            ],
            'enable_player' => [
                'FriendlyName' => 'Enable Player',
                'Type' => 'yesno',
                'SimpleMode' => true,
                'Description' => 'Allow users to watch streams from the client area (requires HLS enabled).',
                'Default' => 'on'
            ]
        ]
    ];
}

function xtreamui_direct_activate()
{
    // Create email templates
    $m3uTemplate = 'XtreamUI Direct M3U Email';
    $magTemplate = 'XtreamUI Direct MAG Email';
    $subject = 'Welcome to {$company_name}';

    $m3uMessage = '<div>Dear {$client_name},</div>
<div>&nbsp;</div>
<div>Thanks for purchasing our service!</div>
<div>{$service_product_name} has been activated.</div>
<div>&nbsp;</div>
<div><strong>M3U Playlist URL:</strong></div>
<div>{$panel_address}get.php?username={$service_username}&amp;password={$service_password}&amp;type=m3u_plus&amp;output=ts</div>
<div>&nbsp;</div>
<div><strong>Your Credentials:</strong></div>
<div>Username: {$service_username}</div>
<div>Password: {$service_password}</div>
<div>&nbsp;</div>
<div>You can manage your service from the client area at any time.</div>';

    $magMessage = '<div>Dear {$client_name},</div>
<div>&nbsp;</div>
<div>Thanks for purchasing our service!</div>
<div>{$service_product_name} has been activated.</div>
<div>&nbsp;</div>
<div><strong>MAG Portal URL:</strong> {$panel_address}c</div>
<div>&nbsp;</div>
<div>Your device has been registered and is ready to use.</div>';

    try {
        // Check if templates already exist
        $existing = Capsule::table('tblemailtemplates')
            ->whereIn('name', [$m3uTemplate, $magTemplate])
            ->count();

        if ($existing == 0) {
            Capsule::table('tblemailtemplates')->insert([
                [
                    'type' => 'product',
                    'name' => $m3uTemplate,
                    'subject' => $subject,
                    'message' => $m3uMessage,
                    'disabled' => 0,
                    'custom' => 1,
                    'plaintext' => 0
                ],
                [
                    'type' => 'product',
                    'name' => $magTemplate,
                    'subject' => $subject,
                    'message' => $magMessage,
                    'disabled' => 0,
                    'custom' => 1,
                    'plaintext' => 0
                ]
            ]);
        }

        return [
            'status' => 'success',
            'description' => 'XtreamUI Direct addon activated. Email templates created.'
        ];

    } catch (\Exception $e) {
        return [
            'status' => 'error',
            'description' => 'Activation error: ' . $e->getMessage()
        ];
    }
}

function xtreamui_direct_deactivate()
{
    try {
        // Remove email templates
        Capsule::table('tblemailtemplates')
            ->where('name', '=', 'XtreamUI Direct M3U Email')
            ->delete();

        Capsule::table('tblemailtemplates')
            ->where('name', '=', 'XtreamUI Direct MAG Email')
            ->delete();

        return [
            'status' => 'success',
            'description' => 'XtreamUI Direct addon deactivated. Email templates removed.'
        ];

    } catch (\Exception $e) {
        return [
            'status' => 'error',
            'description' => 'Deactivation error: ' . $e->getMessage()
        ];
    }
}

function xtreamui_direct_upgrade($vars)
{
    $version = $vars['version'];

    // Future upgrade logic here
    // if ($version < 1.1) { ... }
}

function xtreamui_direct_output($vars)
{
    $modulelink = $vars['modulelink'];
    $version = $vars['version'];

    echo '<h2>XtreamUI Direct Settings</h2>';
    echo '<p>Configure global settings for the XtreamUI Direct server module using the fields above.</p>';

    echo '<h3>Email Templates</h3>';
    echo '<p>The following email templates are available for use with your products:</p>';
    echo '<ul>';
    echo '<li><strong>XtreamUI Direct M3U Email</strong> - Welcome email with M3U playlist URL and credentials</li>';
    echo '<li><strong>XtreamUI Direct MAG Email</strong> - Welcome email for MAG device customers</li>';
    echo '</ul>';
    echo '<p>You can customize these templates in <a href="configemailtemplates.php">Setup &gt; Email Templates</a> under the Product/Service category.</p>';

    echo '<h3>Server Module</h3>';
    echo '<p>This addon works with the <strong>xtreamui_direct</strong> server module. ';
    echo 'Configure your products to use the "Xtreamui_direct" module in Module Settings.</p>';
}
