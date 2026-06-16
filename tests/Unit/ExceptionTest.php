<?php

defined('ABSPATH') || exit;

declare(strict_types=1);

namespace WPZylos\Framework\Container\Tests\Unit;

use PHPUnit\Framework\TestCase;
use WPZylos\Framework\Container\Exceptions\ContainerException;
use WPZylos\Framework\Container\Exceptions\NotFoundException;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

/**
 * Tests for container exception classes.
 */
class ExceptionTest extends TestCase
{
    public function testContainerExceptionImplementsPsrInterface(): void
    {
        $exception = new ContainerException('test');
        $this->assertInstanceOf(ContainerExceptionInterface::class, $exception);
        $this->assertSame('test', $exception->getMessage());
    }

    public function testNotFoundExceptionImplementsPsrInterface(): void
    {
        $exception = new NotFoundException('not found');
        $this->assertInstanceOf(NotFoundExceptionInterface::class, $exception);
        $this->assertSame('not found', $exception->getMessage());
    }
}
