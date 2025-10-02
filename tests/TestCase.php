<?php

namespace Kodooy\NameValueObject\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Kodooy\NameValueObject\NameValueObjectServiceProvider;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function getPackageProviders($app)
    {
        return [
            NameValueObjectServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app)
    {
        // Setup test environment configuration
    }
}