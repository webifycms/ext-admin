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

namespace Webify\Admin\Test\Unit\Infrastructure\Presentation\Http\Controller;

use Nyholm\Psr7\Factory\Psr17Factory;
use PHPUnit\Framework\Attributes\{CoversClass, Test, UsesClass};
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ServerRequestInterface;
use Webify\Admin\Infrastructure\Presentation\Http\Controller\Dashboard;
use Webify\Base\Infrastructure\Contract\View\ViewInterface;
use Webify\Base\Infrastructure\Presentation\Http\Controller\Controller;

use function date;
use function is_array;

/**
 * Proves the dashboard page uses the right frame and hands it the figures.
 *
 * @internal
 */
#[CoversClass(Dashboard::class)]
#[UsesClass(Controller::class)]
#[UsesClass(Psr17Factory::class)]
final class DashboardTest extends TestCase
{
	/**
	 * The dashboard is wrapped in the theme's admin frame, not in the
	 * theme's public frame, and the page receives every list it renders.
	 */
	#[Test]
	public function testInvokeRendersTheDashboardUnderTheNamedAdminLayout(): void
	{
		$factory = new Psr17Factory();

		$view = self::createMock(ViewInterface::class);
		$view->expects(self::once())
			->method('render')
			->with(
				'dashboard/index',
				self::callback(static function (mixed $data): bool {
					self::assertIsArray($data);

					$page = $data['page'] ?? null;
					self::assertIsArray($page);
					self::assertSame('Dashboard — WebifyCMS', $page['title'] ?? null);
					self::assertSame(4, is_array($data['stats'] ?? null) ? count($data['stats']) : 0);
					self::assertSame(4, is_array($data['articles'] ?? null) ? count($data['articles']) : 0);
					self::assertSame(4, is_array($data['quickActions'] ?? null) ? count($data['quickActions']) : 0);
					self::assertSame(4, is_array($data['activity'] ?? null) ? count($data['activity']) : 0);
					self::assertSame(date('Y'), $data['year'] ?? null);

					return true;
				}),
				'admin'
			)
			->willReturn('<main><h1>Dashboard</h1></main>')
		;

		$response = (new Dashboard($factory, $factory, $view))(
			self::createStub(ServerRequestInterface::class)
		);

		self::assertSame(200, $response->getStatusCode());
		self::assertSame('text/html; charset=utf-8', $response->getHeaderLine('Content-Type'));
		self::assertSame('<main><h1>Dashboard</h1></main>', (string) $response->getBody());
	}
}
