<?php

/**
 * XtreamUI Direct - WHMCS Server Module
 * Drop-in replacement for Fancy Reseller with direct panel integration
 *
 * Config options match fancy_reseller for easy migration:
 * - configoption1 = Panel Username
 * - configoption2 = Panel Password
 * - configoption3 = Panel URL
 * - configoption4 = Reseller DNS (customer-facing)
 * - configoption5 = Package ID (one-time)
 * - configoption6 = Is MAG
 * - configoption7 = Is Trial
 * - configoption8 = API Key (unused, for compatibility)
 * - configoption9 = Monthly Package
 * - configoption10 = Quarterly Package
 * - configoption11 = Semi-Annual Package
 * - configoption12 = Annual Package
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

require_once __DIR__ . '/lib/api.php';

use WHMCS\Database\Capsule;
use WHMCS\Product\Product;

function xtreamui_direct_MetaData()
{
    return [
        'DisplayName' => 'XtreamUI Direct',
        'APIVersion' => '1.1',
        'RequiresServer' => true,  // Keep true for WHMCS compatibility
        'DefaultNonSSLPort' => '7392',
        'DefaultSSLPort' => '7392'
    ];
}

function xtreamui_direct_ConfigOptions($params)
{
    // Try to fetch packages from panel if credentials are configured
    $packages = [];
    $connectionStatus = '';
    $packageDescription = '';

    $product = null;
    if (isset($_POST['id'])) {
        $product = Product::find($_POST['id']);
    }

    if ($product && !empty($product['configoption3']) && !empty($product['configoption1'])) {
        try {
            $api = new XtreamUIAPI(
                $product['configoption3'],
                $product['configoption1'],
                html_entity_decode($product['configoption2'])
            );

            $dashboard = $api->getDashboard();
            if (isset($dashboard['credits'])) {
                $connectionStatus = '<b style="color:green">CONNECTED</b> (Credits: ' . $dashboard['credits'] . ')';

                // Fetch packages from the panel
                $packages = $api->getPackages();

                if (empty($packages)) {
                    $packageDescription = '<span style="color:orange">No packages found - check panel permissions</span>';
                } else {
                    $packageDescription = 'Select a package from the dropdown';
                }
            }
        } catch (Exception $e) {
            $errorMsg = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
            $connectionStatus = '<b style="color:red">CONNECTION ERROR:</b> ' . $errorMsg;
            $packageDescription = '<span style="color:red">Enter panel credentials and Save to test connection</span>';
        }
    } else {
        $connectionStatus = '<b style="color:orange">NOT CONFIGURED</b>';
        $packageDescription = '<span style="color:orange">Enter panel credentials and Save to test connection</span>';
    }

    // If no packages fetched, use text input fallback
    if (empty($packages)) {
        return [
            // configoption1
            'username' => [
                'FriendlyName' => 'Panel Username',
                'Type' => 'text',
                'Size' => '50',
                'SimpleMode' => true,
                'Description' => 'Reseller login username. ' . $connectionStatus
            ],
            // configoption2
            'password' => [
                'FriendlyName' => 'Panel Password',
                'Type' => 'text',
                'Size' => '50',
                'SimpleMode' => true,
                'Description' => 'Reseller login password.'
            ],
            // configoption3
            'url' => [
                'FriendlyName' => 'Panel URL',
                'Type' => 'text',
                'Size' => '100',
                'SimpleMode' => true,
                'Description' => 'Example: http://89.187.179.148:7392/ (include trailing slash)'
            ],
            // configoption4
            'Reseller DNS' => [
                'FriendlyName' => 'Customer Portal URL',
                'Type' => 'text',
                'Size' => '100',
                'SimpleMode' => true,
                'Description' => 'URL shown to customers for M3U/portal access. Example: http://stream.example.com:8080/'
            ],
            // configoption5
            'Package' => [
                'FriendlyName' => 'Package ID',
                'Type' => 'text',
                'Size' => '10',
                'SimpleMode' => true,
                'Description' => 'Package ID for one-time purchases. ' . $packageDescription
            ],
            // configoption6
            'Is Mag' => [
                'FriendlyName' => 'MAG Device',
                'Type' => 'yesno',
                'SimpleMode' => true,
                'Description' => 'Check if this provisions a MAG set-top box (uses MAC address).'
            ],
            // configoption7
            'Is Trial' => [
                'FriendlyName' => 'Trial Product',
                'Type' => 'yesno',
                'SimpleMode' => true,
                'Description' => 'Check if this is a trial product.'
            ],
            // configoption8
            'API Key' => [
                'FriendlyName' => 'API Key',
                'Type' => 'text',
                'Size' => '100',
                'Description' => 'Not used in direct mode - for compatibility only.'
            ],
            // configoption9
            'Monthly Package' => [
                'FriendlyName' => 'Monthly Package ID',
                'Type' => 'text',
                'Size' => '10',
                'Description' => 'Package ID for monthly billing cycle'
            ],
            // configoption10
            'Quarterly Package' => [
                'FriendlyName' => 'Quarterly Package ID',
                'Type' => 'text',
                'Size' => '10',
                'Description' => 'Package ID for quarterly billing cycle'
            ],
            // configoption11
            'Semi Annual Package' => [
                'FriendlyName' => 'Semi-Annual Package ID',
                'Type' => 'text',
                'Size' => '10',
                'Description' => 'Package ID for semi-annual billing cycle'
            ],
            // configoption12
            'Annual Package' => [
                'FriendlyName' => 'Annual Package ID',
                'Type' => 'text',
                'Size' => '10',
                'Description' => 'Package ID for annual billing cycle'
            ]
        ];
    }

    // Return dropdown config when packages are available
    return [
        // configoption1
        'username' => [
            'FriendlyName' => 'Panel Username',
            'Type' => 'text',
            'Size' => '50',
            'SimpleMode' => true,
            'Description' => 'Reseller login username. ' . $connectionStatus
        ],
        // configoption2
        'password' => [
            'FriendlyName' => 'Panel Password',
            'Type' => 'text',
            'Size' => '50',
            'SimpleMode' => true,
            'Description' => 'Reseller login password.'
        ],
        // configoption3
        'url' => [
            'FriendlyName' => 'Panel URL',
            'Type' => 'text',
            'Size' => '100',
            'SimpleMode' => true,
            'Description' => 'Example: http://89.187.179.148:7392/ (include trailing slash)'
        ],
        // configoption4
        'Reseller DNS' => [
            'FriendlyName' => 'Customer Portal URL',
            'Type' => 'text',
            'Size' => '100',
            'SimpleMode' => true,
            'Description' => 'URL shown to customers for M3U/portal access. Example: http://stream.example.com:8080/'
        ],
        // configoption5
        'Packages' => [
            'FriendlyName' => 'Package',
            'Type' => 'dropdown',
            'Size' => '25',
            'SimpleMode' => true,
            'Options' => $packages,
            'Description' => 'Use this dropdown for One Time packages, for recurring use Advanced Mode'
        ],
        // configoption6
        'Is Mag' => [
            'FriendlyName' => 'MAG Device',
            'Type' => 'yesno',
            'SimpleMode' => true,
            'Description' => 'Check if this provisions a MAG set-top box (uses MAC address).'
        ],
        // configoption7
        'Is Trial' => [
            'FriendlyName' => 'Trial Product',
            'Type' => 'yesno',
            'SimpleMode' => true,
            'Description' => 'Check if this is a trial product.'
        ],
        // configoption8
        'API Key' => [
            'FriendlyName' => 'API Key',
            'Type' => 'text',
            'Size' => '100',
            'Description' => 'Not used in direct mode - for compatibility only.'
        ],
        // configoption9
        'Monthly Package' => [
            'FriendlyName' => 'Monthly Package',
            'Type' => 'dropdown',
            'Size' => '25',
            'Options' => $packages,
            'Description' => 'Package for monthly billing cycle'
        ],
        // configoption10
        'Quarterly Package' => [
            'FriendlyName' => 'Quarterly Package',
            'Type' => 'dropdown',
            'Size' => '25',
            'Options' => $packages,
            'Description' => 'Package for quarterly billing cycle'
        ],
        // configoption11
        'Semi Annual Package' => [
            'FriendlyName' => 'Semi-Annual Package',
            'Type' => 'dropdown',
            'Size' => '25',
            'Options' => $packages,
            'Description' => 'Package for semi-annual billing cycle'
        ],
        // configoption12
        'Annual Package' => [
            'FriendlyName' => 'Annual Package',
            'Type' => 'dropdown',
            'Size' => '25',
            'Options' => $packages,
            'Description' => 'Package for annual billing cycle'
        ]
    ];
}

/**
 * Get API instance from params
 */
