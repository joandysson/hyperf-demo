<?php

declare(strict_types=1);

namespace HyperfTest\Cases;

use App\Controller\IndexController;
use Hyperf\HttpServer\Contract\RequestInterface;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

final class IndexControllerTest extends TestCase
{
    public function testIndexReturnsGreeting(): void
    {
        $request = $this->createMock(RequestInterface::class);
        $request->expects($this->once())->method('input')->with('user', 'Hyperf')->willReturn('Hyperf');
        $request->expects($this->once())->method('getMethod')->willReturn('GET');

        $controller = new IndexController();
        (new ReflectionProperty(IndexController::class, 'request'))->setValue($controller, $request);

        self::assertSame(['method' => 'GET', 'message' => 'Hello Hyperf.'], $controller->index());
    }
}
