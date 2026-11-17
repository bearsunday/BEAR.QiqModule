<?php

declare(strict_types=1);

namespace BEAR\QiqModule\Resource\Page;

use BEAR\Resource\Annotation\Embed;
use BEAR\Resource\Annotation\Link;
use BEAR\Resource\ResourceObject;

use function assert;
use function is_array;

class Feed extends ResourceObject
{
    #[Embed(rel: 'paging', src: 'page://self/paging{?page}')]
    #[Link(rel: 'next', href: '/feed{?cursor}')]
    public function onGet(int $page = 1): static
    {
        assert(is_array($this->body));
        $this->body['cursor'] = 'c' . $page;

        return $this;
    }
}
