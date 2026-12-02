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

namespace Webify\Admin\Infrastructure\Presentation\Http\Controller;

use Psr\Http\Message\{ResponseFactoryInterface, ResponseInterface, ServerRequestInterface, StreamFactoryInterface};
use Webify\Base\Infrastructure\Contract\View\ViewInterface;
use Webify\Base\Infrastructure\Presentation\Http\Controller\Controller;

use function date;
use function number_format;
use function sprintf;

/**
 * Shows the administration home page.
 */
final readonly class Dashboard extends Controller
{
	public function __construct(
		ResponseFactoryInterface $responseFactory,
		StreamFactoryInterface $streamFactory,
		ViewInterface $view,
	) {
		parent::__construct($responseFactory, $streamFactory, $view);
	}

	/**
	 * Shows the dashboard inside the theme's admin frame.
	 *
	 * Every figure is written here rather than in the page, because the page
	 * is plain HTML and cannot work anything out. The theme's admin layout
	 * expects the year for its footer, so it is always passed.
	 */
	public function __invoke(ServerRequestInterface $request): ResponseInterface
	{
		return $this->render('dashboard/index', [
			'page'         => $this->page(),
			'stats'        => $this->stats(),
			'articles'     => $this->articles(),
			'quickActions' => $this->quickActions(),
			'activity'     => $this->activity(),
			'year'         => date('Y'),
		], 'admin');
	}

	/**
	 * The words in the page's heading.
	 *
	 * @return array{title: string, today: string, greeting: string}
	 */
	private function page(): array
	{
		$hour = (int) date('G');

		return [
			'title'    => 'Dashboard — WebifyCMS',
			'today'    => date('l, j F'),
			'greeting' => match (true) {
				12 > $hour => 'Good morning',
				18 > $hour => 'Good afternoon',
				default    => 'Good evening',
			},
		];
	}

	/**
	 * The four figures across the top of the page.
	 *
	 * @return list<array{
	 *     label: string,
	 *     value: string,
	 *     iconHref: string,
	 *     accent: string,
	 *     change: string,
	 *     trendClass: string,
	 *     trendHref: string,
	 *     spark: string
	 * }>
	 */
	private function stats(): array
	{
		$stats = [
			[
				'label'  => 'Published articles',
				'value'  => 128,
				'icon'   => 'file-text',
				'accent' => 'indigo',
				'change' => 12.4,
				'spark'  => 'M4 28 C 16 25 22 18 32 20 S 50 27 60 22 S 78 11 88 14 S 104 7 116 9',
			],
			[
				'label'  => 'Live pages',
				'value'  => 34,
				'icon'   => 'file',
				'accent' => 'sky',
				'change' => -2.1,
				'spark'  => 'M4 30 C 14 28 20 22 30 24 S 48 18 58 20 S 76 25 86 17 S 104 12 116 14',
			],
			[
				'label'  => 'Media items',
				'value'  => 1286,
				'icon'   => 'image',
				'accent' => 'cyan',
				'change' => 8.6,
				'spark'  => 'M4 24 C 14 27 22 30 32 26 S 48 13 58 17 S 76 22 86 13 S 104 18 116 8',
			],
			[
				'label'  => 'Active users',
				'value'  => 542,
				'icon'   => 'users',
				'accent' => 'emerald',
				'change' => 4.2,
				'spark'  => 'M4 29 C 16 27 24 20 34 22 S 52 16 62 18 S 80 10 90 13 S 106 7 116 6',
			],
		];

		$figures = [];

		foreach ($stats as $stat) {
			$isUp = 0 <= $stat['change'];

			$figures[] = [
				'label'      => $stat['label'],
				'value'      => number_format($stat['value']),
				'iconHref'   => '#icon-' . $stat['icon'],
				'accent'     => $stat['accent'],
				'change'     => sprintf('%+.1f%%', $stat['change']),
				'trendClass' => 'canvas-stat__trend ' . ($isUp ? 'is-up' : 'is-down'),
				'trendHref'  => $isUp ? '#icon-trending-up' : '#icon-trending-down',
				'spark'      => $stat['spark'],
			];
		}

		return $figures;
	}

	/**
	 * The last four changes, as the "Recently edited" table shows them.
	 *
	 * @return list<array{
	 *     title: string,
	 *     type: string,
	 *     status: string,
	 *     badgeClass: string,
	 *     updated: string,
	 *     href: string,
	 *     openLabel: string
	 * }>
	 */
	private function articles(): array
	{
		$articles = [
			[
				'title'   => 'Designing with glass: a practical guide',
				'type'    => 'Article',
				'status'  => 'Published',
				'tone'    => 'success',
				'updated' => '12 min ago',
				'href'    => '#articles',
			],
			[
				'title'   => 'Release notes for v0.2',
				'type'    => 'Page',
				'status'  => 'Draft',
				'tone'    => 'warning',
				'updated' => '1 hour ago',
				'href'    => '#pages',
			],
			[
				'title'   => 'Summer campaign landing page',
				'type'    => 'Page',
				'status'  => 'Scheduled',
				'tone'    => 'accent',
				'updated' => 'Yesterday',
				'href'    => '#pages',
			],
			[
				'title'   => 'How we structure extensions',
				'type'    => 'Article',
				'status'  => 'In review',
				'tone'    => '',
				'updated' => '2 days ago',
				'href'    => '#articles',
			],
		];

		$rows = [];

		foreach ($articles as $article) {
			$rows[] = [
				'title'      => $article['title'],
				'type'       => $article['type'],
				'status'     => $article['status'],
				'badgeClass' => '' === $article['tone']
					? 'canvas-badge'
					: 'canvas-badge canvas-badge--' . $article['tone'],
				'updated'    => $article['updated'],
				'href'       => $article['href'],
				'openLabel'  => 'Open ' . $article['title'],
			];
		}

		return $rows;
	}

	/**
	 * The shortcuts in the "Quick actions" card.
	 *
	 * @return list<array{label: string, iconHref: string, accent: string, href: string}>
	 */
	private function quickActions(): array
	{
		$actions = [
			['label' => 'Write an article', 'icon' => 'pen', 'accent' => 'indigo', 'href' => '#articles'],
			['label' => 'Upload media', 'icon' => 'upload', 'accent' => 'cyan', 'href' => '#media'],
			['label' => 'Create a page', 'icon' => 'file', 'accent' => 'violet', 'href' => '#pages'],
			['label' => 'Invite a teammate', 'icon' => 'user-plus', 'accent' => 'emerald', 'href' => '#users'],
		];

		$links = [];

		foreach ($actions as $action) {
			$links[] = [
				'label'    => $action['label'],
				'iconHref' => '#icon-' . $action['icon'],
				'accent'   => $action['accent'],
				'href'     => $action['href'],
			];
		}

		return $links;
	}

	/**
	 * The events in the "Activity" card.
	 *
	 * @return list<array{text: string, time: string, accent: string}>
	 */
	private function activity(): array
	{
		return [
			[
				'text'   => 'Article “Designing with glass” was published',
				'time'   => '12 minutes ago',
				'accent' => 'indigo',
			],
			[
				'text'   => '12 files were added to the media library',
				'time'   => '42 minutes ago',
				'accent' => 'cyan',
			],
			[
				'text'   => 'The Editor role was updated by Ava',
				'time'   => '2 hours ago',
				'accent' => 'violet',
			],
			[
				'text'   => 'The nightly backup completed successfully',
				'time'   => '5 hours ago',
				'accent' => 'emerald',
			],
		];
	}
}
