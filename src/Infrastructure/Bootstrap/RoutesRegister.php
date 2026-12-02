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

namespace Webify\Admin\Infrastructure\Bootstrap;

use Psr\Container\ContainerInterface;
use Webify\Admin\Infrastructure\Presentation\Http\Routes;
use Webify\Base\Infrastructure\Contract\Administration\AdministrationInterface;
use Webify\Base\Infrastructure\Contract\Bootstrap\HttpBootstrapperInterface;
use Webify\Base\Infrastructure\Contract\Routing\RouterInterface;

/**
 * Adds the administration routes when the application starts.
 */
final class RoutesRegister implements HttpBootstrapperInterface
{
	/**
	 * {@inheritDoc}
	 */
	public function bootstrap(ContainerInterface $container): void
	{
		/** @var RouterInterface $router */
		$router = $container->get(RouterInterface::class);

		/** @var AdministrationInterface $administration */
		$administration = $container->get(AdministrationInterface::class);

		new Routes($administration)->register($router);
	}
}
