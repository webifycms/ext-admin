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

namespace Webify\Admin\Test\Unit\Infrastructure\Container;

use DI\ContainerBuilder;
use PHPUnit\Framework\Attributes\{CoversClass, Test, UsesClass};
use PHPUnit\Framework\TestCase;
use Webify\Admin\Domain\ValueObject\AdminLocation;
use Webify\Admin\Infrastructure\Container\ServiceDefinitions;
use Webify\Admin\Infrastructure\Service\Administration;
use Webify\Base\Application\Service\ConfigInterface;
use Webify\Base\Infrastructure\Contract\Administration\AdministrationInterface;
use Webify\Base\Infrastructure\Contract\Http\CurrentRequestInterface;
use Webify\Base\Infrastructure\Contract\Url\{BaseInterface, GeneratorInterface};
use Webify\Base\Infrastructure\Service\Config;

use function DI\factory;

/**
 * Proves the administration's address is built from settings the way the
 * extension documents it: a path-based site gets the standard path, while a
 * site on its own host decides for itself whether it also needs a path.
 *
 * @internal
 */
#[CoversClass(ServiceDefinitions::class)]
#[UsesClass(AdminLocation::class)]
#[UsesClass(Administration::class)]
#[UsesClass(Config::class)]
final class ServiceDefinitionsTest extends TestCase
{
	/**
	 * Test that a site without its own host and without a path uses the
	 * standard administration path, which is the address a fresh site gets.
	 */
	#[Test]
	public function testAMissingPathUsesTheDefaultPath(): void
	{
		$location = $this->location([]);

		self::assertSame(AdministrationInterface::DEFAULT_PATH, $location->path);
		self::assertFalse($location->hasHost());
	}

	/**
	 * Test that a site on its own host only is the administration from the
	 * root, because there is no path to add.
	 */
	#[Test]
	public function testAHostWithAMissingPathMakesTheWholeHostTheAdministration(): void
	{
		$location = $this->location(['adminHost' => 'admin.example.test']);

		self::assertSame('', $location->path);
		self::assertSame('admin.example.test', $location->host);
	}

	/**
	 * Test that a blank path on a site with its own host is treated the same
	 * way as a missing one, so the whole host keeps the administration.
	 */
	#[Test]
	public function testAHostWithABlankPathMakesTheWholeHostTheAdministration(): void
	{
		$location = $this->location(['adminHost' => 'admin.example.test', 'adminPath' => '  ']);

		self::assertSame('', $location->path);
		self::assertSame('admin.example.test', $location->host);
	}

	/**
	 * Test that a configured path is the one used, so a site can choose
	 * where the administration lives.
	 */
	#[Test]
	public function testAConfiguredPathIsKept(): void
	{
		self::assertSame('panel', $this->location(['adminPath' => '/Panel/'])->path);
	}

	/**
	 * Test that a configured host, scheme and port are carried over, because
	 * a host-based administration needs all three in its address.
	 */
	#[Test]
	public function testAConfiguredHostSchemeAndPortAreKept(): void
	{
		$location = $this->location([
			'adminHost'   => 'Admin.Example.Test',
			'adminPath'   => 'admin',
			'adminScheme' => 'HTTPS',
			'adminPort'   => 8443,
		]);

		self::assertSame('admin.example.test', $location->host);
		self::assertSame('admin', $location->path);
		self::assertSame('https', $location->scheme);
		self::assertSame(8443, $location->port);
	}

	/**
	 * Test that settings holding something other than text or a number are
	 * ignored instead of breaking the site, which is how a hand-edited
	 * configuration file fails.
	 */
	#[Test]
	public function testSettingsOfTheWrongKindFallBack(): void
	{
		$location = $this->location([
			'adminHost'   => ['not', 'a', 'host'],
			'adminPath'   => ['not', 'a', 'path'],
			'adminScheme' => 80,
			'adminPort'   => '8443',
		]);

		self::assertFalse($location->hasHost());
		self::assertSame(AdministrationInterface::DEFAULT_PATH, $location->path);
		self::assertNull($location->scheme);
		self::assertNull($location->port);
	}

	/**
	 * Builds the location the container would build for the given settings.
	 *
	 * The pieces the administration service needs but this test does not are
	 * replaced with stand-ins, so only the location wiring is exercised.
	 *
	 * @param array<string, mixed> $settings
	 */
	private function location(array $settings): AdminLocation
	{
		$urlGenerator   = self::createStub(GeneratorInterface::class);
		$currentRequest = self::createStub(CurrentRequestInterface::class);
		$baseUrl        = self::createStub(BaseInterface::class);

		$builder = new ContainerBuilder();
		$builder->addDefinitions([
			ConfigInterface::class           => new Config($settings),
			GeneratorInterface::class        => factory(static fn (): GeneratorInterface => $urlGenerator),
			CurrentRequestInterface::class   => factory(static fn (): CurrentRequestInterface => $currentRequest),
			BaseInterface::class             => factory(static fn (): BaseInterface => $baseUrl),
		]);
		$builder->addDefinitions(ServiceDefinitions::getDefinitions());

		$location = $builder->build()->get(AdminLocation::class);

		self::assertInstanceOf(AdminLocation::class, $location);

		return $location;
	}
}
