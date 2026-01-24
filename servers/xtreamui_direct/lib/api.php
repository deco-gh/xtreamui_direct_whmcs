<?php

/**
 * XtreamUI Direct API Class
 * Handles session-based authentication with XtreamUI panel
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

class XtreamUIAPI
{
    private $panelUrl;
    private $username;
    private $password;
    private $cookieFile;
    private $timeout = 30;
    private $loggedIn = false;

    public function __construct($panelUrl, $username, $password)
    {
        $this->panelUrl = rtrim($panelUrl, '/');
        $this->username = $username;
        $this->password = $password;
        $this->cookieFile = sys_get_temp_dir() . '/xtreamui_' . md5($panelUrl . $username) . '.cookies';
    }

    /**
     * Login to the panel and establish session
     */
    protected function login()
    {
        if ($this->loggedIn) {
            return true;
        }

        // Clear old cookies
        if (file_exists($this->cookieFile)) {
            unlink($this->cookieFile);
        }

        // Get initial page to establish session
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->panelUrl . '/',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_COOKIEFILE => $this->cookieFile,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_FOLLOWLOCATION => true
        ]);
        curl_exec($ch);
        curl_close($ch);

        // Now login
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->panelUrl . '/login.php',
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'username' => $this->username,
                'password' => $this->password
            ]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_COOKIEFILE => $this->cookieFile,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_FOLLOWLOCATION => true
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // Check if login succeeded by looking for welcome message or dashboard elements
        if (strpos($response, 'Welcome') !== false || strpos($response, 'Dashboard') !== false || strpos($response, 'Logout') !== false) {
            $this->loggedIn = true;
            return true;
        }

        throw new Exception('Login failed - check credentials');
    }

    /**
     * Make authenticated request to panel
     */
    protected function request($endpoint, $data = [], $method = 'POST')
    {
        $this->login();

        $url = $this->panelUrl . '/' . ltrim($endpoint, '/');

        $ch = curl_init();
        $opts = [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_COOKIEFILE => $this->cookieFile,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_FOLLOWLOCATION => true
        ];

        if ($method === 'POST' && !empty($data)) {
            $opts[CURLOPT_POST] = true;
            $opts[CURLOPT_POSTFIELDS] = http_build_query($data);
        }

        curl_setopt_array($ch, $opts);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        // Redact sensitive data before logging
        $sanitizedData = $data;
        $sensitiveKeys = ['password', 'mac_address_mag', 'mac'];
        foreach ($sensitiveKeys as $key) {
            if (isset($sanitizedData[$key])) {
                $sanitizedData[$key] = '[REDACTED]';
            }
        }

        $responseLength = is_string($response) ? strlen($response) : 0;

        logModuleCall(
            'xtreamui_direct',
            $endpoint,
            $sanitizedData,
            ['http_code' => $httpCode, 'response_length' => $responseLength, 'curl_error' => $curlError]
        );

        if ($response === false || $curlError) {
            throw new Exception("Connection error: " . $curlError);
        }

        return $response;
    }

    /**
     * Make API request (for JSON endpoints)
     */
    private function apiRequest($action)
    {
        $this->login();

        $url = $this->panelUrl . '/api.php?action=' . $action;

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_COOKIEFILE => $this->cookieFile,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => false
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true);
    }

    /**
     * Get reseller dashboard info (for testing connection)
     */
    public function getDashboard()
    {
        return $this->apiRequest('reseller_dashboard');
    }

    /**
     * Get package info
     */
    public function getPackageInfo($packageId)
    {
        return $this->apiRequest('get_package&package_id=' . $packageId);
    }

    /**
     * Get all users from the DataTables AJAX endpoint
     */
    protected function getUsersList()
    {
        $this->login();

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->panelUrl . '/table_search.php?id=users',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_COOKIEFILE => $this->cookieFile,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => false
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $json = json_decode($response, true);
        return $json['data'] ?? [];
    }

    /**
     * Find user by username in the panel
     * Returns user ID if found, null otherwise
     */
    public function findUserByUsername($username)
    {
        $users = $this->getUsersList();

        foreach ($users as $row) {
            $rowStr = implode(' ', (array)$row);
            if (stripos($rowStr, $username) !== false) {
                // User ID is in first column
                return $row[0] ?? null;
            }
        }

        return null;
    }

    /**
     * Find user by reseller notes (WHMCS service ID)
     */
    public function findUserByNotes($notes)
    {
        $users = $this->getUsersList();

        foreach ($users as $row) {
            $rowStr = implode(' ', (array)$row);
            if (stripos($rowStr, $notes) !== false) {
                // User ID is in first column
                return $row[0] ?? null;
            }
        }

        return null;
    }

    /**
     * Find user and return full row data including credentials
     */
    public function findUserFullData($notes)
    {
        $users = $this->getUsersList();

        foreach ($users as $row) {
            $rowStr = implode(' ', (array)$row);
            if (stripos($rowStr, $notes) !== false) {
                // Parse username from link: <a href="./user_reseller.php?id=123">username
                $username = '';
                $password = '';

                if (isset($row[1]) && preg_match('/>([^<]+)$/', $row[1], $m)) {
                    $username = trim($m[1]);
                }
                if (isset($row[2])) {
                    $password = trim(strip_tags($row[2]));
                }

                return [
                    'user_id' => $row[0] ?? null,
                    'username' => $username,
                    'password' => $password
                ];
            }
        }

        return null;
    }

    /**
     * Resolve user ID from userdata array
     * Checks user_id, reseller_notes, then username in order
     *
     * @param array $userdata User data array with optional user_id, reseller_notes, username
     * @return string|null User ID if found
     * @throws Exception If user not found in panel
     */
    protected function resolveUserId(array $userdata): ?string
    {
        if (!empty($userdata['user_id'])) {
            return $userdata['user_id'];
        }

        if (!empty($userdata['reseller_notes'])) {
            $userId = $this->findUserByNotes($userdata['reseller_notes']);
            if ($userId) {
                return $userId;
            }
        }

        if (!empty($userdata['username'])) {
            $userId = $this->findUserByUsername($userdata['username']);
            if ($userId) {
                return $userId;
            }
        }

        throw new Exception('User not found in panel');
    }

    /**
     * Edit an existing user's details
     *
     * @param array $userdata User data with username, password, mac, reseller_notes
     * @return array Success result
     * @throws Exception If user not found or edit fails
     */
    public function editUser(array $userdata): array
    {
        $userId = $this->resolveUserId($userdata);

        $formData = [
            'edit' => $userId,
            'reseller_notes' => $userdata['reseller_notes'] ?? '',
        ];

        // Only include fields that are provided
        if (!empty($userdata['username'])) {
            $formData['username'] = $userdata['username'];
        }
        if (!empty($userdata['password'])) {
            $formData['password'] = $userdata['password'];
        }
        if (!empty($userdata['mac'])) {
            $formData['is_mag'] = 'on';
            $formData['mac_address_mag'] = $userdata['mac'];
        }

        $formData['submit_user'] = 'Update';

        $response = $this->request('user_reseller.php?id=' . $userId, $formData);

        // Check for success indicators
        if (strpos($response, 'success') !== false ||
            strpos($response, 'updated') !== false ||
            strpos($response, 'saved') !== false) {
            return ['success' => true];
        }

        // Try to extract error message
        if (preg_match('/alert[^>]*>([^<]+)</i', $response, $matches)) {
            throw new Exception($matches[1]);
        }

        return ['success' => true, 'note' => 'Edit request sent'];
    }

    /**
     * Create a new user
     */
    public function createUser($userdata)
    {
        $formData = [
            'username' => $userdata['username'] ?? '',
            'password' => $userdata['password'] ?? '',
            'package' => $userdata['package'] ?? '',
            'reseller_notes' => $userdata['reseller_notes'] ?? '',
            'submit_user' => 'Purchase'
        ];

        // For MAG devices
        if (!empty($userdata['mac'])) {
            $formData['is_mag'] = 'on';
            $formData['mac_address_mag'] = $userdata['mac'];
        }

        $response = $this->request('user_reseller.php', $formData);

        // Check for success indicators
        if (strpos($response, 'success') !== false ||
            strpos($response, 'created') !== false ||
            strpos($response, 'added') !== false) {
            return ['success' => true];
        }

        // Try to extract error message
        if (preg_match('/alert[^>]*>([^<]+)</i', $response, $matches)) {
            throw new Exception($matches[1]);
        }

        // Check if we got redirected to user list (success)
        if (strpos($response, 'reg_users.php') !== false || strpos($response, 'User List') !== false) {
            return ['success' => true];
        }

        return ['success' => true, 'note' => 'Request sent'];
    }

    /**
     * Extend/renew user subscription
     */
    public function renewUser($userdata)
    {
        $userId = $this->resolveUserId($userdata);

        $formData = [
            'edit' => $userId,
            'package' => $userdata['package'] ?? '',
            'username' => $userdata['username'] ?? '',
            'reseller_notes' => $userdata['reseller_notes'] ?? '',
            'submit_user' => 'Purchase'
        ];

        $response = $this->request('user_reseller.php?id=' . $userId, $formData);

        // Check for success
        if (strpos($response, 'success') !== false ||
            strpos($response, 'extended') !== false ||
            strpos($response, 'updated') !== false) {
            return ['success' => true];
        }

        return ['success' => true, 'note' => 'Extension request sent'];
    }

    /**
     * Disable user (suspend)
     */
    public function disableUser($userdata)
    {
        $userId = $this->resolveUserId($userdata);

        // Try the disable endpoint/action
        $response = $this->request('user_reseller.php?id=' . $userId . '&disable=1', []);

        return ['success' => true];
    }

    /**
     * Enable user (unsuspend)
     */
    public function enableUser($userdata)
    {
        $userId = $this->resolveUserId($userdata);

        // Try the enable endpoint/action
        $response = $this->request('user_reseller.php?id=' . $userId . '&enable=1', []);

        return ['success' => true];
    }

    /**
     * Delete user
     */
    public function deleteUser($userdata)
    {
        $userId = $this->resolveUserId($userdata);

        // Try delete endpoint
        $response = $this->request('user_reseller.php?id=' . $userId . '&delete=1', []);

        return ['success' => true];
    }

    /**
     * Get user info
     */
    public function getUserInfo($userdata)
    {
        $userId = $this->resolveUserId($userdata);

        $response = $this->request('user_reseller.php?id=' . $userId, [], 'GET');

        $info = ['user_id' => $userId];

        // Extract username
        if (preg_match('/name="username"[^>]*value="([^"]+)"/', $response, $matches)) {
            $info['username'] = $matches[1];
        }

        // Extract expiry date
        if (preg_match('/name="exp_date"[^>]*value="([^"]+)"/', $response, $matches)) {
            $info['exp_date'] = $matches[1];
        }

        // Extract max connections
        if (preg_match('/name="max_connections"[^>]*value="([^"]+)"/', $response, $matches)) {
            $info['max_connections'] = $matches[1];
        }

        return $info;
    }

    /**
     * Check if user exists
     */
    public function userExists($username, $mac = null)
    {
        try {
            $userId = $this->findUserByUsername($username);
            return $userId !== null;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Test connection to panel
     */
    public function testConnection()
    {
        $dashboard = $this->getDashboard();

        if (isset($dashboard['credits']) || isset($dashboard['active_accounts'])) {
            return true;
        }

        throw new Exception('Could not verify panel connection');
    }

    /**
     * Get available packages from the panel
     * Returns array of [id => name] for use in dropdowns
     */
    public function getPackages()
    {
        $response = $this->request('user_reseller.php', [], 'GET');

        $packages = [];

        // Look for package dropdown - common patterns in XtreamUI
        // Pattern 1: <select name="package"...><option value="ID">Name</option>
        if (preg_match('/<select[^>]*name=["\']?package["\']?[^>]*>(.*?)<\/select>/is', $response, $selectMatch)) {
            if (preg_match_all('/<option[^>]*value=["\']?(\d+)["\']?[^>]*>([^<]+)<\/option>/i', $selectMatch[1], $optionMatches, PREG_SET_ORDER)) {
                foreach ($optionMatches as $match) {
                    $packages[$match[1]] = trim($match[2]);
                }
            }
        }

        // Pattern 2: Look for package_id select
        if (empty($packages) && preg_match('/<select[^>]*name=["\']?package_id["\']?[^>]*>(.*?)<\/select>/is', $response, $selectMatch)) {
            if (preg_match_all('/<option[^>]*value=["\']?(\d+)["\']?[^>]*>([^<]+)<\/option>/i', $selectMatch[1], $optionMatches, PREG_SET_ORDER)) {
                foreach ($optionMatches as $match) {
                    $packages[$match[1]] = trim($match[2]);
                }
            }
        }

        // Pattern 3: Look for any select with "package" in id attribute
        if (empty($packages) && preg_match('/<select[^>]*id=["\']?[^"\']*package[^"\']*["\']?[^>]*>(.*?)<\/select>/is', $response, $selectMatch)) {
            if (preg_match_all('/<option[^>]*value=["\']?(\d+)["\']?[^>]*>([^<]+)<\/option>/i', $selectMatch[1], $optionMatches, PREG_SET_ORDER)) {
                foreach ($optionMatches as $match) {
                    $packages[$match[1]] = trim($match[2]);
                }
            }
        }

        return $packages;
    }

    /**
     * Make request method accessible for package fetching during config
     * This is a public wrapper for testing/config purposes
     */
    public function fetchPage($endpoint)
    {
        return $this->request($endpoint, [], 'GET');
    }
}
