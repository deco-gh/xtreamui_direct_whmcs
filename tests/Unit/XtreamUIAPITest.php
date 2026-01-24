<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use XtreamUIAPI;

/**
 * Tests for XtreamUIAPI class
 */
class XtreamUIAPITest extends TestCase
{
    /**
     * Test API constructor sets properties correctly
     */
    public function testConstructorSetsProperties(): void
    {
        $api = new XtreamUIAPI(
            'http://panel.example.com:7392/',
            'testuser',
            'testpass'
        );

        // Use reflection to check private properties
        $reflection = new \ReflectionClass($api);

        $urlProp = $reflection->getProperty('panelUrl');
        $urlProp->setAccessible(true);
        $this->assertEquals('http://panel.example.com:7392', $urlProp->getValue($api));

        $userProp = $reflection->getProperty('username');
        $userProp->setAccessible(true);
        $this->assertEquals('testuser', $userProp->getValue($api));
    }

    /**
     * Test constructor strips trailing slash from URL
     */
    public function testConstructorStripsTrailingSlash(): void
    {
        $api = new XtreamUIAPI(
            'http://panel.example.com:7392///',
            'user',
            'pass'
        );

        $reflection = new \ReflectionClass($api);
        $urlProp = $reflection->getProperty('panelUrl');
        $urlProp->setAccessible(true);

        $this->assertEquals('http://panel.example.com:7392', $urlProp->getValue($api));
    }

    /**
     * Test cookie file path generation
     */
    public function testCookieFilePath(): void
    {
        $api = new XtreamUIAPI(
            'http://panel.example.com:7392/',
            'testuser',
            'testpass'
        );

        $reflection = new \ReflectionClass($api);
        $cookieProp = $reflection->getProperty('cookieFile');
        $cookieProp->setAccessible(true);
        $cookiePath = $cookieProp->getValue($api);

        $this->assertStringStartsWith(sys_get_temp_dir(), $cookiePath);
        $this->assertStringContainsString('xtreamui_', $cookiePath);
        $this->assertStringEndsWith('.cookies', $cookiePath);
    }

    /**
     * Test getPackages parses HTML select correctly
     */
    public function testGetPackagesParsesMockHtml(): void
    {
        $api = $this->createMockApiWithResponse('
            <html>
            <select name="package">
                <option value="1">Monthly Package</option>
                <option value="2">Quarterly Package</option>
                <option value="3">Annual Package</option>
            </select>
            </html>
        ');

        $packages = $api->getPackages();

        $this->assertIsArray($packages);
        $this->assertCount(3, $packages);
        $this->assertEquals('Monthly Package', $packages[1]);
        $this->assertEquals('Quarterly Package', $packages[2]);
        $this->assertEquals('Annual Package', $packages[3]);
    }

    /**
     * Test getPackages handles empty response
     */
    public function testGetPackagesEmptyResponse(): void
    {
        $api = $this->createMockApiWithResponse('<html><body>No packages</body></html>');

        $packages = $api->getPackages();

        $this->assertIsArray($packages);
        $this->assertEmpty($packages);
    }

    /**
     * Test getPackages handles package_id select name
     */
    public function testGetPackagesAlternativeSelectName(): void
    {
        $api = $this->createMockApiWithResponse('
            <html>
            <select name="package_id">
                <option value="10">Premium</option>
                <option value="20">Basic</option>
            </select>
            </html>
        ');

        $packages = $api->getPackages();

        $this->assertCount(2, $packages);
        $this->assertEquals('Premium', $packages[10]);
        $this->assertEquals('Basic', $packages[20]);
    }

    /**
     * Test findUserFullData parses DataTables response
     */
    public function testFindUserFullDataParsesResponse(): void
    {
        $mockData = [
            'data' => [
                ['123', '<a href="./user_reseller.php?id=123">testuser', 'testpass123', 'other', 'WHMCS:456'],
                ['124', '<a href="./user_reseller.php?id=124">otheruser', 'otherpass', 'other', 'WHMCS:789'],
            ]
        ];

        $api = $this->createMockApiWithUsersListResponse($mockData);

        $result = $api->findUserFullData('WHMCS:456');

        $this->assertIsArray($result);
        $this->assertEquals('123', $result['user_id']);
        $this->assertEquals('testuser', $result['username']);
        $this->assertEquals('testpass123', $result['password']);
    }

    /**
     * Test findUserFullData returns null when not found
     */
    public function testFindUserFullDataNotFound(): void
    {
        $mockData = [
            'data' => [
                ['123', '<a href="./user_reseller.php?id=123">testuser', 'testpass', 'other', 'WHMCS:456'],
            ]
        ];

        $api = $this->createMockApiWithUsersListResponse($mockData);

        $result = $api->findUserFullData('WHMCS:999');

        $this->assertNull($result);
    }

    /**
     * Test findUserByNotes returns user ID
     */
    public function testFindUserByNotesReturnsId(): void
    {
        $mockData = [
            'data' => [
                ['123', 'username', 'pass', 'WHMCS:456'],
            ]
        ];

        $api = $this->createMockApiWithUsersListResponse($mockData);

        $result = $api->findUserByNotes('WHMCS:456');

        $this->assertEquals('123', $result);
    }

    /**
     * Test findUserByUsername returns user ID
     */
    public function testFindUserByUsernameReturnsId(): void
    {
        $mockData = [
            'data' => [
                ['123', 'targetuser', 'pass', 'notes'],
            ]
        ];

        $api = $this->createMockApiWithUsersListResponse($mockData);

        $result = $api->findUserByUsername('targetuser');

        $this->assertEquals('123', $result);
    }

    /**
     * Test userExists returns true when user found
     */
    public function testUserExistsTrue(): void
    {
        $mockData = [
            'data' => [
                ['123', 'existinguser', 'pass', 'notes'],
            ]
        ];

        $api = $this->createMockApiWithUsersListResponse($mockData);

        $this->assertTrue($api->userExists('existinguser'));
    }

    /**
     * Test userExists returns false when user not found
     */
    public function testUserExistsFalse(): void
    {
        $mockData = ['data' => []];

        $api = $this->createMockApiWithUsersListResponse($mockData);

        $this->assertFalse($api->userExists('nonexistent'));
    }

    /**
     * Create a mock API that returns specific HTML for request()
     */
    private function createMockApiWithResponse(string $response): XtreamUIAPI
    {
        $api = $this->getMockBuilder(XtreamUIAPI::class)
            ->setConstructorArgs(['http://test.com', 'user', 'pass'])
            ->onlyMethods(['request', 'login'])
            ->getMock();

        $api->method('login')->willReturn(true);
        $api->method('request')->willReturn($response);

        return $api;
    }

    /**
     * Create a mock API for getUsersList-dependent methods
     */
    private function createMockApiWithUsersListResponse(array $data): XtreamUIAPI
    {
        $api = $this->getMockBuilder(XtreamUIAPI::class)
            ->setConstructorArgs(['http://test.com', 'user', 'pass'])
            ->onlyMethods(['getUsersList', 'login'])
            ->getMock();

        $api->method('login')->willReturn(true);
        $api->method('getUsersList')->willReturn($data['data'] ?? []);

        return $api;
    }
}
