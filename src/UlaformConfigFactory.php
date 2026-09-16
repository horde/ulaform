<?php

declare(strict_types=1);
/**
 * Ulaform configuration class factory
 *
 * Creates instances of the UlaformConfig class.
 *
 * Old pattern: globals $conf; $somethingDetail = $conf['something']['detail']; *
 * New pattern: $config = $injector->get(UlaformConfig::class); $somethingDetail = $config->get('something.detail');
 *
 * Prefer DI over instantiating $config in your code.
 */

namespace Horde\Ulaform;

use Horde\Core\Config\ConfigLoader;
use Horde\Injector\Injector;

class UlaformConfigFactory
{
    public function __construct(private Injector $injector) {}

    public function create(): UlaformConfig
    {
        $state = $this->injector->get(ConfigLoader::class)->load('ulaform');
        return new UlaformConfig($state->toArray());
    }
}
