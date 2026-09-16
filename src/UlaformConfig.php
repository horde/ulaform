<?php

declare(strict_types=1);
/**
 * Ulaform configuration class
 *
 * Provides access to the Ulaform configuration settings.
 *
 * Old pattern: globals $conf; $somethingDetail = $conf['something']['detail']; *
 * New pattern: $config = $injector->get(UlaformConfig::class); $somethingDetail = $config->get('something.detail');
 *
 * Prefer DI over instantiating $config in your code.
 */

namespace Horde\Ulaform;

use Horde\Core\Config\State;
use Horde\Injector\Attribute\Factory;

#[Factory(factory: UlaformConfigFactory::class, method: 'create')]
class UlaformConfig extends State {}
