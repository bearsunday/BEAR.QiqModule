<?php

declare(strict_types=1);

namespace BEAR\QiqModule\Resource\Page;

use BEAR\Resource\Annotation\Link;
use BEAR\Resource\ResourceObject;

class Paging extends ResourceObject
{
    #[Link(rel: 'next', href: '/paging{?page}', title: 'Next')]
    public function onGet(int $page = 1): static
    {
        $this->body = ['page' => $page + 1];

        return $this;
    }
}
