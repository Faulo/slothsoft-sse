<?php
declare(strict_types = 1);

namespace Slothsoft\SSE;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * WaitingGeneratorTest
 *
 * @see WaitingGenerator
 *
 * @internal
 *
 * @todo auto-generated
 */
final class WaitingGeneratorTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(WaitingGenerator::class), 'Failed to load class ' . WaitingGenerator::class . '.');
    }
}