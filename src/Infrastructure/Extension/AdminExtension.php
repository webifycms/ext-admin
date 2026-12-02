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

namespace Webify\Admin\Infrastructure\Extension;

use Webify\Admin\Infrastructure\Bootstrap\RoutesRegister;
use Webify\Admin\Infrastructure\Provider\Service as ServiceProvider;
use Webify\Base\Domain\ValueObject\TemplatePath;
use Webify\Base\Infrastructure\Contract\Extension\ExtensionInterface;
use Webify\Base\Infrastructure\Contract\Provider\AssetsInterface;

/**
 * The entry point for the administration extension.
 *
 * It tells the application what the extension is, where its files are, and
 * which pieces to register.
 */
final readonly class AdminExtension implements ExtensionInterface
{
	/**
	 * The folder this extension is in.
	 */
	private string $rootPath;

	public function __construct()
	{
		$this->rootPath = dirname(__DIR__, 3);
	}

	/**
	 * {@inheritDoc}
	 */
	public function getId(): string
	{
		return 'webifycms-admin';
	}

	/**
	 * {@inheritDoc}
	 */
	public function getSlug(): string
	{
		return 'webifycms-admin';
	}

	/**
	 * {@inheritDoc}
	 */
	public function getName(): string
	{
		return 'WebifyCMS Admin Extension';
	}

	/**
	 * {@inheritDoc}
	 */
	public function getBootstrappers(): array
	{
		return [
			new RoutesRegister(),
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public function getProviders(): array
	{
		return [
			new ServiceProvider(),
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public function getVersion(): string
	{
		return '0.2.0-beta';
	}

	/**
	 * {@inheritDoc}
	 */
	public function getTemplatePath(): TemplatePath
	{
		return TemplatePath::fromString($this->rootPath . DIRECTORY_SEPARATOR . 'templates');
	}

	/**
	 * {@inheritDoc}
	 */
	public function getRootPath(): string
	{
		return $this->rootPath;
	}

	/**
	 * {@inheritDoc}
	 */
	public function getAssetsProvider(): ?AssetsInterface
	{
		return null;
	}
}
