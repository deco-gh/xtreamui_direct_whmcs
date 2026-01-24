<?php
/**
 * PHPUnit Bootstrap for XtreamUI Direct
 *
 * Sets up the test environment by defining WHMCS constant
 * and loading necessary files.
 */

// Define WHMCS constant to allow file loading
define('WHMCS', true);

// Mock WHMCS functions that don't exist outside WHMCS
if (!function_exists('logModuleCall')) {
    function logModuleCall($module, $action, $request, $response, $data = '', $vars = []) {
        // No-op for testing
    }
}

// Autoload
require_once __DIR__ . '/../vendor/autoload.php';

// Load the API class
require_once __DIR__ . '/../servers/xtreamui_direct/lib/api.php';
