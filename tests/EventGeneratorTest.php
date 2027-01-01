<?php
declare(strict_types = 1);

namespace Slothsoft\SSE;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * EventGeneratorTest
 *
 * @see EventGenerator
 *
 * @internal
 *
 * @todo auto-generated
 */
final class EventGeneratorTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(EventGenerator::class), 'Failed to load class ' . EventGenerator::class . '.');
    }
}