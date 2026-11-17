<?php

declare(strict_types=1);

namespace BEAR\QiqModule\Resource\Page;

use BEAR\Resource\ResourceObject;

class CoalescedHref extends ResourceObject
{
    public function onGet(): static
    {
        return $this;
    }
}
