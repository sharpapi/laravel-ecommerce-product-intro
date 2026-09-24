<?php

declare(strict_types=1);

namespace SharpAPI\EcommerceProductIntro\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use SharpAPI\EcommerceProductIntro\EcommerceProductIntroProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [EcommerceProductIntroProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('sharpapi-ecommerce-product-intro.api_key', 'test-key');
    }
}
