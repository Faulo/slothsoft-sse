<?php
declare(strict_types = 1);

namespace Slothsoft\SSE\Assets;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * PullBuilderTest
 *
 * @see PullBuilder
 *
 * @internal
 *
 * @todo auto-generated
 */
final class PullBuilderTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(PullBuilder::class), 'Failed to load class ' . PullBuilder::class . '.');
    }
}