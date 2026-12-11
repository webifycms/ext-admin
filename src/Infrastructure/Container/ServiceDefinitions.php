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

namespace Webify\Admin\Infrastructure\Container;

use Webify\Admin\Domain\ValueObject\AdminLocation;
use Webify\Admin\Infrastructure\Service\Administration;
use Webify\Base\Application\Service\ConfigInterface;
use Webify\Base\Infrastructure\Contract\Administration\AdministrationInterface;
use Webify\Base\Infrastructure\Contract\Container\DefinitionsInterface;

use function DI\{autowire, factory};
use function is_int;
use function is_string;
use function trim;

/**
 * Sets up the pieces needed to run the administration.
 */
final readonly class ServiceDefinitions implements DefinitionsInterface
{
	/**
	 * {@inheritDoc}
	 */
	public static function getDefinitions(): array
	{
		return [
			// The address of the administration, read from settings and checked
			// the first time it is used.
			AdminLocation::class           => factory(
				static function (ConfigInterface $config): AdminLocation {
					$host   = $config->get('adminHost');
					$path   = $config->get('adminPath');
					$scheme = $config->get('adminScheme');
					$port   = $config->get('adminPort');
					$host   = is_string($host) ? $host : '';
					$path   = is_string($path) ? $path : '';

					// The standard path is what a site without its own host
					// gets. A site that has one may put the administration at
					// the host itself, so a path must not be invented there.
					if ('' === trim($host) && '' === trim($path)) {
						$path = AdministrationInterface::DEFAULT_PATH;
					}

					return AdminLocation::create(
						$host,
						$path,
						is_string($scheme) ? $scheme : null,
						is_int($port) ? $port : null
					);
				}
			),
			// The service uses other pieces of the application, so it is let
			// the container build it with the things it needs.
			AdministrationInterface::class => autowire(Administration::class),
		];
	}
}
