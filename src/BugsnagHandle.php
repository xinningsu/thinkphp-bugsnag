<?php

declare(strict_types=1);

namespace Sulao\ThinkBugsnag;

use Throwable;

trait BugsnagHandle
{
    public function reportBugsnag(Throwable $exception): void
    {
        $this->app->make('bugsnag')->notifyException($exception);
    }
}
