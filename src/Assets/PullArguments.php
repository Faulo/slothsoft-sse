<?php
declare(strict_types = 1);

namespace Slothsoft\SSE\Assets;

use Slothsoft\Farah\Module\Asset\AssetArgumentsInterface;

/** @internal */
final readonly class PullArguments implements AssetArgumentsInterface {
    
    public function __construct(public string $name, public int $lastId) {
    }
}
