<?php
declare(strict_types = 1);

namespace Slothsoft\SSE\API;

use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use Slothsoft\Farah\FarahUrl\FarahUrl;
use Slothsoft\Farah\FarahUrl\FarahUrlAuthority;
use Slothsoft\Farah\Module\Module;
use Slothsoft\FarahTesting\Module\AbstractModuleTest;

class AssetsModuleTest extends AbstractModuleTest {
    
    protected static function getManifestAuthority(): FarahUrlAuthority {
        return FarahUrlAuthority::createFromVendorAndModule('slothsoft', 'sse');
    }
    
    #[RunInSeparateProcess]
    public function testPullAssetResolvesToEventStream(): void {
        $url = FarahUrl::createFromReference('farah://slothsoft@sse/api/pull?name=%20stream-test%20&lastId=0042');
        $result = Module::resolveToResult($url->withFragment('xml'));
        self::assertSame('', $result->createRealUrl()->getFragment());
        self::assertSame($result, Module::resolveToResult($url));
        self::assertSame($result, Module::resolveToResult($url->withFragment('html')));
        $arguments = $result->createRealUrl()->getQueryArguments();
        
        self::assertSame('stream-test', $arguments->get('name'));
        self::assertSame('42', $arguments->get('lastId'));
        self::assertSame('text/event-stream', $result->lookupMimeType());
        self::assertFalse($result->lookupIsBufferable());
        self::assertSame("event:start\ndata:\n\n", $result->lookupChunkWriter()->toChunks()->current());
    }
}