function xtreamui_direct_getAPI($params)
{
    return new XtreamUIAPI(
        $params['configoption3'],
        $params['configoption1'],
        html_entity_decode($params['configoption2'])
    );
}

/**
 * Get the appropriate package ID based on billing cycle
 */
function xtreamui_direct_getPackageId($params)
{
    $cycle = $params['model']->billingcycle ?? '';

    switch ($cycle) {
        case 'Monthly':
            return !empty($params['configoption9']) ? $params['configoption9'] : $params['configoption5'];
        case 'Quarterly':
            return !empty($params['configoption10']) ? $params['configoption10'] : $params['configoption5'];
        case 'Semi-Annually':
            return !empty($params['configoption11']) ? $params['configoption11'] : $params['configoption5'];
        case 'Annually':
            return !empty($params['configoption12']) ? $params['configoption12'] : $params['configoption5'];
        default:
            return $params['configoption5'];
    }
}

/**
 * Build user data array from WHMCS params
 */
function xtreamui_direct_buildUserData($params)
{
    $data = [
        'username' => $params['username'] ?? '',
        'password' => $params['password'] ?? '',
        'package' => xtreamui_direct_getPackageId($params),
        'reseller_notes' => 'WHMCS:' . ($params['serviceid'] ?? '')
    ];

    // Handle MAG devices
    if (!empty($params['customfields']['MAC Address'])) {
        $data['mac'] = strtoupper($params['customfields']['MAC Address']);
    } elseif (!empty($params['customfields']['MAG Address'])) {
        $data['mac'] = strtoupper($params['customfields']['MAG Address']);
    } elseif (!empty($params['customfields']['MAG'])) {
        $data['mac'] = strtoupper($params['customfields']['MAG']);
    }

    // Custom username/password from order form
    if (!empty($params['customfields']['Username'])) {
        $data['username'] = $params['customfields']['Username'];
    }
    if (!empty($params['customfields']['Password'])) {
        $data['password'] = $params['customfields']['Password'];
    }

    return $data;
}

