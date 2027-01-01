<?php
declare(strict_types = 1);

namespace Slothsoft\SSE\Results;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * ServerResultBuilderTest
 *
 * @see ServerResultBuilder
 *
 * @internal
 *
 * @todo auto-generated
 */
final class ServerResultBuilderTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(ServerResultBuilder::class), 'Failed to load class ' . ServerResultBuilder::class . '.');
    }
}