<?php

// phpcs:disable PSR1.Classes.ClassDeclaration.MissingNamespace

use Bugsnag\Client;
use PHPUnit\Framework\TestCase;
use Sulao\ThinkBugsnag\BugsnagService;
use think\App;

class BugsnagServiceTest extends TestCase
{
    public function testBugsnag()
    {
        $config = [
            'api_key'     => getenv('BUGSNAG_API_KEY'),
            'app_version' => '1.0.0',
        ];
        $app = new App();
        $app->config->set($config, 'bugsnag');
        $app->register(BugsnagService::class);
        $app->boot();

        $bugsnag = $app->get('bugsnag');
        $this->assertInstanceOf(Client::class, $bugsnag);

        $exception = null;
        try {
            $bugsnag->notifyException(
                new Exception('Unit Test exception ' . date('Y-m-d H:i:s'))
            );
        } catch (Exception $exception) {
        }
        $this->assertNull($exception);
    }

    /**
     * To avoid PHPUnit warning:
     * Test code or tested code did not remove its own exception handlers
     */
    public function tearDown(): void
    {
        parent::tearDown();
        restore_error_handler();
        restore_exception_handler();
    }
}
