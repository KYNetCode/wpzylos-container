<?php

defined('ABSPATH') || exit;

declare(strict_types=1);

namespace WPZylos\Framework\Container\Tests\Unit;

use PHPUnit\Framework\TestCase;
use WPZylos\Framework\Container\Definition;

/**
 * Tests for Definition (service binding definition).
 */
class DefinitionTest extends TestCase
{
    public function testGetIdReturnsIdentifier(): void
    {
        $def = new Definition('app.service');
        $this->assertSame('app.service', $def->getId());
    }

    public function testGetConcreteDefaultsToId(): void
    {
        $def = new Definition('App\\Service');
        $this->assertSame('App\\Service', $def->getConcrete());
    }

    public function testGetConcreteReturnsExplicitConcrete(): void
    {
        $def = new Definition('app.service', fn() => new \stdClass());
        $this->assertIsCallable($def->getConcrete());
    }

    public function testShareMakesServiceShared(): void
    {
        $def = new Definition('app.service');
        $this->assertFalse($def->isShared());

        $result = $def->share();
        $this->assertTrue($def->isShared());
        $this->assertSame($def, $result); // fluent interface
    }

    public function testResolvedLifecycle(): void
    {
        $def = new Definition('app.service');
        $this->assertFalse($def->isResolved());
        $this->assertNull($def->getResolved());

        $instance = new \stdClass();
        $def->setResolved($instance);

        $this->assertTrue($def->isResolved());
        $this->assertSame($instance, $def->getResolved());
    }

    public function testTagging(): void
    {
        $def = new Definition('app.service');
        $this->assertEmpty($def->getTags());
        $this->assertFalse($def->hasTag('middleware'));

        $result = $def->addTag('middleware');
        $this->assertSame($def, $result); // fluent interface
        $this->assertTrue($def->hasTag('middleware'));
        $this->assertContains('middleware', $def->getTags());
    }

    public function testDuplicateTagsAreIgnored(): void
    {
        $def = new Definition('app.service');
        $def->addTag('middleware');
        $def->addTag('middleware');
        $def->addTag('singleton');

        $this->assertCount(2, $def->getTags());
    }
}
