<?php
declare(strict_types = 1);

namespace Slothsoft\SSE\Assets;

use Exception;
use Slothsoft\Core\DBMS\DatabaseException;
use Slothsoft\Farah\FarahUrl\FarahUrlArguments;
use Slothsoft\Farah\Module\Asset\AssetArgumentsInterface;
use Slothsoft\Farah\Module\Asset\AssetInterface;
use Slothsoft\Farah\Module\Asset\ExecutableBuilderStrategy\ExecutableBuilderStrategyInterface;
use Slothsoft\Farah\Module\Executable\ExecutableStrategies;
use Slothsoft\SSE\Results\ServerResultBuilder;
use Slothsoft\SSE\Server;

class PullBuilder implements ExecutableBuilderStrategyInterface {
    
    /** @throws Exception */
    public function buildExecutableStrategies(AssetInterface $context, FarahUrlArguments $args, AssetArgumentsInterface $typedArgs): ExecutableStrategies {
        assert($typedArgs instanceof PullArguments);
        
        $sse = $this->createServer($typedArgs->name);
        try {
            $sse->init($typedArgs->lastId);
        } catch (DatabaseException) {
        }
        
        $resultBuilder = new ServerResultBuilder($sse);
        
        return new ExecutableStrategies($resultBuilder);
    }
    
    protected function createServer(string $tableName): Server {
        return new Server($tableName);
    }
}

