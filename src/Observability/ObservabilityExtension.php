<?php

declare(strict_types=1);

namespace SiloKit\Observability;

use SiloKit\Contracts\Module\Extension;

/**
 * Registry entry for the observability module: `$kit->extension('observability')`.
 * Skeleton only. Its capabilities come after its contracts are drafted in Silokit/contracts.
 */
final class ObservabilityExtension implements Extension
{
    public static function name(): string
    {
        return 'observability';
    }
}
