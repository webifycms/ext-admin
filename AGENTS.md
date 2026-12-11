# WebifyCMS Admin Extension

Package `webifycms/ext-admin` (composer type `webifycms-extension`). Provides the
dashboard page and controller, and the route group the administration lives under.
The admin shell — top bar, app drawer, footer, stylesheet — belongs to the active
theme. An extension of WebifyCMS (not a standalone app). Requires
`webifycms/ext-base`.

## Layout

```
src/
  Domain/{Exception,ValueObject}          # AdminLocation + its exception
  Infrastructure/
    Container/ServiceDefinitions.php      # DI group (AdminLocation, Administration)
    Extension/AdminExtension.php          # ExtensionInterface entry point
    Presentation/Http/{Controller,Routes} # Dashboard controller, route registration
    Provider/{Service,RoutesRegister}.php
    Service/Administration.php            # AdministrationInterface implementation
templates/
  dashboard/index.html                    # the dashboard page (plain HTML)
test/
  Architecture/ArchitectureSpec.php
  Unit/...
```

- `AdminExtension` (id/slug `webifycms-admin`) supplies the extension's providers.
- The extension ships **no assets**. Its page is plain HTML written against the
  theme's documented classes, and the theme's `main.js` already registers the one
  behaviour the dashboard needs (`dashboardPage()` for the traffic chart). A page
  that ever needs its own module puts it under this package's `assets/` and
  references it as `<script type="module" src="assets/js/x.js">`; the kernel
  discovers the directory from the package root and rewrites that reference.
- `Administration` derives both the route-group prefix and `isAdministration()`
  from one configured location, so moving the admin moves both together. The
  location comes from `adminHost` / `adminPath`, with optional `adminScheme` and
  `adminPort`. `AdministrationInterface::DEFAULT_PATH` (`administration`) is used
  only when no host is configured; with a host, an unset path leaves the whole
  host as the administration instead of inventing a path. When a host is
  set, `isAdministration()` requires the request host to match; a host-only
  location makes the whole host the administration. Routing stays path-based:
  route the host to the application yourself (vhost or reverse proxy). `getUrl()`
  builds scheme/host/port URLs for host-based administration and respects
  `Url\Type`; a relative URL for a different host falls back to a path URL.
- The admin shell belongs to the theme. `Dashboard` renders with layout `admin`
  (`$this->render('dashboard/index', $data, 'admin')`), and the layout supplies
  the document, the stylesheet, the icons and the footer.
- An admin page must pass `year` because the theme's `admin` layout binds it.

## Templates

- Pages are **plain HTML** under `templates/`. No PHP is executed in a template,
  and no `$view` exists there. The controller supplies every value the page shows,
  already worked out: there are no comparisons or function calls in markup.
- Values arrive through `data-webify-*` attributes (`-text`, `-attr-*`, `-each`,
  `-if`, `-unless`, `-fill`, `-include`). The full reference is
  `themes/theme-canvas/docs/development/templates.md`.
- Every `assets/…` reference is rewritten against this package and published
  automatically; do not call an asset helper from markup.
- `php bin/console assets:publish` (run from `app/`) publishes the package's
  assets if it ever gains any.

## Conventions

- Namespace `Webify\Admin\*` (autoload `Webify\Admin\` → `src/`); tests
  `Webify\Admin\Test\` → `test/`.
- Extensions register themselves via the ext-base extension/service-provider
  contracts (see `extensions/ext-base/AGENTS.md`).
- Controllers extend `Webify\Base\Infrastructure\Presentation\Http\Controller\Controller`
  and call its protected `render()` / `html()` helpers.

## Comment rules

Every comment in this package follows the project rules in
[`docs/comment-rules.md`](../../docs/comment-rules.md): a comment says what the
code does and why it exists, in plain words a non-programmer can follow. A
comment that only restates the code is deleted.

## Verification

```bash
composer test          # PHPUnit
composer analyse       # PHPStan
composer sniff         # PHP-CS-Fixer dry-run
composer code-check    # analyse + sniff
composer code-format   # PHP-CS-Fixer fix
```
