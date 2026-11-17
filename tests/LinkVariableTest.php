<?php

declare(strict_types=1);

namespace BEAR\QiqModule;

use BEAR\Resource\Exception\LinkException;
use BEAR\Resource\HalLinker;
use BEAR\Resource\HalRenderer;
use BEAR\Resource\Module\ResourceModule;
use BEAR\Resource\ResourceInterface;
use PHPUnit\Framework\TestCase;
use Ray\Di\Injector;

use function dirname;
use function json_decode;
use function sprintf;

use const JSON_THROW_ON_ERROR;

class LinkVariableTest extends TestCase
{
    private Injector $injector;
    private ResourceInterface $resource;

    protected function setUp(): void
    {
        $this->injector = new Injector(
            new QiqModule(__DIR__ . '/Fake/link-templates', new ResourceModule('BEAR\QiqModule')),
            dirname(__DIR__) . '/tests/tmp',
        );
        $this->resource = $this->injector->getInstance(ResourceInterface::class);
    }

    public function testLinkIsTheHalLink(): void
    {
        $ro = $this->resource->get('page://self/paging', ['page' => 1]);
        $html = $ro->toString();
        (new HalRenderer($this->injector->getInstance(HalLinker::class)))->renderHal($ro);
        /** @var array{_links: array{next: array{href: string, title: string}}} $hal */
        $hal = json_decode((string) $ro->view, true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame("<a href=\"/paging?page=2\" title=\"Next\">next</a>\n", $html);
        $this->assertSame(sprintf("<a href=\"%s\" title=\"%s\">next</a>\n", $hal['_links']['next']['href'], $hal['_links']['next']['title']), $html);
    }

    public function testAnEmbeddedChildRendersItsOwnLinkAndLeavesTheParentLink(): void
    {
        $html = $this->resource->get('page://self/feed', ['page' => 1])->toString();

        $this->assertSame("before:/feed?cursor=c1 child:<a href=\"/paging?page=2\" title=\"Next\">next</a>\n after:/feed?cursor=c1\n", $html);
    }

    public function testAnUndeclaredRelThrowsLinkException(): void
    {
        $ro = $this->resource->get('page://self/unlinked');

        $this->expectException(LinkException::class);

        $ro->toString();
    }

    public function testEveryRelIsSet(): void
    {
        $this->assertSame("set\n", $this->resource->get('page://self/rel-set')->toString());
    }

    public function testCoalescingTheHrefOfAnUndeclaredRelThrowsLinkException(): void
    {
        $ro = $this->resource->get('page://self/coalesced-href');

        $this->expectException(LinkException::class);

        $ro->toString();
    }
}
