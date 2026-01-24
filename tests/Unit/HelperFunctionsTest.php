<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Tests for helper functions in the server module
 */
class HelperFunctionsTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        // Load the server module functions
        require_once __DIR__ . '/../../servers/xtreamui_direct/xtreamui_direct.php';
    }

    /**
     * Test that generateCredentials returns valid structure
     */
    public function testGenerateCredentialsReturnsArray(): void
    {
        $creds = xtreamui_direct_generateCredentials();

        $this->assertIsArray($creds);
        $this->assertArrayHasKey('username', $creds);
        $this->assertArrayHasKey('password', $creds);
    }

    /**
     * Test that generated credentials have correct length
     */
    public function testGenerateCredentialsLength(): void
    {
        $creds = xtreamui_direct_generateCredentials();

        $this->assertEquals(8, strlen($creds['username']));
        $this->assertEquals(8, strlen($creds['password']));
    }

    /**
     * Test that generated credentials contain only valid characters
     */
    public function testGenerateCredentialsCharacters(): void
    {
        $creds = xtreamui_direct_generateCredentials();
        $validChars = 'abcdefghijklmnopqrstuvwxyz0123456789';

        for ($i = 0; $i < strlen($creds['username']); $i++) {
            $this->assertStringContainsString(
                $creds['username'][$i],
                $validChars,
                "Username contains invalid character: {$creds['username'][$i]}"
            );
        }

        for ($i = 0; $i < strlen($creds['password']); $i++) {
            $this->assertStringContainsString(
                $creds['password'][$i],
                $validChars,
                "Password contains invalid character: {$creds['password'][$i]}"
            );
        }
    }

    /**
     * Test that multiple calls produce different results (randomness)
     */
    public function testGenerateCredentialsRandomness(): void
    {
        $results = [];
        for ($i = 0; $i < 10; $i++) {
            $creds = xtreamui_direct_generateCredentials();
            $results[] = $creds['username'] . ':' . $creds['password'];
        }

        // All 10 results should be unique (extremely unlikely to collide)
        $unique = array_unique($results);
        $this->assertCount(10, $unique, 'Generated credentials should be unique across calls');
    }

    /**
     * Test getPackageId returns correct package based on billing cycle
     */
    public function testGetPackageIdMonthly(): void
    {
        $params = $this->createMockParams('Monthly', [
            'configoption5' => '1',
            'configoption9' => '10',
        ]);

        $packageId = xtreamui_direct_getPackageId($params);
        $this->assertEquals('10', $packageId);
    }

    /**
     * Test getPackageId falls back to configoption5 when cycle-specific not set
     */
    public function testGetPackageIdFallback(): void
    {
        $params = $this->createMockParams('Monthly', [
            'configoption5' => '1',
            'configoption9' => '',
        ]);

        $packageId = xtreamui_direct_getPackageId($params);
        $this->assertEquals('1', $packageId);
    }

    /**
     * Test getPackageId for quarterly billing
     */
    public function testGetPackageIdQuarterly(): void
    {
        $params = $this->createMockParams('Quarterly', [
            'configoption5' => '1',
            'configoption10' => '20',
        ]);

        $packageId = xtreamui_direct_getPackageId($params);
        $this->assertEquals('20', $packageId);
    }

    /**
     * Test getPackageId for semi-annual billing
     */
    public function testGetPackageIdSemiAnnually(): void
    {
        $params = $this->createMockParams('Semi-Annually', [
            'configoption5' => '1',
            'configoption11' => '30',
        ]);

        $packageId = xtreamui_direct_getPackageId($params);
        $this->assertEquals('30', $packageId);
    }

    /**
     * Test getPackageId for annual billing
     */
    public function testGetPackageIdAnnually(): void
    {
        $params = $this->createMockParams('Annually', [
            'configoption5' => '1',
            'configoption12' => '40',
        ]);

        $packageId = xtreamui_direct_getPackageId($params);
        $this->assertEquals('40', $packageId);
    }

    /**
     * Test getPackageId for unknown billing cycle uses default
     */
    public function testGetPackageIdDefault(): void
    {
        $params = $this->createMockParams('One Time', [
            'configoption5' => '99',
        ]);

        $packageId = xtreamui_direct_getPackageId($params);
        $this->assertEquals('99', $packageId);
    }

    /**
     * Test buildUserData creates correct structure
     */
    public function testBuildUserDataBasic(): void
    {
        $params = $this->createMockParams('Monthly', [
            'configoption5' => '1',
        ]);
        $params['username'] = 'testuser';
        $params['password'] = 'testpass';
        $params['serviceid'] = '12345';
        $params['customfields'] = [];

        $userData = xtreamui_direct_buildUserData($params);

        $this->assertEquals('testuser', $userData['username']);
        $this->assertEquals('testpass', $userData['password']);
        $this->assertEquals('WHMCS:12345', $userData['reseller_notes']);
    }

    /**
     * Test buildUserData handles MAC address from custom fields
     */
    public function testBuildUserDataWithMacAddress(): void
    {
        $params = $this->createMockParams('Monthly', ['configoption5' => '1']);
        $params['username'] = 'testuser';
        $params['password'] = 'testpass';
        $params['serviceid'] = '12345';
        $params['customfields'] = [
            'MAC Address' => '00:1a:2b:3c:4d:5e'
        ];

        $userData = xtreamui_direct_buildUserData($params);

        $this->assertEquals('00:1A:2B:3C:4D:5E', $userData['mac']);
    }

    /**
     * Test buildUserData uses custom username/password from order form
     */
    public function testBuildUserDataCustomCredentials(): void
    {
        $params = $this->createMockParams('Monthly', ['configoption5' => '1']);
        $params['username'] = 'default';
        $params['password'] = 'default';
        $params['serviceid'] = '12345';
        $params['customfields'] = [
            'Username' => 'customuser',
            'Password' => 'custompass'
        ];

        $userData = xtreamui_direct_buildUserData($params);

        $this->assertEquals('customuser', $userData['username']);
        $this->assertEquals('custompass', $userData['password']);
    }

    /**
     * Helper to create mock params array
     */
    private function createMockParams(string $billingCycle, array $configOptions): array
    {
        $model = new class($billingCycle) {
            public $billingcycle;
            public function __construct($cycle) {
                $this->billingcycle = $cycle;
            }
        };

        $params = [
            'model' => $model,
        ];

        foreach ($configOptions as $key => $value) {
            $params[$key] = $value;
        }

        return $params;
    }
}
