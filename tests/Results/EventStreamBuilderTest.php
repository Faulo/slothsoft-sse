<?php
declare(strict_types = 1);

namespace Slothsoft\SSE\Results;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * EventStreamBuilderTest
 *
 * @see EventStreamBuilder
 *
 * @internal
 *
 * @todo auto-generated
 */
final class EventStreamBuilderTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(EventStreamBuilder::class), 'Failed to load class ' . EventStreamBuilder::class . '.');
    }
}