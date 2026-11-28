<?php

declare(strict_types=1);

namespace BEAR\QiqModule;

use BEAR\Resource\Exception\LinkException;
use BEAR\Resource\Module\ResourceModule;
use BEAR\Resource\ResourceInterface;
use PHPUnit\Framework\TestCase;
use Ray\Di\Injector;

use function dirname;

class LinkVariableTest extends TestCase
{
    private ResourceInterface $resource;

    protected function setUp(): void
    {
        $injector = new Injector(
            new QiqModule(__DIR__ . '/Fake/link-templates', new ResourceModule('BEAR\QiqModule')),
            dirname(__DIR__) . '/tests/tmp',
        );
        $this->resource = $injector->getInstance(ResourceInterface::class);
    }

    public function testTemplateReadsTheLinkHrefAndTitle(): void
    {
        $html = $this->resource->get('page://self/paging', ['page' => 1])->toString();

        $this->assertSame("<a href=\"/paging?page=2\" title=\"Next\">next</a>\n", $html);
    }

    public function testAnEmbeddedChildRendersItsOwnLinkAndLeavesTheParentLink(): void
    {
        $html = $this->resource->get('page://self/feed', ['page' => 1])->toString();

        $this->assertSame("before:/feed?cursor=c1 child:<a href=\"/paging?page=2\" title=\"Next\">next</a>\n\nlayout:/feed?cursor=c1\n", $html);
    }

    public function testAnUndeclaredRelThrowsLinkException(): void
    {
        $ro = $this->resource->get('page://self/unlinked');

        $this->expectException(LinkException::class);

        $ro->toString();
    }
}
