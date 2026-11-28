<?php

declare(strict_types=1);

namespace BEAR\QiqModule\Resource\Page;

use BEAR\Resource\ResourceObject;

class Unlinked extends ResourceObject
{
    public function onGet(): static
    {
        return $this;
    }
}
