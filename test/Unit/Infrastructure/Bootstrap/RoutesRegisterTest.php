<?php

/**
 * The file is part of the "webifycms/ext-admin", WebifyCMS extension package.
 *
 * @see https://webifycms.com/extension/admin
 *
 * @copyright Copyright (c) 2023 - Present WebifyCMS
 * @license https://webifycms.com/license
 * @author Mohammed Shifreen <mshifreen@gmail.com>
 */
declare(strict_types=1);

namespace Webify\Admin\Test\Unit\Infrastructure\Bootstrap;

use PHPUnit\Framework\Attributes\{CoversClass, Test, UsesClass};
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use Webify\Admin\Infrastructure\Bootstrap\RoutesRegister;
use Webify\Admin\Infrastructure\Presentation\Http\Controller\Dashboard;
use Webify\Admin\Infrastructure\Presentation\Http\Routes;
use Webify\Base\Infrastructure\Contract\Administration\AdministrationInterface;
use Webify\Base\Infrastructure\Contract\Routing\RouterInterface;

/**
 * Proves the administration routes keep their configured address.
 *
 * @internal
 */
#[CoversClass(RoutesRegister::class)]
#[UsesClass(Routes::class)]
final class RoutesRegisterTest extends TestCase
{
	/**
	 * The configured administration path is the group the dashboard is placed
	 * under.
	 */
	#[Test]
	public function testItUsesTheConfiguredAdministrationPath(): void
	{
		$administration = self::createStub(AdministrationInterface::class);
		$administration->method('getPath')->willReturn('backoffice');

		$handler = null;
		$router  = self::createStub(RouterInterface::class);
		$router->method('group')->willReturnCallback(
			static function (string $path, callable $callback) use (&$handler, $router): RouterInterface {
				self::assertSame('backoffice', $path);

				$inner = self::createStub(RouterInterface::class);
				$inner->method('get')->willReturnCallback(
					static function (string $path, mixed $routeHandler) use (&$handler, $inner): RouterInterface {
						self::assertSame('/', $path);
						$handler = $routeHandler;

						return $inner;
					}
				);

				$callback($inner);

				return $router;
			}
		);

		$container = self::createStub(ContainerInterface::class);
		$container->method('get')->willReturnCallback(
			static fn (string $id): mixed => match ($id) {
				RouterInterface::class         => $router,
				AdministrationInterface::class => $administration,
				default                        => null,
			}
		);

		new RoutesRegister()->bootstrap($container);

		self::assertSame(Dashboard::class, $handler);
	}
}
