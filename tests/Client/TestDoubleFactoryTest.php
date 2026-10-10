<?php

/**
 * This file is part of the tarantool/phpunit-extras package.
 *
 * (c) Eugene Leonovich <gen.work@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Tarantool\PhpUnit\Tests\Client;

use PHPUnit\Framework\TestCase;
use Tarantool\Client\Keys;
use Tarantool\PhpUnit\Client\TestDoubleFactory;

final class TestDoubleFactoryTest extends TestCase
{
    public function testResponseIncludesRequiredHeaderFieldsByDefault() : void
    {
        $response = TestDoubleFactory::createResponse([]);

        self::assertSame(0, $response->getCode());
        self::assertSame(1, $response->getSync());
        self::assertSame(0, $response->getSchemaId());
    }

    public function testCallerHeaderFieldsOverrideDefaults() : void
    {
        $response = TestDoubleFactory::createResponse([], [
            Keys::CODE => 7,
            Keys::SYNC => 42,
            Keys::SCHEMA_ID => 9,
        ]);

        self::assertSame(7, $response->getCode());
        self::assertSame(42, $response->getSync());
        self::assertSame(9, $response->getSchemaId());
    }
}
