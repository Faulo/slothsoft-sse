<?php
declare(strict_types = 1);

namespace Slothsoft\SSE;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * StreamTest
 *
 * @see Stream
 *
 * @internal
 *
 * @todo auto-generated
 */
final class StreamTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(Stream::class), 'Failed to load class ' . Stream::class . '.');
    }
}