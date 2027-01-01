<?php
declare(strict_types = 1);

namespace Slothsoft\SSE\Assets;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * PullParameterFilterTest
 *
 * @see PullParameterFilter
 *
 * @internal
 *
 * @todo auto-generated
 */
final class PullParameterFilterTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(PullParameterFilter::class), 'Failed to load class ' . PullParameterFilter::class . '.');
    }
}