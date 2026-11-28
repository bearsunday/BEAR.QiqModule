<?php

declare(strict_types=1);

namespace BEAR\QiqModule;

use BEAR\Resource\HalLinker;
use BEAR\Resource\NullReverseLinker;
use BEAR\Resource\ReverseLinkerInterface;
use Ray\Di\AbstractModule;

/** The HalLinker that ResourceModule binds, for a test that installs QiqModule alone */
final class FakeHalLinkerModule extends AbstractModule
{
    protected function configure(): void
    {
        $this->bind(HalLinker::class);
        $this->bind(ReverseLinkerInterface::class)->to(NullReverseLinker::class);
    }
}