/**
 * Generate random credentials using cryptographically secure random
 *
 * @param int $length Length of username and password (default: 8)
 * @return array Array with 'username' and 'password' keys
 */
function xtreamui_direct_generateCredentials(int $length = 8): array
{
    $chars = 'abcdefghijklmnopqrstuvwxyz0123456789';
    $charsLength = strlen($chars) - 1;
    $username = '';
    $password = '';

    for ($i = 0; $i < $length; $i++) {
        $username .= $chars[random_int(0, $charsLength)];
        $password .= $chars[random_int(0, $charsLength)];
    }

    return ['username' => $username, 'password' => $password];
}

function xtreamui_direct_CreateAccount(array $params)
{
    try {
        $api = xtreamui_direct_getAPI($params);
        $userdata = xtreamui_direct_buildUserData($params);

        // Generate credentials if not provided (panel may override these)
        if (empty($userdata['username']) || empty($userdata['password'])) {
            $creds = xtreamui_direct_generateCredentials();
            $userdata['username'] = $userdata['username'] ?: $creds['username'];
            $userdata['password'] = $userdata['password'] ?: $creds['password'];
        }

        $result = $api->createUser($userdata);

        if (isset($result['error'])) {
            throw new Exception($result['error']);
        }

        // Panel generates its own credentials - fetch them from the user list
        // Wait a moment for the panel to process
        sleep(1);

        $panelUser = $api->findUserFullData($userdata['reseller_notes']);

        if ($panelUser && !empty($panelUser['username'])) {
            // Use the panel-generated credentials
            $params['model']->serviceProperties->save([
                'Username' => $panelUser['username'],
                'Password' => $panelUser['password']
            ]);
        } else {
            // Fallback to submitted credentials
            $params['model']->serviceProperties->save([
                'Username' => $userdata['username'],
                'Password' => $userdata['password']
            ]);
        }

        return 'success';

    } catch (Exception $e) {
        logModuleCall('xtreamui_direct', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}

function xtreamui_direct_SuspendAccount(array $params)
{
    try {
        $api = xtreamui_direct_getAPI($params);
        $userdata = xtreamui_direct_buildUserData($params);

        $result = $api->disableUser($userdata);

        if (isset($result['error'])) {
            throw new Exception($result['error']);
        }

        return 'success';

    } catch (Exception $e) {
        logModuleCall('xtreamui_direct', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}

function xtreamui_direct_UnsuspendAccount(array $params)
{
    try {
        $api = xtreamui_direct_getAPI($params);
        $userdata = xtreamui_direct_buildUserData($params);

        $result = $api->enableUser($userdata);

        if (isset($result['error'])) {
            throw new Exception($result['error']);
        }

        return 'success';

    } catch (Exception $e) {
        logModuleCall('xtreamui_direct', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}

function xtreamui_direct_TerminateAccount(array $params)
{
    try {
        $api = xtreamui_direct_getAPI($params);
        $userdata = xtreamui_direct_buildUserData($params);

        $result = $api->deleteUser($userdata);

        if (isset($result['error'])) {
            throw new Exception($result['error']);
        }

        return 'success';

    } catch (Exception $e) {
        logModuleCall('xtreamui_direct', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}

function xtreamui_direct_Renew(array $params)
{
    try {
        $api = xtreamui_direct_getAPI($params);
        $userdata = xtreamui_direct_buildUserData($params);

        $result = $api->renewUser($userdata);

        if (isset($result['error'])) {
            throw new Exception($result['error']);
        }

        return 'success';

    } catch (Exception $e) {
        logModuleCall('xtreamui_direct', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}

function xtreamui_direct_ChangePackage(array $params)
{
    try {
        $api = xtreamui_direct_getAPI($params);
        $userdata = xtreamui_direct_buildUserData($params);

        $result = $api->renewUser($userdata);

        if (isset($result['error'])) {
            throw new Exception($result['error']);
        }

        return 'success';

    } catch (Exception $e) {
        logModuleCall('xtreamui_direct', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}

function xtreamui_direct_TestConnection(array $params)
{
    try {
        $api = xtreamui_direct_getAPI($params);
        $api->testConnection();

        return [
            'success' => true,
            'error' => ''
        ];

    } catch (Exception $e) {
        logModuleCall('xtreamui_direct', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    }
}

function xtreamui_direct_AdminCustomButtonArray()
{
    return [
        'Get User Info' => 'getUserInfo'
    ];
}

function xtreamui_direct_getUserInfo(array $params)
{
    try {
        $api = xtreamui_direct_getAPI($params);
        $userdata = xtreamui_direct_buildUserData($params);

        $result = $api->getUserInfo($userdata);

        if (isset($result['error'])) {
            throw new Exception($result['error']);
        }

        return 'User found: ' . ($result['username'] ?? 'N/A') . ', Expires: ' . ($result['exp_date'] ?? 'N/A');

    } catch (Exception $e) {
        logModuleCall('xtreamui_direct', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}

function xtreamui_direct_ClientArea(array $params)
{
    $customAction = isset($_REQUEST['customAction']) ? $_REQUEST['customAction'] : '';

    // Handle edit action
    if ($customAction == 'edit') {
        $mac = isset($_REQUEST['mac']) ? strtoupper($_REQUEST['mac']) : '';

        if (!empty($mac) && !filter_var($mac, FILTER_VALIDATE_MAC)) {
            return [
                'tabOverviewReplacementTemplate' => 'templates/overview.tpl',
                'templateVariables' => [
                    'moduleParams' => $params,
                    'error' => 'Please enter a valid MAC Address'
                ]
            ];
        }

        try {
            $api = xtreamui_direct_getAPI($params);

            $editData = [
                'username' => $_REQUEST['username'] ?? $params['username'],
                'password' => $_REQUEST['password'] ?? $params['password'],
                'mac' => $mac,
                'reseller_notes' => 'WHMCS:' . $params['serviceid']
            ];

            $api->editUser($editData);

            // Update stored credentials
            if (!empty($_REQUEST['username']) && !empty($_REQUEST['password'])) {
                $params['model']->serviceProperties->save([
                    'Username' => $_REQUEST['username'],
                    'Password' => $_REQUEST['password']
                ]);
                $params['username'] = $_REQUEST['username'];
                $params['password'] = $_REQUEST['password'];
            }
        } catch (Exception $e) {
            logModuleCall('xtreamui_direct', 'ClientAreaEdit', $params, $e->getMessage());
        }
    }

    // Get portal URL for customer display
    $portalUrl = !empty($params['configoption4']) ? $params['configoption4'] : $params['configoption3'];
    $portalUrl = rtrim($portalUrl, '/') . '/';

    // Check addon settings for edit/player permissions
    // Looks for xtreamui_direct addon first, falls back to fancy_reseller for migration
    $allowEdit = 'on';
    $enablePlayer = 'on';

    try {
        $editSetting = Capsule::table('tbladdonmodules')
            ->where('module', 'xtreamui_direct')
            ->where('setting', 'allow_edit')
            ->first();
        $playerSetting = Capsule::table('tbladdonmodules')
            ->where('module', 'xtreamui_direct')
            ->where('setting', 'enable_player')
            ->first();

        // Fallback to fancy_reseller if xtreamui_direct addon not installed
        if (!$editSetting) {
            $editSetting = Capsule::table('tbladdonmodules')
                ->where('module', 'fancy_reseller')
                ->where('setting', 'allow_edit')
                ->first();
        }
        if (!$playerSetting) {
            $playerSetting = Capsule::table('tbladdonmodules')
                ->where('module', 'fancy_reseller')
                ->where('setting', 'enable_player')
                ->first();
        }

        if ($editSetting) $allowEdit = $editSetting->value;
        if ($playerSetting) $enablePlayer = $playerSetting->value;
    } catch (Exception $e) {
        // Use defaults
    }

    return [
        'tabOverviewReplacementTemplate' => 'templates/overview.tpl',
        'templateVariables' => [
            'moduleParams' => $params,
            'allowEdit' => $allowEdit,
            'enablePlayer' => $enablePlayer
        ]
    ];
}
